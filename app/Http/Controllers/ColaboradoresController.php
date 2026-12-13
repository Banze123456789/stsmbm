<?php



namespace App\Http\Controllers;



use App\Models\Colaboradores;

use Illuminate\Http\Request;

use App\Models\Unidade;

use App\Models\User;

use App\Models\Cbo;

use App\Models\FuncaoColaborador;

use App\Events\UsuariosAtivosAtualizados;

use App\Events\AniversariantesAtualizados;

use App\Services\Dashboard\AniversariantesWidgetService;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;

use Illuminate\Validation\Rule;



class ColaboradoresController extends Controller

{

    public function __construct()

    {

        $this->middleware('auth');

    }



    /**

     * Display a listing of the resource.

     */

    public function buscacolaboradores()

    {

        // dd('fdsafas');



        return view('colaboradores.index');

    }



    public function index()

    {

        // 1. Busca os dados no banco de dados usando o Model

        // $colaboradores = Colaboradores::all();



        // 2. Passa a variável para a view usando o método compact()

        // return view('colaboradores.index');

    }



    /**

     * Show the form for creating a new resource.

     */

    public function create()

    {

        $unidades = Unidade::all()

            ->where('apagado', '=', 0)

            ->where('os', '=', 'cejam');



        $cbos = Cbo::orderBy('descricao', 'asc')->get();



        $funcoes = FuncaoColaborador::where('ativo', true)

            ->orderBy('descricao', 'asc')

            ->get();



        return view(

            'colaboradores.create',

            compact('unidades', 'cbos', 'funcoes')

        );

    }



    public function store(Request $request)

    {

        $request->merge([

            'cpf' => $request->cpf

                ? preg_replace('/\D/', '', $request->cpf)

                : null

        ]);



        $request->validate([

            'nome' => 'required|string|max:255',

            'ativo' => 'required|boolean',

            'id_unidade_exercicio' => 'required',



            'cpf' => [

                'nullable',

                'digits:11',

                'unique:colaboradores,cpf',

            ],

        ], [

            'cpf.unique' =>

                'Este CPF já está cadastrado para outro colaborador.',



            'cpf.digits' =>

                'O CPF deve conter exatamente 11 números.',

        ]);



        Colaboradores::create([

            'nome' => $request->nome,

            'ativo' => (int) $request->ativo,

            'cpf' => preg_replace('/\D/', '', $request->cpf),

            'cartao_sus' => $request->cartao_sus,

            'codigo' => $request->codigo,

            'id_unidade_exercicio' => $request->id_unidade_exercicio,

            'id_funcao' => $request->id_funcao,

            'nr_conselho' => $request->nr_conselho,

            'datanasc' => $request->datanasc,

            'telefone' => preg_replace('/\D/', '', $request->telefone),

            'cep' => preg_replace('/\D/', '', $request->cep),

            'endereco' => $request->endereco,

            'bairro' => $request->bairro,

            'created_by' => Auth::id(),

            'updated_by' => Auth::id(),

        ]);



        $this->dispararAtualizacaoAniversariantes(

            (int) $request->id_unidade_exercicio

        );



        return redirect()

            ->route('buscacolaboradores')

            ->with('success', 'Colaborador cadastrado!');

    }



    public function edit($id)

    {

        $colaborador = Colaboradores::findOrFail($id);



        $unidades = Unidade::all()

            ->where('apagado', '=', 0)

            ->where('os', '=', 'cejam');



        $cbos = Cbo::orderBy('descricao', 'asc')->get();



        $funcoes = FuncaoColaborador::where('ativo', true)

            ->orderBy('descricao', 'asc')

            ->get();



        return view(

            'colaboradores.edit',

            compact('colaborador', 'unidades', 'cbos', 'funcoes')

        );

    }



    public function show($id)

    {

        $colaborador = Colaboradores::findOrFail($id);



        return view(

            'colaboradores.show',

            compact('colaborador')

        );

    }



    public function update(Request $request, $id_colab)

    {

        // dd($id);



        $colaborador = Colaboradores::findOrFail($id_colab);



        /*

        |--------------------------------------------------------------------------

        | Guarda a unidade anterior do colaborador

        |--------------------------------------------------------------------------

        |

        | Não altera nenhuma regra existente.

        | Apenas precisamos saber de onde o usuário estava saindo

        | para atualizar o Dashboard em tempo real.

        |

        */



        $unidadeAnteriorColaborador =

            $colaborador->id_unidade_exercicio;



        $request->merge([

            'cpf' => $request->cpf

                ? preg_replace('/\D/', '', $request->cpf)

                : null

        ]);



        $request->validate([

            'nome' => 'required|string|max:255',

            'ativo' => 'required|boolean',

            'cartao_sus' => 'nullable|string|max:30',

            'codigo' => 'nullable|string|max:20',

            'id_unidade_exercicio' => 'required',

            'nr_conselho' => 'nullable|string|max:50',

            'datanasc' => 'nullable|date',

            'telefone' => 'nullable|string|max:20',

            'cep' => 'nullable|string|max:10',

            'endereco' => 'nullable|string|max:255',

            'bairro' => 'nullable|string|max:255',



            'cpf' => [

                'nullable',

                'digits:11',

                Rule::unique('colaboradores', 'cpf')

                    ->ignore(

                        $colaborador->id_colab,

                        'id_colab'

                    ),

            ],

        ], [

            'cpf.unique' =>

                'Este CPF já está cadastrado para outro colaborador.',



            'cpf.digits' =>

                'O CPF deve conter exatamente 11 números.',

        ]);



        // $cpf = $request->cpf

        //     ? preg_replace('/\D/', '', $request->cpf)

        //     : null;



        // if ($cpf) {

        //

        //     $existe = Colaboradores::where('cpf', $cpf)

        //         ->where(

        //             'id_colab',

        //             '!=',

        //             $colaborador->id_colab

        //         )

        //         ->exists();

        //

        //     if ($existe) {

        //         return back()

        //             ->withErrors([

        //                 'cpf' =>

        //                     'CPF já está cadastrado para outro colaborador.'

        //             ])

        //             ->withInput();

        //     }

        // }



        // dd($request->datanasc);



        $colaborador->update([

            'nome' => $request->nome,

            'ativo' => $request->ativo,



            // remove máscara do CPF (ponto e traço)

            'cpf' => preg_replace(

                '/\D/',

                '',

                $request->cpf

            ),



            'cartao_sus' => $request->cartao_sus,

            'codigo' => $request->codigo,

            'id_unidade_exercicio' =>

                $request->id_unidade_exercicio,

            'id_funcao' => $request->id_funcao,



            // campo opcional (nr_conselho)

            'nr_conselho' => $request->nr_conselho,



            'datanasc' => $request->datanasc

                ? date(

                    'Y-m-d',

                    strtotime($request->datanasc)

                )

                : null,



            'telefone' => preg_replace(

                '/\D/',

                '',

                $request->telefone

            ),



            'cep' => preg_replace(

                '/\D/',

                '',

                $request->cep

            ),



            'endereco' => $request->endereco,

            'bairro' => $request->bairro,

            'updated_by' => Auth::id(),

        ]);



        /*

        |--------------------------------------------------------------------------

        | Usuário do sistema vinculado ao colaborador

        |--------------------------------------------------------------------------

        |

        | Mantemos exatamente a regra existente:

        |

        | colaborador.id_unidade_exercicio

        |              ↓

        | usuario.idunidade

        |

        */



        $usuarioSistema = User::where(

            'id_colab',

            $colaborador->id_colab

        )->first();



        if ($usuarioSistema) {



            /*

            |--------------------------------------------------------------------------

            | Guarda a unidade anterior do usuário

            |--------------------------------------------------------------------------

            */



            $unidadeAnteriorUsuario =

                $usuarioSistema->idunidade;



            $cpfLimpo = preg_replace(

                '/\D/',

                '',

                $request->cpf

            );



            /*

            |--------------------------------------------------------------------------

            | Atualização existente do usuário

            |--------------------------------------------------------------------------

            |

            | Não removemos nem alteramos os campos já existentes.

            |

            */



            $usuarioSistema->update([

                'idunidade' =>

                    $colaborador->id_unidade_exercicio,



                'nome' =>

                    $colaborador->nome,



                'login' =>

                    $cpfLimpo

            ]);



            /*

            |--------------------------------------------------------------------------

            | Dashboard - Usuários Ativos

            |--------------------------------------------------------------------------

            |

            | Se o usuário está ativo e mudou de unidade,

            | precisamos atualizar:

            |

            | 1. Unidade anterior

            | 2. Unidade nova

            |

            | Assim:

            |

            | CTA       18 -> 17

            | Vera Cruz 10 -> 11

            |

            */



            if (

                (bool) $usuarioSistema->ativo

                && (int) $unidadeAnteriorUsuario

                    !== (int) $usuarioSistema->idunidade

            ) {



                /*

                |--------------------------------------------------------------------------

                | Unidade anterior

                |--------------------------------------------------------------------------

                */



                if (!empty($unidadeAnteriorUsuario)) {



                    $this->dispararAtualizacaoUsuariosAtivos(

                        (int) $unidadeAnteriorUsuario

                    );

                }



                /*

                |--------------------------------------------------------------------------

                | Unidade nova

                |--------------------------------------------------------------------------

                */



                if (!empty($usuarioSistema->idunidade)) {



                    $this->dispararAtualizacaoUsuariosAtivos(

                        (int) $usuarioSistema->idunidade

                    );

                }

            }

        }



        $user = Auth::user();



        if (

            $user &&

            $user->id_colab == $colaborador->id_colab

        ) {



            $unidade = \App\Models\Unidade::find(

                $colaborador->id_unidade_exercicio

            );



            session([

                'idunidade' =>

                    $colaborador->id_unidade_exercicio,



                'unidade' =>

                    $unidade->unidade

                    ?? 'Unidade não definida',



                'nome' =>

                    $colaborador->nome,



                'login' =>

                    $request->cpf

                    ? preg_replace(

                        '/\D/',

                        '',

                        $request->cpf

                    )

                    : $user->login,

            ]);



            $user->nome = $colaborador->nome;



            if ($request->cpf) {



                $user->login = preg_replace(

                    '/\D/',

                    '',

                    $request->cpf

                );

            }



            // salva no banco (caso ainda não tenha sido salvo acima)

            $user->save();



            // recarrega usuário atualizado na sessão

            Auth::setUser(

                $user->fresh()

            );

        }



        /*

        |--------------------------------------------------------------------------

        | Dashboard - Aniversariantes

        |--------------------------------------------------------------------------

        |

        | Atualiza a unidade anterior e a unidade nova quando necessário.

        | O consolidado também é atualizado pelo mesmo evento.

        |

        */



        $unidadesAniversariantes = collect([

            $unidadeAnteriorColaborador,

            $colaborador->id_unidade_exercicio,

        ])

            ->filter()

            ->map(fn ($id) => (int) $id)

            ->unique()

            ->values();



        foreach ($unidadesAniversariantes as $idunidadeAniversariantes) {

            $this->dispararAtualizacaoAniversariantes(

                $idunidadeAniversariantes

            );

        }



        return redirect()

            ->route('buscacolaboradores')

            ->with(

                'success',

                'Colaborador atualizado com sucesso!'

            );

    }



    /**

     * Busca colaboradores.

     */

    public function retornobuscacolaboradores(

        Request $request

    ) {

        $busca = $request->valor;



        $query = Colaboradores::query()

            ->leftJoin(

                'unidades',

                'colaboradores.id_unidade_exercicio',

                '=',

                'unidades.idunidade'

            )

            ->leftJoin(

                'cbo',

                'colaboradores.codigo',

                '=',

                'cbo.codigo'

            )

            ->leftJoin(

                'funcoes_colaboradores',

                'colaboradores.id_funcao',

                '=',

                'funcoes_colaboradores.id_funcao'

            )

            ->select(

                'colaboradores.id_colab',

                'colaboradores.nome',

                'colaboradores.ativo',

                'colaboradores.cpf',

                'colaboradores.cartao_sus',

                'cbo.descricao',

                'funcoes_colaboradores.descricao as funcao_descricao',

                'unidades.unidade'

            );



        // 🔍 BUSCA INTELIGENTE

        if (

            is_numeric($busca) &&

            strlen($busca) > 11

        ) {



            // CNS

            $query->where(

                'colaboradores.cartao_sus',

                'ilike',

                "%{$busca}%"

            );



        } elseif (

            is_numeric($busca) &&

            strlen($busca) <= 11

        ) {



            // CPF

            $query->where(

                'colaboradores.cpf',

                'ilike',

                "%{$busca}%"

            );



        } else {



            // NOME

            $query->where(

                'colaboradores.nome',

                'ilike',

                "%{$busca}%"

            );

        }



        $colaboradores = $query->get();



        // dd($colaboradores);



        return view(

            'colaboradores.index',

            compact('colaboradores')

        );

    }



    // public function search(Request $request)

    // {

    //

    //     $query = $request->get('q');

    //

    //     if (!$query) {

    //         return response()->json([]);

    //     }

    //

    //     $consulta = $colaboradores = Colaboradores::query()

    //         ->where(function ($q) use ($query) {

    //             $q->where(

    //                 'nome',

    //                 'ilike',

    //                 "%{$query}%"

    //             )

    //             ->orWhere(

    //                 'cpf',

    //                 'like',

    //                 "%{$query}%"

    //             );

    //         })

    //         ->where('ativo', true)

    //         ->limit(10)

    //         ->get();

    //

    //     return response()->json($colaboradores);

    // }



    public function relatorioExcel(Request $request)

    {

        $unidadeIds = array_values(array_filter(

            (array) $request->input('id_unidade_exercicio', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));



        $cboCodigos = array_values(array_filter(

            (array) $request->input('codigo', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));



        $funcaoIds = array_values(array_filter(

            (array) $request->input('id_funcao', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));

        $query = Colaboradores::query()

            ->leftJoin(

                'unidades',

                'colaboradores.id_unidade_exercicio',

                '=',

                'unidades.idunidade'

            )

            ->leftJoin(

                'cbo',

                'colaboradores.codigo',

                '=',

                'cbo.codigo'

            )

            ->leftJoin(

                'funcoes_colaboradores',

                'colaboradores.id_funcao',

                '=',

                'funcoes_colaboradores.id_funcao'

            )

            ->select(

                'colaboradores.id_colab',

                'colaboradores.nome',

                'colaboradores.cpf',

                'colaboradores.ativo',

                'colaboradores.codigo',

                'cbo.descricao as cbo_descricao',

                'funcoes_colaboradores.descricao as funcao_descricao',

                'unidades.unidade'

            );



        /*

        |--------------------------------------------------------------------------

        | FILTRO - UNIDADE

        |--------------------------------------------------------------------------

        */



        if (!empty($unidadeIds)) {



            $query->whereIn(

                'colaboradores.id_unidade_exercicio',

                $unidadeIds

            );

        }



        /*

        |--------------------------------------------------------------------------

        | FILTRO - CBO

        |--------------------------------------------------------------------------

        */



        if (!empty($cboCodigos)) {



            $query->whereIn(

                'colaboradores.codigo',

                $cboCodigos

            );

        }



        /*

        |--------------------------------------------------------------------------

        | FILTRO - FUNÇÃO

        |--------------------------------------------------------------------------

        */



        if (!empty($funcaoIds)) {



            $query->whereIn(

                'colaboradores.id_funcao',

                $funcaoIds

            );

        }



        /*

        |--------------------------------------------------------------------------

        | FILTRO - STATUS

        |--------------------------------------------------------------------------

        */



        // Por padrão, o relatório exibe apenas colaboradores ativos.

        // Quando o filtro é informado, respeita:

        // 1 = Ativo | 0 = Inativo | vazio = Todos.

        if ($request->has('ativo')) {



            if ($request->ativo !== '') {

                $query->where(

                    'colaboradores.ativo',

                    (int) $request->ativo

                );

            }



        } else {



            $query->where(

                'colaboradores.ativo',

                1

            );

        }



        /*

        |--------------------------------------------------------------------------

        | FILTRO - CPF

        |--------------------------------------------------------------------------

        */



        if (

            $request->filled('cpf')

        ) {



            $cpf = preg_replace(

                '/\D/',

                '',

                $request->cpf

            );



            if ($cpf !== '') {



                $query->where(

                    'colaboradores.cpf',

                    'ilike',

                    "%{$cpf}%"

                );

            }

        }



        $colaboradores = $query

            ->orderBy('colaboradores.nome')

            ->get();

        $cpfSemPontuacao = $request->boolean('cpf_sem_pontuacao');



        $nomeArquivo =

            'relatorio_colaboradores_' .

            now()->format('Y-m-d_H-i-s') .

            '.xls';



        return response()->streamDownload(

            function () use ($colaboradores, $cpfSemPontuacao) {



                echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';

                echo '<head>';

                echo '<meta charset="UTF-8">';

                echo '</head>';

                echo '<body>';



                echo '<table border="1">';



                echo '<tr>';

                echo '<th colspan="6">';

                echo 'Relatório de Colaboradores';

                echo '</th>';

                echo '</tr>';



                echo '<tr>';

                echo '<th>Nome</th>';

                echo '<th>CPF</th>';

                echo '<th>Código CBO</th>';

                echo '<th>CBO (Cargo)</th>';

                echo '<th>Função</th>';

                echo '<th>Unidade</th>';

                echo '<th>Status</th>';

                echo '</tr>';



                foreach (

                    $colaboradores as $colaborador

                ) {



                    $cpf = preg_replace(

                        '/\D/',

                        '',

                        $colaborador->cpf

                    );



                    if (!$cpfSemPontuacao && strlen($cpf) === 11) {



                        $cpf =

                            substr($cpf, 0, 3) . '.' .

                            substr($cpf, 3, 3) . '.' .

                            substr($cpf, 6, 3) . '-' .

                            substr($cpf, 9, 2);

                    }



                    echo '<tr>';



                    echo '<td>' .

                        e(

                            $colaborador->nome ?? '-'

                        ) .

                        '</td>';



                    echo '<td>' .

                        e($cpf ?: '-') .

                        '</td>';



                    echo '<td>' .

                        e(

                            $colaborador->codigo

                            ?? '-'

                        ) .

                        '</td>';



                    echo '<td>' .

                        e(

                            $colaborador->cbo_descricao

                            ?? '-'

                        );



                    if (!empty($colaborador->funcao_descricao)) {

                        echo ' (' .

                            e($colaborador->funcao_descricao) .

                            ')';

                    }



                    echo '</td>';



                    echo '<td>' .

                        e(

                            $colaborador->funcao_descricao

                            ?? '-'

                        ) .

                        '</td>';



                    echo '<td>' .

                        e(

                            $colaborador->unidade

                            ?? '-'

                        ) .

                        '</td>';



                    echo '<td>' .

                        (

                            $colaborador->ativo

                                ? 'Ativo'

                                : 'Inativo'

                        ) .

                        '</td>';



                    echo '</tr>';

                }



                echo '</table>';



                echo '</body>';

                echo '</html>';

            },

            $nomeArquivo,

            [

                'Content-Type' =>

                    'application/vnd.ms-excel; charset=UTF-8',

            ]

        );

    }



    public function search(Request $request)

    {

        $query = $request->get('q');



        if (!$query) {

            return response()->json([]);

        }



        /*

        |--------------------------------------------------------------------------

        | Busca colaborador + Cargo (CBO)

        |--------------------------------------------------------------------------

        |

        | O código está em colaboradores.codigo.

        | A descrição vem da tabela cbo através de cbo.codigo.

        |

        */



        $colaboradores = Colaboradores::query()

            ->leftJoin(

                'cbo',

                'colaboradores.codigo',

                '=',

                'cbo.codigo'

            )

            ->where(function ($q) use ($query) {



                $q->where(

                    'colaboradores.nome',

                    'ilike',

                    "%{$query}%"

                )

                ->orWhere(

                    'colaboradores.cpf',

                    'like',

                    "%{$query}%"

                );

            })

            ->where(

                'colaboradores.ativo',

                true

            )

            ->limit(10)

            ->get([

                'colaboradores.id_colab',

                'colaboradores.nome',

                'colaboradores.cpf',

                'colaboradores.id_unidade_exercicio',

                'colaboradores.codigo',

                'cbo.descricao as cbo_descricao',

            ]);



        return response()->json(

            $colaboradores

        );

    }



    /**

     * Relatório de colaboradores com filtros.

     */

    public function relatorio(Request $request)

    {

        $unidadeIds = array_values(array_filter(

            (array) $request->input('id_unidade_exercicio', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));



        $cboCodigos = array_values(array_filter(

            (array) $request->input('codigo', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));



        $funcaoIds = array_values(array_filter(

            (array) $request->input('id_funcao', []),

            fn ($valor) => $valor !== null && $valor !== ''

        ));

        $unidades = Unidade::query()

            ->where('apagado', 0)

            ->where('os', 'cejam')

            ->orderBy('unidade')

            ->get();



        $cbos = Cbo::query()

            ->orderBy('descricao')

            ->get();



        $funcoes = FuncaoColaborador::query()

            ->where('ativo', true)

            ->orderBy('descricao')

            ->get();



        $query = Colaboradores::query()

            ->leftJoin(

                'unidades',

                'colaboradores.id_unidade_exercicio',

                '=',

                'unidades.idunidade'

            )

            ->leftJoin(

                'cbo',

                'colaboradores.codigo',

                '=',

                'cbo.codigo'

            )

            ->leftJoin(

                'funcoes_colaboradores',

                'colaboradores.id_funcao',

                '=',

                'funcoes_colaboradores.id_funcao'

            )

            ->select(

                'colaboradores.id_colab',

                'colaboradores.nome',

                'colaboradores.cpf',

                'colaboradores.ativo',

                'colaboradores.codigo',

                'colaboradores.id_unidade_exercicio',

                'cbo.descricao as cbo_descricao',

                'funcoes_colaboradores.descricao as funcao_descricao',

                'unidades.unidade'

            );



        if (!empty($unidadeIds)) {



            $query->whereIn(

                'colaboradores.id_unidade_exercicio',

                $unidadeIds

            );

        }



        if (!empty($cboCodigos)) {



            $query->whereIn(

                'colaboradores.codigo',

                $cboCodigos

            );

        }



        if (!empty($funcaoIds)) {



            $query->whereIn(

                'colaboradores.id_funcao',

                $funcaoIds

            );

        }



        // Por padrão, o relatório exibe apenas colaboradores ativos.

        // Quando o filtro é informado, respeita:

        // 1 = Ativo | 0 = Inativo | vazio = Todos.

        if ($request->has('ativo')) {



            if ($request->ativo !== '') {

                $query->where(

                    'colaboradores.ativo',

                    (int) $request->ativo

                );

            }



        } else {



            $query->where(

                'colaboradores.ativo',

                1

            );

        }



        if (

            $request->filled('cpf')

        ) {



            $cpf = preg_replace(

                '/\D/',

                '',

                $request->cpf

            );



            $query->where(

                'colaboradores.cpf',

                'ilike',

                "%{$cpf}%"

            );

        }



        /*

         * O relatório pode possuir muitos colaboradores.

         *

         * Usamos cursor() para não carregar toda a coleção

         * de modelos Eloquent na memória antes de renderizar

         * a tabela.

         */

        // Totais do resultado atual, respeitando todos os filtros selecionados.

        $totalColaboradores = (clone $query)

            ->count('colaboradores.id_colab');



        $totalAtivos = (clone $query)

            ->where('colaboradores.ativo', 1)

            ->count('colaboradores.id_colab');



        $totalInativos = (clone $query)

            ->where('colaboradores.ativo', 0)

            ->count('colaboradores.id_colab');



        $colaboradores = $query

            ->orderBy('colaboradores.nome')

            ->cursor();



        return view(

            'colaboradores.relatorio',

            compact(

                'colaboradores',

                'unidades',

                'cbos',

                'funcoes',

                'totalColaboradores',

                'totalAtivos',

                'totalInativos'

            )

        );

    }



    /**

     * Dispara a atualização do widget de Usuários Ativos.

     *

     * A consulta só acontece quando existe uma alteração

     * que pode modificar a quantidade de usuários ativos.

     */

    /**

     * Dispara a atualização do widget de Aniversariantes.

     *

     * Atualiza a visão da unidade e a visão consolidada.

     */

    private function dispararAtualizacaoAniversariantes(

        int $idunidade

    ): void {



        if ($idunidade <= 0) {

            return;

        }



        event(

            new AniversariantesAtualizados(

                $idunidade

            )

        );

    }



    private function dispararAtualizacaoUsuariosAtivos(

        int $idunidade

    ): void {



        /*

        |--------------------------------------------------------------------------

        | Total da unidade

        |--------------------------------------------------------------------------

        */



        $totalUnidade = DB::table('usuarios')

            ->where(

                'idunidade',

                $idunidade

            )

            ->where(

                'ativo',

                true

            )

            ->count();



        /*

        |--------------------------------------------------------------------------

        | Total consolidado

        |--------------------------------------------------------------------------

        */



        $totalConsolidado = DB::table('usuarios')

            ->where(

                'ativo',

                true

            )

            ->count();



        /*

        |--------------------------------------------------------------------------

        | Totais por unidade

        |--------------------------------------------------------------------------

        */



        $unidades = DB::table('usuarios as u')

            ->join(

                'unidades as un',

                'un.idunidade',

                '=',

                'u.idunidade'

            )

            ->where(

                'u.ativo',

                true

            )

            ->select(

                'un.idunidade',

                'un.unidade',

                DB::raw(

                    'count(u.id) as total'

                )

            )

            ->groupBy(

                'un.idunidade',

                'un.unidade'

            )

            ->orderBy(

                'un.unidade'

            )

            ->get()

            ->map(function ($unidade) {



                return [

                    'idunidade' =>

                        (int) $unidade->idunidade,



                    'nome' =>

                        $unidade->unidade,



                    'total' =>

                        (int) $unidade->total,

                ];

            })

            ->values()

            ->toArray();



        /*

        |--------------------------------------------------------------------------

        | Evento Reverb

        |--------------------------------------------------------------------------

        */



        event(

            new UsuariosAtivosAtualizados(

                $idunidade,

                (int) $totalUnidade,

                (int) $totalConsolidado,

                $unidades

            )

        );

    }

}