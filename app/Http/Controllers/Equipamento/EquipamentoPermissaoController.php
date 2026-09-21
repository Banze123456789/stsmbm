<?php

namespace App\Http\Controllers\Equipamento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipamento\EquipamentoPermissao;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class EquipamentoPermissaoController extends Controller
{


    /**
     * Lista as permissões.
     */
    public function index()
    {

        $permissoes = EquipamentoPermissao::with('usuario')
            ->orderBy('id', 'desc')
            ->get();



        return view(

            'equipamento.permissoes.index',

            compact('permissoes')

        );

    }








    /**
     * Formulário de cadastro.
     */
    public function create()
    {


        $usuarios = User::whereNotIn(

                'id',

                EquipamentoPermissao::select('usuarios_id')

            )

            ->orderBy('nome')

            ->get();





        return view(

            'equipamento.permissoes.create',

            compact('usuarios')

        );

    }









    /**
     * Salva uma nova permissão.
     */
    public function store(Request $request)
    {


        $request->validate([


            'usuarios_id' => [

                'required',

                'exists:usuarios,id'

            ],


        ]);







        $existe = EquipamentoPermissao::where(

            'usuarios_id',

            $request->usuarios_id

        )
        ->exists();






        if ($existe) {


            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'Usuário já possui permissão no módulo Equipamento.'

                );

        }








        EquipamentoPermissao::create([


            'usuarios_id' => 
                $request->usuarios_id,


            'ativo' => true,


            'created_by' => 
                Auth::id(),


        ]);








        return redirect()

            ->route('permissoes.index')

            ->with(

                'success',

                'Permissão concedida com sucesso.'

            );

    }









    /**
     * Formulário de edição.
     */
    public function edit($id)
    {


        $permissao = EquipamentoPermissao::with('usuario')

            ->findOrFail($id);






        return view(

            'equipamento.permissoes.edit',

            compact('permissao')

        );

    }









    /**
     * Atualiza a permissão.
     */
    public function update(Request $request, $id)
    {


        $request->validate([

            'ativo' => 'required|boolean'

        ]);






        $permissao = EquipamentoPermissao::findOrFail($id);






        $permissao->update([


            'ativo' => 
                $request->ativo,


            'updated_by' => 
                Auth::id(),


        ]);








        return redirect()

            ->route('permissoes.index')

            ->with(

                'success',

                'Permissão atualizada com sucesso.'

            );

    }









    /**
     * Remove (inativa) a permissão.
     */
    public function destroy($id)
    {


        $permissao = EquipamentoPermissao::findOrFail($id);






        $permissao->update([


            'ativo' => false,


            'updated_by' => 
                Auth::id(),


        ]);








        return redirect()

            ->route('permissoes.index')

            ->with(

                'success',

                'Permissão removida com sucesso.'

            );

    }


}