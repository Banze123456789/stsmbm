<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Votacao\VotacaoVoto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class VotacaoComprovanteController extends Controller
{
    /**
     * Visualizar comprovante
     */
    public function show($id)
    {
        $usuario = Auth::user();

        // =====================================
        // BUSCA VOTO DO USUÁRIO LOGADO
        // =====================================

        $voto = VotacaoVoto::with([
            'evento',
            'candidato',
            'usuario',
            'usuario.unidade',
            'comprovante',
        ])
            ->where('id', $id)
            ->where('usuario_id', $usuario->id)
            ->first();

        if (! $voto) {

            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    'Comprovante não encontrado ou você não possui permissão para visualizar.'
                );

        }

        return view(
            'votacao.comprovante.show',
            compact('voto')
        );
    }

    /**
     * Download PDF
     */
    public function pdf($id)
    {
        $usuario = Auth::user();

        // =====================================
        // BUSCA SOMENTE VOTO DO USUÁRIO
        // =====================================

        $voto = VotacaoVoto::with([
            'evento',
            'usuario',
            'usuario.unidade',
            'candidato',
            'comprovante',
        ])
            ->where('id', $id)
            ->where('usuario_id', $usuario->id)
            ->first();

        if (! $voto) {

            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    'Comprovante não encontrado ou acesso não permitido.'
                );

        }

        $nomeArquivo = 'Comprovante-';

        if ($voto->comprovante) {

            $nomeArquivo .=
                $voto->comprovante->codigo;

        } else {

            $nomeArquivo .=
                $voto->id;

        }

        $pdf = Pdf::loadView(
            'votacao.comprovante.pdf',
            compact('voto')
        );

        $pdf->setPaper('a4');

        return $pdf->download(
            $nomeArquivo . '.pdf'
        );
    }

    /**
     * Tela meus comprovantes
     */
    public function meusComprovantes()
    {
        $usuario = Auth::user();

        $votos = VotacaoVoto::with([
            'evento',
            'candidato',
            'usuario',
            'usuario.unidade',
            'comprovante',
        ])
            ->where('usuario_id', $usuario->id)
            ->orderByDesc('created_at')
            ->get();

        return view(
            'votacao.comprovante.index',
            compact('votos')
        );
    }
}