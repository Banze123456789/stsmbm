<?php

namespace App\Http\Controllers;

use App\Models\ProtesesAcompanhamento;
use Illuminate\Http\Request;
use App\Models\Pacientes;
use App\Models\Unidade;
use App\Models\ProteseTipo;
use App\Models\ProtesesPlano;
use App\Models\TipoArcada;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\ProteseOcorrenciaRepeticao;
use Illuminate\Support\Facades\Auth;


class ProtesesAcompanhamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProtesesAcompanhamento $protesesAcompanhamento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProtesesAcompanhamento $protesesAcompanhamento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProtesesAcompanhamento $protesesAcompanhamento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProtesesAcompanhamento $protesesAcompanhamento)
    {
        //
    }


    public function protesemodal($id,$acao){
       
        $idunidade = Auth::user()->idunidade;

        $dados = DB::table('proteses_plano')
        ->select(
            'proteses_plano.id_protese_plano',
            'pacientes.paciente',
            'pacientes.cartaosus',
            'proteses_plano.id_protese_tipo',
            'proteses_plano.id_protese_arcada',
            'proteses_plano.quantidade',
            'unidades.unidade',
            'proteses_tipos.descricao as protese_tipo',
            'proteses_tipos.codigo',
            'proteses_arcadas.descricao as protese_arcada',
            'proteses_arcadas.quantidade as quantidade_arcada'
        )
        ->join('pacientes', 'pacientes.idpaciente', '=', 'proteses_plano.id_paciente')
        ->join('unidades', 'unidades.idunidade', '=', 'proteses_plano.id_unidade')
        ->join('proteses_tipos', 'proteses_tipos.id_protese_tipo', '=', 'proteses_plano.id_protese_tipo')
        ->join('proteses_arcadas', 'proteses_arcadas.id_protese_arcada', '=', 'proteses_plano.id_protese_arcada')
        ->where('proteses_plano.id_protese_plano', $id)
        ->where('proteses_plano.ativo', true)
        ->first(); // 👈 importante (1 registro)

       
         $ocorrencias = DB::table('proteses_ocorrencias')
        ->where('ativo', true) // ou 't' dependendo do banco
        ->where('id_protese_ocorrencia', '<>', 2)
        ->orderBy('id_protese_ocorrencia')
        ->get();


        $servicos = DB::table('proteses_servicos')
        ->where('ativo', true) // ou 't' se preferir
        ->where('id_protese_tipo', $dados->id_protese_tipo)
        ->orderBy('codigo_fase')
        ->get();

        $proteseocorrenciarepeticao = DB::table('proteses_ocorrencia_repeticao')
        ->select(
            'descricao as protese_ocorrencia_repeticao',
            'id_protese_ocorrencia_repeticao'
        )
        ->where('ativo', true) // ou 't'
        ->orderBy('id_protese_ocorrencia_repeticao')
        ->get();


        $colaboradores = DB::table('colaboradores')
        ->select('id_colab', 'nome', 'titulo')
        ->whereIn('codigo', [
            '223212','223220','223288','223240',
            '223248','223256','223268','223293'
        ])
        ->where('id_profissao', '!=', 6)
        ->where('ativo', 't')
        ->where('id_unidade_exercicio', $idunidade )
        ->get();




         $setado = DB::table('proteses_acompanhamento')
        ->select(
            'colaboradores.nome',
            'proteses_acompanhamento.id_protese_acompanhamento as codigo_acompanhamento',
            'proteses_acompanhamento.id_protese_servico',
            'proteses_acompanhamento.id_protese_ocorrencia',
            'proteses_servicos.fase',
            'proteses_servicos.codigo_fase',
            'proteses_servicos.dias_atraso',
            'proteses_ocorrencias.descricao as ocorrencia',
            'proteses_acompanhamento.observacao',
            'proteses_acompanhamento.cod_protese_lab',
            'proteses_acompanhamento.acontento',
            'proteses_acompanhamento.data_cadastro',
            'proteses_acompanhamento.data_entrega',
            'proteses_acompanhamento.data_retirada',
            'proteses_acompanhamento.id_protese_ocorrencia_repeticao',
            'proteses_ocorrencia_repeticao.descricao as proteses_ocorrencia_repeticao',
            'proteses_acompanhamento.id_colab'
        )
        ->join('colaboradores', 'colaboradores.id_colab', '=', 'proteses_acompanhamento.id_colab')
        ->leftJoin('proteses_servicos', 'proteses_servicos.id_protese_servico', '=', 'proteses_acompanhamento.id_protese_servico')
        ->join('proteses_ocorrencias', 'proteses_ocorrencias.id_protese_ocorrencia', '=', 'proteses_acompanhamento.id_protese_ocorrencia')
        ->leftJoin('proteses_ocorrencia_repeticao', 'proteses_acompanhamento.id_protese_ocorrencia_repeticao', '=', 'proteses_ocorrencia_repeticao.id_protese_ocorrencia_repeticao')
        ->where('proteses_acompanhamento.ativo', 't')
        ->where('proteses_acompanhamento.id_protese_plano', $id)
        ->orderBy('proteses_acompanhamento.id_protese_acompanhamento', 'desc')
        ->first();



        $historicos = DB::table('proteses_acompanhamento')
        ->select(
            'colaboradores.nome',
            'proteses_acompanhamento.id_protese_acompanhamento as codigo_acompanhamento',
            'proteses_acompanhamento.id_protese_servico',
            'proteses_acompanhamento.id_protese_ocorrencia',
            'proteses_servicos.fase',
            'proteses_servicos.codigo_fase',
            'proteses_servicos.dias_atraso',
            'proteses_ocorrencias.descricao as ocorrencia',
            'proteses_acompanhamento.observacao',
            'proteses_acompanhamento.cod_protese_lab',
            'proteses_acompanhamento.acontento',
            'proteses_acompanhamento.data_cadastro',
            'proteses_acompanhamento.data_entrega',
            'proteses_acompanhamento.data_retirada',
            'proteses_acompanhamento.id_protese_ocorrencia_repeticao',
            'proteses_ocorrencia_repeticao.descricao as proteses_ocorrencia_repeticao',
            'proteses_acompanhamento.id_colab'
        )
        ->join('colaboradores', 'colaboradores.id_colab', '=', 'proteses_acompanhamento.id_colab')
        ->leftJoin('proteses_servicos', 'proteses_servicos.id_protese_servico', '=', 'proteses_acompanhamento.id_protese_servico')
        ->join('proteses_ocorrencias', 'proteses_ocorrencias.id_protese_ocorrencia', '=', 'proteses_acompanhamento.id_protese_ocorrencia')
        ->leftJoin('proteses_ocorrencia_repeticao', 'proteses_acompanhamento.id_protese_ocorrencia_repeticao', '=', 'proteses_ocorrencia_repeticao.id_protese_ocorrencia_repeticao')
        ->where('proteses_acompanhamento.ativo', 't')
        ->where('proteses_acompanhamento.id_protese_plano', $id)
        ->orderBy('proteses_acompanhamento.id_protese_acompanhamento', 'desc')
        ->get();

       // dd($historicos);
           
        $mostrarBotaoApagar = false; 
      
        if($acao == 'acompanhar'){
            return view('odontologia.proteseacompanhamento', compact('dados','ocorrencias', 'servicos','colaboradores','proteseocorrenciarepeticao','setado','historicos')  );
        }
         if($acao == 'historico'){
            return view('odontologia.protesehistorico', compact('historicos','dados')  );
        }
        if($acao == 'apagaracompanhamento'){
            $mostrarBotaoApagar = true;
            return view('odontologia.protesehistorico', compact('historicos','dados','mostrarBotaoApagar')  );
        }
          
          
        

    }


    public function salvaracompanhamento(Request $request){
           $user = $request->user();
           parse_str($request->data, $dados);

            $id_colab = $dados['id_colab'];
            $id_protese_servico = $dados['id_protese_servico'];
            $id_protese_ocorrencia = $dados['id_protese_ocorrencia'];
            $id_protese_plano_acompanhamento  = $dados['id_protese_plano_acompanhamento'];
            $id_protese_ocorrencia_repeticao = $dados['id_protese_ocorrencia_repeticao'];
            $observacao =  $dados['observacao'];


             $valor_servico = DB::table('proteses_servicos')
            ->where('id_protese_servico', $id_protese_servico)
            ->value('valor');

            // dd($valor_servico);



        
            if(empty($id_protese_servico)){

                $id_protese_servico='0';
            }
               
            if($id_protese_ocorrencia == 26){
                    DB::table('proteses_plano')
                    ->where('id_protese_plano', $id_protese_plano_acompanhamento)
                    ->update([
                        'plano_concluido' => 2
                    ]);
            } 
            if($id_protese_ocorrencia == 27){
                    DB::table('proteses_plano')
                    ->where('id_protese_plano', $id_protese_plano_acompanhamento)
                    ->update([
                        'plano_concluido' => 3
                    ]);
            } 

            try {




                $id = DB::table('proteses_acompanhamento')->insertGetId([
                    'id_protese_plano' => $id_protese_plano_acompanhamento,
                    'id_protese_servico' => $id_protese_servico,
                    'id_protese_ocorrencia' => $id_protese_ocorrencia,
                    'observacao' => $observacao,
                    'id_colab' => $id_colab,
                    'id_sisusuario_update' => Auth::id(),
                    'id_protese_ocorrencia_repeticao' => $id_protese_ocorrencia_repeticao,
                    'valor_servico' => $valor_servico,
                    'ativo' => true
                ], 'id_protese_acompanhamento');

               //   dd('INSERIU ID: ' . $id);

                if ($id > 0) {
                     return response()->json(0);  
                } else {
                    return response()->json(1);
                }

            } catch (\Exception $e) {
               return response()->json('erro');
             // dd($e->getMessage());
            }





    }

    public function validarcpf($idpaciente){
 
        $pacientes = DB::table('pacientes')
        ->where('idpaciente', $idpaciente)
        ->first();
       
        return view('odontologia.validarcpf', compact('pacientes')  );


    }

    public function salvarcpf(Request $request){
           $user = $request->user();
           parse_str($request->data, $dados);
           
          


        try {
            $idsisusuario = $dados['idsisusuario'];
            $idpaciente = $dados['form_idpaciente'];
            $cpf_novo = $dados['cpf'];

            // Validação
            if (!$idpaciente || !$cpf_novo) {
                return response()->json(1);
            }

            // Update usando Query Builder (seguro)
            $update = DB::table('pacientes')
                ->where('idpaciente', $idpaciente)
                ->update([
                    'cpf' => $cpf_novo
                ]);

            return response()->json(0);

        } catch (\Exception $e) {
            return response()->json(1);
        }


    }

     public function apagarplanoprotese($idplanoprotese){
          //  parse_str($request->data, $dados);

          //  dd($idplanoprotese);
            $id_protese_plano_apagar = $idplanoprotese;
            $id_sisusuario = Auth::id();

                $updated = DB::table('proteses_plano')
                    ->where('ativo', 't')
                    ->where('id_protese_plano', $id_protese_plano_apagar)
                    ->update([
                        'ativo' => 'f',
                        'data_update' => now(),
                        'id_sisusuario_update' => $id_sisusuario
                    ]);

                return response()->json([
                    'status' => $updated ? 1 : 0
                ]);
                    


     }
}
