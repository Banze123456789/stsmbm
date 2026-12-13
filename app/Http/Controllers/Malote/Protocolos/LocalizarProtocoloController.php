<?php

namespace App\Http\Controllers\Malote\Protocolos;

use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocalizarProtocoloController extends Controller
{
    public function index(Request $request): View
    {
        $numero = trim((string) $request->query('numero', ''));
        $protocoloId = $request->query('id');

        $resultados = collect();
        $protocolo = null;
        $usuariosExclusao = collect();
        $pesquisou = $request->has('numero') || $request->has('id');

        if ($protocoloId !== null && ctype_digit((string) $protocoloId)) {
            $protocolo = $this->consultaCompleta()->find((int) $protocoloId);
        } elseif ($numero !== '') {
            $consulta = ProtocoloEnvio::query()
                ->where('numero_protocolo', 'like', '%' . addcslashes($numero, '%_\\') . '%')
                ->orderByDesc('created_at');

            $ids = $consulta->limit(50)->pluck('id');
            $resultados = $ids->isNotEmpty()
                ? $this->consultaCompleta()->whereIn('id', $ids)->get()
                : collect();

            if ($resultados->count() === 1) {
                $protocolo = $resultados->first();
            }
        }

        if ($protocolo) {
            $idsUsuarios = $protocolo->itens
                ->pluck('excluido_por_id')
                ->filter()
                ->unique()
                ->values();

            if ($idsUsuarios->isNotEmpty()) {
                $usuariosExclusao = User::query()
                    ->whereIn('id', $idsUsuarios)
                    ->get()
                    ->keyBy('id');
            }
        }

        return view('malote.protocolos.localizar', compact(
            'numero',
            'pesquisou',
            'resultados',
            'protocolo',
            'usuariosExclusao'
        ));
    }

    private function consultaCompleta()
    {
        return ProtocoloEnvio::query()->with([
            'unidadeOrigem',
            'unidadeDestino',
            'unidadeRecebimentoAtual',
            'setorCta',
            'profissionalCta',
            'criador',
            'atualizador',
            'itens.categoria',
            'itens.tipoItem',
            'itens.usuarioConferencia',
            'itens.usuarioConferenciaCta',
            'movimentacoes.usuario',
            'movimentacoes.unidadeOrigem',
            'movimentacoes.unidadeDestino',
            'naoConformidades.item',
            'naoConformidades.unidadeResponsavel',
            'naoConformidades.unidadeValidacao',
            'naoConformidades.usuarioRegistro',
            'naoConformidades.usuarioResolucao',
        ]);
    }
}
