<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;

use App\Models\User;

use App\Models\Unidade;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage;

use Spatie\Permission\Models\Role;

use App\Models\Cbo;

use App\Models\Colaboradores;

use App\Models\FuncaoColaborador;





class UserController extends Controller

{

    /**

     * Lista os usuários.

     */

    public function index()

    {

        $users = User::with([

            'unidade',

            'roles' => function ($query) {
                $query->orderByRaw('LOWER(name) ASC');
            },

            'colaborador',

            'dashboards',

            'unidadesPermitidas',

        ])

            ->orderByRaw('LOWER(nome) ASC')

            ->get();



        return view(

            'admin.users.index',

            compact('users')

        );

    }





    /**

     * Formulário de criação.

     */

    public function create(Request $request)

    {

        $roles = Role::orderByRaw('LOWER(name) ASC')->get();



        $unidades = Unidade::where('apagado', 0)

            ->where('os', 'cejam')

            ->orderBy('unidade')

            ->get();





        /*

        |--------------------------------------------------------------------------

        | Dashboards disponíveis

        |--------------------------------------------------------------------------

        |

        | Somente dashboards ativos são apresentados

        | para atribuição ao usuário.

        |

        | O agrupamento por módulo permite:

        |

        | PAINEL

        |   - Visão Unidade

        |   - Visão Consolidado

        |

        | USUÁRIOS

        |   - Visão Unidade

        |   - Visão Consolidado

        |

        | ALMOXARIFADO

        |   - Visão Consolidado

        |

        | EQUIPAMENTOS

        |   - Visão Consolidado

        |

        */



        $dashboards = DB::table('dashboards')

            ->where('ativo', true)

            ->orderBy('modulo')

            ->orderBy('ordem')

            ->get()

            ->groupBy('modulo');





        $unidadesSelecionadas = old('unidades', []);



        return view(

            'admin.users.create',

            compact(

                'unidades',

                'roles',

                'dashboards',

                'unidadesSelecionadas'

            )

        );

    }





    /**

     * Salva novo usuário.

     */

    public function store(Request $request)

    {

        $validated = $request->validate([



            'nome' => [

                'required',

                'string',

                'max:255',

            ],



            'login' => [

                'required',

                'string',

                'max:255',

                'unique:usuarios,login',

            ],



            'email' => [

                'nullable',

                'email',

                'max:255',

            ],



            'id_colab' => [

                'required',

                'exists:colaboradores,id_colab',

            ],



            'password' => [

                'required',

                'string',

                'min:8',

                'confirmed',

            ],



            'idunidade' => [

                'required',

                'exists:unidades,idunidade',

            ],



            'unidades' => ['nullable', 'array'],

            'unidades.*' => ['integer', 'exists:unidades,idunidade'],



            'roles' => [

                'nullable',

                'array',

            ],



            'roles.*' => [

                'integer',

                'exists:roles,id',

            ],



            /*

            |--------------------------------------------------------------------------

            | Dashboards

            |--------------------------------------------------------------------------

            */



            'dashboards' => [

                'nullable',

                'array',

            ],



            'dashboards.*' => [

                'integer',

                'exists:dashboards,id',

            ],



        ], [



            'login.unique' =>

                'Este login já está em uso. Escolha outro.',



        ]);





        /*

        |--------------------------------------------------------------------------

        | Criação do usuário

        |--------------------------------------------------------------------------

        */



        $user = User::create([



            'nome' => $validated['nome'],



            'login' => $validated['login'],



            'email' => $validated['email'] ?? null,



            'password' => Hash::make(

                $validated['password']

            ),



            'idunidade' => $validated['idunidade'],



            'id_colab' => $validated['id_colab'],



            'senha_padrao' => true,



        ]);





        // A unidade de lotação sempre permanece autorizada.

        $unidadesPermitidas = collect($validated['unidades'] ?? [])

            ->push($validated['idunidade'])

            ->map(fn ($id) => (int) $id)

            ->unique()

            ->values()

            ->all();



        $user->unidadesPermitidas()->sync($unidadesPermitidas);



        /*

        |--------------------------------------------------------------------------

        | Cargos

        |--------------------------------------------------------------------------

        */



        if (!empty($validated['roles'])) {



            $roles = Role::whereIn(

                'id',

                $validated['roles']

            )

                ->pluck('name')

                ->toArray();



            $user->syncRoles($roles);

        }





        /*

        |--------------------------------------------------------------------------

        | Dashboards

        |--------------------------------------------------------------------------

        |

        | Se nenhum dashboard for selecionado,

        | o usuário ficará sem visão de dashboard.

        |

        */



        $user->dashboards()->sync(

            $validated['dashboards'] ?? []

        );





        return redirect()

            ->route('users.index')

            ->with(

                'success',

                'Usuário criado com sucesso!'

            );

    }





    /**

     * Formulário de edição.

     */

    public function edit(User $user)

    {

        $unidades = Unidade::where('apagado', 0)

            ->where('os', 'cejam')

            ->orderBy('unidade')

            ->get();





        $unidade_lotacao = $user->idunidade;

        $unidadesSelecionadas = old(

            'unidades',

            $user->unidadesPermitidas()->pluck('unidades.idunidade')->map(fn ($id) => (int) $id)->all()

        );



        $roles = Role::orderByRaw('LOWER(name) ASC')->get();





        /*

        |--------------------------------------------------------------------------

        | Dashboards disponíveis

        |--------------------------------------------------------------------------

        */



        $dashboards = DB::table('dashboards')

            ->where('ativo', true)

            ->orderBy('modulo')

            ->orderBy('ordem')

            ->get()

            ->groupBy('modulo');





        /*

        |--------------------------------------------------------------------------

        | Dashboards já atribuídos ao usuário

        |--------------------------------------------------------------------------

        */



        $dashboardsSelecionados = $user

            ->dashboards()

            ->pluck('dashboards.id')

            ->toArray();





        /*

        |--------------------------------------------------------------------------

        | Cargo (CBO) do colaborador

        |--------------------------------------------------------------------------

        |

        | O código do CBO já está gravado em colaboradores.codigo.

        | A descrição é buscada na tabela cbo pelo mesmo codigo.

        |

        */



        $cargoCbo = null;



        if ($user->colaborador) {



            $codigoCbo = $user->colaborador->codigo;



            if (!empty($codigoCbo)) {



                $cargoCbo = Cbo::where(

                    'codigo',

                    $codigoCbo

                )->first();

            }

        }





        return view(

            'admin.users.edit',

            compact(

                'user',

                'unidades',

                'roles',

                'unidade_lotacao',

                'dashboards',

                'dashboardsSelecionados',

                'cargoCbo',

                'unidadesSelecionadas'

            )

        );

    }





    /**

     * Atualiza usuário.

     */

    public function update(

        Request $request,

        User $user

    ) {

        $validated = $request->validate([



            'nome' => [

                'required',

                'string',

                'max:255',

            ],



            'login' => [

                'nullable',

            ],



            'email' => [

                'nullable',

                'email',

                'max:255',

            ],



            'idunidade' => [

                'required',

                'exists:unidades,idunidade',

            ],



            'unidades' => ['nullable', 'array'],

            'unidades.*' => ['integer', 'exists:unidades,idunidade'],



            'id_colab' => [

                'nullable',

                'exists:colaboradores,id_colab',

            ],



            'password' => [

                'nullable',

                'string',

                'min:8',

                'confirmed',

            ],



            'roles' => [

                'nullable',

                'array',

            ],



            'roles.*' => [

                'integer',

                'exists:roles,id',

            ],



            /*

            |--------------------------------------------------------------------------

            | Dashboards

            |--------------------------------------------------------------------------

            */



            'dashboards' => [

                'nullable',

                'array',

            ],



            'dashboards.*' => [

                'integer',

                'exists:dashboards,id',

            ],



        ]);





        /*

        |--------------------------------------------------------------------------

        | Dados do usuário

        |--------------------------------------------------------------------------

        */



        $user->nome = $validated['nome'];



        $user->login = $validated['login'];



        $user->email = $validated['email'] ?? null;



        $user->idunidade = $validated['idunidade'];



        $user->id_colab = $validated['id_colab'] ?? null;



        $user->ativo = $request->has('ativo')

            ? 1

            : 0;





        /*

        |--------------------------------------------------------------------------

        | Senha

        |--------------------------------------------------------------------------

        |

        | Somente força a troca de senha quando uma nova senha

        | for informada nesta tela. Alterações em outros dados

        | não obrigam o usuário a trocar a senha.

        |

        */



        if (!empty($validated['password'])) {



            $user->password = Hash::make(

                $validated['password']

            );



            $user->senha_padrao = true;

        }





        $user->save();



        // Sempre inclui a unidade de lotação entre as unidades autorizadas.

        $unidadesPermitidas = collect($validated['unidades'] ?? [])

            ->push($validated['idunidade'])

            ->map(fn ($id) => (int) $id)

            ->unique()

            ->values()

            ->all();



        $user->unidadesPermitidas()->sync($unidadesPermitidas);



        /*

        |--------------------------------------------------------------------------

        | Atualização de cargos

        |--------------------------------------------------------------------------

        */



        if (isset($validated['roles'])) {



            $user->syncRoles(

                array_map(

                    'intval',

                    $validated['roles']

                )

            );



        } else {



            $user->syncRoles([]);

        }





        /*

        |--------------------------------------------------------------------------

        | Atualização das visões do Dashboard

        |--------------------------------------------------------------------------

        |

        | Se não marcou nenhuma:

        |

        | dashboard_usuario

        |     fica sem registros para este usuário.

        |

        */



        $user->dashboards()->sync(

            $validated['dashboards'] ?? []

        );





        return redirect()

            ->route('users.index')

            ->with(

                'success',

                'Usuário atualizado com sucesso!'

            );

    }









    /**

     * Troca a unidade ativa da sessão sem alterar a unidade de lotação.

     */

    public function trocarUnidade(Request $request)

    {

        $validated = $request->validate([

            'idunidade' => ['required', 'integer', 'exists:unidades,idunidade'],

        ]);



        $user = Auth::user();

        $idunidade = (int) $validated['idunidade'];



        abort_unless(

            $user && $user->unidadesPermitidas()->where('unidades.idunidade', $idunidade)->exists(),

            403,

            'Você não tem acesso a esta unidade.'

        );



        $unidade = Unidade::where('idunidade', $idunidade)

            ->where('apagado', 0)

            ->firstOrFail();



        $request->session()->put([

            'idunidade' => (int) $unidade->idunidade,

            'unidade' => $unidade->unidade,

        ]);



        return redirect()->back()->with('success', 'Unidade ativa alterada para ' . $unidade->unidade . '.');

    }



    /**

     * Perfil.

     */

    public function perfil()

    {

        $user = Auth::user();



        $user->load('colaborador');



        $cargoCbo = null;

        $funcao = null;



        if ($user->colaborador) {



            $codigoCbo = $user->colaborador->codigo;



            if (!empty($codigoCbo)) {



                $cargoCbo = Cbo::where(

                    'codigo',

                    $codigoCbo

                )->first();

            }



            if (!empty($user->colaborador->id_funcao)) {



                $funcao = FuncaoColaborador::where(

                    'id_funcao',

                    $user->colaborador->id_funcao

                )->first();

            }

        }



        return view(

            'perfil.index',

            compact(

                'user',

                'cargoCbo',

                'funcao'

            )

        );

    }





    /**

     * Atualização do perfil.

     */

    public function perfil_update(

        Request $request,

        User $user

    ) {

        // O número do conselho pertence ao cadastro do colaborador.

        // Mantemos somente os números, sem pontos, traços ou espaços.

        $request->merge([

            'nr_conselho' => $request->filled('nr_conselho')

                ? preg_replace('/\D/', '', $request->input('nr_conselho'))

                : null,

        ]);



        $request->validate([

            'nr_conselho' => [

                'nullable',

                'digits_between:1,50',

            ],

        ]);



        $data = $request->only([

            'nome',

            'login',

            'email',

            'email_copia',

        ]);





        /*

        |--------------------------------------------------------------------------

        | Alteração de senha

        |--------------------------------------------------------------------------

        */



        if (!empty($request->password)) {



            $data['password'] = Hash::make(

                $request->password

            );

        }





        /*

        |--------------------------------------------------------------------------

        | Foto do perfil

        |--------------------------------------------------------------------------

        */



        if ($request->hasFile('foto')) {



            if (

                $user->foto &&

                Storage::disk('public')

                    ->exists($user->foto)

            ) {



                Storage::disk('public')

                    ->delete($user->foto);

            }





            $data['foto'] = $request

                ->file('foto')

                ->store(

                    'usuarios/perfil',

                    'public'

                );

        }





        $user->update($data);



        /*

         |--------------------------------------------------------------------------

         | Conselho profissional

         |--------------------------------------------------------------------------

         |

         | O número do conselho é um dado do colaborador, não do usuário.

         | Atualizamos somente o campo nr_conselho, sem alterar os demais

         | dados do colaborador.

         |

         */

        if ($user->id_colab) {



            DB::table('colaboradores')

                ->where('id_colab', $user->id_colab)

                ->update([

                    'nr_conselho' => $request->input('nr_conselho') ?: null,

                    'updated_by' => Auth::id(),

                ]);

        }





        return redirect()

            ->route('perfil')

            ->with(

                'success',

                'Perfil atualizado com sucesso!'

            );

    }





    /**

     * Formulário para troca obrigatória de senha.

     */

    public function formSenhaObrigatoria()

    {

        return view(

            'auth.senha-obrigatoria'

        );

    }





    /**

     * Atualiza senha obrigatória.

     */

    public function updateSenhaObrigatoria(

        Request $request

    ) {

        $request->validate([



            'password' => [



                'required',



                'min:8',



                'confirmed',



            ],



        ]);





        $user = Auth::user();





        $user->update([



            'password' => Hash::make(

                $request->password

            ),



            'senha_padrao' => false,



            'password_updated_at' => now(),



        ]);





        Auth::logout();





        return redirect()

            ->route('login');

    }





    public function exportarExcel()

    {

        $users = User::with([

            'unidade',

            'roles',

            'colaborador',

            'dashboards',

            'unidadesPermitidas',

        ])

            ->orderBy('nome')

            ->get();



        $nomeArquivo = 'usuarios_' . now()->format('Y-m-d_H-i-s') . '.xls';



        return response()->streamDownload(

            function () use ($users) {



                echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';

                echo '<head><meta charset="UTF-8"></head>';

                echo '<body>';



                echo '<table border="1">';



                echo '<tr>';

                echo '<th colspan="10">Usuários Cadastrados</th>';

                echo '</tr>';



                echo '<tr>';

                echo '<th>Nome</th>';

                echo '<th>Login (CPF)</th>';

                echo '<th>E-mail</th>';

                echo '<th>Unidade de Lotação</th>';

                echo '<th>Quantidade de Unidades de Acesso</th>';

                echo '<th>Unidades Autorizadas</th>';

                echo '<th>Cargos</th>';

                echo '<th>Painéis</th>';

                echo '<th>Status</th>';

                echo '<th>Colaborador</th>';

                echo '</tr>';



                foreach ($users as $user) {



                    echo '<tr>';



                    echo '<td>' . e($user->nome ?? '-') . '</td>';



                    $cpf = preg_replace('/\D/', '', (string) ($user->login ?? ''));



                    echo '<td style="mso-number-format:\'@\';">'

                        . e($cpf !== '' ? str_pad($cpf, 11, '0', STR_PAD_LEFT) : '-')

                        . '</td>';



                    echo '<td>' . e($user->email ?? '-') . '</td>';



                    echo '<td>' . e($user->unidade->unidade ?? '-') . '</td>';



                    $unidadesAcesso = $user->unidadesPermitidas->unique('idunidade');



                    echo '<td>' . $unidadesAcesso->count() . '</td>';



                    echo '<td>' . e($unidadesAcesso->pluck('unidade')->implode(', ') ?: '-') . '</td>';



                    echo '<td>' .

                        e(

                            $user->roles

                                ->pluck('name')

                                ->implode(', ')

                        ) .

                        '</td>';



                    echo '<td>' .

                        e(

                            $user->dashboards

                                ->map(function ($dashboard) {

                                    return $dashboard->modulo . ' - ' . $dashboard->nome;

                                })

                                ->implode(', ')

                        ) .

                        '</td>';



                    echo '<td>' .

                        ($user->ativo ? 'Ativo' : 'Inativo') .

                        '</td>';



                    echo '<td>' .

                        e($user->colaborador->nome ?? 'Sem colaborador') .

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





    /**

     * Busca colaboradores para seleção no cadastro de usuário.

     */

    public function search(Request $request)

    {

        $query = $request->get('q');



        if (!$query) {

            return response()->json([]);

        }





        $colaboradores = Colaboradores::query()

            ->leftJoin('cbo', 'colaboradores.codigo', '=', 'cbo.codigo')

            ->where(function ($q) use ($query) {

                $q->where('colaboradores.nome', 'ilike', "%{$query}%")

                  ->orWhere('colaboradores.cpf', 'like', "%{$query}%");

            })

            ->where('colaboradores.ativo', true)

            ->limit(10)

            ->get([

                'colaboradores.id_colab',

                'colaboradores.nome',

                'colaboradores.cpf',

                'colaboradores.email',

                'colaboradores.id_unidade_exercicio',

                'colaboradores.codigo',

                'cbo.descricao as cbo_descricao',

            ]);



        return response()->json($colaboradores);

    }



}
