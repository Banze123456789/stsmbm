<?php

namespace App\Services\Escala;

use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaCobertura;
use App\Models\Escala\EscalaConfiguracao;
use App\Models\Escala\EscalaFolga;
use App\Models\Escala\EscalaEvento;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class Escala12x36Service
{
    public const LIMITE_FOLGAS_MES = 2;
    public const LIMITE_FOLGAS_MESMA_DATA = 2;

    public function configuracaoTurno(string $turno): ?EscalaConfiguracao
    {
        return EscalaConfiguracao::query()
            ->where('turno', $turno)
            ->where('ativo', true)
            ->first();
    }

    /**
     * Competência da Escala 12x36:
     * do dia 11 do mês anterior até o dia 10 do mês de referência.
     * Ex.: Outubro/2026 = 11/09/2026 a 10/10/2026.
     */
    public function periodo(int $ano, int $mes): array
    {
        $fim = CarbonImmutable::create($ano, $mes, 10)->endOfDay();
        $inicio = $fim->startOfDay()->subMonthNoOverflow()->addDay();

        $datas = [];
        for ($data = $inicio; $data->lte($fim); $data = $data->addDay()) {
            $datas[] = $data;
        }

        return [
            'inicio' => $inicio,
            'fim' => $fim,
            'dias' => count($datas),
            'datas' => $datas,
            'ano_referencia' => $ano,
            'mes_referencia' => $mes,
        ];
    }

    /**
     * Descobre a competência de uma data.
     * 01-10 => competência do próprio mês.
     * 11-final => competência do mês seguinte.
     */
    public function competenciaDaData(CarbonImmutable|string $data): array
    {
        $data = $data instanceof CarbonImmutable
            ? $data->startOfDay()
            : CarbonImmutable::parse($data)->startOfDay();

        $referencia = $data->day <= 10
            ? $data->startOfMonth()
            : $data->addMonthNoOverflow()->startOfMonth();

        return [
            'ano' => $referencia->year,
            'mes' => $referencia->month,
        ];
    }

    public function competenciaAtual(): array
    {
        return $this->competenciaDaData(CarbonImmutable::today());
    }

    /**
     * Retorna P (Plantão), F (Folga) ou null quando o vínculo não está vigente.
     * A sequência é contínua e nunca reinicia na troca do mês/ano.
     */
    public function statusBase(EscalaColaborador $vinculo, CarbonImmutable|string $data): ?string
    {
        $data = $data instanceof CarbonImmutable
            ? $data->startOfDay()
            : CarbonImmutable::parse($data)->startOfDay();

        if (!$vinculo->ativo) {
            return null;
        }

        if ($vinculo->data_inicio && $data->lt(CarbonImmutable::parse($vinculo->data_inicio)->startOfDay())) {
            return null;
        }

        if ($vinculo->data_fim && $data->gt(CarbonImmutable::parse($vinculo->data_fim)->startOfDay())) {
            return null;
        }

        // Quando o colaborador possui uma referência individual de início,
        // ela passa a ser a âncora do calendário dele. Ex.: 29/09 = P,
        // 30/09 = F, 01/10 = P... A Equipe A/B continua sendo usada para
        // organização e validação de cobertura.
        if ($vinculo->data_inicio && in_array(strtoupper((string) $vinculo->status_inicio), ['P', 'F'], true)) {
            $inicioIndividual = CarbonImmutable::parse($vinculo->data_inicio)->startOfDay();
            $diferencaIndividual = (int) $inicioIndividual->diffInDays($data, false);
            $mesmaParidadeIndividual = abs($diferencaIndividual) % 2 === 0;
            $statusInicial = strtoupper((string) $vinculo->status_inicio);

            if ($mesmaParidadeIndividual) {
                return $statusInicial;
            }

            return $statusInicial === 'P' ? 'F' : 'P';
        }

        $config = $this->configuracaoTurno($vinculo->turno);

        if (!$config) {
            return null;
        }

        $base = CarbonImmutable::parse($config->data_base)->startOfDay();
        $diferenca = (int) $base->diffInDays($data, false);
        $mesmaParidade = abs($diferenca) % 2 === 0;

        $equipeEmPlantao = $mesmaParidade
            ? strtoupper($config->equipe_base)
            : $this->equipeOposta($config->equipe_base);

        return strtoupper($vinculo->equipe) === $equipeEmPlantao ? 'P' : 'F';
    }

    public function calendarioMensal(EscalaColaborador $vinculo, int $ano, int $mes): array
    {
        $periodo = $this->periodo($ano, $mes);
        $inicio = $periodo['inicio'];
        $fim = $periodo['fim'];

        $folgas = EscalaFolga::query()
            ->where('escala_colaborador_id', $vinculo->id)
            ->where('status', 'confirmada')
            ->whereDate('data', '>=', $inicio->toDateString())
            ->whereDate('data', '<=', $fim->toDateString())
            ->get()
            ->keyBy(fn (EscalaFolga $folga) => $folga->data->format('Y-m-d'));

        $eventos = $this->eventosDoVinculoNoPeriodo($vinculo, $inicio, $fim);
        $coberturas = EscalaCobertura::query()
            ->with(['substituido.colaborador'])
            ->where('folguista_id', $vinculo->id)
            ->whereDate('data', '>=', $inicio->toDateString())
            ->whereDate('data', '<=', $fim->toDateString())
            ->get()
            ->keyBy(fn (EscalaCobertura $cobertura) => $cobertura->data->format('Y-m-d'));
        // SIS20_COBERTURA_RECEBIDA_V1: mostra quem cobre o analista em folga.
        $coberturasRecebidas = EscalaCobertura::query()
            ->with(['folguista.colaborador'])
            ->where('substituido_id', $vinculo->id)
            ->whereDate('data', '>=', $inicio->toDateString())
            ->whereDate('data', '<=', $fim->toDateString())
            ->get()
            ->keyBy(fn (EscalaCobertura $cobertura) => $cobertura->data->format('Y-m-d'));
        $totalFolgasPeriodo = $folgas->count();
        $ocupacao = $this->indisponibilidadesEquipePorData(
            $vinculo->turno,
            $vinculo->equipe,
            $inicio,
            $fim
        );
        $dias = [];

        foreach ($periodo['datas'] as $data) {
            $chave = $data->toDateString();
            $statusBase = $this->statusBase($vinculo, $data);
            $folgaConfirmada = $folgas->has($chave);
            $evento = $this->eventoDaColecaoNaData($eventos, $data);
            $cobertura = $coberturas->get($chave);
            $descansoPosCobertura = $this->descansoPosCobertura($vinculo, $data);
            // SIS20_FOLGUISTA_FOLGAS
            $indisponiveisEquipe = $vinculo->isFolguista() ? 0 : (int) ($ocupacao[$chave] ?? 0);

            $bloqueadaCobertura = $statusBase === 'P'
                && !$folgaConfirmada
                && !$evento
                && $indisponiveisEquipe >= self::LIMITE_FOLGAS_MESMA_DATA;

            $selecionavel = $statusBase === 'P'
                && !$descansoPosCobertura
                && !$cobertura
                && !$data->isBefore(now()->startOfDay())
                && !$folgaConfirmada
                && !$evento
                && !$bloqueadaCobertura
                && $totalFolgasPeriodo < self::LIMITE_FOLGAS_MES;

            $dias[$chave] = [
                'data' => $data,
                'dia' => $data->day,
                'status_base' => $statusBase,
                'folga_confirmada' => $folgaConfirmada,
                'evento' => $evento,
                'cobertura' => $cobertura,
                'cobertura_recebida' => $coberturasRecebidas->get($chave),
                'status_exibicao' => $cobertura ? 'P' : ($descansoPosCobertura ? 'F' : $statusBase),
                'descanso_pos_cobertura' => $descansoPosCobertura,
                'conflito_descanso_cobertura' => $descansoPosCobertura && $cobertura !== null,
                'bloqueada_cobertura' => $bloqueadaCobertura,
                'selecionavel' => $selecionavel,
                'folgas_equipe_data' => $indisponiveisEquipe,
                'indisponiveis_equipe_data' => $indisponiveisEquipe,
                'sabado' => $data->isSaturday(),
                'domingo' => $data->isSunday(),
            ];
        }

        return [
            'dias' => $dias,
            'periodo' => $periodo,
            'total_folgas_periodo' => $totalFolgasPeriodo,
            'limite_folgas_periodo' => self::LIMITE_FOLGAS_MES,
            'total_folgas_mes' => $totalFolgasPeriodo,
            'limite_folgas_mes' => self::LIMITE_FOLGAS_MES,
        ];
    }

    public function folgasEquipePorData(
        string $turno,
        string $equipe,
        CarbonImmutable $inicio,
        CarbonImmutable $fim
    ): Collection {
        return EscalaFolga::query()
            ->join('escala_12x36_colaboradores as ec', 'ec.id', '=', 'escala_12x36_folgas.escala_colaborador_id')
            ->where('escala_12x36_folgas.status', 'confirmada')
            ->where('ec.ativo', true)
            ->where('ec.turno', $turno)
            ->where('ec.equipe', strtoupper($equipe))
            ->whereDate('escala_12x36_folgas.data', '>=', $inicio->toDateString())
            ->whereDate('escala_12x36_folgas.data', '<=', $fim->toDateString())
            ->groupByRaw('DATE(escala_12x36_folgas.data)')
            ->selectRaw('DATE(escala_12x36_folgas.data) as data, COUNT(*) as total')
            ->pluck('total', 'data');
    }

    public function eventosDoVinculoNoPeriodo(
        EscalaColaborador $vinculo,
        CarbonImmutable $inicio,
        CarbonImmutable $fim
    ): Collection {
        return EscalaEvento::query()
            ->where('escala_colaborador_id', $vinculo->id)
            ->where('ativo', true)
            ->whereDate('data_inicio', '<=', $fim->toDateString())
            ->whereDate('data_fim', '>=', $inicio->toDateString())
            ->orderByRaw("CASE tipo WHEN 'afastamento' THEN 1 WHEN 'ferias' THEN 2 WHEN 'bh' THEN 3 ELSE 9 END")
            ->orderBy('data_inicio')
            ->get();
    }

    public function eventoNaData(
        EscalaColaborador $vinculo,
        CarbonImmutable|string $data
    ): ?EscalaEvento {
        $data = $data instanceof CarbonImmutable
            ? $data->startOfDay()
            : CarbonImmutable::parse($data)->startOfDay();

        return EscalaEvento::query()
            ->where('escala_colaborador_id', $vinculo->id)
            ->where('ativo', true)
            ->whereDate('data_inicio', '<=', $data->toDateString())
            ->whereDate('data_fim', '>=', $data->toDateString())
            ->orderByRaw("CASE tipo WHEN 'afastamento' THEN 1 WHEN 'ferias' THEN 2 WHEN 'bh' THEN 3 ELSE 9 END")
            ->first();
    }

    public function indisponibilidadesEquipePorData(
        string $turno,
        string $equipe,
        CarbonImmutable $inicio,
        CarbonImmutable $fim
    ): Collection {
        $resultado = collect();

        foreach ($this->folgasEquipePorData($turno, $equipe, $inicio, $fim) as $data => $total) {
            $resultado->put((string) $data, (int) $total);
        }

        $eventos = EscalaEvento::query()
            ->join(
                'escala_12x36_colaboradores as ec',
                'ec.id',
                '=',
                'escala_12x36_eventos.escala_colaborador_id'
            )
            ->where('escala_12x36_eventos.ativo', true)
            ->where('ec.ativo', true)
            ->where('ec.turno', $turno)
            ->where('ec.equipe', strtoupper($equipe))
            ->whereDate('escala_12x36_eventos.data_inicio', '<=', $fim->toDateString())
            ->whereDate('escala_12x36_eventos.data_fim', '>=', $inicio->toDateString())
            ->get([
                'escala_12x36_eventos.data_inicio',
                'escala_12x36_eventos.data_fim',
            ]);

        foreach ($eventos as $evento) {
            $de = CarbonImmutable::parse($evento->data_inicio)->startOfDay();
            $ate = CarbonImmutable::parse($evento->data_fim)->startOfDay();

            if ($de->lt($inicio)) {
                $de = $inicio;
            }

            if ($ate->gt($fim)) {
                $ate = $fim;
            }

            for ($data = $de; $data->lte($ate); $data = $data->addDay()) {
                $chave = $data->toDateString();
                $resultado->put($chave, (int) $resultado->get($chave, 0) + 1);
            }
        }

        return $resultado;
    }

    public function totalIndisponiveisEquipeNaData(
        string $turno,
        string $equipe,
        CarbonImmutable|string $data
    ): int {
        $data = $data instanceof CarbonImmutable
            ? $data->startOfDay()
            : CarbonImmutable::parse($data)->startOfDay();

        return (int) $this->indisponibilidadesEquipePorData(
            $turno,
            $equipe,
            $data,
            $data
        )->get($data->toDateString(), 0);
    }

    private function eventoDaColecaoNaData(
        Collection $eventos,
        CarbonImmutable $data
    ): ?EscalaEvento {
        return $eventos->first(function (EscalaEvento $evento) use ($data) {
            $inicio = CarbonImmutable::parse($evento->data_inicio)->startOfDay();
            $fim = CarbonImmutable::parse($evento->data_fim)->startOfDay();

            return $data->betweenIncluded($inicio, $fim);
        });
    }

    /**
     * SIS20_DESCANSO_APOS_COBERTURA_V1
     * Retorna TRUE quando houve trabalho em dois dias consecutivos, sendo
     * pelo menos um deles uma cobertura; o dia seguinte fica em descanso.
     * O calculo atravessa competencias e nao altera a escala-base P/F.
     * Coberturas ja registradas em dia conflitante NAO sao apagadas.
     */
    public function descansoPosCobertura(
        EscalaColaborador $vinculo,
        CarbonImmutable|string $data
    ): bool {
        if (!$vinculo->isFolguista()) {
            return false;
        }
        $dia = $data instanceof CarbonImmutable
            ? $data->startOfDay()
            : CarbonImmutable::parse($data)->startOfDay();
        $ontem = $dia->subDay();
        $anteontem = $dia->subDays(2);
        if ($this->statusBase($vinculo, $dia) === null) {
            return false;
        }

        $coberturaOntem = $this->coberturaDoFolguistaNaData($vinculo, $ontem) !== null;
        $coberturaAnteontem = $this->coberturaDoFolguistaNaData($vinculo, $anteontem) !== null;
        if (!$coberturaOntem && !$coberturaAnteontem) {
            return false;
        }

        return $this->trabalhouNaData($vinculo, $anteontem)
            && $this->trabalhouNaData($vinculo, $ontem);
    }

    /** O plantao-base somente conta quando nao houve folga, evento ou descanso adicional. */
    private function trabalhouNaData(EscalaColaborador $vinculo, CarbonImmutable $data): bool
    {
        if ($this->statusBase($vinculo, $data) === null) {
            return false;
        }

        // Cobertura existente e considerada realizada. Se tiver sido registrada
        // em um dia que deveria ser descanso, a tela mostrara alerta de conflito.
        if ($this->coberturaDoFolguistaNaData($vinculo, $data)) {
            return true;
        }
        if ($this->statusBase($vinculo, $data) !== 'P'
            || $this->eventoNaData($vinculo, $data)
            || $vinculo->folgas()->where('status', 'confirmada')
                ->whereDate('data', $data->toDateString())->exists()
            || $this->descansoPosCobertura($vinculo, $data)) {
            return false;
        }
        return true;
    }

    /** ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7 */
    public function coberturaDoFolguistaNaData(EscalaColaborador $folguista, CarbonImmutable|string $data): ?EscalaCobertura
    {
        $data = $data instanceof CarbonImmutable ? $data->startOfDay() : CarbonImmutable::parse($data)->startOfDay();

        return EscalaCobertura::query()
            ->with(['substituido.colaborador'])
            ->where('folguista_id', $folguista->id)
            ->whereDate('data', $data->toDateString())
            ->first();
    }

    /**
     * SIS20_COBERTURA_DINAMICA_V1
     * Escolhe folguistas pelo cadastro, nunca pelo nome.
     * Preferencia: menor numero de coberturas na competencia, status-base P, ID.
     * Folguista em descanso (F/D) tambem pode cobrir caso nao haja impeditivo.
     * Sem candidato, mantem a folga confirmada e deixa cobertura pendente.
     * Este metodo deve ser chamado dentro da transacao protegida por lock
     * da configuracao do turno (FolgaController); idem para reconciliacao.
     */
    public function atribuirFolguistaAutomatico(
        EscalaColaborador $substituido,
        CarbonImmutable $data,
        EscalaFolga $folga
    ): ?EscalaCobertura {
        $data = $data->startOfDay();
        $dataTexto = $data->toDateString();

        // Nao sobreescreve uma cobertura existente nem cria registro inconsistente.
        $existente = EscalaCobertura::query()->where('folga_id', $folga->id)->first();
        if ($existente) {
            return $existente;
        }

        if (!$substituido->ativo || $substituido->isFolguista()
            || $folga->status !== 'confirmada'
            || (int) $folga->escala_colaborador_id !== (int) $substituido->id
            || !$folga->data || $folga->data->toDateString() !== $dataTexto
            || $this->statusBase($substituido, $data) !== 'P'
        ) {
            return null;
        }

        $competencia = $this->competenciaDaData($data);
        $periodo = $this->periodo($competencia['ano'], $competencia['mes']);
        $inicio = $periodo['inicio']->toDateString();
        $fim = $periodo['fim']->toDateString();

        $folguistas = EscalaColaborador::query()
            ->where('ativo', true)
            ->where('tipo_escala', 'folguista')
            ->where('turno', $substituido->turno)
            ->where(function ($q) use ($dataTexto) {
                $q->whereNull('data_inicio')->orWhereDate('data_inicio', '<=', $dataTexto);
            })
            ->where(function ($q) use ($dataTexto) {
                $q->whereNull('data_fim')->orWhereDate('data_fim', '>=', $dataTexto);
            })
            ->orderBy('id')
            ->get();

        $elegiveis = [];
        foreach ($folguistas as $folguista) {
            // Nao atribuir cobertura no descanso apos dois plantoes seguidos.
            if ($this->descansoPosCobertura($folguista, $data)) {
                continue;
            }
            // Se ontem trabalhou e amanha ja ha cobertura registrada,
            // nao criar hoje uma sequencia que torne a cobertura de amanha irregular.
            if ($this->trabalhouNaData($folguista, $data->subDay())
                && $this->coberturaDoFolguistaNaData($folguista, $data->addDay())) {
                continue;
            }

            if ((int) $folguista->id === (int) $substituido->id
                || $this->eventoNaData($folguista, $data)) {
                continue;
            }

            if ($folguista->folgas()
                ->where('status', 'confirmada')
                ->whereDate('data', $dataTexto)
                ->exists()) {
                continue;
            }

            // Impede duas coberturas no mesmo dia para o mesmo folguista.
            if (EscalaCobertura::query()
                ->where('folguista_id', $folguista->id)
                ->whereDate('data', $dataTexto)
                ->exists()) {
                continue;
            }

            $quantidade = EscalaCobertura::query()
                ->where('folguista_id', $folguista->id)
                ->whereBetween('data', [$inicio, $fim])
                ->count();
            $emPlantao = $this->statusBase($folguista, $data) === 'P';
            $elegiveis[] = [
                'vinculo' => $folguista,
                'quantidade' => $quantidade,
                'prioridade' => $emPlantao ? 0 : 1,
            ];
        }

        if (!$elegiveis) {
            return null;
        }

        usort($elegiveis, static function ($a, $b) {
            return [$a['quantidade'], $a['prioridade'], $a['vinculo']->id]
                <=> [$b['quantidade'], $b['prioridade'], $b['vinculo']->id];
        });
        $escolhido = $elegiveis[0]['vinculo'];

        return EscalaCobertura::query()->create([
            'folguista_id' => $escolhido->id,
            'substituido_id' => $substituido->id,
            'folga_id' => $folga->id,
            'data' => $dataTexto,
            'equipe' => strtoupper((string) $substituido->equipe),
            'motivo' => 'folga',
            'created_by' => auth()->id(),
        ]);
    }

    public function equipeEmPlantao(string $turno, CarbonImmutable|string $data): ?string
    {
        $config = $this->configuracaoTurno($turno);

        if (!$config) {
            return null;
        }

        $data = $data instanceof CarbonImmutable ? $data : CarbonImmutable::parse($data);
        $base = CarbonImmutable::parse($config->data_base)->startOfDay();
        $diferenca = (int) $base->diffInDays($data->startOfDay(), false);

        return abs($diferenca) % 2 === 0
            ? strtoupper($config->equipe_base)
            : $this->equipeOposta($config->equipe_base);
    }

    private function equipeOposta(string $equipe): string
    {
        return strtoupper($equipe) === 'A' ? 'B' : 'A';
    }
}
