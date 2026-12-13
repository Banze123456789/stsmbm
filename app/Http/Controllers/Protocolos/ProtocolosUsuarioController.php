<?php



namespace App\Http\Controllers\Protocolos;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\User;

use App\Models\Protocolos\ProtocolosUsuario;

use App\Models\Protocolos\ProtocolosUsuarioAcesso;



class ProtocolosUsuarioController extends Controller

{

    /**

     * Lista os usuários autorizados nos Protocolos.

     */

    public function index()

    {

        $usuarios = DB::table('protocolos_usuarios as pu')

            ->join(

                'usuarios as u',

                'u.id',

                '=',

                'pu.usuarios_id'

            )

            ->leftJoin(
                'colaboradores as col',
                'col.id_colab',
                '=',
                'u.id_colab'
            )
            ->leftJoin(

                'unidades as un',

                'un.idunidade',

                '=',

                'u.idunidade'

            )

            ->leftJoin(

                'usuarios as uc',

                'uc.id',

                '=',

                'pu.created_by'

            )

            ->select(

                'pu.id',

                'pu.ativo',



                // Campos antigos mantidos temporariamente

                'pu.prostata_nivel',

                'pu.mama_nivel',



                'pu.created_at',

                'pu.updated_at',

                'u.nome as usuario',

                'col.cpf as cpf',

                'un.unidade as unidade',

                'uc.nome as cadastrado_por'

            )

            ->orderBy('u.nome')

            ->get();



        /*

         * Carrega os acessos atuais de cada usuário.

         *

         * Mantemos separado do select principal para não alterar

         * a estrutura atual da listagem neste momento.

         */

        $acessos = ProtocolosUsuarioAcesso::whereIn(

            'protocolos_usuario_id',

            $usuarios->pluck('id')

        )

            ->orderBy('protocolo')

            ->orderBy('acesso')

            ->get()

            ->groupBy('protocolos_usuario_id');



        foreach ($usuarios as $usuario) {

            $usuario->acessos = $acessos->get(

                $usuario->id,

                collect()

            );

        }



        return view(

            'protocolos.usuarios.index',

            compact('usuarios')

        );

    }





    /**

     * Formulário para adicionar usuário aos Protocolos.

     */

    public function create()

    {

        $usuarios = User::where(

                'ativo',

                true

            )

            ->whereNotExists(function ($query) {

                $query->select(DB::raw(1))

                    ->from('protocolos_usuarios as pu')

                    ->whereColumn(

                        'pu.usuarios_id',

                        'usuarios.id'

                    );

            })

            ->orderBy('nome')

            ->get();



        return view(

            'protocolos.usuarios.create',

            compact('usuarios')

        );

    }





    /**

     * Salva uma nova permissão.

     */

    public function store(Request $request)

    {

        $request->validate([

            'usuarios_id' => 'required|exists:usuarios,id',



            'ativo' => 'required|boolean',



            /*

             * Próstata

             */

            'prostata_acessos' => [

                'nullable',

                'array',

            ],



            'prostata_acessos.*' => [

                'in:regulacao,acompanhamento,pesquisa,relatorios',

            ],



            /*

             * Mama

             */

            'mama_acessos' => [

                'nullable',

                'array',

            ],



            'mama_acessos.*' => [

                'in:regulacao,acompanhamento,assistente-social,relatorios',

            ],


            /*
             * Tireoide
             */
            'tireoide_acessos' => [
                'nullable',
                'array',
            ],

            'tireoide_acessos.*' => [
                'in:regulacao,acompanhamento,pesquisa,relatorios',
            ],

        ]);



        $existe = ProtocolosUsuario::where(

            'usuarios_id',

            $request->usuarios_id

        )->exists();



        if ($existe) {

            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'Usuário já possui permissão para acessar os Protocolos.'

                );

        }



        $protocolosUsuario = ProtocolosUsuario::create([

            'usuarios_id' => $request->usuarios_id,



            'ativo' => $request->ativo,



            /*

             * Os campos antigos permanecem temporariamente.

             *

             * Não serão mais utilizados para definir os novos

             * acessos. A nova tabela será a responsável por isso.

             */

            'prostata_nivel' => null,

            'mama_nivel' => null,



            'created_by' => auth()->id(),

            'updated_by' => auth()->id(),

        ]);



        /*

         * Acessos da Próstata.

         */

        $prostataAcessos = $request->input(

            'prostata_acessos',

            []

        );



        foreach ($prostataAcessos as $acesso) {

            ProtocolosUsuarioAcesso::create([

                'protocolos_usuario_id' => $protocolosUsuario->id,

                'protocolo' => 'prostata',

                'acesso' => $acesso,

            ]);

        }



        /*

         * Acessos da Mama.

         */

        $mamaAcessos = $request->input(

            'mama_acessos',

            []

        );



        foreach ($mamaAcessos as $acesso) {

            ProtocolosUsuarioAcesso::create([

                'protocolos_usuario_id' => $protocolosUsuario->id,

                'protocolo' => 'mama',

                'acesso' => $acesso,

            ]);

        }


        /*
         * Acessos da Tireoide.
         */
        $tireoideAcessos = $request->input('tireoide_acessos', []);

        foreach ($tireoideAcessos as $acesso) {
            ProtocolosUsuarioAcesso::create([
                'protocolos_usuario_id' => $protocolosUsuario->id,
                'protocolo' => 'tireoide',
                'acesso' => $acesso,
            ]);
        }


        return redirect()

            ->route('protocolos-usuarios.index')

            ->with(

                'success',

                'Usuário adicionado aos Protocolos com sucesso.'

            );

    }





    /**

     * Exibe o formulário de edição de uma permissão.

     */

    public function edit($id)

    {

        $protocolosUsuario = ProtocolosUsuario::find($id);



        if (!$protocolosUsuario) {

            return redirect()

                ->route('protocolos-usuarios.index')

                ->with(

                    'error',

                    'Permissão não encontrada.'

                );

        }



        $usuario = User::find($protocolosUsuario->usuarios_id);



        if (!$usuario) {

            return redirect()

                ->route('protocolos-usuarios.index')

                ->with(

                    'error',

                    'Usuário não encontrado.'

                );

        }



        $acessos = ProtocolosUsuarioAcesso::where(

            'protocolos_usuario_id',

            $protocolosUsuario->id

        )

            ->get()

            ->groupBy('protocolo');



        $prostataAcessos = $acessos

            ->get('prostata', collect())

            ->pluck('acesso')

            ->values()

            ->all();



        $mamaAcessos = $acessos

            ->get('mama', collect())

            ->pluck('acesso')

            ->values()

            ->all();


        $tireoideAcessos = $acessos
            ->get('tireoide', collect())
            ->pluck('acesso')
            ->values()
            ->all();


        return view(

            'protocolos.usuarios.edit',

            compact(

                'protocolosUsuario',

                'usuario',

                'prostataAcessos',

                'mamaAcessos',

                'tireoideAcessos'

            )

        );

    }





    /**

     * Atualiza uma permissão existente.

     */

    public function update(Request $request, $id)

    {

        $request->validate([

            'ativo' => 'required|boolean',



            /*

             * Próstata

             */

            'prostata_acessos' => [

                'nullable',

                'array',

            ],



            'prostata_acessos.*' => [

                'in:regulacao,acompanhamento,pesquisa,relatorios',

            ],



            /*

             * Mama

             */

            'mama_acessos' => [

                'nullable',

                'array',

            ],



            'mama_acessos.*' => [

                'in:regulacao,acompanhamento,assistente-social,relatorios',

            ],


            /*
             * Tireoide
             */
            'tireoide_acessos' => [
                'nullable',
                'array',
            ],

            'tireoide_acessos.*' => [
                'in:regulacao,acompanhamento,pesquisa,relatorios',
            ],

        ]);



        $protocolosUsuario = ProtocolosUsuario::find($id);



        if (!$protocolosUsuario) {

            return redirect()

                ->route('protocolos-usuarios.index')

                ->with(

                    'error',

                    'Permissão não encontrada.'

                );

        }



        /*

         * Atualiza somente os dados principais da permissão.

         *

         * Os campos antigos permanecem sem alteração, pois a nova

         * tabela protocolos_usuarios_acessos é a responsável pelos

         * acessos individuais dos protocolos.

         */

        $protocolosUsuario->update([

            'ativo' => $request->ativo,

            'updated_by' => auth()->id(),

        ]);



        /*

         * Remove os acessos atuais somente deste usuário.

         *

         * Não interfere nos acessos dos demais usuários.

         */

        ProtocolosUsuarioAcesso::where(

            'protocolos_usuario_id',

            $protocolosUsuario->id

        )->delete();



        /*

         * Novos acessos da Próstata.

         */

        $prostataAcessos = $request->input(

            'prostata_acessos',

            []

        );



        foreach ($prostataAcessos as $acesso) {

            ProtocolosUsuarioAcesso::create([

                'protocolos_usuario_id' => $protocolosUsuario->id,

                'protocolo' => 'prostata',

                'acesso' => $acesso,

            ]);

        }



        /*

         * Novos acessos da Mama.

         */

        $mamaAcessos = $request->input(

            'mama_acessos',

            []

        );



        foreach ($mamaAcessos as $acesso) {

            ProtocolosUsuarioAcesso::create([

                'protocolos_usuario_id' => $protocolosUsuario->id,

                'protocolo' => 'mama',

                'acesso' => $acesso,

            ]);

        }


        /*
         * Novos acessos da Tireoide.
         */
        $tireoideAcessos = $request->input('tireoide_acessos', []);

        foreach ($tireoideAcessos as $acesso) {
            ProtocolosUsuarioAcesso::create([
                'protocolos_usuario_id' => $protocolosUsuario->id,
                'protocolo' => 'tireoide',
                'acesso' => $acesso,
            ]);
        }


        return redirect()

            ->route('protocolos-usuarios.index')

            ->with(

                'success',

                'Permissão dos Protocolos atualizada com sucesso.'

            );

    }





    /**

     * Ativa ou desativa uma permissão.

     */

    public function status($id)

    {

        $registro = DB::table('protocolos_usuarios')

            ->where('id', $id)

            ->first();



        if (!$registro) {

            return response()->json([

                'success' => false,

                'erro' => 'Permissão não encontrada.',

            ], 404);

        }



        $novoStatus = !$registro->ativo;



        DB::table('protocolos_usuarios')

            ->where('id', $id)

            ->update([

                'ativo' => $novoStatus,

                'updated_by' => auth()->id(),

                'updated_at' => now(),

            ]);



        return response()->json([

            'success' => true,

            'ativo' => $novoStatus,

        ]);

    }

}