<?php

namespace App\Http\Controllers;

use App\Models\NotificacaoSistema;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacaoController extends Controller
{
    /**
     * Retorna as notificações recentes e não lidas
     * do usuário logado para o sino.
     *
     * As notificações permanecem no banco.
     * Esta consulta considera somente os últimos 7 dias.
     */
    public function index(): JsonResponse
    {
        $usuarioId = Auth::id();
        $inicio = now()->subDays(7);

        $notificacoes = NotificacaoSistema::query()
            ->where('usuario_id', $usuarioId)
            ->where('lida', false)
            ->where('created_at', '>=', $inicio)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get([
                'id',
                'usuario_origem_id',
                'modulo',
                'tipo',
                'titulo',
                'mensagem',
                'url',
                'registro_id',
                'lida',
                'lida_em',
                'created_at',
            ]);

        $naoLidas = NotificacaoSistema::query()
            ->where('usuario_id', $usuarioId)
            ->where('lida', false)
            ->where('created_at', '>=', $inicio)
            ->count();

        return response()->json([
            'notificacoes' => $notificacoes,
            'nao_lidas' => $naoLidas,
        ]);
    }

    public function contador(): JsonResponse
    {
        $inicio = now()->subDays(7);

        $naoLidas = NotificacaoSistema::query()
            ->where('usuario_id', Auth::id())
            ->where('lida', false)
            ->where('created_at', '>=', $inicio)
            ->count();

        return response()->json([
            'nao_lidas' => $naoLidas,
        ]);
    }

    public function marcarComoLida($id): JsonResponse
    {
        $notificacao = NotificacaoSistema::query()
            ->where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        if (!$notificacao->lida) {
            $notificacao->update([
                'lida' => true,
                'lida_em' => now(),
            ]);
        }

        $inicio = now()->subDays(7);

        return response()->json([
            'success' => true,
            'nao_lidas' => NotificacaoSistema::query()
                ->where('usuario_id', Auth::id())
                ->where('lida', false)
                ->where('created_at', '>=', $inicio)
                ->count(),
        ]);
    }

    public function marcarTodasComoLidas(): JsonResponse
    {
        NotificacaoSistema::query()
            ->where('usuario_id', Auth::id())
            ->where('lida', false)
            ->update([
                'lida' => true,
                'lida_em' => now(),
            ]);

        return response()->json([
            'success' => true,
            'nao_lidas' => 0,
        ]);
    }

    public function abrir($id): RedirectResponse
    {
        $notificacao = NotificacaoSistema::query()
            ->where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        if (!$notificacao->lida) {
            $notificacao->update([
                'lida' => true,
                'lida_em' => now(),
            ]);
        }

        if (!empty($notificacao->url)) {
            return redirect($notificacao->url);
        }

        return redirect()->back();
    }
}