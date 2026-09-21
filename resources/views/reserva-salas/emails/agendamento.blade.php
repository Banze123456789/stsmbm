<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Sala Agendada</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f9; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <div style="max-width:720px; margin:20px auto; background:#fff; border:1px solid #ddd; border-radius:6px; overflow:hidden;">

        <div style="background:#1f4e79; color:#fff; padding:18px 24px;">
            <h2 style="margin:0;">Reserva de Sala Agendada</h2>
        </div>

        <div style="padding:24px;">
            <p style="font-size:16px;">
                Olá, <strong>{{ $usuario->nome ?? 'Solicitante' }}</strong>.
            </p>

            <p>
                Sua solicitação foi <strong>agendada com sucesso</strong>.
                Confira abaixo todas as informações registradas para o agendamento.
            </p>

            <h3 style="border-bottom:1px solid #ddd; padding-bottom:8px;">
                Dados da solicitação
            </h3>

            <table width="100%" cellpadding="7" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td width="40%"><strong>Nº da solicitação:</strong></td>
                    <td>{{ $solicitacao->id ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Data da solicitação:</strong></td>
                    <td>
                        {{ $solicitacao->data_solicitacao ? $solicitacao->data_solicitacao->format('d/m/Y H:i') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Solicitante:</strong></td>
                    <td>{{ $usuario->nome ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Data da reunião:</strong></td>
                    <td>
                        {{ $solicitacao->data_reuniao ? $solicitacao->data_reuniao->format('d/m/Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Horário:</strong></td>
                    <td>
                        {{ $solicitacao->hora_inicio ? substr($solicitacao->hora_inicio, 0, 5) : '-' }}
                        às
                        {{ $solicitacao->hora_fim ? substr($solicitacao->hora_fim, 0, 5) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Quantidade de pessoas:</strong></td>
                    <td>{{ $solicitacao->quantidade_pessoas ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Tema:</strong></td>
                    <td>{{ $solicitacao->tema_reuniao ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Responsável pela reunião:</strong></td>
                    <td>{{ $solicitacao->responsavel_reuniao ?? '-' }}</td>
                </tr>
            </table>

            <h3 style="border-bottom:1px solid #ddd; padding-bottom:8px; margin-top:24px;">
                Local
            </h3>

            <table width="100%" cellpadding="7" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td width="40%"><strong>Local:</strong></td>
                    <td>
                        @if($solicitacao->local === 'sala_cta')
                            Sala de Reunião CTA
                        @elseif($solicitacao->local === 'sala_area_tecnica')
                            Sala Área Técnica
                        @elseif($solicitacao->local === 'externo')
                            Externo
                        @else
                            {{ $solicitacao->local ?? '-' }}
                        @endif
                    </td>
                </tr>

                @if($solicitacao->local === 'externo')
                    <tr>
                        <td><strong>Especificação do local:</strong></td>
                        <td>{{ $solicitacao->local_externo ?? '-' }}</td>
                    </tr>
                @endif
            </table>

            <h3 style="border-bottom:1px solid #ddd; padding-bottom:8px; margin-top:24px;">
                Serviços solicitados
            </h3>

            <table width="100%" cellpadding="7" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td width="40%"><strong>Café:</strong></td>
                    <td>
                        @switch($solicitacao->cafe)
                            @case('sem_cafe')
                                Sem Café
                                @break
                            @case('so_cafe')
                                Só Café
                                @break
                            @case('cafe_acompanhamento')
                                Café Simples
                                @break
                            @case('cafe_diferenciado')
                                Café Diferenciado
                                @break
                            @default
                                {{ $solicitacao->cafe ?? '-' }}
                        @endswitch
                    </td>
                </tr>
                <tr>
                    <td><strong>Toalha / TNT:</strong></td>
                    <td>{{ $solicitacao->toalha_tnt ? 'Sim' : 'Não' }}</td>
                </tr>
                <tr>
                    <td><strong>Necessário copeira:</strong></td>
                    <td>{{ $solicitacao->necessario_copa ? 'Sim' : 'Não' }}</td>
                </tr>
                <tr>
                    <td><strong>Necessário transporte:</strong></td>
                    <td>{{ $solicitacao->necessario_transporte ? 'Sim' : 'Não' }}</td>
                </tr>

                @if($solicitacao->necessario_transporte)
                    <tr>
                        <td><strong>Saída do carro:</strong></td>
                        <td>
                            {{ $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Retorno do carro:</strong></td>
                        <td>
                            {{ $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '-' }}
                        </td>
                    </tr>
                @endif
            </table>

            <h3 style="border-bottom:1px solid #ddd; padding-bottom:8px; margin-top:24px;">
                Observação
            </h3>

            <div style="background:#f8f9fa; border:1px solid #ddd; border-radius:4px; padding:12px;">
                {!! nl2br(e($solicitacao->observacao ?: 'Nenhuma observação informada.')) !!}
            </div>

            <h3 style="border-bottom:1px solid #ddd; padding-bottom:8px; margin-top:24px;">
                Agendamento
            </h3>

            <table width="100%" cellpadding="7" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td width="40%"><strong>Status:</strong></td>
                    <td><strong>Agendada</strong></td>
                </tr>
                <tr>
                    <td><strong>Agendado por:</strong></td>
                    <td>{{ $administrador->nome ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Data do agendamento:</strong></td>
                    <td>
                        {{ $solicitacao->data_agendamento ? $solicitacao->data_agendamento->format('d/m/Y H:i') : '-' }}
                    </td>
                </tr>
            </table>

            <p style="margin-top:28px;">
                Atenciosamente,<br>
                <strong>SIS20 - Reserva de Salas</strong>
            </p>
        </div>
    </div>
</body>
</html>
