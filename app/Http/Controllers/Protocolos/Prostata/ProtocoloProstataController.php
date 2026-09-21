<?php

namespace App\Http\Controllers\Protocolos\Prostata;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Prostata\ProtocoloProstataAcompanhamento;
use App\Models\Protocolos\Prostata\ProtocoloProstataBiopsia;
use App\Models\Protocolos\Prostata\ProtocoloProstataEvolucao;
use App\Models\Protocolos\Prostata\ProtocoloProstataHistorico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProtocoloProstataController extends Controller
{
    /**
     * Lista os pacientes em acompanhamento do protocolo de próstata.
     */
    public function index()
    {
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'biopsias',
                'evolucoes.profissional',
            ])
            ->where('ativo', true)
            ->where('unidades_id', Auth::user()?->idunidade)
            ->orderBy('data_inicio')
            ->get()
            ->filter(function ($acompanhamento) {
                // Quando a última tentativa terminou em
                // "Não compareceu" ou "Sem condições clínicas",
                // o paciente permanece ativo no protocolo, mas sai
                // temporariamente da fila de Acompanhamento e retorna
                // para a fila da Regulação para novo agendamento.
                $biopsiaAtual = $acompanhamento->biopsias
                    ->sortByDesc('id')
                    ->first();

                return !in_array(
                    $biopsiaAtual?->motivo_nao_realizacao,
                    [
                        'nao_compareceu',
                        'sem_condicoes_clinicas',
                    ],
                    true
                );
            })
            ->values();

        /*
         * Indicadores da tela
         */
        $totalPacientes = $acompanhamentos->count();

        $aguardandoBiopsia = $acompanhamentos
            ->filter(function ($acompanhamento) {
                return !$acompanhamento->biopsias->contains(
                    fn ($biopsia) => !empty($biopsia->data_agendamento)
                );
            })
            ->count();

        $biopsiasAgendadas = $acompanhamentos
            ->filter(function ($acompanhamento) {
                return $acompanhamento->biopsias->contains(
                    fn ($biopsia) => !empty($biopsia->data_agendamento)
                );
            })
            ->count();

        /*
         * O STATUS do Index é calculado a partir do último passo
         * efetivamente salvo no acompanhamento.
         *
         * Dessa forma, cada vez que a Enfermagem salva uma etapa,
         * ao retornar para o Index o paciente aparece na próxima
         * etapa pendente.
         *
         * "Biópsia agendada/realizada" é informação da coluna Biópsia.
         * Não é utilizada como Status do acompanhamento.
         */
        $acompanhamentos->each(function ($acompanhamento) {
            $acompanhamento->setAttribute(
                'status',
                $this->calcularStatusAcompanhamento($acompanhamento)
            );
        });

        $aguardandoResultado = 0;

        return view(
            'protocolos.prostata.acompanhamento.index',
            compact(
                'acompanhamentos',
                'totalPacientes',
                'aguardandoBiopsia',
                'biopsiasAgendadas',
                'aguardandoResultado'
            )
        );
    }

    /**
     * Exporta a listagem atual do acompanhamento do Protocolo de Próstata para Excel.
     *
     * Utiliza o mesmo conjunto de pacientes exibido no Index:
     * - somente registros ativos;
     * - somente da unidade do usuário logado.
     *
     * Não utiliza pacote externo ou dependência do Composer.
     */
    public function exportarAcompanhamentoExcel()
    {
        /*
         * IMPORTANTE:
         *
         * Este método é somente de exportação.
         * Nenhuma regra do Index, acompanhamento, Regulação,
         * salvamento ou fluxo do protocolo é alterada aqui.
         *
         * O Excel utiliza todos os registros do protocolo da unidade
         * do usuário, inclusive acompanhamentos já inativados, para que
         * o relatório represente a vida completa do paciente no protocolo.
         */
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'biopsias',
                'contatosRegulacao',
                'evolucoes.profissional',
            ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->orderBy('data_inicio')
            ->get();

        /*
         * Histórico é consultado separadamente porque o Model de
         * acompanhamento não precisa possuir uma relação para que
         * o relatório consiga recuperar todo o histórico gravado.
         */
        $idsAcompanhamentos = $acompanhamentos
            ->pluck('id')
            ->filter()
            ->values();

        $historicos = $idsAcompanhamentos->isEmpty()
            ? collect()
            : ProtocoloProstataHistorico::whereIn(
                'id_protocolo_prostata_acompanhamento',
                $idsAcompanhamentos
            )
                ->where('unidades_id', Auth::user()?->idunidade)
                ->orderBy('id')
                ->get()
                ->groupBy('id_protocolo_prostata_acompanhamento');

        /*
         * Usuários envolvidos nos registros históricos/evoluções.
         * O SIS20 utiliza a tabela usuarios.
         */
        $idsUsuarios = collect();

        foreach ($acompanhamentos as $acompanhamento) {
            if ($acompanhamento->usuarios_id) {
                $idsUsuarios->push($acompanhamento->usuarios_id);
            }

            foreach ($acompanhamento->evolucoes as $evolucao) {
                if ($evolucao->usuarios_id) {
                    $idsUsuarios->push($evolucao->usuarios_id);
                }
            }
        }

        foreach ($historicos->flatten() as $historico) {
            if ($historico->usuarios_id) {
                $idsUsuarios->push($historico->usuarios_id);
            }
        }

        $usuarios = $idsUsuarios
            ->filter()
            ->unique()
            ->isEmpty()
                ? collect()
                : DB::table('usuarios')
                    ->whereIn(
                        'id',
                        $idsUsuarios->filter()->unique()->values()
                    )
                    ->pluck('nome', 'id');

        /*
         * Funções auxiliares.
         */
        $fmtData = function ($valor, bool $comHora = true) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($valor)->format(
                    $comHora ? 'd/m/Y H:i:s' : 'd/m/Y'
                );
            } catch (\Throwable $e) {
                return (string) $valor;
            }
        };

        $simNao = function ($valor) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            if (is_bool($valor)) {
                return $valor ? 'SIM' : 'NÃO';
            }

            $normalizado = strtolower(trim((string) $valor));

            if (in_array($normalizado, ['1', 'true', 'sim', 'yes'], true)) {
                return 'SIM';
            }

            if (in_array($normalizado, ['0', 'false', 'nao', 'não', 'no'], true)) {
                return 'NÃO';
            }

            return (string) $valor;
        };

        $formatarValor = function ($valor) use ($fmtData) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            if (is_array($valor)) {
                return collect($valor)
                    ->map(function ($item, $chave) use ($fmtData) {
                        if (is_array($item) || is_object($item)) {
                            return $chave . ': ' . json_encode(
                                $item,
                                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                            );
                        }

                        return $chave . ': ' . $item;
                    })
                    ->implode(' | ');
            }

            if (is_object($valor)) {
                return json_encode(
                    $valor,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
            }

            return (string) $valor;
        };

        /*
         * O histórico deve mostrar somente informação útil ao usuário.
         * Não repetimos os campos técnicos do banco nem o registro
         * inteiro do acompanhamento, pois os dados atuais já aparecem
         * nas colunas principais do relatório.
         */
        $camposHistorico = [
            'realizou_biopsia' => 'Realizou biópsia',
            'motivo_nao_realizacao' => 'Motivo não realização',
            'data_biopsia' => 'Data biópsia',
            'data_retirada_guia' => 'Retirada da guia',
            'data_resultado_biopsia' => 'Data resultado biópsia',
            'retorno_especialidade' => 'Retorno especialidade',
            'presenca' => 'Presença',
            'motivo_presenca' => 'Motivo da ausência',
            'resultado_biopsia' => 'Resultado biópsia',
            'imuno_histoquimico' => 'Imuno-histoquímico',
            'data_imuno_histoquimico' => 'Data imuno-histoquímico',
            'observacao_resultado_biopsia' => 'Observação resultado',
            'observacao_acompanhamento' => 'Observação acompanhamento',
            'oncologia' => 'Oncologia',
            'solicitado_em' => 'Solicitado em',
            'agendado_oncologia' => 'Agendado oncologia',
            'status_paciente' => 'Status paciente',
            'justificativa' => 'Justificativa',
        ];

        $dadosHistoricoTexto = function ($dados) use (
            $formatarValor,
            $camposHistorico
        ) {
            if ($dados === null || $dados === '') {
                return '-';
            }

            if (is_string($dados)) {
                $json = json_decode($dados, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    return $dados;
                }

                $dados = $json;
            }

            if (!is_array($dados)) {
                return $formatarValor($dados);
            }

            return collect($camposHistorico)
                ->map(function ($rotulo, $campo) use ($dados, $formatarValor) {
                    if (!array_key_exists($campo, $dados)) {
                        return null;
                    }

                    $valor = $dados[$campo];

                    if ($valor === null || $valor === '') {
                        return null;
                    }

                    return $rotulo . ': ' . $formatarValor($valor);
                })
                ->filter()
                ->implode(' | ') ?: '-';
        };

        $textoHistorico = function ($itens, callable $montar) {
            if (!$itens || $itens->isEmpty()) {
                return '-';
            }

            return $itens
                ->values()
                ->map(function ($item, $indice) use ($montar) {
                    return ($indice + 1) . '. ' . $montar($item);
                })
                ->implode("\n");
        };

        $esc = function ($valor) {
            return e((string) ($valor ?? '-'));
        };

        /*
         * Cabeçalhos do relatório.
         *
         * Os campos já existentes no relatório anterior são mantidos
         * e novas colunas foram acrescentadas para o histórico completo.
         */
        $colunas = [
            'ID Protocolo',
            'Paciente',
            'CNS',
            'CPF',
            'Data de Nascimento',
            'Data de Início',
            'Profissional Responsável',
            'CBO / Especialidade',
            'Unidade',
            'Usa Anticoagulante',
            'Anticoagulante',
            'Observação do Anticoagulante',

            'Quantidade de Tentativas de Biópsia',
            'Quantidade de Biópsias Agendadas',
            'Quantidade de Biópsias Realizadas',
            'Quantidade de Biópsias Não Realizadas',
            'Datas de Biópsia / Agendamentos',

            'Realizou Biópsia Atual',
            'Data Resultado Biópsia',
            'Retorno com Especialidade',
            'Presença',
            'Motivo da Ausência',
            'Resultado da Biópsia',
            'Imuno-histoquímico',
            'Data Imuno-histoquímico',
            'Observação do Resultado da Biópsia',
            'Observação do Acompanhamento',

            'Oncologia',
            'Solicitado em',
            'Agendado para Oncologia',

            'Status do Paciente',
            'Justificativa',
            'Origem da Regulação',
            'Ativo',
            'Data de Encerramento',
            'Status Atual do Acompanhamento',

            'Quantidade de Contatos da Regulação',
            'Histórico de Contatos da Regulação',

            'Quantidade de Evoluções',
            'Evoluções',

            'Quantidade de Registros Históricos',
            'Histórico do Acompanhamento',
            'Usuário do Registro',
            'Criado em',
            'Atualizado em',
        ];

        $html = '<!DOCTYPE html>'
            . '<html xmlns:o="urn:schemas-microsoft-com:office:office" '
            . 'xmlns:x="urn:schemas-microsoft-com:office:excel" '
            . 'xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head>'
            . '<meta charset="UTF-8">'
            . '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">'
            . '<style>'
            . 'table{border-collapse:collapse;width:100%;}'
            . 'th,td{border:1px solid #999;padding:6px;vertical-align:top;}'
            . 'th{font-weight:bold;background:#e9ecef;}'
            . 'td{mso-number-format:"\@";white-space:pre-line;}'
            . '.titulo{font-weight:bold;}'
            . '</style>'
            . '</head><body>';

        $html .= '<table><thead><tr>';

        foreach ($colunas as $coluna) {
            $html .= '<th>' . $esc($coluna) . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        foreach ($acompanhamentos as $acompanhamento) {
            $paciente = $acompanhamento->paciente;
            $profissional = $acompanhamento->profissional;

            $nomePaciente = $paciente?->paciente
                ?? $paciente?->nome
                ?? $paciente?->nome_paciente
                ?? 'Paciente não informado';

            $cns = $paciente?->cartaosus
                ?? $paciente?->cartao_sus
                ?? $paciente?->cns
                ?? '-';

            $cpf = $paciente?->cpf
                ?? $paciente?->CPF
                ?? '-';

            $dataNascimento = $paciente?->datanascimento
                ?? $paciente?->data_nascimento
                ?? $paciente?->nascimento;

            /*
             * O CBO deve ser obtido diretamente pela mesma regra utilizada
             * no SIS20: colaboradores.codigo = cbo.codigo.
             *
             * A relação cbo() do model Colaboradores não deve ser usada aqui,
             * pois ela não está configurada com a chave correta para esta
             * ligação. Por isso a consulta abaixo busca nome e CBO diretamente
             * no banco, evitando que o CBO apareça vazio no Excel.
             */
            $profissionalDados = DB::table('colaboradores')
                ->leftJoin(
                    'cbo',
                    'colaboradores.codigo',
                    '=',
                    'cbo.codigo'
                )
                ->where(
                    'colaboradores.id_colab',
                    $acompanhamento->id_colab
                )
                ->select([
                    'colaboradores.nome',
                    'colaboradores.codigo',
                    'cbo.descricao as especialidade',
                ])
                ->first();

            $nomeProfissional = $profissionalDados?->nome
                ?? $profissional?->nome
                ?? '-';

            $especialidadeProfissional =
                $profissionalDados?->especialidade ?? '-';

            $nomeUnidade = DB::table('unidades')
                ->where('idunidade', $acompanhamento->unidades_id)
                ->value('unidade');

            if (!$nomeUnidade) {
                $nomeUnidade = DB::table('unidades')
                    ->where('idunidade', $acompanhamento->unidades_id)
                    ->value('nome');
            }

            $nomeUnidade = $nomeUnidade
                ?: (string) ($acompanhamento->unidades_id ?? '-');

            $biopsias = $acompanhamento->biopsias
                ->sortBy('id')
                ->values();

            $quantidadeTentativas = $biopsias->count();
            $quantidadeAgendadas = $biopsias
                ->filter(fn ($biopsia) => !empty($biopsia->data_agendamento))
                ->count();
            $quantidadeRealizadas = $biopsias
                ->filter(fn ($biopsia) => $biopsia->realizou_biopsia === true)
                ->count();
            $quantidadeNaoRealizadas = $biopsias
                ->filter(fn ($biopsia) => $biopsia->realizou_biopsia === false)
                ->count();

            $datasBiopsias = $textoHistorico(
                $biopsias,
                function ($biopsia) use ($fmtData) {
                    return implode(' | ', [
                        'Agendamento: ' . $fmtData($biopsia->data_agendamento),
                        'Retirada da guia: ' . $fmtData($biopsia->data_retirada_guia),
                        'Realizou: ' . (
                            $biopsia->realizou_biopsia === null
                                ? '-'
                                : ($biopsia->realizou_biopsia ? 'SIM' : 'NÃO')
                        ),
                        'Motivo: ' . ($biopsia->motivo_nao_realizacao ?? '-'),
                    ]);
                }
            );

            $contatos = $acompanhamento->contatosRegulacao
                ->sortBy('id')
                ->values();

            $contatosHistorico = $textoHistorico(
                $contatos,
                function ($contato) use ($fmtData) {
                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($contato->created_at),
                        !empty($contato->tipo_contato)
                            ? 'Tipo: ' . $contato->tipo_contato
                            : null,
                        !empty($contato->status_contato)
                            ? 'Status: ' . $contato->status_contato
                            : null,
                        !empty($contato->observacao)
                            ? 'Observação: ' . $contato->observacao
                            : null,
                    ]));
                }
            );

            $evolucoes = $acompanhamento->evolucoes
                ->sortBy('id')
                ->values();

            $evolucoesTexto = $textoHistorico(
                $evolucoes,
                function ($evolucao) use ($fmtData) {
                    $profissionalEvolucao = $evolucao->profissional?->nome;
                    $cboEvolucao = $evolucao->profissional?->cbo?->descricao;

                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($evolucao->created_at),
                        $profissionalEvolucao
                            ? 'Profissional: ' . $profissionalEvolucao
                            : null,
                        $cboEvolucao
                            ? 'CBO / Especialidade: ' . $cboEvolucao
                            : null,
                        !empty($evolucao->evolucao)
                            ? 'Evolução: ' . $evolucao->evolucao
                            : null,
                    ]));
                }
            );

            $historicosDoPaciente = $historicos->get(
                $acompanhamento->id,
                collect()
            );

            $historicoCompleto = $textoHistorico(
                $historicosDoPaciente,
                function ($historico) use (
                    $dadosHistoricoTexto,
                    $fmtData
                ) {
                    $dados = $dadosHistoricoTexto($historico->dados);

                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($historico->created_at),
                        'Etapa: ' . ($historico->etapa ?? '-'),
                        $dados !== '-' ? 'Alterações: ' . $dados : null,
                    ]));
                }
            );

            $statusPaciente = match (
                strtolower(trim((string) $acompanhamento->status_paciente))
            ) {
                'obito' => 'Óbito',
                'desistencia', 'desistência' => 'Desistência',
                'inativo' => 'INATIVO',
                default => $acompanhamento->status_paciente ?: '-',
            };

            $statusAtual = $this->calcularStatusAcompanhamento(
                $acompanhamento
            );

            $usuarioRegistro = $usuarios->get(
                $acompanhamento->usuarios_id,
                Auth::user()?->nome ?? '-'
            );

            $html .= '<tr>'
                . '<td>' . $esc($acompanhamento->id) . '</td>'
                . '<td>' . $esc($nomePaciente) . '</td>'
                . '<td>' . $esc($cns) . '</td>'
                . '<td>' . $esc($cpf) . '</td>'
                . '<td>' . $esc(
                    $dataNascimento
                        ? $fmtData($dataNascimento, false)
                        : '-'
                ) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_inicio)) . '</td>'
                . '<td>' . $esc($nomeProfissional) . '</td>'
                . '<td>' . $esc($especialidadeProfissional) . '</td>'
                . '<td>' . $esc($nomeUnidade) . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->usa_anticoagulante)) . '</td>'
                . '<td>' . $esc($acompanhamento->anticoagulante ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_anticoagulante ?: '-') . '</td>'
                . '<td>' . $esc($quantidadeTentativas) . '</td>'
                . '<td>' . $esc($quantidadeAgendadas) . '</td>'
                . '<td>' . $esc($quantidadeRealizadas) . '</td>'
                . '<td>' . $esc($quantidadeNaoRealizadas) . '</td>'
                . '<td>' . $esc($datasBiopsias) . '</td>'
                . '<td>' . $esc(
                    $acompanhamento->realizou_biopsia === null
                        ? '-'
                        : ($acompanhamento->realizou_biopsia ? 'SIM' : 'NÃO')
                ) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_resultado_biopsia)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->retorno_especialidade)) . '</td>'
                . '<td>' . $esc($acompanhamento->presenca ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->motivo_presenca ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->resultado_biopsia ?: '-') . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->imuno_histoquimico)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_imuno_histoquimico)) . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_resultado_biopsia ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_acompanhamento ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->oncologia ?: '-') . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->solicitado_em)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->agendado_oncologia)) . '</td>'
                . '<td>' . $esc($statusPaciente) . '</td>'
                . '<td>' . $esc($acompanhamento->justificativa ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->origem_regulacao ?: '-') . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->ativo)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_encerramento)) . '</td>'
                . '<td>' . $esc($statusAtual) . '</td>'
                . '<td>' . $esc($contatos->count()) . '</td>'
                . '<td>' . $esc($contatosHistorico) . '</td>'
                . '<td>' . $esc($evolucoes->count()) . '</td>'
                . '<td>' . $esc($evolucoesTexto) . '</td>'
                . '<td>' . $esc($historicosDoPaciente->count()) . '</td>'
                . '<td>' . $esc($historicoCompleto) . '</td>'
                . '<td>' . $esc($usuarioRegistro) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->created_at)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->updated_at)) . '</td>'
                . '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        $nomeArquivo = 'acompanhamento_protocolo_prostata_'
            . now()->format('Ymd_His')
            . '.xls';

        return response("\xEF\xBB\xBF" . $html)
            ->header(
                'Content-Type',
                'application/vnd.ms-excel; charset=UTF-8'
            )
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $nomeArquivo . '"'
            )
            ->header('Cache-Control', 'max-age=0');
    }

    /**
     * Calcula o status atual do fluxo do acompanhamento.
     *
     * O status sempre representa a PRÓXIMA etapa que precisa ser
     * executada, com base nos dados já salvos.
     */
    private function calcularStatusAcompanhamento(
        ProtocoloProstataAcompanhamento $acompanhamento
    ): string {
        $biopsiaAtual = $acompanhamento->biopsias
            ->sortByDesc('id')
            ->first();

        $dataBiopsia = $biopsiaAtual?->data_agendamento;
        $realizouBiopsia = $biopsiaAtual?->realizou_biopsia;

        // Etapa 1 - ainda não existe data de biópsia.
        if (empty($dataBiopsia)) {
            return 'Aguardando agendamento da biópsia';
        }

        // Etapa 2 - biópsia agendada, mas ainda não foi informado
        // se o procedimento foi realizado.
        if ($realizouBiopsia === null) {
            return 'Aguardando realização da biópsia';
        }

        // Se a biópsia não foi realizada, o fluxo fica nessa situação
        // até que a equipe faça uma nova condução.
        if ($realizouBiopsia === false) {
            return 'Biópsia não realizada';
        }

        // Etapa 3 - biópsia realizada, aguardando a data do resultado.
        if (empty($acompanhamento->data_resultado_biopsia)) {
            return 'Aguardando data do resultado da biópsia';
        }

        // Etapa 4 - resultado datado, aguardando retorno com especialidade.
        if (empty($acompanhamento->retorno_especialidade)) {
            return 'Aguardando retorno com a especialidade';
        }

        // Etapa 5 - retorno realizado, aguardando informação da presença.
        $presenca = strtolower(trim((string) $acompanhamento->presenca));

        if ($presenca === '') {
            return 'Aguardando presença';
        }

        // Se não compareceu, o fluxo fica aguardando nova avaliação.
        if ($presenca === 'nao') {
            return 'Aguardando nova avaliação';
        }

        // Etapa 6 - paciente presente, aguardando o resultado da biópsia
        // (positivo, negativo ou inconclusivo).
        $resultado = strtolower(
            trim((string) $acompanhamento->resultado_biopsia)
        );

        if ($resultado === '') {
            return 'Aguardando resultado da biópsia';
        }

        // Resultado inconclusivo exige o imuno-histoquímico antes
        // de seguir para a definição da Oncologia.
        if (
            $resultado === 'inconclusivo'
            && !$acompanhamento->imuno_histoquimico
        ) {
            return 'Aguardando imuno-histoquímico';
        }

        // Etapa 7 - resultado concluído, aguardando decisão sobre Oncologia.
        $oncologia = strtolower(
            trim((string) $acompanhamento->oncologia)
        );

        if ($oncologia === '') {
            return 'Aguardando definição da Oncologia';
        }

        // Se não será encaminhado para Oncologia, o acompanhamento
        // aguarda apenas a finalização/inativação.
        if ($oncologia === 'nao') {
            return 'Aguardando inativação';
        }

        // Etapa 8 - encaminhamento para Oncologia definido,
        // aguardando a data da solicitação.
        if (empty($acompanhamento->solicitado_em)) {
            return 'Aguardando solicitação da Oncologia';
        }

        // Etapa 9 - solicitação registrada, aguardando agendamento.
        if (empty($acompanhamento->agendado_oncologia)) {
            return 'Aguardando agendamento da Oncologia';
        }

        // Todas as etapas previstas foram concluídas.
        return 'Oncologia agendada';
    }

    /**
     * Tela para inserir um novo paciente no acompanhamento.
     */
    public function create()
    {
        $usuario = Auth::user();

        $idUnidade = $usuario?->idunidade;

        $profissionais = DB::table('colaboradores')
            ->join(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->where('colaboradores.ativo', true)
            ->where('colaboradores.id_unidade_exercicio', $idUnidade)
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                ['%UROLOGISTA%']
            )
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) NOT LIKE ?",
                ['%NEUROLOGISTA%']
            )
            ->select([
                'colaboradores.id_colab',
                'colaboradores.nome',
                'cbo.descricao as especialidade',
            ])
            ->orderBy('colaboradores.nome')
            ->get();

        return view(
            'protocolos.prostata.acompanhamento.create',
            compact('profissionais')
        );
    }

    /**
     * Insere o paciente no acompanhamento.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'idpaciente' => [
                'required',
                'integer',
            ],
            'id_colab' => [
                'required',
                'integer',
            ],
            'data_inicio' => [
                'required',
                'date',
            ],
            'usa_anticoagulante' => [
                'required',
                'boolean',
            ],
            'evolucao' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'anticoagulante' => [
                'nullable',
                'string',
                'max:255',
                'required_if:usa_anticoagulante,1',
            ],
            'observacao_anticoagulante' => [
                'nullable',
                'string',
            ],
        ], [
            'idpaciente.required' => 'Selecione o paciente.',
            'id_colab.required' => 'Selecione o profissional.',
            'data_inicio.required' => 'Informe a data de início.',
            'data_inicio.date' => 'A data de início informada é inválida.',
            'usa_anticoagulante.required' => 'Informe se o paciente faz uso de anticoagulante.',
            'usa_anticoagulante.boolean' => 'A informação sobre anticoagulante é inválida.',
            'anticoagulante.required_if' => 'Informe qual anticoagulante o paciente utiliza.',
            'anticoagulante.max' => 'O nome do anticoagulante não pode ultrapassar 255 caracteres.',
        ]);

        $profissional = DB::table('colaboradores')
            ->join(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->where('colaboradores.id_colab', $request->id_colab)
            ->where('colaboradores.ativo', true)
            ->where(
                'colaboradores.id_unidade_exercicio',
                Auth::user()?->idunidade
            )
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                ['%UROLOGISTA%']
            )
            ->whereRaw(
                "UPPER(TRIM(COALESCE(cbo.descricao, ''))) NOT LIKE ?",
                ['%NEUROLOGISTA%']
            )
            ->exists();

        if (!$profissional) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'O profissional selecionado não é um urologista ativo da unidade do usuário.'
                );
        }

        $existe = ProtocoloProstataAcompanhamento::where(
                'idpaciente',
                $request->idpaciente
            )
            ->where('ativo', true)
            ->exists();

        if ($existe) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Este paciente já está em acompanhamento no Protocolo de Próstata.'
                );
        }

        $acompanhamento = ProtocoloProstataAcompanhamento::create([
            'idpaciente' => $request->idpaciente,
            'id_colab' => $request->id_colab,
            'data_inicio' => $request->data_inicio,
            'usa_anticoagulante' => $request->boolean('usa_anticoagulante'),
            'anticoagulante' => $request->boolean('usa_anticoagulante')
                ? $request->anticoagulante
                : null,
            'observacao_anticoagulante' => $request->boolean('usa_anticoagulante')
                ? $request->observacao_anticoagulante
                : null,
            'ativo' => true,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
        ]);

        /*
         * A evolução inicial é opcional.
         *
         * Quando informada, fica vinculada automaticamente:
         * - ao protocolo recém-criado;
         * - ao usuário autenticado;
         * - à unidade do usuário;
         * - ao profissional vinculado ao usuário.
         */
        if (!empty($dados['evolucao'])) {
            ProtocoloProstataEvolucao::create([
                'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
                'id_colab' => Auth::user()?->id_colab,
                'evolucao' => $dados['evolucao'],
            ]);
        }

        return redirect()
            ->route('protocolos.prostata.index')
            ->with(
                'success',
                'Paciente inserido no acompanhamento com sucesso.'
            );
    }

    /**
     * Tela de acompanhamento do paciente.
     *
     * A enfermagem somente poderá acessar o acompanhamento
     * quando existir uma data de biópsia cadastrada pela Regulação.
     */
    public function acompanhar(
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        /*
         * A data da biópsia é cadastrada pela Regulação na tabela
         * protocolo_prostata_biopsias, no campo data_agendamento.
         *
         * Com a data cadastrada, o paciente fica liberado para o
         * acompanhamento da Enfermagem.
         */
        $acompanhamento->load([
            'paciente',
            'contatosRegulacao',
            'biopsias',
            'evolucoes.profissional',
        ]);

        $historicos = ProtocoloProstataHistorico::where(
                'id_protocolo_prostata_acompanhamento',
                $acompanhamento->id
            )
            ->where('unidades_id', Auth::user()?->idunidade)
            ->orderByDesc('id')
            ->get();

        $temBiopsiaAgendada = $acompanhamento->biopsias->contains(
            fn ($biopsia) => !empty($biopsia->data_agendamento)
        );

        if (!$temBiopsiaAgendada) {
            return redirect()
                ->route('protocolos.prostata.index')
                ->with(
                    'error',
                    'O acompanhamento somente poderá ser realizado após o cadastro da data da biópsia pela Regulação.'
                );
        }

        /*
         * Profissionais disponíveis para registrar evolução.
         *
         * Somente profissionais:
         * - ativos;
         * - da unidade do usuário logado;
         * - com CBO de Enfermeiro;
         * - Assistente Social / Ass Social;
         * - Auxiliar de Enfermagem;
         * - Técnico de Enfermagem.
         *
         * A consulta também retorna a descrição do CBO para ser
         * apresentada na tela junto ao nome do profissional.
         */
        $profissionais = DB::table('colaboradores')
            ->join(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->where('colaboradores.ativo', true)
            ->where(
                'colaboradores.id_unidade_exercicio',
                Auth::user()?->idunidade
            )
            ->where(function ($query) {
                $query
                    ->whereRaw(
                        "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                        ['%ENFERMEIRO%']
                    )
                    ->orWhereRaw(
                        "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                        ['%ASSISTENTE SOCIAL%']
                    )
                    ->orWhereRaw(
                        "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                        ['%ASS SOCIAL%']
                    )
                    ->orWhereRaw(
                        "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                        ['%AUXILIAR DE ENFERMAGEM%']
                    )
                    ->orWhereRaw(
                        "UPPER(TRIM(COALESCE(cbo.descricao, ''))) LIKE ?",
                        ['%TECNICO DE ENFERMAGEM%']
                    );
            })
            ->select([
                'colaboradores.id_colab',
                'colaboradores.nome',
                'cbo.descricao as especialidade',
            ])
            ->orderBy('colaboradores.nome')
            ->get();

        return view(
            'protocolos.prostata.acompanhamento.acompanhar',
            compact(
                'acompanhamento',
                'profissionais',
                'historicos'
            )
        );
    }

    /**
     * Salva o andamento do acompanhamento da Enfermagem.
     *
     * O salvamento é progressivo: somente os campos que já foram
     * preenchidos precisam ser enviados. As etapas futuras permanecem
     * opcionais até que a etapa anterior seja concluída.
     */
    public function salvarAcompanhamento(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        $dados = $request->validate([
            'realizou_biopsia' => [
                'nullable',
                'in:0,1',
            ],
            'motivo_nao_realizacao' => [
                'nullable',
                'string',
                'max:255',
            ],
            'data_resultado_biopsia' => [
                'nullable',
                'date',
            ],
            'retorno_especialidade' => [
                'nullable',
                'date',
            ],
            'presenca' => [
                'nullable',
                'in:sim,nao',
            ],
            'motivo_presenca' => [
                'nullable',
                'string',
                'max:255',
            ],
            'resultado_biopsia' => [
                'nullable',
                'in:positivo,negativo,inconclusivo',
            ],
            'oncologia' => [
                'nullable',
                'in:sim,nao',
            ],
            'solicitado_em' => [
                'nullable',
                'date',
            ],
            'agendado_oncologia' => [
                'nullable',
                'date',
            ],
            'imuno_histoquimico' => [
                'nullable',
                'boolean',
            ],
            'data_imuno_histoquimico' => [
                'nullable',
                'date',
                'required_if:imuno_histoquimico,1',
            ],
            'observacao_resultado_biopsia' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'observacao_acompanhamento' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'status_paciente' => [
                'nullable',
                'in:obito,desistencia,inativo,inativo_reavaliacao',
            ],
            'justificativa' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ], [
            'realizou_biopsia.in' => 'A informação sobre a realização da biópsia é inválida.',
            'data_resultado_biopsia.date' => 'A data do resultado da biópsia é inválida.',
            'retorno_especialidade.date' => 'A data do retorno com a especialidade é inválida.',
            'data_imuno_histoquimico.date' => 'A data do imuno-histoquímico é inválida.',
            'data_imuno_histoquimico.required_if' => 'Informe a data do imuno-histoquímico quando a opção estiver selecionada.',
            'presenca.in' => 'A informação sobre a presença é inválida.',
            'resultado_biopsia.in' => 'O resultado da biópsia é inválido.',
            'oncologia.in' => 'A informação sobre o encaminhamento para Oncologia é inválida.',
            'status_paciente.in' => 'Status do paciente inválido.',
        ]);

        /*
         * STATUS DO PACIENTE É INDEPENDENTE DO FLUXO DA BIÓPSIA.
         *
         * Ao selecionar Óbito, Desistencia ou INATIVO, a única
         * informação obrigatória é a justificativa. Não devemos
         * bloquear a inativação por causa de etapas da biópsia.
         */
        if ($request->filled('status_paciente')) {
            if (empty($dados['justificativa'] ?? null)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Informe a justificativa para o status do paciente.'
                    );
            }

            $acompanhamento->update([
                'status_paciente' => $dados['status_paciente'],
                'justificativa' => $dados['justificativa'],
                'ativo' => false,
                'data_encerramento' => $dados['status_paciente'] === 'inativo_reavaliacao'
                    ? null
                    : ($acompanhamento->data_encerramento ?? now()),
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
            ]);

            return redirect()
                ->route('protocolos.prostata.index')
                ->with(
                    'success',
                    'Status do paciente atualizado com sucesso.'
                );
        }

        /*
         * Recupera a última biópsia cadastrada pela Regulação.
         */
        $biopsiaAtual = $acompanhamento->biopsias()
            ->orderByDesc('id')
            ->first();

        /*
         * A realização da biópsia e o motivo da não realização
         * pertencem ao registro da biópsia.
         */
        /*
         * A situação da biópsia é independente do Status do Paciente.
         *
         * Quando o usuário está apenas inativando o paciente,
         * não devemos obrigar o preenchimento do motivo da biópsia
         * nem alterar o registro da biópsia.
         */
        if (
            array_key_exists('realizou_biopsia', $dados)
            && !$request->filled('status_paciente')
        ) {
            if (!$biopsiaAtual) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Não foi encontrado o registro da biópsia para salvar o resultado do acompanhamento.'
                    );
            }

            $realizouBiopsia = $dados['realizou_biopsia'] === '1';

            if (
                !$realizouBiopsia
                && empty($dados['motivo_nao_realizacao'] ?? null)
            ) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Informe o motivo da não realização da biópsia.'
                    );
            }

            $biopsiaAtual->update([
                'realizou_biopsia' => $realizouBiopsia,
                'motivo_nao_realizacao' => $realizouBiopsia
                    ? null
                    : ($dados['motivo_nao_realizacao'] ?? null),
                'observacao' => $dados['observacao_acompanhamento']
                    ?? $biopsiaAtual->observacao,
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
            ]);
        }

        /*
         * A data do resultado deve ser posterior à data agendada.
         */
        if (!empty($dados['data_resultado_biopsia'] ?? null)) {
            if (!$biopsiaAtual || empty($biopsiaAtual->data_agendamento)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Não foi possível validar a data do resultado porque a data da biópsia não está cadastrada.'
                    );
            }

            $dataAgendada = \Carbon\Carbon::parse(
                $biopsiaAtual->data_agendamento
            )->startOfDay();

            $dataResultado = \Carbon\Carbon::parse(
                $dados['data_resultado_biopsia']
            )->startOfDay();

            if ($dataResultado->lte($dataAgendada)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'A data do resultado da biópsia deve ser posterior à data agendada da biópsia.'
                    );
            }
        }

        /*
         * Valida a sequência cronológica das etapas do acompanhamento.
         *
         * As datas seguintes não podem ser anteriores à etapa imediatamente
         * anterior. Datas no mesmo dia são permitidas.
         */
        if (!empty($dados['retorno_especialidade'] ?? null)
            && !empty($dados['data_resultado_biopsia'] ?? null)
        ) {
            $dataResultado = \Carbon\Carbon::parse(
                $dados['data_resultado_biopsia']
            )->startOfDay();

            $dataRetorno = \Carbon\Carbon::parse(
                $dados['retorno_especialidade']
            )->startOfDay();

            if ($dataRetorno->lt($dataResultado)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'A data do retorno com a especialidade não pode ser anterior à data do resultado da biópsia.'
                    );
            }
        }

        if (!empty($dados['solicitado_em'] ?? null)
            && !empty($dados['retorno_especialidade'] ?? null)
        ) {
            $dataRetorno = \Carbon\Carbon::parse(
                $dados['retorno_especialidade']
            )->startOfDay();

            $dataSolicitado = \Carbon\Carbon::parse(
                $dados['solicitado_em']
            )->startOfDay();

            if ($dataSolicitado->lt($dataRetorno)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'A data de solicitação da Oncologia não pode ser anterior à data do retorno com a especialidade.'
                    );
            }
        }

        if (!empty($dados['agendado_oncologia'] ?? null)
            && !empty($dados['solicitado_em'] ?? null)
        ) {
            $dataSolicitado = \Carbon\Carbon::parse(
                $dados['solicitado_em']
            )->startOfDay();

            $dataAgendadoOncologia = \Carbon\Carbon::parse(
                $dados['agendado_oncologia']
            )->startOfDay();

            if ($dataAgendadoOncologia->lt($dataSolicitado)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'A data do agendamento da Oncologia não pode ser anterior à data da solicitação.'
                    );
            }
        }

        /*
         * Presença somente faz sentido depois do retorno com a
         * especialidade. Motivo da presença somente quando NÃO.
         */
        if (
            ($dados['presenca'] ?? null) === 'nao'
            && empty($dados['motivo_presenca'] ?? null)
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Informe o motivo da ausência.'
                );
        }

        /*
         * Oncologia:
         * Só limpamos as datas quando a opção de Oncologia foi
         * efetivamente enviada neste salvamento.
         *
         * Isso evita apagar "Agendado para Oncologia" quando o campo
         * de Oncologia estiver desabilitado/ausente no POST, preservando
         * o valor já gravado no acompanhamento.
         */
        if (array_key_exists('oncologia', $dados)) {
            if ($dados['oncologia'] === 'nao') {
                $dados['solicitado_em'] = null;
                $dados['agendado_oncologia'] = null;
            } elseif ($dados['oncologia'] !== 'sim') {
                $dados['solicitado_em'] = null;
                $dados['agendado_oncologia'] = null;
            }
        }

        /*
         * Quando a consulta da Oncologia é efetivamente agendada,
         * o acompanhamento deste protocolo é encerrado.
         *
         * O Status do Paciente permitido continua sendo somente
         * "inativo". Não utilizamos "Alta" como valor de status.
         */
        if (!empty($dados['agendado_oncologia'] ?? null)) {
            $atualizacao['status_paciente'] = 'inativo';
            $atualizacao['ativo'] = false;
            $atualizacao['justificativa'] =
                'Paciente com agendamento realizado para Oncologia.';
        }

        /*
         * Atualiza somente os campos efetivamente pertencentes ao
         * acompanhamento. Não sobrescreve etapas futuras que ainda
         * não foram preenchidas.
         */
        $camposAcompanhamento = [
            'data_resultado_biopsia',
            'retorno_especialidade',
            'presenca',
            'motivo_presenca',
            'resultado_biopsia',
            'oncologia',
            'solicitado_em',
            'agendado_oncologia',
            'observacao_resultado_biopsia',
            'observacao_acompanhamento',
        ];

        $atualizacao = [];

        foreach ($camposAcompanhamento as $campo) {
            if (array_key_exists($campo, $dados)) {
                $atualizacao[$campo] = $dados[$campo];
            }
        }

        /*
         * Oncologia NÃO encerra o acompanhamento como Alta.
         * O valor técnico do status continua sendo somente INATIVO;
         * o relatório identifica a alta pelo fluxo oncologia = nao.
         */
        if (($dados['oncologia'] ?? null) === 'nao') {
            $atualizacao['status_paciente'] = 'inativo';
            $atualizacao['justificativa'] =
                'Paciente com alta por não encaminhamento para Oncologia.';
            $atualizacao['ativo'] = false;
            $atualizacao['data_encerramento'] =
                $acompanhamento->data_encerramento ?? now();
        } elseif (!empty($dados['agendado_oncologia'] ?? null)) {
            $atualizacao['status_paciente'] = 'inativo';
            $atualizacao['justificativa'] =
                'Paciente com agendamento realizado para Oncologia.';
            $atualizacao['ativo'] = false;
            $atualizacao['data_encerramento'] =
                $acompanhamento->data_encerramento ?? now();
        }

        /*
         * Checkbox ausente significa desmarcado somente quando o
         * resultado for INCONCLUSIVO. Caso contrário, mantém false.
         */
        if (
            ($dados['resultado_biopsia'] ?? $acompanhamento->resultado_biopsia)
            === 'inconclusivo'
        ) {
            $atualizacao['imuno_histoquimico'] = $request->boolean(
                'imuno_histoquimico'
            );
            $atualizacao['data_imuno_histoquimico'] = $request->boolean(
                'imuno_histoquimico'
            )
                ? ($dados['data_imuno_histoquimico'] ?? null)
                : null;
        } else {
            $atualizacao['imuno_histoquimico'] = false;
            $atualizacao['data_imuno_histoquimico'] = null;
        }

        if (($dados['status_paciente'] ?? null) !== null) {
            if (empty($dados['justificativa'] ?? null)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Informe a justificativa para o status do paciente.'
                    );
            }

            $atualizacao['status_paciente'] = $dados['status_paciente'];
            $atualizacao['justificativa'] = $dados['justificativa'];
            $atualizacao['ativo'] = false;
        } elseif (!empty($dados['agendado_oncologia'] ?? null)) {
            /*
             * Agendamento da Oncologia encerra automaticamente o
             * acompanhamento e coloca o paciente como INATIVO.
             */
            $atualizacao['status_paciente'] = 'inativo';
            $atualizacao['justificativa'] =
                'Paciente com agendamento realizado para Oncologia.';
            $atualizacao['ativo'] = false;
            $atualizacao['data_encerramento'] =
                $acompanhamento->data_encerramento ?? now();
        }

        $atualizacao['usuarios_id'] = Auth::id();
        $atualizacao['unidades_id'] = Auth::user()?->idunidade;

        $acompanhamento->update($atualizacao);

        /*
         * Resultado INCONCLUSIVO com Imuno-histoquímico concluído:
         * esta etapa deve ser registrada no histórico e encerrada.
         * O acompanhamento volta somente com Biópsia SIM + Data Resultado
         * Biópsia para iniciar um novo retorno com a especialidade.
         */
        if (
            ($dados['resultado_biopsia'] ?? null) === 'inconclusivo'
            && $request->boolean('imuno_histoquimico')
            && !empty($dados['data_imuno_histoquimico'] ?? null)
        ) {
            $this->registrarHistoricoAcompanhamento(
                $acompanhamento,
                $dados,
                $biopsiaAtual
            );

            $acompanhamento->update([
                'retorno_especialidade' => null,
                'presenca' => null,
                'motivo_presenca' => null,
                'resultado_biopsia' => null,
                'oncologia' => null,
                'solicitado_em' => null,
                'agendado_oncologia' => null,
                'imuno_histoquimico' => false,
                'data_imuno_histoquimico' => null,
                'observacao_resultado_biopsia' => null,
                'observacao_acompanhamento' => null,
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
            ]);

            return redirect()
                ->route('protocolos.prostata.index')
                ->with('limpar_form_acompanhamento', true)
                ->with('continuar_data_resultado_biopsia', true)
                ->with(
                    'success',
                    'Etapa do imuno-histoquímico salva no histórico. Informe agora um novo retorno com a especialidade.'
                );
        }

        /*
         * Quando a presença foi NÃO, esta etapa está concluída.
         *
         * A presença e o motivo ficam preservados no histórico, mas não
         * devem permanecer preenchidos no cadastro atual. O próximo passo
         * deve voltar limpo, mantendo somente a Data Resultado Biópsia
         * para continuidade do fluxo.
         */
        if (($dados['presenca'] ?? null) === 'nao') {
            $this->registrarHistoricoAcompanhamento(
                $acompanhamento,
                $dados,
                $biopsiaAtual
            );

            $acompanhamento->update([
                'retorno_especialidade' => null,
                'presenca' => null,
                'motivo_presenca' => null,
                'resultado_biopsia' => null,
                'oncologia' => null,
                'solicitado_em' => null,
                'agendado_oncologia' => null,
                'imuno_histoquimico' => false,
                'data_imuno_histoquimico' => null,
                'observacao_resultado_biopsia' => null,
                'observacao_acompanhamento' => null,
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
            ]);

            return redirect()
                ->route('protocolos.prostata.index')
                ->with('limpar_form_acompanhamento', true)
                ->with('continuar_data_resultado_biopsia', true)
                ->with(
                    'success',
                    'Etapa salva no histórico. Informe agora a data do resultado da biópsia.'
                );
        }

        /*
         * Quando a biópsia não foi realizada por:
         * - Sem condições clínicas; ou
         * - Não compareceu;
         *
         * a tentativa atual deve ficar registrada no histórico e o paciente
         * continua ativo no Acompanhamento. Ao mesmo tempo, a última biópsia
         * passa a identificar o paciente como elegível para retornar à fila da
         * Regulação para um novo agendamento.
         *
         * IMPORTANTE: não redirecionar para a tela da Regulação neste momento.
         * Após gravar, o usuário volta para o Index do Acompanhamento.
         */
        if (
            in_array(
                $dados['motivo_nao_realizacao'] ?? null,
                [
                    'sem_condicoes_clinicas',
                    'nao_compareceu',
                ],
                true
            )
        ) {
            $this->registrarHistoricoAcompanhamento(
                $acompanhamento,
                $dados,
                $biopsiaAtual
            );

            /*
             * O paciente voltou para a Regulação pelo ACOMPANHAMENTO.
             * A tentativa anterior da biópsia permanece no histórico e
             * uma nova tentativa é criada limpa para a Regulação preencher.
             */
            $acompanhamento->update([
                'origem_regulacao' => 'acompanhamento',
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
            ]);

            ProtocoloProstataBiopsia::create([
                'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
                'usuarios_id' => Auth::id(),
                'unidades_id' => Auth::user()?->idunidade,
                'data_agendamento' => null,
                'data_retirada_guia' => null,
                'realizou_biopsia' => null,
                'motivo_nao_realizacao' => null,
                'observacao' => null,
            ]);

            return redirect()
                ->route('protocolos.prostata.index')
                ->with(
                    'success',
                    'Acompanhamento salvo. O paciente permanece no acompanhamento e retornou para a fila da Regulação para novo agendamento da biópsia.'
                );
        }

        return redirect()
            ->route('protocolos.prostata.index')
            ->with(
                'success',
                'Acompanhamento salvo com sucesso.'
            );
    }

    /**
     * Registra uma fotografia da etapa salva no histórico do acompanhamento.
     *
     * O histórico é somente de leitura e não altera os dados atuais do
     * protocolo. Os dados da etapa ficam em JSONB para preservar o que foi
     * informado naquele momento sem criar colunas duplicadas no cadastro atual.
     */
    private function registrarHistoricoAcompanhamento(
        ProtocoloProstataAcompanhamento $acompanhamento,
        array $dados,
        $biopsiaAtual = null
    ): void {
        $campos = [
            'realizou_biopsia',
            'motivo_nao_realizacao',
            'data_resultado_biopsia',
            'retorno_especialidade',
            'presenca',
            'motivo_presenca',
            'resultado_biopsia',
            'oncologia',
            'solicitado_em',
            'agendado_oncologia',
            'imuno_histoquimico',
            'data_imuno_histoquimico',
            'observacao_resultado_biopsia',
            'status_paciente',
            'justificativa',
        ];

        $historico = [];

        foreach ($campos as $campo) {
            if (array_key_exists($campo, $dados)) {
                $historico[$campo] = $dados[$campo];
            }
        }

        if ($biopsiaAtual) {
            $historico['data_biopsia'] = $biopsiaAtual->data_agendamento;
            $historico['data_retirada_guia'] = $biopsiaAtual->data_retirada_guia;
        } else {
            $historico['data_biopsia'] = null;
            $historico['data_retirada_guia'] = null;
        }

        $temDados = false;

        foreach ($historico as $valor) {
            if ($valor !== null && $valor !== '') {
                $temDados = true;
                break;
            }
        }

        if (!$temDados) {
            return;
        }

        if (!empty($dados['imuno_histoquimico'] ?? null)) {
            $etapa = 'Imuno-histoquímico';
        } elseif (($dados['presenca'] ?? null) === 'nao') {
            $etapa = 'Retorno com o especialista';
        } elseif (!empty($dados['motivo_nao_realizacao'] ?? null)) {
            $etapa = 'Biópsia não realizada';
        } elseif (!empty($dados['status_paciente'] ?? null)) {
            $etapa = 'Status do paciente';
        } elseif (!empty($dados['oncologia'] ?? null)) {
            $etapa = 'Encaminhamento para Oncologia';
        } elseif (!empty($dados['data_resultado_biopsia'] ?? null)) {
            $etapa = 'Resultado da biópsia';
        } else {
            $etapa = 'Acompanhamento';
        }

        ProtocoloProstataHistorico::create([
            'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
            'id_colab' => Auth::user()?->id_colab ?? $acompanhamento->id_colab,
            'etapa' => $etapa,
            'dados' => $historico,
        ]);
    }

    /**
     * Lista os pacientes que estão aguardando reavaliação.
     */
    public function reavaliacao()
    {
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'profissional',
                'biopsias',
                'evolucoes.profissional',
            ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where('ativo', false)
            ->where('status_paciente', 'inativo_reavaliacao')
            ->orderByDesc('updated_at')
            ->get();

        return view(
            'protocolos.prostata.reavaliacao.index',
            compact('acompanhamentos')
        );
    }

    /**
     * Devolve o paciente da fila de reavaliação para a Regulação.
     *
     * Não altera o Controller da Regulação: ao voltar a ficar ativo e
     * sem status de inativação, o paciente passa a ser elegível para
     * a fila da Regulação existente.
     */
    public function retomarReavaliacao(
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        if (
            $acompanhamento->ativo
            || $acompanhamento->status_paciente !== 'inativo_reavaliacao'
        ) {
            abort(404);
        }

        $acompanhamento->update([
            'status_paciente' => null,
            'justificativa' => null,
            'origem_regulacao' => 'reavaliacao',
            'ativo' => true,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
        ]);

        /*
         * Ao devolver o paciente para a Regulação, a tentativa anterior
         * de biópsia deve permanecer no histórico.
         *
         * Por isso NÃO apagamos nem alteramos a biópsia anterior.
         * Criamos uma nova tentativa de biópsia, inicialmente sem data
         * de agendamento. A Regulação poderá preencher a nova data depois.
         *
         * Assim, na tela da Regulação a nova data aparece em branco,
         * enquanto a tentativa anterior continua preservada no histórico.
         */
        ProtocoloProstataBiopsia::create([
            'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
            'data_agendamento' => null,
            'data_retirada_guia' => null,
            'realizou_biopsia' => null,
            'motivo_nao_realizacao' => null,
            'observacao' => null,
        ]);

        return redirect()
            ->route('protocolos.prostata.reavaliacao.index')
            ->with(
                'success',
                'Paciente devolvido para a fila da Regulação com sucesso.'
            );
    }

    /**
     * Relatório de altas do Protocolo de Próstata.
     *
     * A alta é identificada pelo fluxo do protocolo e não pelo
     * valor do status_paciente:
     * - Oncologia = NÃO: alta por não encaminhamento para Oncologia;
     * - Oncologia = SIM + agendamento preenchido: alta por Oncologia.
     */
    /**
     * Relatório geral de tempo médio do Protocolo de Próstata.
     *
     * A data de início do cálculo é SEMPRE data_inicio.
     * Pacientes em reavaliação ficam fora dos indicadores principais.
     *
     * Cada média utiliza somente os pacientes que possuem as duas datas
     * necessárias para aquela etapa. Quando uma etapa foi limpa do cadastro
     * atual pelo fluxo, os dados preservados no histórico são considerados.
     */
    public function relatorioTempoMedio(Request $request)
    {
        $request->validate([
            'data_inicial' => ['nullable', 'date'],
            'data_final' => ['nullable', 'date'],
        ], [
            'data_inicial.date' => 'A data inicial informada é inválida.',
            'data_final.date' => 'A data final informada é inválida.',
        ]);

        $dataInicial = $request->input('data_inicial');
        $dataFinal = $request->input('data_final');

        if ($dataInicial && $dataFinal && $dataInicial > $dataFinal) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'A Data Inicial não pode ser posterior à Data Final.');
        }

        $query = ProtocoloProstataAcompanhamento::with([
            'biopsias',
            'historicos',
        ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where(function ($query) {
                $query
                    ->whereNull('status_paciente')
                    ->orWhere('status_paciente', '!=', 'inativo_reavaliacao');
            })
            ->whereNotNull('data_inicio');

        if ($dataInicial) {
            $query->whereDate('data_inicio', '>=', $dataInicial);
        }

        if ($dataFinal) {
            $query->whereDate('data_inicio', '<=', $dataFinal);
        }

        $acompanhamentos = $query
            ->orderBy('data_inicio')
            ->get();

        $diasEntre = function ($inicio, $fim) {
            if (empty($inicio) || empty($fim)) {
                return null;
            }

            try {
                $inicio = \Carbon\Carbon::parse($inicio)->startOfDay();
                $fim = \Carbon\Carbon::parse($fim)->startOfDay();

                if ($fim->lt($inicio)) {
                    return null;
                }

                return $inicio->diffInDays($fim);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $primeiraData = function ($valores) {
            return collect($valores)
                ->filter(fn ($valor) => !empty($valor))
                ->map(function ($valor) {
                    try {
                        return \Carbon\Carbon::parse($valor);
                    } catch (\Throwable $e) {
                        return null;
                    }
                })
                ->filter()
                ->sort()
                ->first();
        };

        $datasDoHistorico = function ($acompanhamento, $campo) {
            return $acompanhamento->historicos
                ->map(function ($historico) use ($campo) {
                    $dados = is_array($historico->dados)
                        ? $historico->dados
                        : [];

                    return $dados[$campo] ?? null;
                })
                ->filter(fn ($valor) => !empty($valor));
        };

        $datasEtapas = function ($acompanhamento) use ($primeiraData, $datasDoHistorico) {
            $historicos = $acompanhamento->historicos;

            $dataBiopsiaAgendada = $primeiraData(
                $acompanhamento->biopsias
                    ->map(fn ($biopsia) => $biopsia->data_agendamento)
                    ->merge($historicos->map(fn ($historico) => data_get($historico->dados, 'data_biopsia')))
                    ->all()
            );

            $dataBiopsiaRealizada = $primeiraData(
                $acompanhamento->biopsias
                    ->filter(fn ($biopsia) => $biopsia->realizou_biopsia === true)
                    ->map(fn ($biopsia) => $biopsia->data_agendamento)
                    ->merge(
                        $historicos
                            ->filter(fn ($historico) => data_get($historico->dados, 'realizou_biopsia') === true || data_get($historico->dados, 'realizou_biopsia') === 1 || data_get($historico->dados, 'realizou_biopsia') === '1')
                            ->map(fn ($historico) => data_get($historico->dados, 'data_biopsia'))
                    )
                    ->all()
            );

            $dataResultado = $primeiraData(
                collect([$acompanhamento->data_resultado_biopsia])
                    ->merge($datasDoHistorico($acompanhamento, 'data_resultado_biopsia'))
                    ->all()
            );

            $dataRetorno = $primeiraData(
                collect([$acompanhamento->retorno_especialidade])
                    ->merge($datasDoHistorico($acompanhamento, 'retorno_especialidade'))
                    ->all()
            );

            $dataSolicitado = $primeiraData(
                collect([$acompanhamento->solicitado_em])
                    ->merge($datasDoHistorico($acompanhamento, 'solicitado_em'))
                    ->all()
            );

            $dataAgendadoOncologia = $primeiraData(
                collect([$acompanhamento->agendado_oncologia])
                    ->merge($datasDoHistorico($acompanhamento, 'agendado_oncologia'))
                    ->all()
            );

            $dataImuno = $primeiraData(
                collect([$acompanhamento->data_imuno_histoquimico])
                    ->merge($datasDoHistorico($acompanhamento, 'data_imuno_histoquimico'))
                    ->all()
            );

            $dataRetiradaGuia = $primeiraData(
                $acompanhamento->biopsias
                    ->map(fn ($biopsia) => $biopsia->data_retirada_guia)
                    ->merge($historicos->map(fn ($historico) => data_get($historico->dados, 'data_retirada_guia')))
                    ->all()
            );

            return [
                'biopsia_agendada' => $dataBiopsiaAgendada,
                'biopsia_realizada' => $dataBiopsiaRealizada,
                'resultado_biopsia' => $dataResultado,
                'retorno_especialidade' => $dataRetorno,
                'solicitado_oncologia' => $dataSolicitado,
                'agendado_oncologia' => $dataAgendadoOncologia,
                'imuno_histoquimico' => $dataImuno,
                'retirada_guia' => $dataRetiradaGuia,
            ];
        };

        $metricas = [
            'inicio_biopsia_agendada' => ['label' => 'Início → Agendamento da biópsia', 'inicio' => 'data_inicio', 'fim' => 'biopsia_agendada'],
            'inicio_biopsia_realizada' => ['label' => 'Início → Realização da biópsia', 'inicio' => 'data_inicio', 'fim' => 'biopsia_realizada'],
            'inicio_resultado' => ['label' => 'Início → Resultado da biópsia', 'inicio' => 'data_inicio', 'fim' => 'resultado_biopsia'],
            'inicio_retorno' => ['label' => 'Início → Retorno com especialista', 'inicio' => 'data_inicio', 'fim' => 'retorno_especialidade'],
            'inicio_solicitado' => ['label' => 'Início → Solicitação da Oncologia', 'inicio' => 'data_inicio', 'fim' => 'solicitado_oncologia'],
            'inicio_agendado_oncologia' => ['label' => 'Início → Agendamento da Oncologia', 'inicio' => 'data_inicio', 'fim' => 'agendado_oncologia'],
            'inicio_imuno' => ['label' => 'Início → Imuno-histoquímico', 'inicio' => 'data_inicio', 'fim' => 'imuno_histoquimico'],
            'inicio_retirada_guia' => ['label' => 'Início → Retirada da guia', 'inicio' => 'data_inicio', 'fim' => 'retirada_guia'],
            'biopsia_resultado' => ['label' => 'Agendamento da biópsia → Resultado', 'inicio' => 'biopsia_agendada', 'fim' => 'resultado_biopsia'],
            'resultado_retorno' => ['label' => 'Resultado → Retorno com especialista', 'inicio' => 'resultado_biopsia', 'fim' => 'retorno_especialidade'],
            'retorno_solicitado' => ['label' => 'Retorno → Solicitação da Oncologia', 'inicio' => 'retorno_especialidade', 'fim' => 'solicitado_oncologia'],
            'solicitado_agendado_oncologia' => ['label' => 'Solicitação → Agendamento da Oncologia', 'inicio' => 'solicitado_oncologia', 'fim' => 'agendado_oncologia'],
            'resultado_imuno' => ['label' => 'Resultado → Imuno-histoquímico', 'inicio' => 'resultado_biopsia', 'fim' => 'imuno_histoquimico'],
        ];

        $calculos = [];

        foreach ($acompanhamentos as $acompanhamento) {
            $datas = $datasEtapas($acompanhamento);
            $datas['data_inicio'] = $acompanhamento->data_inicio;
            $datas['data_encerramento'] = $acompanhamento->data_encerramento;

            foreach ($metricas as $chave => $config) {
                $dias = $diasEntre(
                    data_get($datas, $config['inicio']),
                    data_get($datas, $config['fim'])
                );

                if ($dias !== null) {
                    $calculos[$chave][] = $dias;
                }
            }
        }

        $indicadores = [];

        foreach ($metricas as $chave => $config) {
            $valores = $calculos[$chave] ?? [];

            $indicadores[$chave] = [
                'label' => $config['label'],
                'media' => count($valores) ? round(array_sum($valores) / count($valores), 1) : null,
                'base' => count($valores),
            ];
        }

        $encerrados = $acompanhamentos->filter(
            fn ($acompanhamento) => !empty($acompanhamento->data_encerramento)
        );

        $temposTotais = $encerrados
            ->map(function ($acompanhamento) use ($diasEntre) {
                return $diasEntre(
                    $acompanhamento->data_inicio,
                    $acompanhamento->data_encerramento
                );
            })
            ->filter(fn ($dias) => $dias !== null)
            ->values()
            ->all();

        $totalTratamento = [
            'media' => count($temposTotais)
                ? round(array_sum($temposTotais) / count($temposTotais), 1)
                : null,
            'base' => count($temposTotais),
        ];

        $reavaliacaoQuery = ProtocoloProstataAcompanhamento::with('paciente')
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where('status_paciente', 'inativo_reavaliacao')
            ->where('ativo', false)
            ->whereNotNull('data_inicio');

        if ($dataInicial) {
            $reavaliacaoQuery->whereDate('data_inicio', '>=', $dataInicial);
        }

        if ($dataFinal) {
            $reavaliacaoQuery->whereDate('data_inicio', '<=', $dataFinal);
        }

        $reavaliacoes = $reavaliacaoQuery->orderBy('data_inicio')->get();

        $temposReavaliacao = $reavaliacoes
            ->map(function ($acompanhamento) use ($diasEntre) {
                return $diasEntre(
                    $acompanhamento->data_inicio,
                    $acompanhamento->updated_at
                );
            })
            ->filter(fn ($dias) => $dias !== null)
            ->values()
            ->all();

        $reavaliacao = [
            'total' => $reavaliacoes->count(),
            'media' => count($temposReavaliacao)
                ? round(array_sum($temposReavaliacao) / count($temposReavaliacao), 1)
                : null,
            'base' => count($temposReavaliacao),
            'observacao' => 'Para esta seção, a data exibida pelo fluxo atual como data da reavaliação é utilizada. Ela não representa encerramento do tratamento.',
        ];

        return view(
            'protocolos.prostata.relatorio.tempo-medio',
            compact(
                'dataInicial',
                'dataFinal',
                'acompanhamentos',
                'indicadores',
                'totalTratamento',
                'reavaliacao'
            )
        );
    }

    public function relatorioAlta()
    {
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'biopsias',
            ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where('ativo', false)
            ->where(function ($query) {
                $query
                    ->whereNull('status_paciente')
                    ->orWhere('status_paciente', '!=', 'inativo_reavaliacao');
            })
            ->where(function ($query) {
                $query
                    ->where('oncologia', 'nao')
                    ->orWhere(function ($query) {
                        $query
                            ->where('oncologia', 'sim')
                            ->whereNotNull('agendado_oncologia');
                    });
            })
            ->orderByDesc('updated_at')
            ->get();

        $acompanhamentos->each(function ($acompanhamento) {
            $acompanhamento->setAttribute(
                'tipo_alta',
                $acompanhamento->oncologia === 'sim'
                    ? 'Alta por Oncologia'
                    : 'Alta'
            );
        });

        return view(
            'protocolos.prostata.relatorio.alta',
            compact('acompanhamentos')
        );
    }

    public function visualizarRelatorioAlta(
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        $acompanhamento->load([
            'paciente',
            'profissional',
            'contatosRegulacao',
            'biopsias',
            'evolucoes.profissional',
        ]);

        $ehAlta =
            !$acompanhamento->ativo
            && $acompanhamento->status_paciente !== 'inativo_reavaliacao'
            && (
                $acompanhamento->oncologia === 'nao'
                || (
                    $acompanhamento->oncologia === 'sim'
                    && !empty($acompanhamento->agendado_oncologia)
                )
            );

        if (!$ehAlta) {
            abort(404);
        }

        $acompanhamento->setAttribute(
            'tipo_alta',
            $acompanhamento->oncologia === 'sim'
                ? 'Alta por Oncologia'
                : 'Alta'
        );

        return view(
            'protocolos.prostata.relatorio.visualizar',
            compact('acompanhamento')
        );
    }

    /**
     * Exporta a listagem do Relatório de Alta para Excel.
     * Não utiliza pacote externo ou dependência do Composer.
     */
    public function exportarRelatorioAltaExcel()
    {
        /*
         * IMPORTANTE:
         *
         * Este método é somente de exportação.
         * Nenhuma regra do Index, acompanhamento, Regulação,
         * salvamento ou fluxo do protocolo é alterada aqui.
         *
         * O Excel utiliza todos os registros que pertencem ao Relatório
         * de Alta da unidade do usuário e mantém as informações históricas,
         * evoluções, contatos e tentativas de biópsia.
         */
        $acompanhamentos = ProtocoloProstataAcompanhamento::with([
                'paciente',
                'biopsias',
                'contatosRegulacao',
                'evolucoes.profissional',
            ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where('ativo', false)
            ->where(function ($query) {
                $query
                    ->whereNull('status_paciente')
                    ->orWhere('status_paciente', '!=', 'inativo_reavaliacao');
            })
            ->where(function ($query) {
                $query
                    ->where('oncologia', 'nao')
                    ->orWhere(function ($query) {
                        $query
                            ->where('oncologia', 'sim')
                            ->whereNotNull('agendado_oncologia');
                    });
            })
            ->orderByDesc('updated_at')
            ->get();

        /*
         * Histórico é consultado separadamente porque o Model de
         * acompanhamento não precisa possuir uma relação para que
         * o relatório consiga recuperar todo o histórico gravado.
         */
        $idsAcompanhamentos = $acompanhamentos
            ->pluck('id')
            ->filter()
            ->values();

        $historicos = $idsAcompanhamentos->isEmpty()
            ? collect()
            : ProtocoloProstataHistorico::whereIn(
                'id_protocolo_prostata_acompanhamento',
                $idsAcompanhamentos
            )
                ->where('unidades_id', Auth::user()?->idunidade)
                ->orderBy('id')
                ->get()
                ->groupBy('id_protocolo_prostata_acompanhamento');

        /*
         * Usuários envolvidos nos registros históricos/evoluções.
         * O SIS20 utiliza a tabela usuarios.
         */
        $idsUsuarios = collect();

        foreach ($acompanhamentos as $acompanhamento) {
            if ($acompanhamento->usuarios_id) {
                $idsUsuarios->push($acompanhamento->usuarios_id);
            }

            foreach ($acompanhamento->evolucoes as $evolucao) {
                if ($evolucao->usuarios_id) {
                    $idsUsuarios->push($evolucao->usuarios_id);
                }
            }
        }

        foreach ($historicos->flatten() as $historico) {
            if ($historico->usuarios_id) {
                $idsUsuarios->push($historico->usuarios_id);
            }
        }

        $usuarios = $idsUsuarios
            ->filter()
            ->unique()
            ->isEmpty()
                ? collect()
                : DB::table('usuarios')
                    ->whereIn(
                        'id',
                        $idsUsuarios->filter()->unique()->values()
                    )
                    ->pluck('nome', 'id');

        /*
         * Funções auxiliares.
         */
        $fmtData = function ($valor, bool $comHora = true) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($valor)->format(
                    $comHora ? 'd/m/Y H:i:s' : 'd/m/Y'
                );
            } catch (\Throwable $e) {
                return (string) $valor;
            }
        };

        $simNao = function ($valor) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            if (is_bool($valor)) {
                return $valor ? 'SIM' : 'NÃO';
            }

            $normalizado = strtolower(trim((string) $valor));

            if (in_array($normalizado, ['1', 'true', 'sim', 'yes'], true)) {
                return 'SIM';
            }

            if (in_array($normalizado, ['0', 'false', 'nao', 'não', 'no'], true)) {
                return 'NÃO';
            }

            return (string) $valor;
        };

        $formatarValor = function ($valor) use ($fmtData) {
            if ($valor === null || $valor === '') {
                return '-';
            }

            if (is_array($valor)) {
                return collect($valor)
                    ->map(function ($item, $chave) use ($fmtData) {
                        if (is_array($item) || is_object($item)) {
                            return $chave . ': ' . json_encode(
                                $item,
                                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                            );
                        }

                        return $chave . ': ' . $item;
                    })
                    ->implode(' | ');
            }

            if (is_object($valor)) {
                return json_encode(
                    $valor,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
            }

            return (string) $valor;
        };

        /*
         * O histórico deve mostrar somente informação útil ao usuário.
         * Não repetimos os campos técnicos do banco nem o registro
         * inteiro do acompanhamento, pois os dados atuais já aparecem
         * nas colunas principais do relatório.
         */
        $camposHistorico = [
            'realizou_biopsia' => 'Realizou biópsia',
            'motivo_nao_realizacao' => 'Motivo não realização',
            'data_biopsia' => 'Data biópsia',
            'data_retirada_guia' => 'Retirada da guia',
            'data_resultado_biopsia' => 'Data resultado biópsia',
            'retorno_especialidade' => 'Retorno especialidade',
            'presenca' => 'Presença',
            'motivo_presenca' => 'Motivo da ausência',
            'resultado_biopsia' => 'Resultado biópsia',
            'imuno_histoquimico' => 'Imuno-histoquímico',
            'data_imuno_histoquimico' => 'Data imuno-histoquímico',
            'observacao_resultado_biopsia' => 'Observação resultado',
            'observacao_acompanhamento' => 'Observação acompanhamento',
            'oncologia' => 'Oncologia',
            'solicitado_em' => 'Solicitado em',
            'agendado_oncologia' => 'Agendado oncologia',
            'status_paciente' => 'Status paciente',
            'justificativa' => 'Justificativa',
        ];

        $dadosHistoricoTexto = function ($dados) use (
            $formatarValor,
            $camposHistorico
        ) {
            if ($dados === null || $dados === '') {
                return '-';
            }

            if (is_string($dados)) {
                $json = json_decode($dados, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    return $dados;
                }

                $dados = $json;
            }

            if (!is_array($dados)) {
                return $formatarValor($dados);
            }

            return collect($camposHistorico)
                ->map(function ($rotulo, $campo) use ($dados, $formatarValor) {
                    if (!array_key_exists($campo, $dados)) {
                        return null;
                    }

                    $valor = $dados[$campo];

                    if ($valor === null || $valor === '') {
                        return null;
                    }

                    return $rotulo . ': ' . $formatarValor($valor);
                })
                ->filter()
                ->implode(' | ') ?: '-';
        };

        $textoHistorico = function ($itens, callable $montar) {
            if (!$itens || $itens->isEmpty()) {
                return '-';
            }

            return $itens
                ->values()
                ->map(function ($item, $indice) use ($montar) {
                    return ($indice + 1) . '. ' . $montar($item);
                })
                ->implode("\n");
        };

        $esc = function ($valor) {
            return e((string) ($valor ?? '-'));
        };

        /*
         * Cabeçalhos do relatório.
         *
         * Os campos já existentes no relatório anterior são mantidos
         * e novas colunas foram acrescentadas para o histórico completo.
         */
        $colunas = [
            'ID Protocolo',
            'Paciente',
            'CNS',
            'CPF',
            'Data de Nascimento',
            'Data de Início',
            'Profissional Responsável',
            'CBO / Especialidade',
            'Unidade',
            'Usa Anticoagulante',
            'Anticoagulante',
            'Observação do Anticoagulante',

            'Quantidade de Tentativas de Biópsia',
            'Quantidade de Biópsias Agendadas',
            'Quantidade de Biópsias Realizadas',
            'Quantidade de Biópsias Não Realizadas',
            'Datas de Biópsia / Agendamentos',

            'Realizou Biópsia Atual',
            'Data Resultado Biópsia',
            'Retorno com Especialidade',
            'Presença',
            'Motivo da Ausência',
            'Resultado da Biópsia',
            'Imuno-histoquímico',
            'Data Imuno-histoquímico',
            'Observação do Resultado da Biópsia',
            'Observação do Acompanhamento',

            'Oncologia',
            'Solicitado em',
            'Agendado para Oncologia',

            'Status do Paciente',
            'Justificativa',
            'Origem da Regulação',
            'Ativo',
            'Data de Encerramento',
            'Status Atual do Acompanhamento',

            'Quantidade de Contatos da Regulação',
            'Histórico de Contatos da Regulação',

            'Quantidade de Evoluções',
            'Evoluções',

            'Quantidade de Registros Históricos',
            'Histórico do Acompanhamento',
            'Usuário do Registro',
            'Criado em',
            'Atualizado em',
            'Tipo de Alta',
        ];

        $html = '<!DOCTYPE html>'
            . '<html xmlns:o="urn:schemas-microsoft-com:office:office" '
            . 'xmlns:x="urn:schemas-microsoft-com:office:excel" '
            . 'xmlns="http://www.w3.org/TR/REC-html40">'
            . '<head>'
            . '<meta charset="UTF-8">'
            . '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">'
            . '<style>'
            . 'table{border-collapse:collapse;width:100%;}'
            . 'th,td{border:1px solid #999;padding:6px;vertical-align:top;}'
            . 'th{font-weight:bold;background:#e9ecef;}'
            . 'td{mso-number-format:"\@";white-space:pre-line;}'
            . '.titulo{font-weight:bold;}'
            . '</style>'
            . '</head><body>';

        $html .= '<table><thead><tr>';

        foreach ($colunas as $coluna) {
            $html .= '<th>' . $esc($coluna) . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        foreach ($acompanhamentos as $acompanhamento) {
            $paciente = $acompanhamento->paciente;
            $profissional = $acompanhamento->profissional;

            $nomePaciente = $paciente?->paciente
                ?? $paciente?->nome
                ?? $paciente?->nome_paciente
                ?? 'Paciente não informado';

            $cns = $paciente?->cartaosus
                ?? $paciente?->cartao_sus
                ?? $paciente?->cns
                ?? '-';

            $cpf = $paciente?->cpf
                ?? $paciente?->CPF
                ?? '-';

            $dataNascimento = $paciente?->datanascimento
                ?? $paciente?->data_nascimento
                ?? $paciente?->nascimento;

            /*
             * O CBO deve ser obtido diretamente pela mesma regra utilizada
             * no SIS20: colaboradores.codigo = cbo.codigo.
             *
             * A relação cbo() do model Colaboradores não deve ser usada aqui,
             * pois ela não está configurada com a chave correta para esta
             * ligação. Por isso a consulta abaixo busca nome e CBO diretamente
             * no banco, evitando que o CBO apareça vazio no Excel.
             */
            $profissionalDados = DB::table('colaboradores')
                ->leftJoin(
                    'cbo',
                    'colaboradores.codigo',
                    '=',
                    'cbo.codigo'
                )
                ->where(
                    'colaboradores.id_colab',
                    $acompanhamento->id_colab
                )
                ->select([
                    'colaboradores.nome',
                    'colaboradores.codigo',
                    'cbo.descricao as especialidade',
                ])
                ->first();

            $nomeProfissional = $profissionalDados?->nome
                ?? $profissional?->nome
                ?? '-';

            $especialidadeProfissional =
                $profissionalDados?->especialidade ?? '-';

            $nomeUnidade = DB::table('unidades')
                ->where('idunidade', $acompanhamento->unidades_id)
                ->value('unidade');

            if (!$nomeUnidade) {
                $nomeUnidade = DB::table('unidades')
                    ->where('idunidade', $acompanhamento->unidades_id)
                    ->value('nome');
            }

            $nomeUnidade = $nomeUnidade
                ?: (string) ($acompanhamento->unidades_id ?? '-');

            $biopsias = $acompanhamento->biopsias
                ->sortBy('id')
                ->values();

            $quantidadeTentativas = $biopsias->count();
            $quantidadeAgendadas = $biopsias
                ->filter(fn ($biopsia) => !empty($biopsia->data_agendamento))
                ->count();
            $quantidadeRealizadas = $biopsias
                ->filter(fn ($biopsia) => $biopsia->realizou_biopsia === true)
                ->count();
            $quantidadeNaoRealizadas = $biopsias
                ->filter(fn ($biopsia) => $biopsia->realizou_biopsia === false)
                ->count();

            $datasBiopsias = $textoHistorico(
                $biopsias,
                function ($biopsia) use ($fmtData) {
                    return implode(' | ', [
                        'Agendamento: ' . $fmtData($biopsia->data_agendamento),
                        'Retirada da guia: ' . $fmtData($biopsia->data_retirada_guia),
                        'Realizou: ' . (
                            $biopsia->realizou_biopsia === null
                                ? '-'
                                : ($biopsia->realizou_biopsia ? 'SIM' : 'NÃO')
                        ),
                        'Motivo: ' . ($biopsia->motivo_nao_realizacao ?? '-'),
                    ]);
                }
            );

            $contatos = $acompanhamento->contatosRegulacao
                ->sortBy('id')
                ->values();

            $contatosHistorico = $textoHistorico(
                $contatos,
                function ($contato) use ($fmtData) {
                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($contato->created_at),
                        !empty($contato->tipo_contato)
                            ? 'Tipo: ' . $contato->tipo_contato
                            : null,
                        !empty($contato->status_contato)
                            ? 'Status: ' . $contato->status_contato
                            : null,
                        !empty($contato->observacao)
                            ? 'Observação: ' . $contato->observacao
                            : null,
                    ]));
                }
            );

            $evolucoes = $acompanhamento->evolucoes
                ->sortBy('id')
                ->values();

            $evolucoesTexto = $textoHistorico(
                $evolucoes,
                function ($evolucao) use ($fmtData) {
                    $profissionalEvolucao = $evolucao->profissional?->nome;
                    $cboEvolucao = $evolucao->profissional?->cbo?->descricao;

                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($evolucao->created_at),
                        $profissionalEvolucao
                            ? 'Profissional: ' . $profissionalEvolucao
                            : null,
                        $cboEvolucao
                            ? 'CBO / Especialidade: ' . $cboEvolucao
                            : null,
                        !empty($evolucao->evolucao)
                            ? 'Evolução: ' . $evolucao->evolucao
                            : null,
                    ]));
                }
            );

            $historicosDoPaciente = $historicos->get(
                $acompanhamento->id,
                collect()
            );

            $historicoCompleto = $textoHistorico(
                $historicosDoPaciente,
                function ($historico) use (
                    $dadosHistoricoTexto,
                    $fmtData
                ) {
                    $dados = $dadosHistoricoTexto($historico->dados);

                    return implode(' | ', array_filter([
                        'Data: ' . $fmtData($historico->created_at),
                        'Etapa: ' . ($historico->etapa ?? '-'),
                        $dados !== '-' ? 'Alterações: ' . $dados : null,
                    ]));
                }
            );

            $statusPaciente = match (
                strtolower(trim((string) $acompanhamento->status_paciente))
            ) {
                'obito' => 'Óbito',
                'desistencia', 'desistência' => 'Desistência',
                'inativo' => 'INATIVO',
                default => $acompanhamento->status_paciente ?: '-',
            };

            $statusAtual = $this->calcularStatusAcompanhamento(
                $acompanhamento
            );

            $usuarioRegistro = $usuarios->get(
                $acompanhamento->usuarios_id,
                Auth::user()?->nome ?? '-'
            );

            $tipoAlta = $acompanhamento->oncologia === 'sim'
                ? 'Alta por Oncologia'
                : 'Alta';

            $html .= '<tr>'
                . '<td>' . $esc($acompanhamento->id) . '</td>'
                . '<td>' . $esc($nomePaciente) . '</td>'
                . '<td>' . $esc($cns) . '</td>'
                . '<td>' . $esc($cpf) . '</td>'
                . '<td>' . $esc(
                    $dataNascimento
                        ? $fmtData($dataNascimento, false)
                        : '-'
                ) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_inicio)) . '</td>'
                . '<td>' . $esc($nomeProfissional) . '</td>'
                . '<td>' . $esc($especialidadeProfissional) . '</td>'
                . '<td>' . $esc($nomeUnidade) . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->usa_anticoagulante)) . '</td>'
                . '<td>' . $esc($acompanhamento->anticoagulante ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_anticoagulante ?: '-') . '</td>'
                . '<td>' . $esc($quantidadeTentativas) . '</td>'
                . '<td>' . $esc($quantidadeAgendadas) . '</td>'
                . '<td>' . $esc($quantidadeRealizadas) . '</td>'
                . '<td>' . $esc($quantidadeNaoRealizadas) . '</td>'
                . '<td>' . $esc($datasBiopsias) . '</td>'
                . '<td>' . $esc(
                    $acompanhamento->realizou_biopsia === null
                        ? '-'
                        : ($acompanhamento->realizou_biopsia ? 'SIM' : 'NÃO')
                ) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_resultado_biopsia)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->retorno_especialidade)) . '</td>'
                . '<td>' . $esc($acompanhamento->presenca ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->motivo_presenca ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->resultado_biopsia ?: '-') . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->imuno_histoquimico)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_imuno_histoquimico)) . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_resultado_biopsia ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->observacao_acompanhamento ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->oncologia ?: '-') . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->solicitado_em)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->agendado_oncologia)) . '</td>'
                . '<td>' . $esc($statusPaciente) . '</td>'
                . '<td>' . $esc($acompanhamento->justificativa ?: '-') . '</td>'
                . '<td>' . $esc($acompanhamento->origem_regulacao ?: '-') . '</td>'
                . '<td>' . $esc($simNao($acompanhamento->ativo)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->data_encerramento)) . '</td>'
                . '<td>' . $esc($statusAtual) . '</td>'
                . '<td>' . $esc($contatos->count()) . '</td>'
                . '<td>' . $esc($contatosHistorico) . '</td>'
                . '<td>' . $esc($evolucoes->count()) . '</td>'
                . '<td>' . $esc($evolucoesTexto) . '</td>'
                . '<td>' . $esc($historicosDoPaciente->count()) . '</td>'
                . '<td>' . $esc($historicoCompleto) . '</td>'
                . '<td>' . $esc($usuarioRegistro) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->created_at)) . '</td>'
                . '<td>' . $esc($fmtData($acompanhamento->updated_at)) . '</td>'
                . '<td>' . $esc($tipoAlta) . '</td>'
                . '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        $nomeArquivo = 'relatorio_alta_protocolo_prostata_'
            . now()->format('Ymd_His')
            . '.xls';

        return response("\xEF\xBB\xBF" . $html)
            ->header(
                'Content-Type',
                'application/vnd.ms-excel; charset=UTF-8'
            )
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $nomeArquivo . '"'
            )
            ->header('Cache-Control', 'max-age=0');
    }

    /**
     * Relatório de pacientes inativos do Protocolo de Próstata.
     *
     * Considera somente os três status técnicos permitidos:
     * Óbito, Desistência e INATIVO.
     *
     * Altas do fluxo são excluídas para não duplicar o paciente:
     * - Oncologia = NÃO;
     * - Oncologia = SIM com agendamento da Oncologia preenchido.
     */
    public function relatorioInativos()
    {
        $acompanhamentos = $this->queryRelatorioInativos()
            ->orderByDesc('updated_at')
            ->get();

        $totais = [
            'total' => $acompanhamentos->count(),
            'obito' => $acompanhamentos->where('status_paciente', 'obito')->count(),
            'desistencia' => $acompanhamentos->where('status_paciente', 'desistencia')->count(),
            'inativo' => $acompanhamentos->where('status_paciente', 'inativo')->count(),
        ];

        return view(
            'protocolos.prostata.relatorio.relatorio-inativos',
            compact('acompanhamentos', 'totais')
        );
    }

    /**
     * Base da consulta do relatório de inativos.
     */
    private function queryRelatorioInativos()
    {
        return ProtocoloProstataAcompanhamento::with([
                'paciente',
                'profissional',
                'biopsias',
            ])
            ->where('unidades_id', Auth::user()?->idunidade)
            ->where('ativo', false)
            ->whereIn('status_paciente', [
                'obito',
                'desistencia',
                'inativo',
            ])
            ->where(function ($query) {
                // Exclui as altas identificadas pelo fluxo do protocolo.
                $query
                    ->whereNull('oncologia')
                    ->orWhere(function ($query) {
                        $query
                            ->where('oncologia', 'sim')
                            ->whereNull('agendado_oncologia');
                    })
                    ->orWhere(function ($query) {
                        $query
                            ->whereNotNull('oncologia')
                            ->whereNotIn('oncologia', ['sim', 'nao']);
                    });
            });
    }

    /**
     * Visualiza os dados completos de um paciente inativo.
     */
    public function visualizarRelatorioInativo(
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        $ehInativo =
            !$acompanhamento->ativo
            && in_array(
                $acompanhamento->status_paciente,
                ['obito', 'desistencia', 'inativo'],
                true
            )
            && !(
                $acompanhamento->oncologia === 'nao'
                || (
                    $acompanhamento->oncologia === 'sim'
                    && !empty($acompanhamento->agendado_oncologia)
                )
            );

        if (!$ehInativo) {
            abort(404);
        }

        $acompanhamento->load([
            'paciente',
            'profissional',
            'contatosRegulacao',
            'biopsias',
            'evolucoes.profissional',
        ]);

        return view(
            'protocolos.prostata.relatorio.visualizar',
            compact('acompanhamento')
        );
    }

    /**
     * Exporta o relatório de pacientes inativos para Excel.
     * Não utiliza pacote externo ou dependência do Composer.
     */
    public function exportarRelatorioInativosExcel()
    {
        $acompanhamentos = $this->queryRelatorioInativos()
            ->orderByDesc('updated_at')
            ->get();

        $nomeArquivo = 'relatorio_inativos_protocolo_prostata_'
            . now()->format('Ymd_His')
            . '.xls';

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">'
            . '<style>table{border-collapse:collapse}th,td{border:1px solid #000;padding:6px}th{font-weight:bold;background:#eee}</style>'
            . '</head><body><table><thead><tr>'
            . '<th>Paciente</th><th>CNS</th><th>Data de início</th>'
            . '<th>Status do paciente</th><th>Data da inativação</th>'
            . '<th>Justificativa</th><th>Realizou biópsia</th>'
            . '<th>Data da biópsia</th><th>Data resultado</th>'
            . '<th>Resultado biópsia</th><th>Retorno especialidade</th>'
            . '<th>Presença</th><th>Imuno-histoquímico</th>'
            . '<th>Oncologia</th><th>Solicitado em</th>'
            . '<th>Agendamento Oncologia</th>'
            . '</tr></thead><tbody>';

        foreach ($acompanhamentos as $acompanhamento) {
            $paciente = $acompanhamento->paciente;
            $nomePaciente = $paciente?->paciente
                ?? $paciente?->nome
                ?? 'Paciente não informado';
            $cns = $paciente?->cartaosus
                ?? $paciente?->cartao_sus
                ?? $paciente?->cns
                ?? '-';
            $biopsia = $acompanhamento->biopsias
                ->sortByDesc('id')
                ->first();

            $fmt = static function ($value, $format = 'd/m/Y') {
                return $value
                    ? \Carbon\Carbon::parse($value)->format($format)
                    : '-';
            };

            $status = match ($acompanhamento->status_paciente) {
                'obito' => 'Óbito',
                'desistencia' => 'Desistência',
                'inativo' => 'INATIVO',
                default => '-',
            };

            $realizou = is_null($biopsia?->realizou_biopsia)
                ? '-'
                : ($biopsia->realizou_biopsia ? 'SIM' : 'NÃO');

            $resultado = match ($acompanhamento->resultado_biopsia) {
                'positivo' => 'POSITIVO',
                'negativo' => 'NEGATIVO',
                'inconclusivo' => 'INCONCLUSIVO',
                default => '-',
            };

            $presenca = match ($acompanhamento->presenca) {
                'sim' => 'SIM',
                'nao' => 'NÃO',
                default => '-',
            };

            $oncologia = match ($acompanhamento->oncologia) {
                'sim' => 'SIM',
                'nao' => 'NÃO',
                default => '-',
            };

            $html .= '<tr>'
                . '<td>' . e($nomePaciente) . '</td>'
                . '<td style="mso-number-format:\'@\';">' . e($cns) . '</td>'
                . '<td>' . e($fmt($acompanhamento->data_inicio, 'd/m/Y H:i')) . '</td>'
                . '<td>' . e($status) . '</td>'
                . '<td>' . e($fmt($acompanhamento->updated_at, 'd/m/Y H:i')) . '</td>'
                . '<td>' . e($acompanhamento->justificativa ?? '-') . '</td>'
                . '<td>' . e($realizou) . '</td>'
                . '<td>' . e($fmt($biopsia?->data_agendamento, 'd/m/Y H:i')) . '</td>'
                . '<td>' . e($fmt($acompanhamento->data_resultado_biopsia)) . '</td>'
                . '<td>' . e($resultado) . '</td>'
                . '<td>' . e($fmt($acompanhamento->retorno_especialidade)) . '</td>'
                . '<td>' . e($presenca) . '</td>'
                . '<td>' . e($acompanhamento->imuno_histoquimico ? 'SIM' : 'NÃO') . '</td>'
                . '<td>' . e($oncologia) . '</td>'
                . '<td>' . e($fmt($acompanhamento->solicitado_em)) . '</td>'
                . '<td>' . e($fmt($acompanhamento->agendado_oncologia)) . '</td>'
                . '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        return response("\xEF\xBB\xBF" . $html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $nomeArquivo . '"')
            ->header('Cache-Control', 'max-age=0');
    }

    /**
     * Registra uma nova evolução do paciente.
     *
     * A evolução pode ser registrada diretamente pelo Index,
     * independentemente da existência de data de biópsia.
     *
     * O profissional responsável é sempre o profissional vinculado
     * ao usuário autenticado. Não é permitido informar outro profissional
     * pelo formulário.
     */
    public function registrarEvolucao(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        /*
         * Garante que o acompanhamento pertence à unidade
         * do usuário logado.
         */
        if (
            (int) $acompanhamento->unidades_id
            !==
            (int) Auth::user()?->idunidade
        ) {
            abort(404);
        }

        /*
         * O usuário autenticado precisa possuir um profissional vinculado.
         */
        $idColab = Auth::user()?->id_colab;

        if (empty($idColab)) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'O usuário logado não possui um profissional vinculado.'
                );
        }

        /*
         * Validação da evolução.
         *
         * Não recebemos id_colab do formulário:
         * ele é definido diretamente pelo usuário autenticado.
         */
        $dados = $request->validate([
            'evolucao' => [
                'required',
                'string',
            ],
        ], [
            'evolucao.required' => 'Informe a evolução do paciente.',
            'evolucao.string' => 'A evolução informada é inválida.',
        ]);

        /*
         * Grava a evolução vinculando automaticamente:
         * - protocolo atual;
         * - usuário autenticado;
         * - unidade do usuário;
         * - profissional vinculado ao usuário.
         */
        ProtocoloProstataEvolucao::create([
            'id_protocolo_prostata_acompanhamento' => $acompanhamento->id,
            'usuarios_id' => Auth::id(),
            'unidades_id' => Auth::user()?->idunidade,
            'id_colab' => $idColab,
            'evolucao' => $dados['evolucao'],
        ]);

        if ($acompanhamento->status_paciente === 'inativo_reavaliacao') {
            return redirect()
                ->route('protocolos.prostata.reavaliacao.index')
                ->with(
                    'success',
                    'Evolução registrada com sucesso.'
                );
        }

        return redirect()
            ->route(
                'protocolos.prostata.acompanhar',
                $acompanhamento
            )
            ->with(
                'success',
                'Evolução registrada com sucesso.'
            );
    }

    public function atualizarStatus(
        Request $request,
        ProtocoloProstataAcompanhamento $acompanhamento
    ) {
        $request->validate([
            'status_paciente' => [
                'required',
                'in',
                'obito,desistencia,inativo',
            ],
            'justificativa' => [
                'required',
                'string',
            ],
        ], [
            'status_paciente.required' => 'Selecione o status do paciente.',
            'status_paciente.in' => 'Status do paciente inválido.',
            'justificativa.required' => 'Informe a justificativa.',
        ]);

        $acompanhamento->update([
            'status_paciente' => $request->status_paciente,
            'justificativa' => $request->justificativa,
            'ativo' => false,
            'data_encerramento' => $acompanhamento->data_encerramento ?? now(),
        ]);

        return redirect()
            ->route('protocolos.prostata.index')
            ->with(
                'success',
                'Status do paciente atualizado com sucesso.'
            );
    }
}