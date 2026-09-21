<?php

namespace App\Http\Controllers\Equipamento;

use App\Events\EquipamentosAtualizados;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Equipamento\Equipamento;
use App\Models\Equipamento\EquipamentoAtendimento;
use App\Models\Equipamento\EquipamentoMovimentacao;
use App\Models\Equipamento\EquipamentoFoto;
use App\Models\Equipamento\EquipamentoStatus;
use App\Models\Equipamento\EquipamentoEmpresa;

use App\Models\Unidade;


class EquipamentoAtendimentoController extends Controller
{


    public function index()
    {

        $atendimentos = EquipamentoAtendimento::with([
            'equipamento',
            'ultimaMovimentacao'
        ])
        ->whereHas('ultimaMovimentacao', function($query){

            $query->whereNotIn('equipamento_status_id',[8,9]);

        })
        ->orderBy('data_entrada','desc')
        ->get();



        return view(
            'equipamento.atendimentos.index',
            compact('atendimentos')
        );

    }




public function create()
{

    $equipamentos = Equipamento::where('ativo', true)
        ->orderBy('descricao')
        ->get();



    $unidades = Unidade::where('apagado', 0)
        ->where('os', 'cejam')
        ->orderBy('unidade')
        ->get();



    /*
    |--------------------------------------------------------------------------
    | Status permitidos na abertura do atendimento
    |--------------------------------------------------------------------------
    */

    $status = EquipamentoStatus::whereIn('id', [3,10])
        ->where('ativo', true)
        ->orderBy('descricao')
        ->get();



    return view(
        'equipamento.atendimentos.create',
        compact(
            'equipamentos',
            'unidades',
            'status'
        )
    );

}
    public function store(Request $request)
{

    $request->validate([

        'equipamento_id' => [
            'required',
            'exists:equipamentos,id'
        ],

        'unidade_origem_id' => [
            'required'
        ],

        'equipamento_status_id' => [
            'required',
            'exists:equipamento_status,id'
        ],

        'problema' => [
            'required'
        ],

        'fotos.*' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048'
        ],

    ]);




    /*
    |--------------------------------------------------------------------------
    | Permitir somente os encaminhamentos iniciais
    |--------------------------------------------------------------------------
    */

    if(!in_array($request->equipamento_status_id,[3,10])){


        return back()

            ->withErrors(
                'Status inválido. Escolha Enviado para Concerto ou Enviado para o CTA.'
            )

            ->withInput();

    }





    DB::beginTransaction();


    try {



        /*
        |--------------------------------------------------------------------------
        | Criar atendimento
        |--------------------------------------------------------------------------
        */


        $atendimento = EquipamentoAtendimento::create([


            'equipamento_id' => $request->equipamento_id,


            'unidade_origem_id' => $request->unidade_origem_id,


            'patrimonio' => $request->patrimonio,


            'numero_serie' => $request->numero_serie,


            'usuarios_id' => Auth::id(),


            'data_entrada' => now(),


            'problema' => $request->problema,


            'observacao' => $request->observacao,


            'ativo' => true,


            'created_by' => Auth::id(),


        ]);






        /*
        |--------------------------------------------------------------------------
        | Salvar fotos do atendimento
        |--------------------------------------------------------------------------
        */


        if($request->hasFile('fotos')){


            foreach($request->file('fotos') as $foto){


                $arquivo = $foto->store(
                    'equipamento/atendimentos',
                    'public'
                );



                EquipamentoFoto::create([


                    'equipamento_atendimentos_id' => $atendimento->id,


                    'arquivo' => $arquivo,


                    'ativo' => true,


                    'created_by' => Auth::id(),


                ]);

            }


        }






        /*
        |--------------------------------------------------------------------------
        | Primeira movimentação
        |--------------------------------------------------------------------------
        */


        $status = EquipamentoStatus::where('id',$request->equipamento_status_id)
            ->where('ativo',true)
            ->firstOrFail();






        EquipamentoMovimentacao::create([


            'equipamento_atendimento_id' => $atendimento->id,


            'equipamento_status_id' => $status->id,


            'usuarios_id' => Auth::id(),


            'observacao' => 
                'Equipamento encaminhado para: '.$status->descricao,


            'data_movimentacao' => now(),


            'ativo' => true,


            'created_by' => Auth::id(),


        ]);








        DB::commit();

        event(new EquipamentosAtualizados());





        return redirect()

            ->route('atendimentos.index')

            ->with(
                'success',
                'Atendimento aberto e encaminhado com sucesso.'
            );





    } catch(\Exception $e){



        DB::rollBack();



        return back()

            ->withErrors(
                'Erro ao abrir atendimento: '.$e->getMessage()
            )

            ->withInput();


    }

}





      public function show($id)
{

    $atendimento = EquipamentoAtendimento::with([

        'equipamento',

        'unidadeOrigem',

        'usuario',

        'movimentacoes.status',

        'movimentacoes.usuario',

        'movimentacoes.empresa'

    ])->findOrFail($id);



    return view(
        'equipamento.atendimentos.show',
        compact('atendimento')
    );

}





    public function movimentar($id)
    {

        $atendimento = EquipamentoAtendimento::with([

            'equipamento',

            'unidadeOrigem',

            'movimentacoes.status',

            'movimentacoes.usuario',

            'movimentacoes.empresa',

            'movimentacoes.unidadeDestino'

        ])->findOrFail($id);




        $status = EquipamentoStatus::where('ativo', true)
            ->orderBy('ordem')
            ->get();




        $empresas = EquipamentoEmpresa::where('ativo', true)
            ->orderBy('nome_fantasia')
            ->get();




        $unidades = Unidade::where('apagado' ,'=', 0)
            ->where('os', '=', 'cejam')
            ->orderBy('unidade')
            ->get();




        return view(
            'equipamento.atendimentos.movimentar',
            compact(
                'atendimento',
                'status',
                'empresas',
                'unidades'
            )
        );

    }

 
    public function salvarMovimentacao(Request $request, $id)
{

    $request->validate([


        'equipamento_status_id' => [
            'required',
            'exists:equipamento_status,id'
        ],


        'equipamento_empresa_id' => [
            'nullable',
            'exists:equipamento_empresas,id'
        ],


        'foto' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048'
        ],


    ]);




    DB::beginTransaction();


    try {


        $atendimento = EquipamentoAtendimento::findOrFail($id);



        $statusId = $request->equipamento_status_id;






        /*
        |--------------------------------------------------------------------------
        | Atualiza unidade destino do atendimento
        |--------------------------------------------------------------------------
        */


        if($request->filled('unidade_destino_id')){


            $atendimento->update([


                'unidade_destino_id' =>
                    $request->unidade_destino_id,


                'updated_by' =>
                    Auth::id(),

            ]);


        }







        /*
        |--------------------------------------------------------------------------
        | Finalização
        |--------------------------------------------------------------------------
        */


        if($statusId == 9){


            $atendimento->update([


                'data_finalizacao' =>
                    now(),


                'updated_by' =>
                    Auth::id(),

            ]);


        }








        /*
        |--------------------------------------------------------------------------
        | Foto da movimentação
        |--------------------------------------------------------------------------
        */


        $arquivo = null;



        if($request->hasFile('foto')){


            $arquivo = $request
                ->file('foto')
                ->store(
                    'equipamento/movimentacoes',
                    'public'
                );


        }







        /*
        |--------------------------------------------------------------------------
        | Histórico
        |--------------------------------------------------------------------------
        */


        EquipamentoMovimentacao::create([


            'equipamento_atendimento_id' =>
                $atendimento->id,


            'equipamento_status_id' =>
                $statusId,


            'equipamento_empresa_id' =>
                $request->equipamento_empresa_id,


            'usuarios_id' =>
                Auth::id(),


            'observacao' =>
                $request->observacao,


            'foto' =>
                $arquivo,


            'data_movimentacao' =>
                now(),


            'ativo' =>
                true,


            'created_by' =>
                Auth::id(),


        ]);







        DB::commit();

        event(new EquipamentosAtualizados());




        return redirect()

            ->route(
                'atendimentos.show',
                $atendimento->id
            )

            ->with(
                'success',
                'Movimentação registrada com sucesso.'
            );




    }
    catch(\Exception $e){


        DB::rollBack();


        return back()

            ->withErrors([
                $e->getMessage()
            ])

            ->withInput();


    }

}


        public function movimentacoes()
    {
        return $this->hasMany(
            EquipamentoMovimentacao::class,
            'equipamento_atendimento_id'
        );
    }




    public function entrega()
    {
        return $this->hasOne(
            EquipamentoMovimentacao::class,
            'equipamento_atendimento_id'
        )
        ->where(
            'equipamento_status_id',
            8
        )
        ->latest(
            'data_movimentacao'
        );
    }


}