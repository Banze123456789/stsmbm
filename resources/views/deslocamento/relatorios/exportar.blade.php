<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 10pt; }
        .titulo { font-size: 12pt; font-weight: bold; }
        .subtitulo { font-size: 11pt; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { font-weight: bold; background: #eaeaea; }
    </style>
</head>
<body>
    <table>
        <tr><td colspan="6" class="titulo">CENTRO DE ESTUDOS E PESQUISAS "DR. JOÃO AMORIM"</td></tr>
        <tr><td colspan="6"></td></tr>
        <tr><td colspan="6" class="subtitulo">Deslocamentos</td></tr>
        <tr><td colspan="6">Período: {{ $dataInicio->format('d/m/Y') }} a {{ $dataFim->format('d/m/Y') }}</td></tr>
        <tr><td colspan="6"></td></tr>
        <tr>
            <th>Número do Chamado</th>
            <th>Colaborador</th>
            <th>Tipo</th>
            <th>Origem</th>
            <th>Destino</th>
            <th>Saída</th>
        </tr>
        @foreach($linhas as $linha)
            <tr>
                @foreach($linha as $valor)
                    <td>{{ $valor }}</td>
                @endforeach
            </tr>
        @endforeach
    </table>
</body>
</html>
