<?php

namespace App\Services\Malote;

use App\Models\Malote\ConfiguracaoBloqueioNaoConformidade;
use App\Models\Malote\ProtocoloEnvioNaoConformidade;
use App\Models\Unidade;
use Carbon\Carbon;

class BloqueioUnidadeNaoConformidadeService
{
    /**
     * Lista as unidades atualmente bloqueadas e as ocorrências vencidas
     * que justificam cada bloqueio. Usa exatamente a mesma identificação
     * de responsabilidade aplicada na validação dos envios.
     */
    public function unidadesBloqueadas(): \Illuminate\Support\Collection
    {
        $configuracao = ConfiguracaoBloqueioNaoConformidade::query()
            ->orderBy('id')
            ->first();

        if (!$configuracao || !$configuracao->ativo || $configuracao->prazo_dias < 1) {
            return collect();
        }

        $ocorrencias = ProtocoloEnvioNaoConformidade::query()
            ->with([
                'protocolo:id,numero_protocolo,unidade_origem_id,unidade_destino_id',
                'unidadeResponsavel:idunidade,unidade,is_cta',
                'unidadeValidacao:idunidade,unidade,is_cta',
            ])
            ->whereIn('status', [
                'aberto',
                'devolvido_origem',
                'aguardando_validacao_cta',
                'aguardando_validacao_destino',
                'aguardando_recebimento_destino',
            ])
            ->whereNotNull('created_at')
            ->orderBy('created_at')
            ->get([
                'id', 'protocolo_id', 'unidade_responsavel_id',
                'unidade_validacao_id', 'status', 'resposta', 'motivo', 'created_at',
            ]);

        $vencidasPorUnidade = [];
        $agora = now();

        foreach ($ocorrencias as $ocorrencia) {
            $unidadeId = $this->identificarUnidadeResponsavelAtual($ocorrencia);
            if (!$unidadeId) {
                continue;
            }

            $unidade = $ocorrencia->unidadeResponsavel;
            if ((int) ($unidade?->idunidade ?? 0) !== $unidadeId) {
                $unidade = $ocorrencia->unidadeValidacao;
            }
            if (!$unidade || (bool) ($unidade->is_cta ?? false)) {
                $unidade = Unidade::query()->where('idunidade', $unidadeId)->first(['idunidade', 'unidade', 'is_cta']);
            }
            if (!$unidade || (bool) $unidade->is_cta) {
                continue;
            }

            $dataLimite = $this->calcularDataLimite($ocorrencia->created_at, $configuracao);
            if (!$agora->greaterThan($dataLimite)) {
                continue;
            }

            $diasAtraso = max(1, $this->calcularDiasAtraso($dataLimite, $agora, $configuracao));
            $vencidasPorUnidade[$unidadeId] ??= [
                'unidade' => $unidade,
                'ocorrencias' => collect(),
                'maior_atraso' => 0,
                'data_mais_antiga' => Carbon::parse($ocorrencia->created_at),
            ];

            $vencidasPorUnidade[$unidadeId]['ocorrencias']->push($ocorrencia);
            $vencidasPorUnidade[$unidadeId]['maior_atraso'] = max(
                $vencidasPorUnidade[$unidadeId]['maior_atraso'],
                $diasAtraso
            );
            if (Carbon::parse($ocorrencia->created_at)->lt($vencidasPorUnidade[$unidadeId]['data_mais_antiga'])) {
                $vencidasPorUnidade[$unidadeId]['data_mais_antiga'] = Carbon::parse($ocorrencia->created_at);
            }
        }

        return collect($vencidasPorUnidade)
            ->map(function (array $dados) {
                $dados['quantidade'] = $dados['ocorrencias']->count();
                return $dados;
            })
            ->sortBy(fn ($dados) => mb_strtolower((string) $dados['unidade']->unidade))
            ->values();
    }

    /**
     * Retorna a mensagem de bloqueio quando a unidade possui ao menos uma
     * não conformidade vencida sob sua responsabilidade na etapa atual.
     * Retorna null quando a unidade pode enviar normalmente.
     */
    public function mensagemBloqueio(int $unidadeId): ?string
    {
        if ($unidadeId <= 0) {
            return null;
        }

        $unidade = Unidade::query()
            ->where('idunidade', $unidadeId)
            ->first(['idunidade', 'is_cta']);

        if (!$unidade || (bool) $unidade->is_cta) {
            return null;
        }

        $configuracao = ConfiguracaoBloqueioNaoConformidade::query()
            ->orderBy('id')
            ->first();

        if (!$configuracao || !$configuracao->ativo || $configuracao->prazo_dias < 1) {
            return null;
        }

        $ocorrencias = ProtocoloEnvioNaoConformidade::query()
            ->with(['protocolo:id,numero_protocolo'])
            ->whereIn('status', [
                'aberto',
                'devolvido_origem',
                'aguardando_validacao_cta',
                'aguardando_validacao_destino',
                'aguardando_recebimento_destino',
            ])
            ->whereNotNull('created_at')
            ->orderBy('created_at')
            ->get([
                'id',
                'protocolo_id',
                'unidade_responsavel_id',
                'unidade_validacao_id',
                'status',
                'resposta',
                'created_at',
            ]);

        $vencidas = [];
        $agora = now();

        foreach ($ocorrencias as $ocorrencia) {
            $unidadeResponsavelAtualId = $this->identificarUnidadeResponsavelAtual($ocorrencia);

            if ($unidadeResponsavelAtualId !== $unidadeId) {
                continue;
            }

            $dataLimite = $this->calcularDataLimite($ocorrencia->created_at, $configuracao);

            // O bloqueio começa somente depois de ultrapassado o prazo configurado.
            if ($agora->greaterThan($dataLimite)) {
                $vencidas[] = $ocorrencia;
            }
        }

        if (count($vencidas) === 0) {
            return null;
        }

        $quantidade = count($vencidas);
        $protocolos = collect($vencidas)
            ->map(fn ($ocorrencia) => $ocorrencia->protocolo?->numero_protocolo)
            ->filter()
            ->unique()
            ->take(5)
            ->implode(', ');

        $complemento = $protocolos !== ''
            ? ' Protocolos envolvidos: ' . $protocolos . '.'
            : '';

        return 'Envio bloqueado: sua unidade possui ' . $quantidade .
            ' não conformidade(s) com prazo superior a ' .
            (int) $configuracao->prazo_dias . ' dia(s), ainda pendente(s) de tratamento.' .
            $complemento . ' Regularize as pendências para liberar o envio.';
    }

    /** Calcula o vencimento usando dias corridos ou somente segunda a sexta. */
    private function calcularDataLimite($dataAbertura, ConfiguracaoBloqueioNaoConformidade $configuracao): Carbon
    {
        $data = Carbon::parse($dataAbertura);
        $prazo = (int) $configuracao->prazo_dias;

        if ($configuracao->tipo_contagem !== 'uteis') {
            return $data->addDays($prazo);
        }

        $adicionados = 0;
        while ($adicionados < $prazo) {
            $data->addDay();
            if ($data->isWeekday()) {
                $adicionados++;
            }
        }

        return $data;
    }

    /** Conta dias de atraso no mesmo critério usado para calcular o vencimento. */
    private function calcularDiasAtraso(Carbon $dataLimite, Carbon $agora, ConfiguracaoBloqueioNaoConformidade $configuracao): int
    {
        if ($configuracao->tipo_contagem !== 'uteis') {
            return (int) $dataLimite->diffInDays($agora);
        }

        $inicio = $dataLimite->copy()->startOfDay();
        $fim = $agora->copy()->startOfDay();
        $dias = 0;

        while ($inicio->lt($fim)) {
            $inicio->addDay();
            if ($inicio->isWeekday()) {
                $dias++;
            }
        }

        return $dias;
    }

    /**
     * Define quem deve agir na etapa atual sem alterar os campos da ocorrência.
     * Em etapas de resposta/devolução, vale a unidade responsável registrada.
     * Nas etapas de validação/recebimento, vale a unidade validadora.
     */
    private function identificarUnidadeResponsavelAtual(ProtocoloEnvioNaoConformidade $ocorrencia): ?int
    {
        if ($ocorrencia->status === 'aberto') {
            $unidadeResponsavelId = (int) $ocorrencia->unidade_responsavel_id;
            $responsavelEhCta = Unidade::query()
                ->where('idunidade', $unidadeResponsavelId)
                ->where('is_cta', true)
                ->exists();

            if ($responsavelEhCta) {
                $resposta = (string) $ocorrencia->resposta;

                // Quando a ocorrência acabou de ser aberta pelo destino após
                // a redistribuição da CTA, a unidade que deve validar é o destino.
                // Depois que o destino devolve a pendência ou a origem responde,
                // a ocorrência volta para tratamento da CTA e não penaliza o destino.
                $jaPassouPeloTratamento = str_contains($resposta, 'Devolução do destino (')
                    || str_contains($resposta, 'Resposta da origem (');

                if (!$jaPassouPeloTratamento && $ocorrencia->unidade_validacao_id !== null) {
                    return (int) $ocorrencia->unidade_validacao_id;
                }
            }

            return $unidadeResponsavelId;
        }

        return match ($ocorrencia->status) {
            'devolvido_origem' => (int) $ocorrencia->unidade_responsavel_id,
            'aguardando_validacao_cta',
            'aguardando_validacao_destino',
            'aguardando_recebimento_destino' => $ocorrencia->unidade_validacao_id !== null
                ? (int) $ocorrencia->unidade_validacao_id
                : (int) $ocorrencia->unidade_responsavel_id,
            default => null,
        };
    }
}
