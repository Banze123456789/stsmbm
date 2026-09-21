<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <title>
        Transporte Cancelado
    </title>
</head>

<body
    style="
        margin:0;
        padding:0;
        background:#f4f6f9;
        font-family:Arial, Helvetica, sans-serif;
        color:#343a40;
    "
>

<div
    style="
        max-width:650px;
        margin:30px auto;
        background:#ffffff;
        border-radius:8px;
        overflow:hidden;
        border:1px solid #dee2e6;
    "
>

    <div
        style="
            background:#dc3545;
            color:#ffffff;
            padding:30px;
        "
    >

        <h1
            style="
                margin:0 0 12px 0;
                font-size:25px;
            "
        >
            Transporte Cancelado
        </h1>

        <div style="font-size:15px;">
            Sistema de Transportes
        </div>

    </div>


    <div style="padding:30px;">

        <p style="font-size:16px;">

            Olá,
            <strong>
                {{ $usuario->nome ?? 'Solicitante' }}
            </strong>.

        </p>


        <p style="font-size:16px;">

            Informamos que sua solicitação de transporte foi

            <strong style="color:#dc3545;">
                cancelada pelo administrador
            </strong>.

        </p>


        <div
            style="
                background:#f8f9fa;
                border:1px solid #dee2e6;
                border-radius:6px;
                padding:16px;
                margin:24px 0;
            "
        >

            <strong>
                Solicitação: #{{ $solicitacao->id }}
            </strong>

        </div>


        <h2
            style="
                font-size:19px;
                margin-bottom:15px;
            "
        >
            Dados do Transporte
        </h2>


        <table
            width="100%"
            cellpadding="0"
            cellspacing="0"
            style="border-collapse:collapse;"
        >

            {{-- DATA --}}

            @if(!empty($dataSaida))

                <tr>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                            font-weight:bold;
                            width:38%;
                        "
                    >
                        Data
                    </td>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                        "
                    >
                        {{ $dataSaida }}
                    </td>

                </tr>

            @endif


            {{-- HORÁRIO --}}

            @if(!empty($horaSaida))

                <tr>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                            font-weight:bold;
                        "
                    >
                        Horário
                    </td>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                        "
                    >

                        {{ $horaSaida }}

                    </td>

                </tr>

            @endif


            {{-- ORIGEM --}}

            <tr>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                        font-weight:bold;
                    "
                >
                    Origem
                </td>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                    "
                >
                    {{ $origemEmail ?? '-' }}
                </td>

            </tr>


            {{-- DESTINO --}}

            <tr>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                        font-weight:bold;
                    "
                >
                    Destino
                </td>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                    "
                >
                    {{ $destinoEmail ?? '-' }}
                </td>

            </tr>


            {{-- TIPO DE SERVIÇO --}}

            <tr>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                        font-weight:bold;
                    "
                >
                    Tipo de serviço
                </td>

                <td
                    style="
                        padding:10px 8px;
                        border-bottom:1px solid #e9ecef;
                    "
                >
                    {{ $tipoServico ?? '-' }}
                </td>

            </tr>


            {{-- RETORNO --}}

            @if(!empty($dataRetorno))

                <tr>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                            font-weight:bold;
                        "
                    >
                        Data de retorno
                    </td>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                        "
                    >
                        {{ $dataRetorno }}
                    </td>

                </tr>

            @endif


            @if(!empty($horaRetorno))

                <tr>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                            font-weight:bold;
                        "
                    >
                        Horário de retorno
                    </td>

                    <td
                        style="
                            padding:10px 8px;
                            border-bottom:1px solid #e9ecef;
                        "
                    >
                        {{ $horaRetorno }}
                    </td>

                </tr>

            @endif

        </table>


        {{-- MOTIVO --}}

        <div
            style="
                margin-top:24px;
                background:#fff3cd;
                border:1px solid #ffeeba;
                border-radius:6px;
                padding:16px;
                color:#856404;
            "
        >

            <strong>
                Motivo do cancelamento:
            </strong>

            <br>

            <span style="white-space:pre-line;">
                {{ $motivoCancelamento ?? 'Não informado.' }}
            </span>

        </div>


        <div
            style="
                margin-top:24px;
                background:#e7f1ff;
                border:1px solid #b8daff;
                border-radius:6px;
                padding:16px;
                color:#004085;
            "
        >

            Este e-mail é uma confirmação de que o transporte
            foi cancelado pelo administrador.

        </div>

    </div>


    <div
        style="
            padding:20px 30px;
            background:#f8f9fa;
            color:#6c757d;
            font-size:12px;
            text-align:center;
        "
    >

        Sistema de Transportes

    </div>

</div>

</body>

</html>