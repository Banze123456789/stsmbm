<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relação de Papéis Diversos - Lacre {{ $lacre }}</title>
    <style>
        @page { size: A4 landscape; margin: 8mm 8mm 7mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #111; font-family: Arial, Helvetica, sans-serif; font-size: 9px; }
        .toolbar { margin: 0 0 12px; text-align: right; }
        .toolbar button { padding: 8px 14px; border: 0; border-radius: 3px; background: #24345f; color: #fff; cursor: pointer; }
        .cabecalho { width: 100%; height: 31mm; object-fit: fill; display: block; }
        h1 { text-align: center; font-size: 15px; margin: -2mm 0 9mm; font-weight: 700; }
        .identificacao { font-weight: 700; font-size: 9px; line-height: 1.9; margin-bottom: 4mm; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 8px; }
        th, td { border: 1px solid #111; padding: 4px 4px; vertical-align: middle; overflow-wrap: anywhere; }
        th { text-align: center; font-weight: 700; height: 7mm; }
        .remessa { background: #bfbfbf; text-align: center; font-weight: 700; height: 6mm; }
        .col-origem { width: 15.5%; }
        .col-data { width: 7.8%; }
        .col-protocolo { width: 6.7%; }
        .col-item { width: 28.5%; }
        .col-cuidados { width: 35.9%; }
        .assinaturas { margin-top: 4mm; font-size: 9px; font-weight: 700; line-height: 2.55; }
        .devolucao { border: 1px solid #111; height: 14mm; margin-top: 14mm; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 10px; }
        .rodape { width: 100%; height: 19mm; object-fit: fill; display: block; margin-top: 4mm; }
        .sem-quebra { page-break-inside: avoid; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Imprimir relação</button></div>

    <img class="cabecalho" src="{{ asset('assets/img/cejam-cabecalho.png') }}" alt="CEJAM">
    <h1>RELAÇÃO DE PAPÉIS DIVERSOS</h1>

    <div class="identificacao">
        <div>Nº de lacre: {{ $lacre }}</div>
        <div>DE: {{ $nomeOrigem }}</div>
        <div>PARA: {{ mb_strtoupper($nomeDestino, 'UTF-8') }}</div>
    </div>

    <div class="sem-quebra">
        <table>
            <colgroup>
                <col class="col-origem">
                <col class="col-data">
                <col class="col-data">
                <col class="col-protocolo">
                <col class="col-item">
                <col class="col-cuidados">
            </colgroup>
            <thead>
                <tr>
                    <th>ORIGEM</th>
                    <th>DATA CRIAÇÃO</th>
                    <th>DATA ENVIO</th>
                    <th>PROTOCOLO</th>
                    <th>ITEM</th>
                    <th>AOS CUIDADOS</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="6" class="remessa">Nº REMESSA: {{ $numeroRemessa }} / LACRE: {{ $lacre }}</td></tr>
                @foreach($movimentacoes as $movimentacao)
                    @php
                        $protocolo = $movimentacao->protocolo;
                        $itens = $protocolo?->itens ?? collect();
                        $descricaoItens = $itens->map(function ($item) {
                            $nome = data_get($item, 'tipoItem.descricao') ?: data_get($item, 'categoria.nome') ?: 'Item';
                            return trim($nome . (!empty($item->descricao) ? ' ' . $item->descricao : ''));
                        })->filter()->implode('; ');
                    @endphp
                    <tr>
                        <td>{{ $movimentacao->unidadeOrigem->unidade ?? 'CTA R006 SP' }}</td>
                        <td>{{ $protocolo?->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $movimentacao->data_movimentacao?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $protocolo?->numero_protocolo ?? '-' }}</td>
                        <td>{{ $descricaoItens ?: '-' }}</td>
                        <td>{{ $protocolo?->aos_cuidados_de ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="assinaturas">
        <div>Responsável pelo envio:________________________________________________________</div>
        <div>Data de emissão: ___/___/________</div>
        <div>Recebido por:________________________________________________________________</div>
        <div>São Paulo, em: ___/___/________</div>
    </div>

    <div class="devolucao">DEVOLVER PROTOCOLO ASSINADO</div>
    <img class="rodape" src="{{ asset('assets/img/cejam-rodape.png') }}" alt="Rodapé institucional CEJAM">
</body>
</html>
