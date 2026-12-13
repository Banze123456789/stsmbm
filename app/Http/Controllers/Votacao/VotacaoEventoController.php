<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Cbo;
use App\Models\Unidade;
use App\Models\User;
use App\Models\Votacao\VotacaoCandidato;
use App\Models\Votacao\VotacaoEvento;
use App\Models\Votacao\VotacaoEventoCbo;
use App\Models\Votacao\VotacaoEventoUnidade;
use App\Models\Votacao\VotacaoVoto;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VotacaoEventoController extends Controller
{
    /**
     * Lista eventos
     */
    public function index(Request $request)
    {
        $agora = now();
        $categoria = $request->query('categoria', 'vigentes');

        if (! in_array($categoria, ['vigentes', 'futuros', 'encerrados'], true)) {
            $categoria = 'vigentes';
        }

        $totaisEventos = [
            'vigentes' => VotacaoEvento::where('ativo', true)
                ->where('inicio', '<=', $agora)
                ->where('fim', '>=', $agora)
                ->count(),
            'futuros' => VotacaoEvento::where('inicio', '>', $agora)
                ->count(),
            'encerrados' => VotacaoEvento::where('fim', '<', $agora)
                ->count(),
        ];

        $consulta = VotacaoEvento::query();

        if ($categoria === 'vigentes') {
            $consulta->where('ativo', true)
                ->where('inicio', '<=', $agora)
                ->where('fim', '>=', $agora);
        } elseif ($categoria === 'futuros') {
            $consulta->where('inicio', '>', $agora);
        } else {
            $consulta->where('fim', '<', $agora);
        }

        $eventos = $consulta
            ->orderByDesc('inicio')
            ->paginate(10)
            ->appends(['categoria' => $categoria]);

        return view(
            'votacao.eventos.index',
            compact('eventos', 'categoria', 'totaisEventos')
        );
    }

    /**
     * Tela criar evento
     */
    public function create()
    {

           $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade', 'asc')
            ->get();

        $cbos = DB::table('cbo')
            ->select(
                'codigo',
                'descricao'  
            )
            ->orderBy('descricao')
            ->get();

        return view(
            'votacao.eventos.create',
            compact(
                'unidades',
                'cbos'
            )
        );

    }

    /**
     * Salvar evento
     */
    public function store(Request $request)
    {

        $request->validate([

            'titulo' => [
                'required',
                'max:150',
            ],

            'inicio' => [
                'required',
                'date',
            ],

            'fim' => [
                'required',
                'date',
                'after:inicio',
            ],

            'descricao' => [
                'nullable',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:4096',
            ],

            'unidades' => [
                'nullable',
                'array',
            ],

            'unidades.*' => [
                'nullable',
                'exists:unidades,idunidade',
            ],

            'cbos' => [
                'nullable',
                'array',
            ],

            'cbos.*' => [
                'nullable',
                'exists:cbo,codigo',
            ],
            'resultado_em' => [
                'required',
                'date',
                'after_or_equal:fim',
            ],

    

        ]);

        $inicio = Carbon::parse(
            $request->inicio
        );

        $fim = Carbon::parse(
            $request->fim
        );

        if ($inicio->lt(now())) {

            Log::warning(
                'Tentativa de criar votação com início no passado.',
                [
                    'usuario_id' => auth()->id(),
                    'inicio' => $inicio,
                ]
            );

            return back()

                ->withInput()

                ->with(
                    'error',
                    'A data inicial da votação não pode ser menor que a data atual.'
                );

        }

        if ($fim->lt(now())) {

            Log::warning(
                'Tentativa de criar votação com fim no passado.',
                [
                    'usuario_id' => auth()->id(),
                    'fim' => $fim,
                ]
            );

            return back()

                ->withInput()

                ->with(
                    'error',
                    'A data final da votação não pode ser menor que a data atual.'
                );

        }

        DB::beginTransaction();

        try {

            $foto = null;

            if ($request->hasFile('foto')) {

                $foto = $request
                    ->file('foto')
                    ->store(
                        'eventos',
                        'public'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | REGRAS DE ELEGIBILIDADE
            |--------------------------------------------------------------------------
            |
            | Só ativa validação se realmente existir cadastro.
            |
            */

            $validarUnidade = $request->boolean(
                'validar_unidade'
            );

            $validarCbo = $request->boolean(
                'validar_cbo'
            );

            /*
            |--------------------------------------------------------------------------
            | CRIA EVENTO
            |--------------------------------------------------------------------------
            */

                $evento = VotacaoEvento::create([

                'titulo' => $request->titulo,
                'descricao' => $request->descricao,
                'inicio' => $inicio,
                'fim' => $fim,
                'ativo' => $request->boolean('ativo'),
                'foto' => $foto,
                'validar_unidade' => $validarUnidade,
                'validar_cbo' => $validarCbo,

                'resultado_em' => Carbon::parse($request->resultado_em),

                'resultado_publicado_em' => null,

            ]);
            /*
            |--------------------------------------------------------------------------
            | UNIDADES PERMITIDAS
            |--------------------------------------------------------------------------
            */

            if ($validarUnidade) {

                foreach (
                    array_filter($request->unidades) as $idUnidade
                ) {

                    VotacaoEventoUnidade::create([

                        'evento_id' => $evento->id,

                        'idunidade' => $idUnidade,

                    ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | CBOS PERMITIDOS
            |--------------------------------------------------------------------------
            */

            if ($validarCbo) {

                foreach (
                    array_filter($request->cbos) as $codigoCbo
                ) {

                    VotacaoEventoCbo::create([

                        'evento_id' => $evento->id,

                        'cbo' => $codigoCbo,

                    ]);

                }

            }

            DB::commit();

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'success',
                    'Evento cadastrado com sucesso.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'Erro ao cadastrar evento de votação: '
                .$e->getMessage()
            );

            return back()

                ->withInput()

                ->with(
                    'error',
                    'Erro ao cadastrar o evento.'
                );

        }

    }

    /**
     * Exibe evento
     */
    public function show(VotacaoEvento $votacaoEvento)
    {

        return view(
            'votacao_eventos.show',
            compact('votacaoEvento')
        );

    }

    /**
     * Tela edição evento
     */
    public function edit($id)
    {

        $evento = VotacaoEvento::with([

            'unidadesPermitidas',

            'cbosPermitidos',

        ])->findOrFail($id);

             $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade', 'asc')
            ->get();

        $cbos = Cbo::orderBy('descricao')
            ->get();

        return view(
            'votacao.eventos.edit',
            compact(
                'evento',
                'unidades',
                'cbos'
            )
        );

    }

    /**
     * Atualiza evento
     */
    public function update(
        Request $request,
        VotacaoEvento $votacaoEvento
    ) {

        $request->validate([

            'titulo' => [
                'required',
                'max:150',
            ],

            'inicio' => [
                'required',
                'date',
            ],

            'fim' => [
                'required',
                'date',
                'after:inicio',
            ],

            'descricao' => [
                'nullable',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:4096',
            ],

            'unidades' => [
                'nullable',
                'array',
            ],

            'unidades.*' => [
                'nullable',
                'exists:unidades,idunidade',
            ],

            'cbos' => [
                'nullable',
                'array',
            ],

            'cbos.*' => [
                'nullable',
                'exists:cbo,codigo',
            ],
                'resultado_em' => [
                'required',
                'date',
                'after_or_equal:fim',
            ],

        
        

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | VERIFICA SE A VOTAÇÃO JÁ INICIOU
            |--------------------------------------------------------------------------
            */

            $votacaoIniciada = now()->gte(
                $votacaoEvento->inicio
                
            );
            $resultadoEm = $request->filled('resultado_em')
                ? Carbon::parse($request->resultado_em)
                : null;

            /*
            |--------------------------------------------------------------------------
            | TRATAMENTO DA FOTO
            |--------------------------------------------------------------------------
            */

            $foto = $votacaoEvento->foto;

            if ($request->hasFile('foto')) {

                $novaFoto = $request
                    ->file('foto')
                    ->store(
                        'eventos',
                        'public'
                    );

                if ($votacaoEvento->foto) {

                    \Storage::disk('public')
                        ->delete(
                            $votacaoEvento->foto
                        );

                }

                $foto = $novaFoto;

            }
            /*
        |--------------------------------------------------------------------------
        | PROTEÇÃO DATA INICIAL
        |--------------------------------------------------------------------------
        |
        | Depois que existir voto registrado,
        | a data inicial não pode ser alterada.
        |
        |--------------------------------------------------------------------------
        */

            $inicio = Carbon::parse(
                $request->inicio
            );

            if (
                $votacaoEvento->votos()->exists()
            ) {

                if (
                    ! $inicio->equalTo(
                        $votacaoEvento->inicio
                    )
                ) {

                    Log::warning(
                        'Tentativa de alterar início de votação bloqueada.',
                        [

                            'evento_id' => $votacaoEvento->id,

                            'usuario_id' => auth()->id(),

                            'inicio_original' => $votacaoEvento->inicio,

                            'inicio_tentativa' => $inicio,

                        ]
                    );

                }

                $inicio = $votacaoEvento->inicio;

            }

            /*
            |--------------------------------------------------------------------------
            | REGRAS DE ELEGIBILIDADE
            |--------------------------------------------------------------------------
            |
            | Após iniciar a votação não permite desligar
            | regras que já estavam configuradas.
            |
            |--------------------------------------------------------------------------
            */

            $validarUnidade = $request->boolean(
                'validar_unidade'
            );

            $validarCbo = $request->boolean(
                'validar_cbo'
            );

            /*
            |--------------------------------------------------------------------------
            | ATUALIZA EVENTO
            |--------------------------------------------------------------------------
            */

            $votacaoEvento->update([

                'titulo' => $votacaoIniciada
                        ? $votacaoEvento->titulo
                        : $request->titulo,

                'descricao' => $request->descricao,

                'foto' => $foto,

                'inicio' => $inicio,

                'fim' => Carbon::parse(
                    $request->fim
                ),

                'ativo' => $request->boolean(
                    'ativo'
                ),

                'validar_unidade' => $votacaoIniciada
                        ? $votacaoEvento->validar_unidade
                        : $validarUnidade,

                'validar_cbo' => $votacaoIniciada
                        ? $votacaoEvento->validar_cbo
                        : $validarCbo,

            ]);

            // Atualiza diretamente para garantir a persistência mesmo que
            // resultado_em não esteja no $fillable do Model.
            $votacaoEvento->resultado_em = $resultadoEm;
            $votacaoEvento->save();

            /*
            |--------------------------------------------------------------------------
            | ATUALIZA UNIDADES
            |--------------------------------------------------------------------------
            |
            | Antes do início:
            | - adiciona
            | - remove
            |
            | Após início:
            | - mantém existentes
            | - permite somente novas
            |
            |--------------------------------------------------------------------------
            */

            $unidadesRecebidas = $request->unidades ?? [];

            $unidadesAtuais = VotacaoEventoUnidade::where(

                'evento_id',

                $votacaoEvento->id

            )
                ->pluck('idunidade')
                ->toArray();

            if ($votacaoIniciada) {

                foreach ($unidadesRecebidas as $idUnidade) {

                    if (
                        ! in_array(
                            $idUnidade,
                            $unidadesAtuais
                        )
                    ) {

                        VotacaoEventoUnidade::create([

                            'evento_id' => $votacaoEvento->id,

                            'idunidade' => $idUnidade,

                        ]);

                    }

                }

            } else {

                VotacaoEventoUnidade::where(

                    'evento_id',

                    $votacaoEvento->id

                )->delete();

                foreach ($unidadesRecebidas as $idUnidade) {

                    VotacaoEventoUnidade::create([

                        'evento_id' => $votacaoEvento->id,

                        'idunidade' => $idUnidade,

                    ]);

                }

            }
            /*
        |--------------------------------------------------------------------------
        | ATUALIZA CBOs
        |--------------------------------------------------------------------------
        |
        | Antes do início:
        | - adiciona
        | - remove
        |
        | Após início:
        | - mantém existentes
        | - permite somente novos
        |
        |--------------------------------------------------------------------------
        */

            $cbosRecebidos = $request->cbos ?? [];

            $cbosAtuais = VotacaoEventoCbo::where(

                'evento_id',

                $votacaoEvento->id

            )
                ->pluck('cbo')
                ->toArray();

            if ($votacaoIniciada) {

                foreach ($cbosRecebidos as $codigoCbo) {

                    if (
                        ! in_array(
                            $codigoCbo,
                            $cbosAtuais
                        )
                    ) {

                        VotacaoEventoCbo::create([

                            'evento_id' => $votacaoEvento->id,

                            'cbo' => $codigoCbo,

                        ]);

                    }

                }

            } else {

                VotacaoEventoCbo::where(

                    'evento_id',

                    $votacaoEvento->id

                )->delete();

                foreach ($cbosRecebidos as $codigoCbo) {

                    VotacaoEventoCbo::create([

                        'evento_id' => $votacaoEvento->id,

                        'cbo' => $codigoCbo,

                    ]);

                }

            }

            DB::commit();

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'success',
                    'Evento atualizado com sucesso.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'Erro ao atualizar evento de votação: '
                .$e->getMessage()
            );

            return back()

                ->withInput()

                ->with(
                    'error',
                    'Erro ao atualizar o evento.'
                );

        }

    }

    /**
     * Excluir evento
     */
    public function destroy(
        VotacaoEvento $votacaoEvento
    ) {

        /*
        |--------------------------------------------------------------------------
        | NÃO PERMITE EXCLUIR EVENTO COM VOTOS
        |--------------------------------------------------------------------------
        */

        $temVotos = VotacaoVoto::where(

            'evento_id',

            $votacaoEvento->id

        )->exists();

        if ($temVotos) {

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'error',
                    'Não é possível excluir este evento porque já existem votos registrados.'
                );

        }

        /*
        |--------------------------------------------------------------------------
        | NÃO PERMITE EXCLUIR EVENTO COM CANDIDATOS
        |--------------------------------------------------------------------------
        */

        $temCandidatos = VotacaoCandidato::where(

            'evento_id',

            $votacaoEvento->id

        )->exists();

        if ($temCandidatos) {

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'error',
                    'Não é possível excluir este evento porque já existem candidatos vinculados.'
                );

        }

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | REMOVE REGRAS DE ELEGIBILIDADE
            |--------------------------------------------------------------------------
            */

            VotacaoEventoUnidade::where(

                'evento_id',

                $votacaoEvento->id

            )->delete();

            VotacaoEventoCbo::where(

                'evento_id',

                $votacaoEvento->id

            )->delete();

            /*
            |--------------------------------------------------------------------------
            | REMOVE EVENTO
            |--------------------------------------------------------------------------
            */

            $votacaoEvento->delete();

            DB::commit();

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'success',
                    'Evento removido com sucesso.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'Erro ao excluir evento de votação: '
                .$e->getMessage()
            );

            return redirect()

                ->route(
                    'votacao-eventos.index'
                )

                ->with(
                    'error',
                    'Erro ao remover o evento.'
                );

        }

    }

    /**
     * Pesquisa usuários
     */
    public function pesquisarUsuario(
        Request $request
    ) {

        $texto = $request->texto;

        $usuarios = User::where(

            'nome',

            'ilike',

            "%{$texto}%"

        )

            ->orWhere(

                'cpf',

                'like',

                "%{$texto}%"

            )

            ->limit(20)

            ->get();

        return response()->json(
            $usuarios
        );

    }

    /**
     * Ativa/Inativa evento
     */
    public function alterarStatus(
        VotacaoEvento $votacaoEvento
    ) {

        $votacaoEvento->update([

            'ativo' => ! $votacaoEvento->ativo,

        ]);

        return back()

            ->with(
                'success',
                'Status do evento atualizado com sucesso.'
            );

    }
}