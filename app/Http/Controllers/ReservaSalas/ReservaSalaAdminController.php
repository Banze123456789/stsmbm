<?php



namespace App\Http\Controllers\ReservaSalas;



use App\Http\Controllers\Controller;

use App\Models\ReservaSalas\ReservaSala;

use App\Services\NotificacaoSistemaService;

use App\Models\User;

use App\Jobs\EnviarReservaSalaEmailJob;

use Illuminate\Http\Request;

use PhpOffice\PhpSpreadsheet\Spreadsheet;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use PhpOffice\PhpSpreadsheet\Style\Alignment;

use PhpOffice\PhpSpreadsheet\Style\Border;

use PhpOffice\PhpSpreadsheet\Style\Fill;

use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;



class ReservaSalaAdminController extends Controller

{

    /**

     * Exibe todas as solicitações de reserva de salas.

     */

    public function index(Request $request)

    {

        $query = ReservaSala::query()

            ->where('status', 'pre_solicitada')

            ->orderByDesc('data_solicitacao')

            ->orderByDesc('id');



        /*

         * Filtro por data.

         */

        if ($request->filled('data')) {

            $query->whereDate('data_reuniao', $request->data);

        }



        /*

         * Esta tela é exclusiva para solicitações pendentes.

         * Agendadas e canceladas são exibidas nas telas/relatórios próprios.

         */



        $solicitacoes = $query->get();



        $idsUsuarios = $solicitacoes

            ->pluck('idusuario')

            ->filter()

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        return view(

            'reserva-salas.admin.index',

            compact(

                'solicitacoes',

                'usuarios'

            )

        );

    }



    /**

     * Exibe somente as reservas já agendadas.

     */

    public function agendados(Request $request)

    {

        $query = ReservaSala::query()

            ->where('status', 'agendado')

            ->orderBy('data_reuniao', 'asc')

            ->orderBy('hora_inicio', 'asc');



        /*
         * Filtro por data:
         * - Quando uma data for informada, consulta somente aquele dia,
         *   inclusive quando for uma data passada.
         * - Sem filtro, exibe a partir da data atual.
         */
        if ($request->filled('data')) {
            $query->whereDate('data_reuniao', $request->data);
        } else {
            $query->whereDate('data_reuniao', '>=', now()->toDateString());
        }

$agendamentos = $query->get();



        $idsUsuarios = $agendamentos

            ->pluck('idusuario')

            ->filter()

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        return view(

            'reserva-salas.agenda.agendados',

            compact(

                'agendamentos',

                'usuarios'

            )

        );

    }



    /**

     * Exporta os agendamentos para Excel.

     *

     * A planilha segue o modelo de apresentação definido:

     * - Data agrupada e mesclada por dia;

     * - Dia da semana + data;

     * - Cabeçalho azul;

     * - Bordas;

     * - Quebra automática de texto;

     * - Orientação paisagem;

     * - Colunas dimensionadas para apresentação.

     */

    public function exportarExcel(Request $request)

    {

        $query = ReservaSala::query()

            ->where('status', 'agendado')

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio');



        /*

         * Mantém o filtro de data da tela.

         */

        if ($request->filled('data')) {

            $query->whereDate('data_reuniao', $request->data);

        }



        $agendamentos = $query->get();



        /*

         * Busca os usuários envolvidos:

         *

         * idusuario       = Solicitante

         * idadministrador = Agendado Por

         */

        $idsUsuarios = $agendamentos

            ->pluck('idusuario')

            ->filter()

            ->merge(

                $agendamentos

                    ->pluck('idadministrador')

                    ->filter()

            )

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        /*

         * Cria a planilha.

         */

        $spreadsheet = new Spreadsheet();



        $sheet = $spreadsheet->getActiveSheet();



        $sheet->setTitle('Agendamentos');



        /*

         * Cabeçalhos exatamente no padrão apresentado.

         */

        $cabecalhos = [

            'Data',

            'Horário Inicial',

            'Horário Final',

            'Qtd Part',

            'Tema',

            'Local',

            'Especificar',

            'Solicitante',

            'Agendado Por',

            'Status',

            'Solicitação de Café',

            'Toalha ou TNT',

            'Necessário Copeira',

            'Necessário Transporte',

            'Saída Carro',

            'Retorno Carro',

            'Agenda Eventos',

        ];



        /*

         * Escreve o cabeçalho.

         */

        $coluna = 1;



        foreach ($cabecalhos as $cabecalho) {

            $sheet->setCellValueByColumnAndRow(

                $coluna,

                1,

                $cabecalho

            );



            $coluna++;

        }



        /*

         * Estilo do cabeçalho.

         */

        $sheet->getStyle('A1:Q1')->applyFromArray([

            'font' => [

                'bold' => true,

                'color' => [

                    'rgb' => 'FFFFFF',

                ],

                'size' => 11,

            ],

            'fill' => [

                'fillType' => Fill::FILL_SOLID,

                'startColor' => [

                    'rgb' => '1558C0',

                ],

            ],

            'alignment' => [

                'horizontal' => Alignment::HORIZONTAL_CENTER,

                'vertical' => Alignment::VERTICAL_CENTER,

                'wrapText' => true,

            ],

            'borders' => [

                'allBorders' => [

                    'borderStyle' => Border::BORDER_THIN,

                    'color' => [

                        'rgb' => '000000',

                    ],

                ],

            ],

        ]);



        /*

         * Altura do cabeçalho.

         */

        $sheet->getRowDimension(1)->setRowHeight(48);



        /*

         * Agrupa os agendamentos por data.

         */

        $grupos = $agendamentos->groupBy(function ($agendamento) {

            return $agendamento->data_reuniao->format('Y-m-d');

        });



        $linha = 2;



        foreach ($grupos as $data => $reservasDoDia) {



            $inicioGrupo = $linha;



            /*

             * Nome do dia da semana.

             */

            $diasSemana = [

                0 => 'domingo',

                1 => 'segunda-feira',

                2 => 'terça-feira',

                3 => 'quarta-feira',

                4 => 'quinta-feira',

                5 => 'sexta-feira',

                6 => 'sábado',

            ];



            $dataObjeto = $reservasDoDia->first()->data_reuniao;



            $diaSemana = $diasSemana[

                $dataObjeto->dayOfWeek

            ];



            $dataFormatada = $dataObjeto->format('d/m/Y');



            $textoData = $diaSemana . ' ' . $dataFormatada;



            foreach ($reservasDoDia as $agendamento) {



                /*

                 * Horários.

                 */

                $horaInicio = substr(

                    $agendamento->hora_inicio,

                    0,

                    5

                );



                $horaFim = substr(

                    $agendamento->hora_fim,

                    0,

                    5

                );



                /*

                 * Local.

                 */

                if ($agendamento->local === 'sala_terreo') {

                    $local = 'Sala de Reunião Térreo';

                    $especificar = 'NA';

                } elseif ($agendamento->local === 'sala_primeiro_andar') {

                    $local = 'Sala de Reunião 1ª Andar';

                    $especificar = 'NA';

                } elseif ($agendamento->local === 'sala_cta') {



                    $local = 'Sala de Reunião CTA';

                    $especificar = 'NA';



                } elseif ($agendamento->local === 'sala_alinhamento_interno_cta') {



                    $local = 'Sala de Alinhamento Interno - CTA';

                    $especificar = 'NA';



                } elseif ($agendamento->local === 'sala_area_tecnica') {



                    $local = 'Sala Área Técnica';

                    $especificar = 'NA';



                } elseif ($agendamento->local === 'externo') {



                    $local = 'Externo';

                    $especificar = $agendamento->local_externo ?: 'NA';



                } else {



                    $local = $agendamento->local;

                    $especificar = $agendamento->local_externo ?: 'NA';

                }



                /*

                 * Solicitante.

                 */

                $solicitante = $usuarios->get(

                    $agendamento->idusuario,

                    'NA'

                );



                /*

                 * Administrador que realizou o agendamento.

                 */

                $agendadoPor = $usuarios->get(

                    $agendamento->idadministrador,

                    'NA'

                );



                /*

                 * Café.

                 */

                switch ($agendamento->cafe) {



                    case 'sem_cafe':

                        $cafe = 'Sem Café';

                        break;



                    case 'so_cafe':

                        $cafe = 'Só Café';

                        break;



                    case 'cafe_acompanhamento':

                        $cafe = 'Café Simples';

                        break;



                    case 'cafe_diferenciado':

                        $cafe = 'Café Diferenciado';

                        break;



                    default:

                        $cafe = $agendamento->cafe ?: 'NA';

                        break;

                }



                /*

                 * Toalha/TNT.

                 */

                $toalhaTnt = match ($agendamento->toalha_tnt) {

                    'toalha' => 'Toalha',

                    'tnt' => 'TNT',

                    '0', 0, null, '' => 'Não',

                    default => $agendamento->toalha_tnt,

                };



                /*

                 * Copeira.

                 */

                $copeira = $agendamento->necessario_copa

                    ? 'Sim'

                    : 'Não';



                /*

                 * Transporte.

                 */

                $transporte = $agendamento->necessario_transporte

                    ? 'Sim'

                    : 'Não';



                /*

                 * Saída e retorno do carro.

                 */

                $saidaCarro = $agendamento->necessario_transporte

                    && $agendamento->hora_saida_transporte

                    ? substr(

                        $agendamento->hora_saida_transporte,

                        0,

                        5

                    )

                    : '';



                $retornoCarro = $agendamento->necessario_transporte

                    && $agendamento->hora_retorno_transporte

                    ? substr(

                        $agendamento->hora_retorno_transporte,

                        0,

                        5

                    )

                    : '';



                /*

                 * Status.

                 */

                $status = 'Agendada';



                /*

                 * Agenda Eventos.

                 *

                 * Mantido conforme o modelo apresentado.

                 */

                $agendaEventos = 'OK';



                /*

                 * Dados da linha.

                 */

                $dadosLinha = [

                    $textoData,

                    $horaInicio,

                    $horaFim,

                    $agendamento->quantidade_pessoas,

                    $agendamento->tema_reuniao,

                    $local,

                    $especificar,

                    $solicitante,

                    $agendadoPor,

                    $status,

                    $cafe,

                    $toalhaTnt,

                    $copeira,

                    $transporte,

                    $saidaCarro,

                    $retornoCarro,

                    $agendaEventos,

                ];



                $coluna = 1;



                foreach ($dadosLinha as $valor) {



                    $sheet->setCellValueByColumnAndRow(

                        $coluna,

                        $linha,

                        $valor

                    );



                    $coluna++;

                }



                $linha++;

            }



            $fimGrupo = $linha - 1;



            /*

             * Mescla a coluna DATA quando existem

             * várias reuniões no mesmo dia.

             */

            if ($fimGrupo > $inicioGrupo) {



                $sheet->mergeCells(

                    'A' . $inicioGrupo . ':A' . $fimGrupo

                );



            }



            /*

             * Alinhamento da data agrupada.

             */

            $sheet->getStyle(

                'A' . $inicioGrupo . ':A' . $fimGrupo

            )->getAlignment()->setVertical(

                Alignment::VERTICAL_CENTER

            );



            $sheet->getStyle(

                'A' . $inicioGrupo . ':A' . $fimGrupo

            )->getAlignment()->setHorizontal(

                Alignment::HORIZONTAL_CENTER

            );

        }



        /*

         * Última linha da planilha.

         */

        $ultimaLinha = max(1, $linha - 1);



        /*

         * Estilo geral dos dados.

         */

        if ($ultimaLinha >= 2) {



            $sheet->getStyle(

                'A2:Q' . $ultimaLinha

            )->applyFromArray([

                'alignment' => [

                    'vertical' => Alignment::VERTICAL_CENTER,

                    'horizontal' => Alignment::HORIZONTAL_CENTER,

                    'wrapText' => true,

                ],

                'borders' => [

                    'allBorders' => [

                        'borderStyle' => Border::BORDER_THIN,

                        'color' => [

                            'rgb' => '000000',

                        ],

                    ],

                ],

            ]);



            /*

             * Tema alinhado ao centro.

             */

            $sheet->getStyle(

                'E2:E' . $ultimaLinha

            )->getAlignment()->setHorizontal(

                Alignment::HORIZONTAL_CENTER

            );



            /*

             * Local e especificação.

             */

            $sheet->getStyle(

                'F2:G' . $ultimaLinha

            )->getAlignment()->setHorizontal(

                Alignment::HORIZONTAL_CENTER

            );

        }



        /*

         * Largura das colunas.

         */

        $larguras = [

            'A' => 24,

            'B' => 13,

            'C' => 13,

            'D' => 10,

            'E' => 34,

            'F' => 22,

            'G' => 32,

            'H' => 24,

            'I' => 24,

            'J' => 15,

            'K' => 20,

            'L' => 15,

            'M' => 18,

            'N' => 22,

            'O' => 14,

            'P' => 14,

            'Q' => 16,

        ];



        foreach ($larguras as $coluna => $largura) {

            $sheet->getColumnDimension($coluna)

                ->setWidth($largura);

        }



        /*

         * Altura das linhas.

         */

        for ($i = 2; $i <= $ultimaLinha; $i++) {

            $sheet->getRowDimension($i)->setRowHeight(42);

        }



        /*

         * Congela o cabeçalho.

         */

        $sheet->freezePane('A2');



        /*

         * Configuração de impressão.

         */

        $sheet->getPageSetup()

            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);



        $sheet->getPageSetup()

            ->setPaperSize(PageSetup::PAPERSIZE_A4);



        $sheet->getPageSetup()

            ->setFitToWidth(1);



        $sheet->getPageSetup()

            ->setFitToHeight(0);



        $sheet->getPageSetup()

            ->setHorizontalCentered(false);



        $sheet->getPageMargins()->setTop(0.3);

        $sheet->getPageMargins()->setBottom(0.3);

        $sheet->getPageMargins()->setLeft(0.2);

        $sheet->getPageMargins()->setRight(0.2);



        /*

         * Repetir o cabeçalho na impressão.

         */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(

            1,

            1

        );



        /*

         * Nome do arquivo.

         */

        $nomeArquivo = 'agendamentos_reserva_salas.xlsx';



        /*

         * Geração do arquivo.

         */

        $writer = new Xlsx($spreadsheet);



        /*

         * Retorna o Excel para download.

         */

        return response()->streamDownload(

            function () use ($writer) {

                $writer->save('php://output');

            },

            $nomeArquivo,

            [

                'Content-Type' =>

                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

            ]

        );

    }



    /**

     * Relatório de solicitações.

     *

     * Exibe somente as solicitações ainda não agendadas

     * e não canceladas.

     */

    public function relatorioSolicitacoes(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        $query = ReservaSala::query()

            ->where('status', 'pre_solicitada')

            ->whereDate('data_solicitacao', '>=', $dataInicial)

            ->whereDate('data_solicitacao', '<=', $dataFinal)

            ->orderBy('data_solicitacao')

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio');



        if ($request->filled('local')) {

            if ($request->local === 'outros') {

                $query->whereNotIn('local', [

                    'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                    'sala_area_tecnica',

                    'externo',

                ]);

            } else {

                $query->where('local', $request->local);

            }

        }



        $solicitacoes = $query->get();



        $idsUsuarios = $solicitacoes

            ->pluck('idusuario')

            ->filter()

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $locais = ReservaSala::query()

            ->where('status', 'pre_solicitada')

            ->whereNotNull('local')

            ->where('local', '<>', '')

            ->whereNotIn('local', [

                'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                'sala_area_tecnica',

                'externo',

            ])

            ->distinct()

            ->orderBy('local')

            ->pluck('local');



        return view(

            'reserva-salas.admin.relatorio-solicitacoes',

            compact(

                'solicitacoes',

                'usuarios',

                'locais',

                'dataInicial',

                'dataFinal'

            )

        );

    }



    /**

     * Exporta o relatório de solicitações para Excel.

     *

     * Usa HTML compatível com Excel, sem nova dependência

     * do Composer/PhpSpreadsheet.

     */

    public function relatorioSolicitacoesExcel(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        $query = ReservaSala::query()

            ->where('status', 'pre_solicitada')

            ->whereDate('data_solicitacao', '>=', $dataInicial)

            ->whereDate('data_solicitacao', '<=', $dataFinal)

            ->orderBy('data_solicitacao')

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio');



        if ($request->filled('local')) {

            if ($request->local === 'outros') {

                $query->whereNotIn('local', [

                    'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                    'sala_area_tecnica',

                    'externo',

                ]);

            } else {

                $query->where('local', $request->local);

            }

        }



        $solicitacoes = $query->get();



        $idsUsuarios = $solicitacoes

            ->pluck('idusuario')

            ->filter()

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $esc = function ($valor) {

            return htmlspecialchars(

                (string) $valor,

                ENT_QUOTES,

                'UTF-8'

            );

        };



        $localNome = function ($local, $localExterno = null) {

            return match ($local) {

                'sala_terreo' => 'Sala de Reunião Térreo',
                'sala_primeiro_andar' => 'Sala de Reunião 1ª Andar',
                'sala_cta' => 'Sala de Reunião CTA',
                'sala_alinhamento_interno_cta' => 'Sala de Alinhamento Interno - CTA',

                'sala_area_tecnica' => 'Sala Área Técnica',

                'externo' => 'Externo'

                    . ($localExterno ? ' - ' . $localExterno : ''),

                default => $local ?: '',

            };

        };



        $linhas = '';



        foreach ($solicitacoes as $solicitacao) {

            $dataSolicitacao = $solicitacao->data_solicitacao

                ? \Carbon\Carbon::parse(

                    $solicitacao->data_solicitacao

                )->format('d/m/Y H:i')

                : '';



            $dataReuniao = $solicitacao->data_reuniao

                ? \Carbon\Carbon::parse(

                    $solicitacao->data_reuniao

                )->format('d/m/Y')

                : '';



            $horaInicio = $solicitacao->hora_inicio

                ? substr($solicitacao->hora_inicio, 0, 5)

                : '';



            $horaFim = $solicitacao->hora_fim

                ? substr($solicitacao->hora_fim, 0, 5)

                : '';



            $horario = trim(

                $horaInicio . ' - ' . $horaFim,

                ' -'

            );



            $solicitante = $usuarios->get(

                $solicitacao->idusuario,

                'NA'

            );



            $local = $localNome(

                $solicitacao->local,

                $solicitacao->local_externo

            );



            $linhas .= '<tr>'

                . '<td>' . $esc($dataSolicitacao) . '</td>'

                . '<td>' . $esc($dataReuniao) . '</td>'

                . '<td>' . $esc($horario) . '</td>'

                . '<td>' . $esc($solicitante) . '</td>'

                . '<td>' . $esc($solicitacao->responsavel_reuniao ?? '') . '</td>'

                . '<td>' . $esc($solicitacao->tema_reuniao ?? '') . '</td>'

                . '<td>' . $esc($local) . '</td>'

                . '<td>' . $esc($solicitacao->quantidade_pessoas ?? '') . '</td>'

                . '<td>Solicitada</td>'

                . '</tr>';

        }



        $html = '<!DOCTYPE html>'

            . '<html><head><meta charset="UTF-8">'

            . '<style>'

            . 'table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:11px;}'

            . 'th{background:#1558C0;color:#FFFFFF;font-weight:bold;text-align:center;}'

            . 'th,td{border:1px solid #000000;padding:6px;vertical-align:middle;}'

            . 'td{mso-number-format:"\\\\@";}'

            . '</style></head><body>'

            . '<table><thead><tr>'

            . '<th>Data Solicitação</th>'

            . '<th>Data Reunião</th>'

            . '<th>Horário</th>'

            . '<th>Solicitante</th>'

            . '<th>Responsável</th>'

            . '<th>Tema</th>'

            . '<th>Local</th>'

            . '<th>Qtd. Participantes</th>'

            . '<th>Status</th>'

            . '</tr></thead><tbody>'

            . $linhas

            . '</tbody></table></body></html>';



        return response(

            "\xEF\xBB\xBF" . $html,

            200,

            [

                'Content-Type' =>

                    'application/vnd.ms-excel; charset=UTF-8',

                'Content-Disposition' =>

                    'attachment; filename="relatorio_solicitacoes_reserva_salas.xls"',

                'Cache-Control' => 'max-age=0',

            ]

        );

    }



    /**

     * Exibe o relatório de agendamentos.

     */

    public function relatorioAgendamentos(Request $request)

    {

        if ($resposta = $this->validarPeriodoRelatorioAgendamentos($request)) {
            return $resposta;
        }

        // Ao abrir o relatório sem datas informadas, exibe os últimos 3 meses.
        // Quando o usuário informa datas, mantém exatamente os valores escolhidos.
        $dataInicial = $request->query('data_inicial');
        $dataFinal = $request->query('data_final');

        if (!$request->filled('data_inicial') && !$request->filled('data_final')) {
            $dataInicial = now()->subMonthsNoOverflow(3)->toDateString();
            $dataFinal = now()->toDateString();
        }

        $query = ReservaSala::query()
            ->where('status', 'agendado')
            ->orderBy('data_reuniao')
            ->orderBy('hora_inicio');

        if ($dataInicial) {
            $query->whereDate('data_reuniao', '>=', $dataInicial);
        }

        if ($dataFinal) {
            $query->whereDate('data_reuniao', '<=', $dataFinal);
        }



        if ($request->filled('idusuario')) {

            $query->where('idusuario', $request->idusuario);

        }



        if ($request->filled('local')) {

            $query->where('local', $request->local);

        }



        $agendamentos = $query->get();



        $solicitantes = User::query()

            ->whereIn(

                'id',

                ReservaSala::query()

                    ->whereNotNull('idusuario')

                    ->distinct()

                    ->pluck('idusuario')

            )

            ->orderBy('nome')

            ->get();



        $locais = ReservaSala::query()

            ->whereNotNull('local')

            ->where('local', '<>', '')

            ->distinct()

            ->orderBy('local')

            ->pluck('local');



        $idsUsuarios = $agendamentos

            ->pluck('idusuario')

            ->filter()

            ->merge($agendamentos->pluck('idadministrador')->filter())

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        return view(

            'reserva-salas.admin.relatorio-agendamentos',

            compact('agendamentos', 'solicitantes', 'locais', 'usuarios', 'dataInicial', 'dataFinal')

        );

    }



    /**

     * Exporta o relatório de agendamentos para Excel.

     */

    public function relatorioAgendamentosExcel(Request $request)
    {
        if ($resposta = $this->validarPeriodoRelatorioAgendamentos($request)) {
            return $resposta;
        }

        // Mantém o mesmo período padrão da tela quando o Excel é acessado diretamente.
        $dataInicial = $request->query('data_inicial');
        $dataFinal = $request->query('data_final');

        if (!$request->filled('data_inicial') && !$request->filled('data_final')) {
            $dataInicial = now()->subMonthsNoOverflow(3)->toDateString();
            $dataFinal = now()->toDateString();
        }

        $query = ReservaSala::query()
            ->where('status', 'agendado')
            ->orderBy('data_reuniao')
            ->orderBy('hora_inicio');

        if ($dataInicial) {
            $query->whereDate('data_reuniao', '>=', $dataInicial);
        }

        if ($dataFinal) {
            $query->whereDate('data_reuniao', '<=', $dataFinal);
        }

        if ($request->filled('idusuario')) {
            $query->where('idusuario', $request->idusuario);
        }

        if ($request->filled('local')) {
            $query->where('local', $request->local);
        }

        $agendamentos = $query->get();

        $idsUsuarios = $agendamentos
            ->pluck('idusuario')
            ->filter()
            ->merge($agendamentos->pluck('idadministrador')->filter())
            ->unique()
            ->values();

        $usuarios = $idsUsuarios->isEmpty()
            ? collect()
            : User::query()
                ->whereIn('id', $idsUsuarios)
                ->pluck('nome', 'id');

        $esc = function ($valor) {
            return htmlspecialchars(
                (string) $valor,
                ENT_QUOTES,
                'UTF-8'
            );
        };

        $localNome = function ($local, $localExterno = null) {
            return match ($local) {
                'sala_terreo' => 'Sala de Reunião Térreo',
                'sala_primeiro_andar' => 'Sala de Reunião 1ª Andar',
                'sala_cta' => 'Sala de Reunião CTA',
                'sala_alinhamento_interno_cta' => 'Sala de Alinhamento Interno - CTA',
                'sala_area_tecnica' => 'Sala Área Técnica',
                'externo' => 'Externo'
                    . ($localExterno ? ' - ' . $localExterno : ''),
                default => $local ?: '',
            };
        };

        $linhas = '';

        foreach ($agendamentos as $agendamento) {
            $dataSolicitacao = $agendamento->data_solicitacao
                ? \Carbon\Carbon::parse(
                    $agendamento->data_solicitacao
                )->format('d/m/Y H:i')
                : '';

            $dataReuniao = $agendamento->data_reuniao
                ? \Carbon\Carbon::parse(
                    $agendamento->data_reuniao
                )->format('d/m/Y')
                : '';

            $horaInicio = $agendamento->hora_inicio
                ? substr($agendamento->hora_inicio, 0, 5)
                : '';

            $horaFim = $agendamento->hora_fim
                ? substr($agendamento->hora_fim, 0, 5)
                : '';

            $horario = trim(
                $horaInicio . ' - ' . $horaFim,
                ' -'
            );

            $solicitante = $usuarios->get(
                $agendamento->idusuario,
                'NA'
            );

            $agendadoPor = $usuarios->get(
                $agendamento->idadministrador,
                'NA'
            );

            $local = $localNome(
                $agendamento->local,
                $agendamento->local_externo
            );

            $linhas .= '<tr>'
                . '<td>' . $esc($dataSolicitacao) . '</td>'
                . '<td>' . $esc($dataReuniao) . '</td>'
                . '<td>' . $esc($horario) . '</td>'
                . '<td>' . $esc($solicitante) . '</td>'
                . '<td>' . $esc($agendamento->tema_reuniao ?? '') . '</td>'
                . '<td>' . $esc($local) . '</td>'
                . '<td>' . $esc($agendamento->quantidade_pessoas ?? '') . '</td>'
                . '<td>' . $esc($agendadoPor) . '</td>'
                . '<td>Agendada</td>'
                . '</tr>';
        }

        $html = '<!DOCTYPE html>'
            . '<html><head><meta charset="UTF-8">'
            . '<style>'
            . 'table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:11px;}'
            . 'th{background:#1558C0;color:#FFFFFF;font-weight:bold;text-align:center;}'
            . 'th,td{border:1px solid #000000;padding:6px;vertical-align:middle;}'
            . 'td{mso-number-format:"\\@";}'
            . '</style></head><body>'
            . '<table><thead><tr>'
            . '<th>Data Solicitação</th>'
            . '<th>Data Reunião</th>'
            . '<th>Horário</th>'
            . '<th>Solicitante</th>'
            . '<th>Tema</th>'
            . '<th>Local</th>'
            . '<th>Qtd. Participantes</th>'
            . '<th>Agendado Por</th>'
            . '<th>Status</th>'
            . '</tr></thead><tbody>'
            . $linhas
            . '</tbody></table></body></html>';

        return response(
            "\xEF\xBB\xBF" . $html,
            200,
            [
                'Content-Type' =>
                    'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' =>
                    'attachment; filename="relatorio_agendamentos_reserva_salas.xls"',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }


    /**

     * Relatório de cancelamentos.

     */

    public function relatorioCancelamentos(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        $query = ReservaSala::query()

            ->where('status', 'cancelada')

            ->whereDate('data_cancelamento', '>=', $dataInicial)

            ->whereDate('data_cancelamento', '<=', $dataFinal)

            ->orderBy('data_cancelamento')

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio');



        if ($request->filled('local')) {

            if ($request->local === 'outros') {

                $query->whereNotIn('local', [

                    'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                    'sala_area_tecnica',

                    'externo',

                ]);

            } else {

                $query->where('local', $request->local);

            }

        }



        $cancelamentos = $query->get();



        $idsUsuarios = $cancelamentos

            ->pluck('idusuario')

            ->filter()

            ->merge($cancelamentos->pluck('idadministrador')->filter())

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $locais = ReservaSala::query()

            ->where('status', 'cancelada')

            ->whereNotNull('local')

            ->where('local', '<>', '')

            ->whereNotIn('local', [

                'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                'sala_area_tecnica',

                'externo',

            ])

            ->distinct()

            ->orderBy('local')

            ->pluck('local');



        return view(

            'reserva-salas.admin.relatorio-cancelamentos',

            compact(

                'cancelamentos',

                'usuarios',

                'locais',

                'dataInicial',

                'dataFinal'

            )

        );

    }



    /**

     * Exporta o relatório de cancelamentos para Excel.

     *

     * Não utiliza PhpSpreadsheet nem adiciona dependências ao Composer.

     */

    public function relatorioCancelamentosExcel(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        $query = ReservaSala::query()

            ->where('status', 'cancelada')

            ->whereDate('data_cancelamento', '>=', $dataInicial)

            ->whereDate('data_cancelamento', '<=', $dataFinal)

            ->orderBy('data_cancelamento')

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio');



        if ($request->filled('local')) {

            if ($request->local === 'outros') {

                $query->whereNotIn('local', [

                    'sala_terreo',
                    'sala_primeiro_andar',
                    'sala_cta',
                    'sala_alinhamento_interno_cta',

                    'sala_area_tecnica',

                    'externo',

                ]);

            } else {

                $query->where('local', $request->local);

            }

        }



        $cancelamentos = $query->get();



        $idsUsuarios = $cancelamentos

            ->pluck('idusuario')

            ->filter()

            ->merge($cancelamentos->pluck('idadministrador')->filter())

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $esc = function ($valor) {

            return htmlspecialchars(

                (string) $valor,

                ENT_QUOTES,

                'UTF-8'

            );

        };



        $localNome = function ($local, $localExterno = null) {

            return match ($local) {

                'sala_terreo' => 'Sala de Reunião Térreo',
                'sala_primeiro_andar' => 'Sala de Reunião 1ª Andar',
                'sala_cta' => 'Sala de Reunião CTA',
                'sala_alinhamento_interno_cta' => 'Sala de Alinhamento Interno - CTA',

                'sala_area_tecnica' => 'Sala Área Técnica',

                'externo' => 'Externo'

                    . ($localExterno ? ' - ' . $localExterno : ''),

                default => $local ?: '',

            };

        };



        $linhas = '';



        foreach ($cancelamentos as $cancelamento) {

            $dataSolicitacao = $cancelamento->data_solicitacao

                ? \Carbon\Carbon::parse(

                    $cancelamento->data_solicitacao

                )->format('d/m/Y H:i')

                : '';



            $dataReuniao = $cancelamento->data_reuniao

                ? \Carbon\Carbon::parse(

                    $cancelamento->data_reuniao

                )->format('d/m/Y')

                : '';



            $dataCancelamento = $cancelamento->data_cancelamento

                ? \Carbon\Carbon::parse(

                    $cancelamento->data_cancelamento

                )->format('d/m/Y H:i')

                : '';



            $horaInicio = $cancelamento->hora_inicio

                ? substr($cancelamento->hora_inicio, 0, 5)

                : '';



            $horaFim = $cancelamento->hora_fim

                ? substr($cancelamento->hora_fim, 0, 5)

                : '';



            $horario = trim(

                $horaInicio . ' - ' . $horaFim,

                ' -'

            );



            $solicitante = $usuarios->get(

                $cancelamento->idusuario,

                'NA'

            );



            $canceladoPor = $usuarios->get(

                $cancelamento->idadministrador,

                'NA'

            );



            $local = $localNome(

                $cancelamento->local,

                $cancelamento->local_externo

            );



            $linhas .= '<tr>'

                . '<td>' . $esc($dataSolicitacao) . '</td>'

                . '<td>' . $esc($dataCancelamento) . '</td>'

                . '<td>' . $esc($dataReuniao) . '</td>'

                . '<td>' . $esc($horario) . '</td>'

                . '<td>' . $esc($solicitante) . '</td>'

                . '<td>' . $esc($cancelamento->tema_reuniao ?? '') . '</td>'

                . '<td>' . $esc($local) . '</td>'

                . '<td>' . $esc($cancelamento->quantidade_pessoas ?? '') . '</td>'

                . '<td>' . $esc($cancelamento->motivo_cancelamento ?? '') . '</td>'

                . '<td>' . $esc($canceladoPor) . '</td>'

                . '<td>Cancelada</td>'

                . '</tr>';

        }



        $html = '<!DOCTYPE html>'

            . '<html><head><meta charset="UTF-8">'

            . '<style>'

            . 'table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:11px;}'

            . 'th{background:#dc3545;color:#FFFFFF;font-weight:bold;text-align:center;}'

            . 'th,td{border:1px solid #000000;padding:6px;vertical-align:middle;}'

            . 'td{mso-number-format:"\\\\@";}'

            . '</style></head><body>'

            . '<table><thead><tr>'

            . '<th>Data Solicitação</th>'

            . '<th>Data Cancelamento</th>'

            . '<th>Data Reunião</th>'

            . '<th>Horário</th>'

            . '<th>Solicitante</th>'

            . '<th>Tema</th>'

            . '<th>Local</th>'

            . '<th>Qtd. Participantes</th>'

            . '<th>Motivo do Cancelamento</th>'

            . '<th>Cancelado Por</th>'

            . '<th>Status</th>'

            . '</tr></thead><tbody>'

            . $linhas

            . '</tbody></table></body></html>';



        return response(

            "\xEF\xBB\xBF" . $html,

            200,

            [

                'Content-Type' =>

                    'application/vnd.ms-excel; charset=UTF-8',

                'Content-Disposition' =>

                    'attachment; filename="relatorio_cancelamentos_reserva_salas.xls"',

                'Cache-Control' => 'max-age=0',

            ]

        );

    }







    /**

     * Relatório da Copa / Agenda: Espaço e Coffee Break.

     *

     * O relatório segue o modelo mensal utilizado pela Copa,

     * incluindo todas as situações da agenda.

     */

    public function relatorioCopa(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        try {
            $dataInicioSelecionada = \Carbon\Carbon::createFromFormat('!Y-m-d', $dataInicial);
            $dataFimSelecionada = \Carbon\Carbon::createFromFormat('!Y-m-d', $dataFinal);
        } catch (\Throwable $e) {
            return redirect()->route('reserva-salas.admin.relatorio.copa')
                ->with('error', 'Informe um período válido para consultar ou exportar o relatório.');
        }

        // Limite de três meses corridos em qualquer direção, sem alterar
        // as datas selecionadas pelo usuário.
        $inicioMes = $dataInicioSelecionada->lessThanOrEqualTo($dataFimSelecionada)
            ? $dataInicioSelecionada->copy()->startOfDay()
            : $dataFimSelecionada->copy()->startOfDay();

        $fimMes = $dataInicioSelecionada->greaterThanOrEqualTo($dataFimSelecionada)
            ? $dataInicioSelecionada->copy()->endOfDay()
            : $dataFimSelecionada->copy()->endOfDay();

        $limitePeriodo = $inicioMes->copy()->addMonthsNoOverflow(3)->endOfDay();

        if ($fimMes->gt($limitePeriodo)) {
            return redirect()->route('reserva-salas.admin.relatorio.copa', [
                'data_inicial' => $dataInicial,
                'data_final' => $dataFinal,
            ])->with('error', 'O período informado ultrapassa o limite permitido de 3 meses. Ajuste as datas para continuar.');
        }

        $agendamentos = ReservaSala::query()
            ->whereNotNull('data_reuniao')

            ->whereBetween('data_reuniao', [

                $inicioMes->toDateString(),

                $fimMes->toDateString(),

            ])

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio')

            ->get();



        $idsUsuarios = $agendamentos

            ->pluck('idusuario')

            ->filter()

            ->merge(

                $agendamentos

                    ->pluck('idadministrador')

                    ->filter()

            )

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        return view(

            'reserva-salas.admin.relatorio-copa',

            compact(

                'agendamentos',

                'usuarios',

                'inicioMes',

                'fimMes',

                'dataInicial',

                'dataFinal'

            )

        );

    }



    /**

     * Exporta a agenda da Copa em Excel no mesmo padrão

     * visual do modelo apresentado.

     */

    public function relatorioCopaExcel(Request $request)

    {

        $dataInicial = $request->input(

            'data_inicial',

            now()->format('Y-m-d')

        );



        $dataFinal = $request->input(

            'data_final',

            now()->format('Y-m-d')

        );



        try {
            $dataInicioSelecionada = \Carbon\Carbon::createFromFormat('!Y-m-d', $dataInicial);
            $dataFimSelecionada = \Carbon\Carbon::createFromFormat('!Y-m-d', $dataFinal);
        } catch (\Throwable $e) {
            return redirect()->route('reserva-salas.admin.relatorio.copa')
                ->with('error', 'Informe um período válido para consultar ou exportar o relatório.');
        }

        // Limite de três meses corridos em qualquer direção, sem alterar
        // as datas selecionadas pelo usuário.
        $inicioMes = $dataInicioSelecionada->lessThanOrEqualTo($dataFimSelecionada)
            ? $dataInicioSelecionada->copy()->startOfDay()
            : $dataFimSelecionada->copy()->startOfDay();

        $fimMes = $dataInicioSelecionada->greaterThanOrEqualTo($dataFimSelecionada)
            ? $dataInicioSelecionada->copy()->endOfDay()
            : $dataFimSelecionada->copy()->endOfDay();

        $limitePeriodo = $inicioMes->copy()->addMonthsNoOverflow(3)->endOfDay();

        if ($fimMes->gt($limitePeriodo)) {
            return redirect()->route('reserva-salas.admin.relatorio.copa', [
                'data_inicial' => $dataInicial,
                'data_final' => $dataFinal,
            ])->with('error', 'O período informado ultrapassa o limite permitido de 3 meses. Ajuste as datas para continuar.');
        }

        $agendamentos = ReservaSala::query()
            ->whereNotNull('data_reuniao')

            ->whereBetween('data_reuniao', [

                $inicioMes->toDateString(),

                $fimMes->toDateString(),

            ])

            ->orderBy('data_reuniao')

            ->orderBy('hora_inicio')

            ->get();



        $idsUsuarios = $agendamentos

            ->pluck('idusuario')

            ->filter()

            ->merge(

                $agendamentos

                    ->pluck('idadministrador')

                    ->filter()

            )

            ->unique()

            ->values();



        $usuarios = $idsUsuarios->isEmpty()

            ? collect()

            : User::query()

                ->whereIn('id', $idsUsuarios)

                ->pluck('nome', 'id');



        $esc = function ($valor) {

            return htmlspecialchars(

                (string) $valor,

                ENT_QUOTES,

                'UTF-8'

            );

        };



        $diasSemana = [

            0 => 'domingo',

            1 => 'segunda-feira',

            2 => 'terça-feira',

            3 => 'quarta-feira',

            4 => 'quinta-feira',

            5 => 'sexta-feira',

            6 => 'sábado',

        ];



        $grupos = $agendamentos->groupBy(function ($agendamento) {

            return \Carbon\Carbon::parse(

                $agendamento->data_reuniao

            )->format('Y-m-d');

        });



        $feriados = [

            '2026-01-01' => 'Ano Novo - Confraternização Universal',

            '2026-04-21' => 'Feriado de Tiradentes',

            '2026-05-01' => 'Feriado Nacional - Dia do Trabalho',

            '2026-09-07' => 'Feriado  - Dia da Independência do Brasil',

            '2026-10-12' => 'Feriado - Nossa Senhora Aparecida',

            '2026-11-02' => 'Feriado - Finados',

            '2026-11-15' => 'Feriado - Proclamação da República',

            '2026-11-20' => 'Feriado - Consciência Negra',

            '2026-12-25' => 'Feriado - Natal',

        ];



        $cafeNome = function ($cafe) {

            return match ($cafe) {

                'sem_cafe' => 'Sem Café',

                'so_cafe' => 'Só Café',

                'cafe_acompanhamento' => 'Café e acompanhamento',

                'cafe_diferenciado' => 'Café Diferenciado',

                default => $cafe ?: 'NA',

            };

        };



        $localNome = function ($local, $localExterno = null) {

            return match ($local) {

                'sala_terreo' => 'Sala de Reunião Térreo',
                'sala_primeiro_andar' => 'Sala de Reunião 1ª Andar',
                'sala_cta' => 'Sala de Reunião CTA',
                'sala_alinhamento_interno_cta' => 'Sala de Alinhamento Interno - CTA',

                'sala_area_tecnica' => 'Sala Área Técnica',

                'externo' => 'Externo',

                default => $local ?: 'NA',

            };

        };



        $statusNome = function ($status) {

            return match ($status) {

                'pre_solicitada' => 'Solicitada',

                'agendado' => 'Agendada',

                'cancelada' => 'Cancelada',

                'realizada' => 'Realizada',

                default => ucfirst(

                    str_replace('_', ' ', $status ?? 'NA')

                ),

            };

        };



        $linhas = '';

        $diaAtual = $inicioMes->copy()->startOfDay();



        while ($diaAtual->lte($fimMes)) {

            $chave = $diaAtual->format('Y-m-d');

            $reservasDoDia = $grupos->get($chave, collect());



            if (isset($feriados[$chave])) {

                $linhas .= '<tr class="feriado">'

                    . '<td colspan="17">'

                    . $esc($feriados[$chave])

                    . '</td></tr>';



                $diaAtual->addDay();

                continue;

            }



            if ($reservasDoDia->isEmpty()) {

                $classe = $diaAtual->isWeekend()

                    ? 'fim-semana'

                    : 'dia-vazio';



                $linhas .= '<tr class="' . $classe . '">'

                    . '<td colspan="17">'

                    . $esc(

                        $diasSemana[$diaAtual->dayOfWeek]

                        . ' ' . $diaAtual->format('d/m/Y')

                    )

                    . '</td></tr>';



                $diaAtual->addDay();

                continue;

            }



            foreach ($reservasDoDia as $indice => $agendamento) {

                $horaInicio = $agendamento->hora_inicio

                    ? substr($agendamento->hora_inicio, 0, 5)

                    : '';



                $horaFim = $agendamento->hora_fim

                    ? substr($agendamento->hora_fim, 0, 5)

                    : '';



                $local = $localNome(

                    $agendamento->local,

                    $agendamento->local_externo

                );



                $especificar = $agendamento->local === 'externo'

                    ? ($agendamento->local_externo ?: 'NA')

                    : ($agendamento->local_externo ?: 'NA');



                $solicitante = $usuarios->get(

                    $agendamento->idusuario,

                    'NA'

                );



                $agendadoPor = $usuarios->get(

                    $agendamento->idadministrador,

                    'NA'

                );



                $status = $statusNome($agendamento->status);

                $cafe = $cafeNome($agendamento->cafe);



                $toalhaTnt = match ($agendamento->toalha_tnt) {

                    'toalha' => 'Toalha',

                    'tnt' => 'TNT',

                    '0', 0, null, '' => 'Não',

                    default => $agendamento->toalha_tnt,

                };



                $copeira = $agendamento->necessario_copa

                    ? 'Sim'

                    : 'Não';



                $transporte = $agendamento->necessario_transporte

                    ? 'Sim'

                    : 'Não';



                $saidaCarro = $agendamento->necessario_transporte

                    && $agendamento->hora_saida_transporte

                    ? substr(

                        $agendamento->hora_saida_transporte,

                        0,

                        5

                    )

                    : '';



                $retornoCarro = $agendamento->necessario_transporte

                    && $agendamento->hora_retorno_transporte

                    ? substr(

                        $agendamento->hora_retorno_transporte,

                        0,

                        5

                    )

                    : '';



                $data = $indice === 0

                    ? $diasSemana[$diaAtual->dayOfWeek]

                        . ' ' . $diaAtual->format('d/m/Y')

                    : '';



                $classe = $agendamento->status === 'cancelada'

                    ? 'cancelada'

                    : 'normal';



                $linhas .= '<tr class="' . $classe . '">'

                    . '<td>' . $esc($data) . '</td>'

                    . '<td>' . $esc($horaInicio) . '</td>'

                    . '<td>' . $esc($horaFim) . '</td>'

                    . '<td>' . $esc($agendamento->quantidade_pessoas ?? '') . '</td>'

                    . '<td>' . $esc($agendamento->tema_reuniao ?? '') . '</td>'

                    . '<td>' . $esc($local) . '</td>'

                    . '<td>' . $esc($especificar) . '</td>'

                    . '<td>' . $esc($solicitante) . '</td>'

                    . '<td>' . $esc($agendadoPor) . '</td>'

                    . '<td>' . $esc($status) . '</td>'

                    . '<td>' . $esc($cafe) . '</td>'

                    . '<td>' . $esc($toalhaTnt) . '</td>'

                    . '<td>' . $esc($copeira) . '</td>'

                    . '<td>' . $esc($transporte) . '</td>'

                    . '<td>' . $esc($saidaCarro) . '</td>'

                    . '<td>' . $esc($retornoCarro) . '</td>'

                    . '<td>OK</td>'

                    . '</tr>';

            }



            $diaAtual->addDay();

        }



        $mesNome = ucfirst(

            $inicioMes->locale('pt_BR')->translatedFormat('F')

        );



        $html = '<!DOCTYPE html>'

            . '<html><head><meta charset="UTF-8">'

            . '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">'

            . '<style>'

            . '@page{size:landscape A4;margin:0.3cm 0.2cm;}'

            . 'body{font-family:Arial,sans-serif;margin:0;}'

            . 'table{border-collapse:collapse;width:100%;table-layout:fixed;font-family:Arial,sans-serif;font-size:10px;}'

            . 'th,td{border:1px dotted #555;padding:4px;text-align:center;vertical-align:middle;word-wrap:break-word;}'

            . '.titulo{height:57px;border:0;background:#FFFFFF;color:#1C4587;font-family:Verdana,sans-serif;font-size:22px;font-weight:bold;}'

            . '.mes{height:18px;background:#073763;color:#FFFFFF;font-family:Verdana,sans-serif;font-size:14px;font-weight:bold;}'

            . '.cabecalho{height:56px;background:#1155CC;color:#FFFFFF;font-family:Verdana,sans-serif;font-size:11px;font-weight:bold;}'

            . '.normal td{height:38px;background:#C9DAF8;color:#000000;}'

            . '.cancelada td{height:38px;background:#F4CCCC;color:#FF0000;}'

            . '.dia-vazio td{height:22px;background:#FFFFFF;text-align:left;}'

            . '.fim-semana td{height:22px;background:#1155CC;color:#FFFFFF;font-weight:bold;text-align:left;}'

            . '.feriado td{height:22px;background:#6AA84F;color:#FFFFFF;font-weight:bold;}'

            . '.col-data{width:9%;}.col-inicio{width:4.5%;}.col-fim{width:4.2%;}.col-qtd{width:3%;}'

            . '.col-tema{width:11%;}.col-local{width:6%;}.col-espec{width:7%;}.col-sol{width:6%;}'

            . '.col-ag{width:7%;}.col-status{width:6%;}.col-cafe{width:6%;}.col-tnt{width:5%;}'

            . '.col-copeira{width:6%;}.col-transp{width:6%;}.col-saida{width:5%;}.col-retorno{width:5.5%;}.col-eventos{width:5%;}'

            . '.numero{mso-number-format:"\\\\@";}'

            . '</style></head><body>'

            . '<table>'

            . '<colgroup>'

            . '<col class="col-data"><col class="col-inicio"><col class="col-fim"><col class="col-qtd">'

            . '<col class="col-tema"><col class="col-local"><col class="col-espec"><col class="col-sol">'

            . '<col class="col-ag"><col class="col-status"><col class="col-cafe"><col class="col-tnt">'

            . '<col class="col-copeira"><col class="col-transp"><col class="col-saida"><col class="col-retorno"><col class="col-eventos">'

            . '</colgroup>'

            . '<thead>'

            . '<tr><th colspan="17" class="titulo">Agenda: Espaço e Coffee Break</th></tr>'

            . '<tr><th colspan="17" class="mes">'

            . $esc($mesNome . ' (' . $inicioMes->format('Y') . ')')

            . '</th></tr>'

            . '<tr class="cabecalho">'

            . '<th>Data</th>'

            . '<th>Horário<br>Início</th>'

            . '<th>Horário<br>Fim</th>'

            . '<th>Qtd<br>Part</th>'

            . '<th>Tema</th>'

            . '<th>Local</th>'

            . '<th>Especificar</th>'

            . '<th>Solicitante</th>'

            . '<th>Agendado<br>Por:</th>'

            . '<th>Status</th>'

            . '<th>Solicitação<br>de Café</th>'

            . '<th>Toalha<br>ou TNT</th>'

            . '<th>Necessário<br>Copeira</th>'

            . '<th>Necessário<br>Transporte</th>'

            . '<th>Saída<br>Carro</th>'

            . '<th>Retorno<br>Carro</th>'

            . '<th>Agenda<br>Eventos</th>'

            . '</tr></thead><tbody>'

            . $linhas

            . '</tbody></table></body></html>';



        $nomeArquivo =

            'agenda_copa_' .

            $inicioMes->format('Y-m-d') .

            '_a_' .

            $fimMes->format('Y-m-d') .

            '.xls';



        return response(

            "\xEF\xBB\xBF" . $html,

            200,

            [

                'Content-Type' =>

                    'application/vnd.ms-excel; charset=UTF-8',

                'Content-Disposition' =>

                    'attachment; filename="' . $nomeArquivo . '"',

                'Cache-Control' => 'max-age=0',

            ]

        );

    }



    /**

     * Visualiza uma solicitação específica.

     */

    public function show($id)

    {

        $solicitacao = ReservaSala::findOrFail($id);



        return view(

            'reserva-salas.admin.show',

            compact('solicitacao')

        );

    }



    /**

     * Atualiza os dados da solicitação pelo administrador.

     */

    public function update(Request $request, $id)

    {

        $solicitacao = ReservaSala::findOrFail($id);



        if ($solicitacao->status !== 'pre_solicitada') {

            return redirect()

                ->route(

                    'reserva-salas.admin.show',

                    $solicitacao->id

                )

                ->with(

                    'error',

                    'Esta solicitação não pode mais ser alterada.'

                );

        }



        $dados = $request->validate([

            'data_reuniao' => ['required', 'date'],

            'hora_inicio' => [

                'required',

                'date_format:H:i',

            ],

            'hora_fim' => [

                'required',

                'date_format:H:i',

                'after:hora_inicio',

            ],

            'quantidade_pessoas' => [

                'required',

                'integer',

                'min:1',

            ],

            'tema_reuniao' => [

                'required',

                'string',

            ],

            'local' => [

                'required',

                'string',

                'in:sala_terreo,sala_primeiro_andar',

            ],

            'local_externo' => [

                'nullable',

                'string',

            ],

            'responsavel_reuniao' => [

                'required',

                'string',

            ],

            'cafe' => [

                'required',

                'string',

            ],

            'toalha_tnt' => [

                'required',

                'boolean',

            ],

            'necessario_copa' => [

                'required',

                'boolean',

            ],

            'necessario_transporte' => [

                'required',

                'boolean',

            ],

            'hora_saida_transporte' => [

                'nullable',

                'date_format:H:i',

            ],

            'hora_retorno_transporte' => [

                'nullable',

                'date_format:H:i',

            ],

            'observacao' => [

                'nullable',

                'string',

                'max:2000',

            ],

        ]);



        if ($dados['local'] !== 'externo') {

            $dados['local_externo'] = null;

        }



        if (!$dados['necessario_transporte']) {

            $dados['hora_saida_transporte'] = null;

            $dados['hora_retorno_transporte'] = null;

        }



        foreach ($dados as $campo => $valor) {

            $solicitacao->{$campo} = $valor;

        }



        $solicitacao->save();



        return redirect()

            ->route(

                'reserva-salas.admin.show',

                $solicitacao->id

            )

            ->with(

                'success',

                'Solicitação atualizada com sucesso.'

            );

    }



    /**

     * Agenda uma solicitação.

     */

    public function agendar(Request $request, $id)

    {

        $solicitacao = ReservaSala::findOrFail($id);



        /*

         * Somente solicitações pré-solicitadas

         * podem ser agendadas.

         */

        if ($solicitacao->status !== 'pre_solicitada') {

            return redirect()

                ->route(

                    'reserva-salas.admin.show',

                    $solicitacao->id

                )

                ->with(

                    'error',

                    'Esta solicitação não pode ser agendada.'

                );

        }



        /*

         * Ao clicar em Agendar, todas as alterações realizadas

         * pelo administrador na solicitação também devem ser salvas.

         */

        $dados = $request->validate([

            'data_reuniao' => [

                'required',

                'date',

            ],

            'hora_inicio' => [

                'required',

                'date_format:H:i',

            ],

            'hora_fim' => [

                'required',

                'date_format:H:i',

                'after:hora_inicio',

            ],

            'quantidade_pessoas' => [

                'required',

                'integer',

                'min:1',

            ],

            'tema_reuniao' => [

                'required',

                'string',

            ],

            'local' => [

                'required',

                'string',

                'in:sala_terreo,sala_primeiro_andar',

            ],

            'local_externo' => [

                'nullable',

                'string',

            ],

            'responsavel_reuniao' => [

                'required',

                'string',

            ],

            'cafe' => [

                'required',

                'string',

            ],

            'toalha_tnt' => [

                'required',

                'in:0,toalha,tnt',

            ],

            'necessario_copa' => [

                'required',

                'boolean',

            ],

            'necessario_transporte' => [

                'required',

                'boolean',

            ],

            'hora_saida_transporte' => [

                'nullable',

                'date_format:H:i',

            ],

            'hora_retorno_transporte' => [

                'nullable',

                'date_format:H:i',

            ],

            'observacao' => [

                'nullable',

                'string',

                'max:2000',

            ],

        ]);



        if ($dados['local'] !== 'externo') {

            $dados['local_externo'] = null;

        }



        if (!$dados['necessario_transporte']) {

            $dados['hora_saida_transporte'] = null;

            $dados['hora_retorno_transporte'] = null;

        }



        foreach ($dados as $campo => $valor) {

            $solicitacao->{$campo} = $valor;

        }



        $solicitacao->status = 'agendado';

        $solicitacao->idadministrador = auth()->id();

        $solicitacao->data_agendamento = now();



        $solicitacao->save();



        /*

         * Envia o e-mail de confirmação somente depois que o agendamento

         * foi efetivamente salvo. O envio é realizado pela fila.

         */

        EnviarReservaSalaEmailJob::dispatch(

            $solicitacao->id,

            'agendamento'

        );



        /*

         * Notifica o solicitante somente depois que o agendamento

         * foi efetivamente salvo.

         */

        if (!empty($solicitacao->idusuario)) {

            app(NotificacaoSistemaService::class)->criar(

                usuarioId: (int) $solicitacao->idusuario,

                modulo: 'reserva_salas',

                tipo: 'reserva_agendada',

                titulo: 'Reserva de sala agendada',

                mensagem: 'Sua solicitação de reserva de sala #' . $solicitacao->id . ' foi agendada.',

                url: route('reserva-salas.show', $solicitacao->id),

                registroId: (int) $solicitacao->id,

                usuarioOrigemId: auth()->id()

            );

        }



        return redirect()

            ->route(

                'reserva-salas.admin.show',

                $solicitacao->id

            )

            ->with(

                'success',

                'Reserva agendada com sucesso.'

            );

    }





    /**

     * Cancela uma solicitação.

     */

    public function cancelar(Request $request, $id)

    {

        $solicitacao = ReservaSala::findOrFail($id);



        /*

         * O administrador pode cancelar a qualquer momento.

         *

         * Tanto pré-solicitações quanto reservas agendadas

         * podem ser canceladas pelo administrador.

         */

        if (!in_array($solicitacao->status, [

            'pre_solicitada',

            'agendado',

        ], true)) {

            return redirect()

                ->route(

                    'reserva-salas.admin.show',

                    $solicitacao->id

                )

                ->with(

                    'error',

                    'Esta solicitação não pode ser cancelada.'

                );

        }



        $dados = $request->validate([

            'motivo_cancelamento' => [

                'required',

                'string',

                'max:1000',

            ],

        ]);



        $solicitacao->status = 'cancelada';

        $solicitacao->idadministrador = auth()->id();

        $solicitacao->data_cancelamento = now();

        $solicitacao->motivo_cancelamento =

            $dados['motivo_cancelamento'];



        $solicitacao->save();



        return redirect()

            ->route(

                'reserva-salas.admin.agendados'

            )

            ->with(

                'success',

                'Solicitação cancelada com sucesso.'

            );

    }


    /**
     * Valida o intervalo do Relatório de Agendamentos.
     * Aceita datas passadas e futuras, sem modificar os valores informados.
     */
    private function validarPeriodoRelatorioAgendamentos(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make(
            $request->query(),
            [
                'data_inicial' => ['nullable', 'date_format:Y-m-d'],
                'data_final' => ['nullable', 'date_format:Y-m-d'],
            ],
            [
                'data_inicial.date_format' => 'Informe uma data inicial válida.',
                'data_final.date_format' => 'Informe uma data final válida.',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->query())
                ->withErrors($validator);
        }

        if ($request->filled('data_inicial') && $request->filled('data_final')) {
            $dataInicial = \Carbon\Carbon::createFromFormat('!Y-m-d', $request->query('data_inicial'));
            $dataFinal = \Carbon\Carbon::createFromFormat('!Y-m-d', $request->query('data_final'));

            if ($dataFinal->lt($dataInicial)) {
                return redirect()->back()
                    ->withInput($request->query())
                    ->withErrors([
                        'periodo' => 'A data final deve ser igual ou posterior à data inicial.',
                    ]);
            }

            if ($dataFinal->gt($dataInicial->copy()->addMonthsNoOverflow(3))) {
                return redirect()->back()
                    ->withInput($request->query())
                    ->withErrors([
                        'periodo' => 'O período informado ultrapassa o limite permitido de 3 meses. Ajuste as datas para continuar.',
                    ]);
            }
        }

        return null;
    }

}
