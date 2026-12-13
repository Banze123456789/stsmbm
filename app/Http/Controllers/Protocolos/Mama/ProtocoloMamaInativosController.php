<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Mama\ProtocoloMamaAcompanhamento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class ProtocoloMamaInativosController extends Controller
{
    /**
     * Retorna somente os registros realmente inativados pelo fluxo
     * de inativação administrativa do Protocolo de Mama.
     *
     * Registros de alta não entram porque não possuem motivo_inativacao.
     */
    private function obterInativos()
    {
        $idUnidade = Auth::user()?->idunidade;

        $inativos = ProtocoloMamaAcompanhamento::with([
            'paciente',
        ])
            ->where('unidades_id', $idUnidade)
            ->where('ativo', false)
            ->whereNotNull('motivo_inativacao')
            ->where('motivo_inativacao', '<>', '')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $idsPacientes = $inativos
            ->pluck('idpaciente')
            ->filter()
            ->unique()
            ->values();

        $cnsIndexados = $idsPacientes->isEmpty()
            ? collect()
            : DB::table('pacientes_identificadores')
                ->whereIn('idpaciente', $idsPacientes)
                ->where('tipo', 'CNS')
                ->orderByDesc('principal')
                ->orderBy('id')
                ->get()
                ->groupBy('idpaciente')
                ->map(function ($itens) {
                    return trim((string) ($itens->first()->valor ?? ''));
                });

        $idsUnidades = $inativos
            ->map(fn ($item) => $item->paciente?->idunidade)
            ->filter()
            ->unique()
            ->values();

        $unidadesIndexadas = $idsUnidades->isEmpty()
            ? collect()
            : DB::table('unidades')
                ->whereIn('idunidade', $idsUnidades)
                ->get(['idunidade', 'unidade'])
                ->keyBy('idunidade');

        $inativos->each(function ($inativo) use (
            $cnsIndexados,
            $unidadesIndexadas
        ) {
            $paciente = $inativo->paciente;

            $cns = trim((string) ($paciente?->cartaosus ?? ''));

            if ($cns === '') {
                $cns = trim((string) ($cnsIndexados->get(
                    $inativo->idpaciente
                ) ?? ''));
            }

            $idUnidadeReferencia = $paciente?->idunidade;
            $unidadeReferencia = $unidadesIndexadas->get(
                $idUnidadeReferencia
            );

            $inativo->setAttribute('cns_relatorio', $cns);
            $inativo->setAttribute(
                'nome_unidade_referencia',
                $unidadeReferencia?->unidade ?? '-'
            );
        });

        return $inativos;
    }

    /**
     * Exibe a listagem de pacientes inativos.
     */
    public function index()
    {
        $inativos = $this->obterInativos();

        return view(
            'protocolos.mama.relatorios.relatorio_inativos.index',
            [
                'inativos' => $inativos,
                'totalInativos' => $inativos->count(),
            ]
        );
    }

    /**
     * Exporta os inativos para um Excel simples, com os dados do relatório.
     */
    public function exportarExcel()
    {
        $inativos = $this->obterInativos();

        if (!class_exists(ZipArchive::class)) {
            abort(
                500,
                'A extensão ZIP do PHP é necessária para gerar o Excel dos inativos.'
            );
        }

        $arquivoTemporario = tempnam(
            sys_get_temp_dir(),
            'protocolo_mama_inativos_'
        );

        if ($arquivoTemporario === false) {
            abort(500, 'Não foi possível preparar o arquivo Excel dos inativos.');
        }

        $zip = new ZipArchive();

        try {
            if ($zip->open(
                $arquivoTemporario,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true) {
                throw new \RuntimeException(
                    'Não foi possível criar o arquivo Excel dos inativos.'
                );
            }

            $headers = [
                'ID acompanhamento',
                'Paciente',
                'CPF',
                'Cartão SUS',
                'Nascimento',
                'Unidade de referência',
                'Unidade de inserção',
                'Data início',
                'Motivo da inativação',
                'Observação da inativação',
                'Última atualização',
            ];

            $colunaLetra = static function (int $numero): string {
                $letra = '';

                while ($numero > 0) {
                    $resto = ($numero - 1) % 26;
                    $letra = chr(65 + $resto) . $letra;
                    $numero = intdiv($numero - 1, 26);
                }

                return $letra;
            };

            $xml = static function ($valor): string {
                return htmlspecialchars(
                    (string) ($valor ?? ''),
                    ENT_XML1 | ENT_COMPAT,
                    'UTF-8'
                );
            };

            $data = static function ($valor): string {
                if (empty($valor)) {
                    return '';
                }

                try {
                    return Carbon::parse($valor)->format('d/m/Y');
                } catch (\Throwable $e) {
                    return '';
                }
            };

            $linhas = [];
            $linhas[] = $headers;

            foreach ($inativos as $inativo) {
                $paciente = $inativo->paciente;

                $linhas[] = [
                    $inativo->id,
                    $paciente?->paciente ?? '',
                    $paciente?->cpf ?? '',
                    $inativo->cns_relatorio ?? '',
                    $data($paciente?->datanascimento),
                    $inativo->nome_unidade_referencia ?? '-',
                    DB::table('unidades')
                        ->where('idunidade', $inativo->unidades_id)
                        ->value('unidade') ?? '-',
                    $data($inativo->data_inicio),
                    $this->nomeMotivo($inativo->motivo_inativacao),
                    $inativo->observacao_inativacao ?? '',
                    $data($inativo->updated_at),
                ];
            }

            $sheetRows = '';

            foreach ($linhas as $indiceLinha => $linha) {
                $numeroLinha = $indiceLinha + 1;
                $sheetRows .= '<row r="' . $numeroLinha . '">';

                foreach ($linha as $indiceColuna => $valor) {
                    $referencia = $colunaLetra($indiceColuna + 1) . $numeroLinha;
                    $sheetRows .= '<c r="' . $referencia . '" t="inlineStr">'
                        . '<is><t xml:space="preserve">'
                        . $xml($valor)
                        . '</t></is></c>';
                }

                $sheetRows .= '</row>';
            }

            $ultimaLinha = max(1, count($linhas));
            $ultimaColuna = $colunaLetra(count($headers));

            $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
                . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
                . '<sheetFormatPr defaultRowHeight="15"/>'
                . '<cols>'
                . '<col min="1" max="1" width="17" customWidth="1"/>'
                . '<col min="2" max="2" width="32" customWidth="1"/>'
                . '<col min="3" max="4" width="18" customWidth="1"/>'
                . '<col min="5" max="5" width="14" customWidth="1"/>'
                . '<col min="6" max="7" width="28" customWidth="1"/>'
                . '<col min="8" max="8" width="14" customWidth="1"/>'
                . '<col min="9" max="9" width="25" customWidth="1"/>'
                . '<col min="10" max="10" width="45" customWidth="1"/>'
                . '<col min="11" max="11" width="18" customWidth="1"/>'
                . '</cols>'
                . '<sheetData>' . $sheetRows . '</sheetData>'
                . '<autoFilter ref="A1:' . $ultimaColuna . $ultimaLinha . '"/>'
                . '</worksheet>';

            $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<fonts count="2">'
                . '<font><sz val="11"/><name val="Calibri"/></font>'
                . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
                . '</fonts>'
                . '<fills count="2">'
                . '<fill><patternFill patternType="none"/></fill>'
                . '<fill><patternFill patternType="solid"><fgColor rgb="FFE2E8F0"/><bgColor indexed="64"/></patternFill></fill>'
                . '</fills>'
                . '<borders count="1">'
                . '<border><left/><right/><top/><bottom/><diagonal/></border>'
                . '</borders>'
                . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                . '<cellXfs count="2">'
                . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                . '<xf numFmtId="0" fontId="1" fillId="1" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
                . '</cellXfs>'
                . '</styleSheet>';

            $headersXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                . '</Types>';

            $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>';

            $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
                . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<bookViews><workbookView xWindow="0" yWindow="0" windowWidth="24000" windowHeight="12000"/></bookViews>'
                . '<sheets><sheet name="INATIVOS" sheetId="1" r:id="rId1"/></sheets>'
                . '</workbook>';

            $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                . '</Relationships>';

            $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>';

            $zip->addFromString('[Content_Types].xml', $headersXml);
            $zip->addFromString('_rels/.rels', $rootRels);
            $zip->addFromString('xl/workbook.xml', $workbook);
            $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
            $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
            $zip->addFromString('xl/styles.xml', $styles);
            $zip->close();

            $nomeArquivo = 'Protocolo_Mama_Inativos_'
                . now()->format('Y-m-d_H-i-s')
                . '.xlsx';

            return response()
                ->download(
                    $arquivoTemporario,
                    $nomeArquivo,
                    [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]
                )
                ->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            $zip->close();

            if (is_file($arquivoTemporario)) {
                @unlink($arquivoTemporario);
            }

            report($e);

            abort(
                500,
                'Não foi possível gerar o Excel dos inativos do Protocolo de Mama.'
            );
        }
    }

    private function nomeMotivo(?string $motivo): string
    {
        return match ($motivo) {
            'obito' => 'Óbito',
            'desistencia' => 'Desistência',
            'cadastro_equivocado' => 'Cadastro equivocado',
            'mudanca_municipio' => 'Mudança de município',
            'outros' => 'Outros',
            default => $motivo ?: '-',
        };
    }
}
