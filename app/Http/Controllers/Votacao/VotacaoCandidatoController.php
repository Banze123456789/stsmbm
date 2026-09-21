<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Unidade;
use App\Models\User;
use App\Models\Votacao\VotacaoCandidato;
use App\Models\Votacao\VotacaoEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class VotacaoCandidatoController extends Controller
{
    /**
     * Lista candidatos do evento.
     */
    public function index(Request $request)
    {
        $evento = VotacaoEvento::findOrFail($request->evento);

        if (! $evento->ativo || $evento->fim < now()) {
            return redirect()
                ->route('votacao-eventos.index')
                ->with(
                    'error',
                    'Este evento está encerrado. Não é possível adicionar candidatos.'
                );
        }

        $candidatos = VotacaoCandidato::with('usuario')
            ->withCount('votos')
            ->where('evento_id', $evento->id)
            ->orderBy('id')
            ->get();

        return view(
            'votacao.candidatos.index',
            compact(
                'evento',
                'candidatos'
            )
        );
    }

    /**
     * Formulário para adicionar candidato.
     */
public function create(Request $request)
{
    $evento = VotacaoEvento::findOrFail($request->evento);

    $usuarios = DB::table('usuarios as u')

        // Unidade
        ->leftJoin(
            'unidades as un',
            'un.idunidade',
            '=',
            'u.idunidade'
        )

        // Colaborador
        ->leftJoin(
            'colaboradores as c',
            'c.id_colab',
            '=',
            'u.id_colab'
        )

        // Cargo pelo código do CBO
        ->leftJoin(
            'cbo as cbo',
            'cbo.codigo',
            '=',
            'c.codigo'
        )

        ->select(
            'u.id',
            'u.nome',
            'u.login',
            'u.foto',
            'u.idunidade',
            'un.unidade as nome_unidade',
            'c.codigo',
            'cbo.codigo as codigo_cbo',
            'cbo.descricao as cargo'
        )

        // SOMENTE USUÁRIOS ATIVOS
        ->where(
            'u.ativo',
            true
        )

        // NÃO MOSTRAR QUEM JÁ É CANDIDATO NESTE EVENTO
        ->whereNotExists(function ($query) use ($evento) {

            $query->select(DB::raw(1))
                ->from('votacao_candidatos as vc')
                ->whereColumn(
                    'vc.usuario_id',
                    'u.id'
                )
                ->where(
                    'vc.evento_id',
                    $evento->id
                );

        })

        ->orderBy(
            'u.nome'
        )

        ->get();

    return view(
        'votacao.candidatos.create',
        compact(
            'evento',
            'usuarios'
        )
    );
}
    /**
     * Salvar candidato.
     */
    public function store(Request $request)
    {
        $request->validate([
            'evento_id' => 'required',
            'usuario_id' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        // Evita duplicidade
        $existe = VotacaoCandidato::where(
                'evento_id',
                $request->evento_id
            )
            ->where(
                'usuario_id',
                $request->usuario_id
            )
            ->exists();

        if ($existe) {
            return back()
                ->with(
                    'error',
                    'Este usuário já é candidato neste evento.'
                );
        }

        // Usuário correto
        $usuario = User::findOrFail(
            $request->usuario_id
        );

        // Unidade correta
        $unidade = Unidade::find(
            $usuario->idunidade
        );

        // FOTO
        $fotoPath = $usuario->foto ?? null;

        if ($request->hasFile('foto')) {

            $fotoPath = $request
                ->file('foto')
                ->store(
                    'candidatos',
                    'public'
                );
        }

        // Cria candidato com snapshot
        VotacaoCandidato::create([

            'evento_id' => $request->evento_id,

            'usuario_id' => $usuario->id,

            'nome_exibicao' => $usuario->nome,

            'unidade' => $unidade->unidade ?? null,

            'cargo' => null,

            'foto' => $fotoPath,

            'ativo' => true,

        ]);

        return redirect()
            ->route(
                'votacao-candidatos.index',
                [
                    'evento' => $request->evento_id,
                ]
            )
            ->with(
                'success',
                'Candidato adicionado com sucesso.'
            );
    }

    /**
     * Exibir candidato.
     */
    public function show(
        VotacaoCandidato $votacaoCandidato
    ) {
        //
    }

    /**
     * Não será utilizado.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Ativar/Inativar candidato.
     */
    public function update(
        Request $request,
        VotacaoCandidato $votacaoCandidato
    ) {
        $votacaoCandidato->update([
            'ativo' => ! $votacaoCandidato->ativo,
        ]);

        return back()
            ->with(
                'success',
                'Situação alterada.'
            );
    }

    /**
     * Excluir candidato.
     */
    public function destroy(
        VotacaoCandidato $votacaoCandidato
    ) {
        // Verifica se possui votos
        if ($votacaoCandidato->votos()->exists()) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Não é possível excluir este candidato, pois ele já possui votos registrados.'
                );
        }

        // Remove a foto
        if (
            $votacaoCandidato->foto &&
            Storage::disk('public')->exists(
                $votacaoCandidato->foto
            )
        ) {
            Storage::disk('public')->delete(
                $votacaoCandidato->foto
            );
        }

        // Remove somente o candidato deste evento
        $votacaoCandidato->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Candidato removido com sucesso.'
            );
    }

    /**
     * Atualizar foto do candidato.
     */
    public function updateFoto(
        Request $request,
        VotacaoCandidato $candidato
    ) {
        $request->validate([
            'foto' => 'required|image|max:2048',
        ]);

        $path = $request
            ->file('foto')
            ->store(
                'candidatos',
                'public'
            );

        $candidato->update([
            'foto' => $path,
        ]);

        return redirect()
            ->route(
                'votacao-candidatos.index',
                [
                    'evento' => $candidato->evento_id,
                ]
            )
            ->with(
                'success',
                'Foto atualizada com sucesso!'
            );
    }

    /**
     * Tela para alterar foto.
     */
    public function editFoto($id)
    {
        $candidato = VotacaoCandidato::findOrFail($id);

        return view(
            'votacao.candidatos.foto',
            compact('candidato')
        );
    }
}