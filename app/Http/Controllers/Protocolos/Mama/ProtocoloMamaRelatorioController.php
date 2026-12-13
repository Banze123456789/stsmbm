<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Mama\ProtocoloMamaAcompanhamento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class ProtocoloMamaRelatorioController extends Controller
{
    /**
     * Retorna somente os registros que efetivamente receberam alta.
     *
     * Inativações administrativas (óbito, desistência, cadastro equivocado,
     * mudança de município e outros) ficam fora do relatório.
     *
     * A mesma consulta alimenta a tela e o Excel para evitar divergência.
     */
    private function obterAltas(?string $dataInicio = null, ?string $dataFim = null)
    {
        $idUnidade = Auth::user()?->idunidade;

        $acompanhamentos = ProtocoloMamaAcompanhamento::with([
            'paciente',
            'medicoSolicitante',
        ])
            ->where('unidades_id', $idUnidade)
            ->where('ativo', false)
            ->where(function ($query) {
                $query->whereNull('motivo_inativacao')
                    ->orWhere('motivo_inativacao', '');
            })
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('status', 'NEGATIVO')
                        ->whereNotNull('descrever_resultado')
                        ->where('descrever_resultado', '<>', '');
                })
                    ->orWhereIn('situacao', [
                        'resolvido',
                        'acompanhamento_mastologista',
                    ])
                    ->orWhere(function ($q) {
                        $q->where('encaminhado_onco', 'sim')
                            ->whereNotNull('data_consulta_oncologista')
                            ->whereNotNull('local_agendamento_onco')
                            ->where('local_agendamento_onco', '<>', '');
                    });
            })
            ->when($dataInicio, function ($query) use ($dataInicio) {
                $query->whereDate('data_inicio', '>=', $dataInicio);
            })
            ->when($dataFim, function ($query) use ($dataFim) {
                $query->whereDate('data_inicio', '<=', $dataFim);
            })
            ->orderByDesc('data_inicio')
            ->orderByDesc('id')
            ->get();

        $idsPacientes = $acompanhamentos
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

        /*
         * Os quatro campos finais do Excel (Tratamento, Desfecho,
         * Realizado contato e Observações) devem refletir o atendimento
         * da Assistente Social quando existir.
         *
         * O vínculo é pelo protocolo_mama_acompanhamento_id.
         * Não dependemos de uma relação no Model do Acompanhamento:
         * buscamos diretamente a tabela para manter este relatório
         * independente do restante do módulo.
         */
        $idsAcompanhamentos = $acompanhamentos
            ->pluck('id')
            ->filter()
            ->unique()
            ->values();

        $assistentesSociais = $idsAcompanhamentos->isEmpty()
            ? collect()
            : DB::table('protocolo_mama_assistente_social')
                ->whereIn(
                    'protocolo_mama_acompanhamento_id',
                    $idsAcompanhamentos
                )
                ->get()
                ->keyBy('protocolo_mama_acompanhamento_id');

        $acompanhamentos->each(function ($acompanhamento) use (
            $cnsIndexados,
            $assistentesSociais
        ) {
            $acompanhamento->setAttribute(
                'cns_relatorio',
                $cnsIndexados->get($acompanhamento->idpaciente, '')
            );

            $assistenteSocial = $assistentesSociais->get($acompanhamento->id);

            $acompanhamento->setAttribute(
                'tratamento_relatorio',
                $assistenteSocial?->tratamento ?? $acompanhamento->tratamento ?? ''
            );

            $acompanhamento->setAttribute(
                'desfecho_relatorio',
                $assistenteSocial?->desfecho ?? $acompanhamento->desfecho ?? ''
            );

            $acompanhamento->setAttribute(
                'realizado_contato_relatorio',
                $assistenteSocial?->realizado_contato
                    ?? $acompanhamento->realizado_contato
                    ?? ''
            );

            $acompanhamento->setAttribute(
                'observacoes_relatorio',
                $assistenteSocial?->observacoes ?? $acompanhamento->observacoes ?? ''
            );

            $acompanhamento->setAttribute(
                'tipo_alta',
                $this->identificarTipoAlta($acompanhamento)
            );
        });

        return $acompanhamentos;
    }

    /**
     * Identifica o motivo da alta seguindo a ordem efetivamente usada
     * pelo fluxo de salvamento do Protocolo de Mama.
     */
    private function identificarTipoAlta($acompanhamento): string
    {
        if (
            trim((string) ($acompanhamento->status ?? '')) === 'NEGATIVO'
            && trim((string) ($acompanhamento->descrever_resultado ?? '')) !== ''
        ) {
            return 'Exame negativo';
        }

        if (($acompanhamento->situacao ?? null) === 'resolvido') {
            return 'Situação resolvida';
        }

        if (($acompanhamento->situacao ?? null) === 'acompanhamento_mastologista') {
            return 'Acompanhamento com Mastologista';
        }

        if (
            ($acompanhamento->encaminhado_onco ?? null) === 'sim'
            && !empty($acompanhamento->data_consulta_oncologista)
            && trim((string) ($acompanhamento->local_agendamento_onco ?? '')) !== ''
        ) {
            return 'Encaminhamento para Oncologia';
        }

        return 'Alta não identificada';
    }

    private function dataFormatada($data): string
    {
        if (empty($data)) {
            return '';
        }

        try {
            return Carbon::parse($data)->format('d/m/Y');
        } catch (\Throwable $e) {
            return '';
        }
    }

    private function texto($valor): string
    {
        return trim((string) ($valor ?? ''));
    }

    /**
     * Tela exclusiva de Altas do Protocolo de Mama.
     */
    public function index(Request $request)
    {
        $dados = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $dataInicio = $dados['data_inicio'] ?? null;
        $dataFim = $dados['data_fim'] ?? null;

        $altas = $this->obterAltas($dataInicio, $dataFim);

        return view(
            'protocolos.mama.relatorios.relatorio_alta.index',
            [
                'altas' => $altas,
                'totalAltas' => $altas->count(),
                'dataInicioFiltro' => $dataInicio,
                'dataFimFiltro' => $dataFim,
            ]
        );
    }

    /**
     * Excel da tela de Altas.
     *
     * A fonte dos dados é exatamente a mesma utilizada pelo index().
     */
    /**
     * Excel da tela de Altas.
     *
     * Usa exatamente a mesma matriz visual do Excel do Acompanhamento.
     * A única diferença é a fonte dos registros: somente as altas
     * retornadas por obterAltas(), respeitando o filtro de data.
     */
    public function exportarAltasExcel(Request $request)
    {
        $dados = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $dataInicio = $dados['data_inicio'] ?? null;
        $dataFim = $dados['data_fim'] ?? null;

        $altas = $this->obterAltas($dataInicio, $dataFim);

        if (!class_exists(ZipArchive::class)) {
            abort(
                500,
                'A extensão ZIP do PHP é necessária para gerar o Excel das altas do Protocolo de Mama.'
            );
        }

        $arquivoTemporario = tempnam(
            sys_get_temp_dir(),
            'protocolo_mama_altas_'
        );

        if ($arquivoTemporario === false) {
            abort(500, 'Não foi possível preparar o arquivo Excel das altas.');
        }

        $zip = null;

        try {
            /*
             * Reaproveita a mesma matriz oficial já existente no
             * ProtocoloMamaController, sem duplicar o conteúdo base64
             * de mais de 300 KB neste controller.
             */
            $reflection = new \ReflectionClass(ProtocoloMamaController::class);
            $constante = $reflection->getReflectionConstant(
                'MODELO_EXCEL_MAMA_GZIP_BASE64'
            );

            if ($constante === false) {
                throw new \RuntimeException(
                    'A matriz oficial do Excel do Protocolo de Mama não foi encontrada.'
                );
            }

            $conteudoModelo = base64_decode(
                $constante->getValue(),
                true
            );

            if ($conteudoModelo === false) {
                throw new \RuntimeException(
                    'Não foi possível decodificar o modelo interno do Excel.'
                );
            }

            $conteudoModelo = gzdecode($conteudoModelo);

            if ($conteudoModelo === false) {
                throw new \RuntimeException(
                    'Não foi possível descompactar o modelo interno do Excel.'
                );
            }

            file_put_contents($arquivoTemporario, $conteudoModelo);

            $zip = new \ZipArchive();

            if ($zip->open($arquivoTemporario) !== true) {
                throw new \RuntimeException(
                    'Não foi possível abrir a matriz do Excel.'
                );
            }

            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');

            if ($sheetXml === false) {
                throw new \RuntimeException(
                    'A aba MONITORAMENTO da matriz do Excel não foi encontrada.'
                );
            }

            $dom = new \DOMDocument('1.0', 'UTF-8');
            $dom->preserveWhiteSpace = false;
            $dom->formatOutput = false;

            if (!$dom->loadXML($sheetXml)) {
                throw new \RuntimeException(
                    'Não foi possível ler a matriz da aba MONITORAMENTO.'
                );
            }

            $xpath = new \DOMXPath($dom);
            $rows = $xpath->query(
                '//*[local-name()="sheetData"]/*[local-name()="row"]'
            );

            $templateRows = [];

            foreach ($rows as $row) {
                $numero = (int) $row->getAttribute('r');

                if ($numero >= 12) {
                    $templateRows[$numero] = $row;
                }
            }

            $maxLinhaModelo = $templateRows
                ? max(array_keys($templateRows))
                : 863;

            $textoXml = static function ($valor) {
                $valor = (string) ($valor ?? '');

                if ($valor === '') {
                    return null;
                }

                return htmlspecialchars(
                    $valor,
                    ENT_XML1 | ENT_COMPAT,
                    'UTF-8'
                );
            };

            $limparCelula = static function (\DOMElement $cell) {
                while ($cell->firstChild) {
                    $cell->removeChild($cell->firstChild);
                }

                $cell->removeAttribute('t');
            };

            $gravarTexto = static function (
                \DOMDocument $dom,
                \DOMElement $cell,
                $valor
            ) use ($limparCelula, $textoXml) {
                $limparCelula($cell);

                $valor = $textoXml($valor);

                if ($valor === null) {
                    return;
                }

                $cell->setAttribute('t', 'inlineStr');

                $is = $dom->createElementNS(
                    'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                    'is'
                );

                $t = $dom->createElementNS(
                    'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                    't'
                );

                $textoOriginal = html_entity_decode(
                    $valor,
                    ENT_XML1 | ENT_COMPAT,
                    'UTF-8'
                );

                if (preg_match('/^\s|\s$/u', $textoOriginal)) {
                    $t->setAttribute('xml:space', 'preserve');
                }

                $t->appendChild(
                    $dom->createTextNode($textoOriginal)
                );

                $is->appendChild($t);
                $cell->appendChild($is);
            };

            $gravarNumero = static function (
                \DOMDocument $dom,
                \DOMElement $cell,
                $valor
            ) use ($limparCelula) {
                $limparCelula($cell);

                if ($valor === null || $valor === '') {
                    return;
                }

                $v = $dom->createElementNS(
                    'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                    'v'
                );

                $v->appendChild(
                    $dom->createTextNode((string) $valor)
                );

                $cell->appendChild($v);
            };

            $obterCelula = static function (
                \DOMDocument $dom,
                \DOMElement $row,
                int $coluna
            ) {
                $letra = '';
                $numero = $coluna;

                while ($numero > 0) {
                    $resto = ($numero - 1) % 26;
                    $letra = chr(65 + $resto) . $letra;
                    $numero = intdiv($numero - 1, 26);
                }

                $referencia = $letra . $row->getAttribute('r');

                foreach ($row->childNodes as $child) {
                    if (
                        $child instanceof \DOMElement
                        && $child->localName === 'c'
                        && $child->getAttribute('r') === $referencia
                    ) {
                        return $child;
                    }
                }

                $cell = $dom->createElementNS(
                    'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                    'c'
                );

                $cell->setAttribute('r', $referencia);
                $row->appendChild($cell);

                return $cell;
            };

            $obterLinha = static function (
                \DOMDocument $dom,
                \DOMElement $sheetData,
                int $numeroLinha
            ) use ($templateRows, $maxLinhaModelo) {
                foreach ($sheetData->childNodes as $child) {
                    if (
                        $child instanceof \DOMElement
                        && $child->localName === 'row'
                        && (int) $child->getAttribute('r') === $numeroLinha
                    ) {
                        return $child;
                    }
                }

                $modelo = $templateRows[$maxLinhaModelo] ?? null;

                if (!$modelo) {
                    $row = $dom->createElementNS(
                        'http://schemas.openxmlformats.org/spreadsheetml/2006/main',
                        'row'
                    );

                    $row->setAttribute('r', (string) $numeroLinha);
                    $sheetData->appendChild($row);

                    return $row;
                }

                $row = $modelo->cloneNode(true);
                $row->setAttribute('r', (string) $numeroLinha);

                foreach ($row->childNodes as $child) {
                    if ($child instanceof \DOMElement && $child->localName === 'c') {
                        $referencia = $child->getAttribute('r');

                        if ($referencia !== '') {
                            $letras = preg_replace('/[0-9]+$/', '', $referencia);
                            $child->setAttribute('r', $letras . $numeroLinha);
                        }
                    }
                }

                $inserido = false;

                foreach ($sheetData->childNodes as $child) {
                    if (
                        $child instanceof \DOMElement
                        && $child->localName === 'row'
                        && (int) $child->getAttribute('r') > $numeroLinha
                    ) {
                        $sheetData->insertBefore($row, $child);
                        $inserido = true;
                        break;
                    }
                }

                if (!$inserido) {
                    $sheetData->appendChild($row);
                }

                return $row;
            };

            $sheetData = $xpath->query(
                '//*[local-name()="sheetData"]'
            )->item(0);

            if (!$sheetData instanceof \DOMElement) {
                throw new \RuntimeException(
                    'A estrutura de dados da aba MONITORAMENTO não foi encontrada.'
                );
            }

            /*
             * Mantém exatamente a estrutura do Excel original:
             * 24 colunas, mesmas linhas, estilos e formatação.
             */
            foreach ($sheetData->childNodes as $child) {
                if (!$child instanceof \DOMElement || $child->localName !== 'row') {
                    continue;
                }

                $numero = (int) $child->getAttribute('r');

                if ($numero < 12) {
                    continue;
                }

                for ($coluna = 1; $coluna <= 24; $coluna++) {
                    $cell = $obterCelula($dom, $child, $coluna);
                    $limparCelula($cell);
                }
            }

            $calcularDias = static function ($inicio, $fim) {
                if (empty($inicio) || empty($fim)) {
                    return null;
                }

                try {
                    return Carbon::parse($inicio)->startOfDay()->diffInDays(
                        Carbon::parse($fim)->startOfDay()
                    );
                } catch (\Throwable $e) {
                    return null;
                }
            };

            $linha = 12;

            foreach ($altas as $acompanhamento) {
                $paciente = $acompanhamento->paciente;

                $cns = trim((string) ($paciente?->cartaosus ?? ''));

                if ($cns === '') {
                    $cns = trim((string) ($acompanhamento->cns_relatorio ?? ''));
                }

                $tempoRealizacao = $calcularDias(
                    $acompanhamento->data_solicitacao_biopsia,
                    $acompanhamento->data_realizacao_biopsia
                );

                $tempoResultado = $calcularDias(
                    $acompanhamento->data_realizacao_biopsia,
                    $acompanhamento->data_resultado_biopsia
                );

                $tempoMasto = $calcularDias(
                    $acompanhamento->data_resultado_biopsia,
                    $acompanhamento->data_consulta_masto
                );

                $tempoOnco = $calcularDias(
                    $acompanhamento->data_consulta_masto,
                    $acompanhamento->data_consulta_oncologista
                );

                $encaminhadoOnco = match ($acompanhamento->encaminhado_onco) {
                    'sim' => 'SIM',
                    'nao' => 'NÃO',
                    default => '',
                };

                $dadosExcel = [
                    1 => null,
                    2 => null,
                    3 => $acompanhamento->exames ?? '',
                    4 => $acompanhamento->data_solicitacao_biopsia,
                    5 => $acompanhamento->data_realizacao_biopsia,
                    6 => $tempoRealizacao,
                    7 => $paciente?->paciente ?? '',
                    8 => $paciente?->datanascimento,
                    9 => $cns,
                    10 => $acompanhamento->mamografia_birads ?? '',
                    11 => $acompanhamento->data_resultado_biopsia,
                    12 => $tempoResultado,
                    13 => $acompanhamento->descrever_resultado ?? '',
                    14 => $acompanhamento->data_consulta_masto,
                    15 => $tempoMasto,
                    16 => $acompanhamento->status ?? '',
                    17 => $encaminhadoOnco,
                    18 => $acompanhamento->data_consulta_oncologista,
                    19 => $acompanhamento->local_agendamento_onco ?? '',
                    20 => $tempoOnco,
                    21 => $acompanhamento->tratamento_relatorio ?? '',
                    22 => $acompanhamento->desfecho_relatorio ?? '',
                    23 => $acompanhamento->realizado_contato_relatorio ?? '',
                    24 => $acompanhamento->observacoes_relatorio ?? '',
                ];

                $row = $obterLinha($dom, $sheetData, $linha);

                $mes = null;
                $ano = null;

                if (!empty($acompanhamento->data_inicio)) {
                    try {
                        $dataReferencia = Carbon::parse($acompanhamento->data_inicio);
                        $mes = $dataReferencia->month;
                        $ano = $dataReferencia->year;
                    } catch (\Throwable $e) {
                        $mes = null;
                        $ano = null;
                    }
                }

                $gravarNumero(
                    $dom,
                    $obterCelula($dom, $row, 1),
                    $mes
                );

                $gravarNumero(
                    $dom,
                    $obterCelula($dom, $row, 2),
                    $ano
                );

                foreach ($dadosExcel as $coluna => $valor) {
                    $cell = $obterCelula($dom, $row, $coluna);

                    if (in_array($coluna, [4, 5, 8, 11, 14, 18], true)) {
                        /*
                         * As datas devem sair exatamente do valor armazenado
                         * no registro do banco. Gravamos a data como texto
                         * formatado para evitar que o Excel interprete o
                         * valor serial de forma diferente ou deixe a célula
                         * aparentemente vazia por causa do formato da matriz.
                         */
                        $dataFormatada = '';

                        if (!empty($valor)) {
                            try {
                                $dataFormatada = Carbon::parse($valor)->format('d/m/Y');
                            } catch (\Throwable $e) {
                                $dataFormatada = '';
                            }
                        }

                        $gravarTexto($dom, $cell, $dataFormatada);

                        continue;
                    }

                    if (in_array($coluna, [6, 12, 15, 20], true)) {
                        if ($valor === null || $valor === '') {
                            $limparCelula($cell);
                        } else {
                            $gravarNumero($dom, $cell, $valor);
                        }

                        continue;
                    }

                    $gravarTexto($dom, $cell, $valor);
                }

                $linha++;
            }

            $zip->addFromString(
                'xl/worksheets/sheet1.xml',
                $dom->saveXML()
            );

            /*
             * O relatório de altas deve conter somente a aba MONITORAMENTO.
             * Mantém a primeira aba e remove as demais abas do modelo, sem
             * alterar a estrutura visual da planilha que será exportada.
             */
            $workbookXml = $zip->getFromName('xl/workbook.xml');
            $workbookRelsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
            $abasRemovidas = [];

            if ($workbookXml === false || $workbookRelsXml === false) {
                throw new \RuntimeException(
                    'Não foi possível ler a estrutura de abas do modelo Excel.'
                );
            }

            $workbookDom = new \DOMDocument('1.0', 'UTF-8');
            $workbookDom->preserveWhiteSpace = false;

            $relsDomAbas = new \DOMDocument('1.0', 'UTF-8');
            $relsDomAbas->preserveWhiteSpace = false;

            if (
                !$workbookDom->loadXML($workbookXml)
                || !$relsDomAbas->loadXML($workbookRelsXml)
            ) {
                throw new \RuntimeException(
                    'Não foi possível interpretar a estrutura de abas do modelo Excel.'
                );
            }

            $workbookXpath = new \DOMXPath($workbookDom);
            $relsXpathAbas = new \DOMXPath($relsDomAbas);
            $abas = $workbookXpath->query('//*[local-name()="sheets"]/*[local-name()="sheet"]');
            $relacionamentoMonitoramento = null;

            foreach ($abas as $aba) {
                if (strtoupper(trim($aba->getAttribute('name'))) === 'MONITORAMENTO') {
                    $relacionamentoMonitoramento = $aba->getAttributeNS(
                        'http://schemas.openxmlformats.org/officeDocument/2006/relationships',
                        'id'
                    );
                    continue;
                }

                $aba->parentNode->removeChild($aba);
            }

            if (!$relacionamentoMonitoramento) {
                throw new \RuntimeException(
                    'A aba MONITORAMENTO não foi encontrada no modelo Excel.'
                );
            }

            $relacionamentosAbas = $relsXpathAbas->query('//*[local-name()="Relationship"]');

            foreach ($relacionamentosAbas as $relacionamento) {
                $tipo = $relacionamento->getAttribute('Type');
                $id = $relacionamento->getAttribute('Id');
                $destino = $relacionamento->getAttribute('Target');

                if (!str_ends_with($tipo, '/worksheet')) {
                    continue;
                }

                if ($id === $relacionamentoMonitoramento) {
                    continue;
                }

                $caminhoAba = ltrim(str_replace('\\', '/', $destino), '/');
                if (!str_starts_with($caminhoAba, 'xl/')) {
                    $caminhoAba = 'xl/' . $caminhoAba;
                }

                $abasRemovidas[] = $caminhoAba;
                $zip->deleteName($caminhoAba);
                $nomeAba = basename($caminhoAba);
                $zip->deleteName('xl/worksheets/_rels/' . $nomeAba . '.rels');
                $relacionamento->parentNode->removeChild($relacionamento);
            }

            $zip->addFromString('xl/workbook.xml', $workbookDom->saveXML());
            $zip->addFromString('xl/_rels/workbook.xml.rels', $relsDomAbas->saveXML());

            $contentTypesAbas = $zip->getFromName('[Content_Types].xml');

            if ($contentTypesAbas !== false) {
                $contentTypesDomAbas = new \DOMDocument('1.0', 'UTF-8');
                $contentTypesDomAbas->preserveWhiteSpace = false;

                if ($contentTypesDomAbas->loadXML($contentTypesAbas)) {
                    $contentTypesXpathAbas = new \DOMXPath($contentTypesDomAbas);
                    $overridesAbas = $contentTypesXpathAbas->query('//*[local-name()="Override"]');

                    foreach ($overridesAbas as $overrideAba) {
                        $parte = ltrim($overrideAba->getAttribute('PartName'), '/');

                        if (
                            str_starts_with($parte, 'xl/worksheets/')
                            && $parte !== 'xl/worksheets/sheet1.xml'
                        ) {
                            $overrideAba->parentNode->removeChild($overrideAba);
                        }
                    }

                    $zip->addFromString(
                        '[Content_Types].xml',
                        $contentTypesDomAbas->saveXML()
                    );
                }
            }

            /*
             * A matriz oficial do Excel possui o arquivo calcChain.xml.
             * Essa lista registra células que originalmente continham
             * fórmulas. Como este relatório limpa/regrava as linhas da
             * matriz e transforma essas células em valores, a cadeia de
             * cálculo original deixa de corresponder ao conteúdo da aba.
             *
             * Se ela for mantida, o Excel abre o arquivo e informa:
             * "Registros Removidos: Fórmula de parte de /xl/calcChain.xml".
             *
             * calcChain.xml é opcional no formato XLSX. Portanto, removemos
             * o arquivo e suas referências do pacote, deixando o Excel
             * recalcular normalmente sem precisar fazer reparo no arquivo.
             */
            $zip->deleteName('xl/calcChain.xml');

            $workbookRels = $zip->getFromName('xl/_rels/workbook.xml.rels');

            if ($workbookRels !== false) {
                $relsDom = new \DOMDocument('1.0', 'UTF-8');
                $relsDom->preserveWhiteSpace = false;

                if ($relsDom->loadXML($workbookRels)) {
                    $relsXpath = new \DOMXPath($relsDom);
                    $rels = $relsXpath->query(
                        '//*[local-name()="Relationship"]'
                    );

                    foreach ($rels as $rel) {
                        $type = $rel->getAttribute('Type');
                        $target = $rel->getAttribute('Target');

                        if (
                            str_ends_with($type, '/calcChain')
                            || str_ends_with(strtolower($target), 'calcchain.xml')
                        ) {
                            $rel->parentNode->removeChild($rel);
                        }
                    }

                    $zip->addFromString(
                        'xl/_rels/workbook.xml.rels',
                        $relsDom->saveXML()
                    );
                }
            }

            $contentTypes = $zip->getFromName('[Content_Types].xml');

            if ($contentTypes !== false) {
                $typesDom = new \DOMDocument('1.0', 'UTF-8');
                $typesDom->preserveWhiteSpace = false;

                if ($typesDom->loadXML($contentTypes)) {
                    $typesXpath = new \DOMXPath($typesDom);
                    $overrides = $typesXpath->query(
                        '//*[local-name()="Override"]'
                    );

                    foreach ($overrides as $override) {
                        $partName = $override->getAttribute('PartName');

                        if (
                            strtolower($partName) === '/xl/calcchain.xml'
                        ) {
                            $override->parentNode->removeChild($override);
                        }
                    }

                    $zip->addFromString(
                        '[Content_Types].xml',
                        $typesDom->saveXML()
                    );
                }
            }

            $zip->close();
            $zip = null;

            $nomeArquivo =
                'Protocolo_Mama_Altas_'
                . now()->format('Y-m-d_H-i-s')
                . '.xlsx';

            return response()
                ->download(
                    $arquivoTemporario,
                    $nomeArquivo,
                    [
                        'Content-Type' =>
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]
                )
                ->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            if ($zip instanceof \ZipArchive) {
                $zip->close();
            }

            if (is_file($arquivoTemporario)) {
                @unlink($arquivoTemporario);
            }

            report($e);

            abort(
                500,
                'Não foi possível gerar o Excel das altas do Protocolo de Mama.'
            );
        }
    }

    private function gerarXlsx(array $linhas): string
    {
        $arquivo = tempnam(sys_get_temp_dir(), 'mama_altas_');

        if ($arquivo === false) {
            abort(500, 'Não foi possível preparar o arquivo Excel das altas.');
        }

        $zip = new ZipArchive();

        if ($zip->open($arquivo, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Não foi possível criar o arquivo Excel das altas.');
        }

        $sheetRows = '';

        foreach ($linhas as $rowNumber => $linha) {
            $excelRow = $rowNumber + 1;
            $sheetRows .= '<row r="' . $excelRow . '">';

            foreach ($linha as $columnIndex => $valor) {
                $cellRef = $this->excelColumn($columnIndex + 1) . $excelRow;
                $valor = $this->xmlEscape($valor);

                $sheetRows .= '<c r="' . $cellRef . '" t="inlineStr">'
                    . '<is><t xml:space="preserve">'
                    . $valor
                    . '</t></is></c>';
            }

            $sheetRows .= '</row>';
        }

        $headers = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="ALTAS" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetData>' . $sheetRows . '</sheetData>'
            . '</worksheet>';

        $zip->addFromString('[Content_Types].xml', $headers);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        return $arquivo;
    }

    private function excelColumn(int $number): string
    {
        $column = '';

        while ($number > 0) {
            $remainder = ($number - 1) % 26;
            $column = chr(65 + $remainder) . $column;
            $number = intdiv($number - 1, 26);
        }

        return $column;
    }

    private function xmlEscape($valor): string
    {
        return htmlspecialchars(
            (string) ($valor ?? ''),
            ENT_XML1 | ENT_COMPAT,
            'UTF-8'
        );
    }
}
