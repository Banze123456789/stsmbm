<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transporte Agendado</title>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #f4f6f9;
    font-family: Arial, Helvetica, sans-serif;
    color: #343a40;
">

    <table
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
        style="background-color: #f4f6f9; padding: 30px 15px;"
    >

        <tr>

            <td \*align\*="center">

                <table
                    width="650"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        max-width: 650px;
                        width: 100%;
                        background-color: #ffffff;
                        border-radius: 8px;
                        overflow: hidden;
                        border: 1px solid #dee2e6;
                    "
                >

                    {{-- CABEÇALHO --}}
                    <tr>

                        <td
                            style="
                                background-color: #007bff;
                                color: #ffffff;
                                padding: 25px 30px;
                            "
                        >

                            <h1
                                style="
                                    margin: 0;
                                    font-size: 24px;
                                    font-weight: 600;
                                "
                            >
                                Transporte Agendado
                            </h1>

                            <p
                                style="
                                    margin: 8px 0 0 0;
                                    font-size: 14px;
                                    opacity: 0.95;
                                "
                            >
                                Sistema de Transportes
                            </p>

                        </td>

                    </tr>


                    {{-- CONTEÚDO --}}
                    <tr>

                        <td style="padding: 30px;">

                            <p
                                style="
                                    margin-top: 0;
                                    font-size: 16px;
                                    line-height: 1.6;
                                "
                            >
                                Olá,
                                <strong>
                                    {{ $usuario->nome ?? 'Solicitante' }}
                                </strong>.
                            </p>


                            <p
                                style="
                                    font-size: 15px;
                                    line-height: 1.6;
                                    margin-bottom: 25px;
                                "
                            >
                                Sua solicitação de transporte foi
                                <strong style="color: #28a745;">
                                    agendada com sucesso.
                                </strong>
                            </p>


                            {{-- NÚMERO DA SOLICITAÇÃO --}}
                            <table
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                                style="
                                    background-color: #f8f9fa;
                                    border: 1px solid #dee2e6;
                                    border-radius: 6px;
                                    margin-bottom: 25px;
                                "
                            >

                                <tr>

                                    <td
                                        style="
                                            padding: 15px 20px;
                                            font-size: 15px;
                                        "
                                    >

                                        <strong>
                                            Solicitação:
                                        </strong>

                                        #{{ $solicitacao->id }}

                                    </td>

                                </tr>

                            </table>


                            {{-- DADOS DO TRANSPORTE --}}
                            <h2
                                style="
                                    margin: 0 0 15px 0;
                                    font-size: 18px;
                                    color: #343a40;
                                "
                            >
                                Dados do Transporte
                            </h2>

                            <table
                                width="100%"
                                cellpadding="8"
                                cellspacing="0"
                                border="0"
                                style="
                                    border-collapse: collapse;
                                    font-size: 14px;
                                    margin-bottom: 25px;
                                "
                            >

                                <tr>
                                    <td
                                        width="40%"
                                        style="
                                            border-bottom: 1px solid #eeeeee;
                                            font-weight: bold;
                                        "
                                    >
                                        Tipo de serviço
                                    </td>

                                    <td style="border-bottom: 1px solid #eeeeee;">

                                        @switch((int) ($solicitacao->tipo_servico_id ?? 0))

                                            @case(1)
                                                Transporte de Passageiros
                                                @break

                                            @case(2)
                                                Motoboy
                                                @break

                                            @case(3)
                                                Remanejamento
                                                @break

                                            @default
                                                -
                                        @endswitch

                                    </td>
                                </tr>


                                <tr>
                                    <td
                                        style="
                                            border-bottom: 1px solid #eeeeee;
                                            font-weight: bold;
                                        "
                                    >
                                        Data
                                    </td>

                                    <td style="border-bottom: 1px solid #eeeeee;">
                                        {{ $agendamento->inicio?->format('d/m/Y') ?? '-' }}
                                    </td>
                                </tr>


                                <tr>
                                    <td
                                        style="
                                            border-bottom: 1px solid #eeeeee;
                                            font-weight: bold;
                                        "
                                    >
                                        Horário
                                    </td>

                                    <td style="border-bottom: 1px solid #eeeeee;">
                                        {{ $agendamento->inicio?->format('H:i') ?? '-' }}
                                        às
                                        {{ $agendamento->fim?->format('H:i') ?? '-' }}
                                    </td>
                                </tr>


                              <tr>
    <td
        style="
            border-bottom: 1px solid #eeeeee;
            font-weight: bold;
        "
    >
        Origem
    </td>

    <td style="border-bottom: 1px solid #eeeeee;">
        {{ $origemEmail ?? '-' }}
    </td>
</tr>


<tr>
    <td
        style="
            border-bottom: 1px solid #eeeeee;
            font-weight: bold;
        "
    >
        Destino
    </td>

    <td style="border-bottom: 1px solid #eeeeee;">
        {{ $destinoEmail ?? '-' }}
    </td>
</tr>


                                @if((int) ($solicitacao->tipo_servico_id ?? 0) === 1)

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Passageiros
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $solicitacao->quantidade_passageiros ?? '-' }}
                                        </td>
                                    </tr>

                                @endif


                                @if((int) ($solicitacao->tipo_servico_id ?? 0) === 2)

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Motoboy
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $agendamento->motoboy->nome ?? '-' }}
                                        </td>
                                    </tr>

                                @else

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Motorista
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $agendamento->motorista->nome ?? '-' }}
                                        </td>
                                    </tr>

                                @endif


                                @if($agendamento->veiculo)

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Veículo
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $agendamento->veiculo->descricao ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Modelo
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $agendamento->veiculo->modelo ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            style="
                                                border-bottom: 1px solid #eeeeee;
                                                font-weight: bold;
                                            "
                                        >
                                            Placa
                                        </td>

                                        <td style="border-bottom: 1px solid #eeeeee;">
                                            {{ $agendamento->veiculo->placa ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="font-weight: bold;">
                                            Capacidade
                                        </td>

                                        <td>
                                            {{ $agendamento->veiculo->capacidade ?? '-' }}
                                            lugares
                                        </td>
                                    </tr>

                                @endif

                            </table>


                            {{-- OBSERVAÇÃO --}}

                            @if(!empty($agendamento->observacao))

                                <h2
                                    style="
                                        margin: 0 0 15px 0;
                                        font-size: 18px;
                                        color: #343a40;
                                    "
                                >
                                    Observação
                                </h2>

                                <div
                                    style="
                                        background-color: #f8f9fa;
                                        border-left: 4px solid #007bff;
                                        padding: 15px;
                                        margin-bottom: 25px;
                                        font-size: 14px;
                                        line-height: 1.6;
                                    "
                                >
                                    {{ $agendamento->observacao }}
                                </div>

                            @endif


                            {{-- AVISO --}}
                            <div
                                style="
                                    background-color: #e8f4ff;
                                    border: 1px solid #b8daff;
                                    border-radius: 6px;
                                    padding: 15px;
                                    font-size: 13px;
                                    line-height: 1.6;
                                    color: #004085;
                                "
                            >

                                <strong>
                                    Importante:
                                </strong>

                                Este e-mail é uma confirmação do agendamento
                                do transporte solicitado.

                            </div>

                        </td>

                    </tr>


                    {{-- RODAPÉ --}}
                    <tr>

                        <td
                            style="
                                background-color: #f8f9fa;
                                border-top: 1px solid #dee2e6;
                                padding: 20px 30px;
                                text-align: center;
                            "
                        >

                            <p
                                style="
                                    margin: 0;
                                    font-size: 12px;
                                    color: #6c757d;
                                "
                            >
                                Sistema de Transportes
                            </p>

                            <p
                                style="
                                    margin: 5px 0 0 0;
                                    font-size: 12px;
                                    color: #6c757d;
                                "
                            >
                                Esta é uma mensagem automática.
                                Não responda este e-mail.
                            </p>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>

</html>