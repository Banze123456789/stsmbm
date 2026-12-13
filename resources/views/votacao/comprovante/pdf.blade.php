<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Comprovante de Votação</title>

    <style>

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 35px;
        }

        .cabecalho {
            text-align: center;
            border-bottom: 3px solid #28a745;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .cabecalho h1 {
            margin: 0;
            font-size: 24px;
        }

        .cabecalho h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
            font-weight: normal;
        }

        .titulo {
            background: #28a745;
            color: #FFF;
            text-align: center;
            padding: 10px;
            font-size: 20px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border: 1px solid #DDD;
        }

        .label {
            background: #f5f5f5;
            font-weight: bold;
            width: 35%;
        }

        .alerta {
            margin-top: 30px;
            padding: 15px;
            background: #eef8ee;
            border-left: 6px solid #28a745;
            font-size: 13px;
        }

        .rodape {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 11px;
            color: #777;
        }

        .codigo {
            margin-top: 30px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }

    </style>

</head>


<body>

    @php

        $quantidadeUnidadesPermitidas = $voto->evento
            ? $voto->evento->unidadesPermitidas()->count()
            : 0;

        // Sem restrição de unidade ou com várias unidades permitidas,
        // o comprovante deve identificar a unidade do eleitor.
        $votacaoMultiunidade = $quantidadeUnidadesPermitidas !== 1;

        if ($votacaoMultiunidade) {
            $unidade = $voto->usuario->unidade->unidade ?? null;
        } else {
            $unidade = $voto->candidato->unidade
                ?? $voto->usuario->unidade->unidade
                ?? null;
        }

    @endphp


    <div class="cabecalho">

        <h1>
            PREFEITURA MUNICIPAL DE SÃO PAULO
        </h1>

        <h2>
            Secretaria Municipal da Saúde
        </h2>

        <h3>
            Sistema Eletrônico de Votação
        </h3>

    </div>


    <div class="titulo">

        COMPROVANTE DE VOTAÇÃO

    </div>


    <table>

        <tr>

            <td class="label">
                Evento
            </td>

            <td>
                {{ $voto->evento->titulo }}
            </td>

        </tr>


        <tr>

            <td class="label">
                Protocolo
            </td>

            <td>
                {{ $voto->protocolo }}
            </td>

        </tr>


        <tr>

            <td class="label">
                Eleitor
            </td>

            <td>
                {{ $voto->usuario->nome }}
            </td>

        </tr>


        <tr>

            <td class="label">
                CPF
            </td>

            <td>
                {{ $voto->comprovante->cpf }}
            </td>

        </tr>


        <tr>

            <td class="label">
                Data/Hora do voto
            </td>

            <td>
                {{ $voto->created_at->format('d/m/Y H:i:s') }}
            </td>

        </tr>


        <tr>

            <td class="label">
                Unidade
            </td>

            <td>
                {{ $unidade ?? '-' }}
            </td>

        </tr>


        <tr>

            <td class="label">
                IP do voto
            </td>

            <td>
                {{ $voto->ip }}
            </td>

        </tr>

    </table>


    <div class="codigo">

        Código de validação

        <br>
        <br>

        {{ $voto->protocolo }}

    </div>


    <div class="alerta">

        Este documento comprova que o voto foi registrado com sucesso
        no Sistema Eletrônico de Votação.

        <br>
        <br>

        O conteúdo do voto é sigiloso. Este comprovante apenas registra
        que o eleitor participou da votação.

    </div>


    <div class="rodape">

        Documento gerado automaticamente em

        {{ now()->format('d/m/Y H:i:s') }}

    </div>

</body>

</html>