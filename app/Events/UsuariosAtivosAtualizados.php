<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UsuariosAtivosAtualizados implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    /**
     * ID da unidade que sofreu a alteração.
     */
    public int $idunidade;

    /**
     * Quantidade de usuários ativos da unidade.
     */
    public int $totalUnidade;

    /**
     * Quantidade total de usuários ativos de todas as unidades.
     */
    public int $totalConsolidado;

    /**
     * Dados consolidados por unidade.
     *
     * @var array<int, array{idunidade:int, nome:string, total:int}>
     */
    public array $unidades;

    /**
     * Cria o evento.
     */
    public function __construct(
        int $idunidade,
        int $totalUnidade,
        int $totalConsolidado,
        array $unidades = []
    ) {
        $this->idunidade = $idunidade;
        $this->totalUnidade = $totalUnidade;
        $this->totalConsolidado = $totalConsolidado;
        $this->unidades = $unidades;
    }

    /**
     * Canais onde o evento será transmitido.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'usuarios.ativos.unidade.' . $this->idunidade
            ),

            new PrivateChannel(
                'usuarios.ativos.consolidado'
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'usuarios.ativos.atualizados';
    }

    /**
     * Dados enviados ao navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,

            'total_unidade' => $this->totalUnidade,

            'total_consolidado' => $this->totalConsolidado,

            'unidades' => $this->unidades,
        ];
    }
}