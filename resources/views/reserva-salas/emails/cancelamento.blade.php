<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Sala Cancelada</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Reserva de sala cancelada</h2>

    <p>Olá, {{ $usuario->nome ?? 'Solicitante' }}.</p>

    <p>
        Informamos que sua solicitação de reserva de sala foi
        <strong>cancelada pelo administrador</strong>.
    </p>

    <table cellpadding="6" cellspacing="0" border="0">
        <tr>
            <td><strong>Data da reunião:</strong></td>
            <td>{{ $solicitacao->data_reuniao ? $solicitacao->data_reuniao->format('d/m/Y') : '-' }}</td>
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
            <td><strong>Motivo do cancelamento:</strong></td>
            <td>{{ $solicitacao->motivo_cancelamento ?? '-' }}</td>
        </tr>
    </table>

    <p>
        Atenciosamente,<br>
        <strong>SIS20 - Reserva de Salas</strong>
    </p>
</body>
</html>
