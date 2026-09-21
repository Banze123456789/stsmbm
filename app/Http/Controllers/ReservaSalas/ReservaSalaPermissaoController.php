<?php

namespace App\Http\Controllers\ReservaSalas;

use App\Http\Controllers\Controller;
use App\Models\ReservaSalas\ReservaSalaPermissao;
use App\Models\User;
use Illuminate\Http\Request;

class ReservaSalaPermissaoController extends Controller
{
    /**
     * Lista somente os usuários que possuem
     * permissão de administrador da Reserva de Salas.
     */
    public function index(Request $request)
    {
        $busca = trim($request->get('busca', ''));

        $usuarios = User::query()
            ->with([
                'unidade',
                'reservaSalaPermissao',
            ])
            ->whereHas('reservaSalaPermissao')
            ->when($busca !== '', function ($query) use ($busca) {

                $query->where(function ($q) use ($busca) {

                    $q->where('nome', 'ILIKE', '%' . $busca . '%')
                        ->orWhere('login', 'ILIKE', '%' . $busca . '%')
                        ->orWhere('email', 'ILIKE', '%' . $busca . '%');

                });

            })
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        return view(
            'reserva-salas.admin.permissoes.index',
            compact('usuarios', 'busca')
        );
    }


    /**
     * Exibe o formulário para adicionar um usuário
     * como administrador da Reserva de Salas.
     */
    public function create()
    {
        $usuarios = User::query()
            ->with([
                'unidade',
                'colaborador',
            ])
            ->orderBy('nome')
            ->get();

        return view(
            'reserva-salas.admin.permissoes.create',
            compact('usuarios')
        );
    }


    /**
     * Concede acesso administrativo à Reserva de Salas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idusuario' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
        ]);


        $permissao = ReservaSalaPermissao::firstOrCreate(
            [
                'idusuario' => $request->idusuario,
            ],
            [
                'ativo' => true,
            ]
        );


        if (!$permissao->ativo) {

            $permissao->update([
                'ativo' => true,
            ]);

        }


        return redirect()
            ->route('reserva-salas.admin.permissoes.index')
            ->with(
                'success',
                'Usuário autorizado como administrador da Reserva de Salas.'
            );
    }


    /**
     * Ativa a permissão de administrador.
     */
    public function ativar(ReservaSalaPermissao $permissao)
    {
        $permissao->update([
            'ativo' => true,
        ]);


        return redirect()
            ->route('reserva-salas.admin.permissoes.index')
            ->with(
                'success',
                'Permissão de administrador ativada com sucesso.'
            );
    }


    /**
     * Desativa a permissão de administrador.
     */
    public function desativar(ReservaSalaPermissao $permissao)
    {
        $permissao->update([
            'ativo' => false,
        ]);


        return redirect()
            ->route('reserva-salas.admin.permissoes.index')
            ->with(
                'success',
                'Permissão de administrador desativada com sucesso.'
            );
    }


    /**
     * Remove definitivamente a permissão.
     */
    public function destroy(ReservaSalaPermissao $permissao)
    {
        $permissao->delete();


        return redirect()
            ->route('reserva-salas.admin.permissoes.index')
            ->with(
                'success',
                'Permissão removida com sucesso.'
            );
    }
}