<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unidade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnidadeDashboardController extends Controller
{
    /**
     * Tela de gestão de dashboards por unidade.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Unidades
        |--------------------------------------------------------------------------
        */

        $unidades = Unidade::query()
            ->where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Dashboards ativos
        |--------------------------------------------------------------------------
        */

        $dashboards = DB::table('dashboards')
            ->where('ativo', true)
            ->orderBy('modulo')
            ->orderBy('ordem')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Quantidade de usuários ativos por unidade/dashboard
        |--------------------------------------------------------------------------
        */

        $acessos = DB::table('dashboard_usuario as du')
            ->join(
                'usuarios as u',
                'u.id',
                '=',
                'du.usuario_id'
            )
            ->where(
                'u.ativo',
                true
            )
            ->select(
                'u.idunidade',
                'du.dashboard_id',
                DB::raw('COUNT(DISTINCT u.id) as total')
            )
            ->groupBy(
                'u.idunidade',
                'du.dashboard_id'
            )
            ->get()
            ->mapWithKeys(function ($item) {

                return [
                    $item->idunidade . '_' . $item->dashboard_id
                        => (int) $item->total
                ];
            });


        /*
        |--------------------------------------------------------------------------
        | Total de usuários ativos por unidade
        |--------------------------------------------------------------------------
        */

        $usuariosPorUnidade = DB::table('usuarios')
            ->where(
                'ativo',
                true
            )
            ->select(
                'idunidade',
                DB::raw('COUNT(id) as total')
            )
            ->groupBy(
                'idunidade'
            )
            ->pluck(
                'total',
                'idunidade'
            );


        return view(
            'admin.unidade.dashboard',
            compact(
                'unidades',
                'dashboards',
                'acessos',
                'usuariosPorUnidade'
            )
        );
    }


    /**
     * Libera, retira ou retira globalmente um dashboard.
     *
     * As ações globais liberam ou retiram somente o dashboard
     * selecionado dos usuários ativos, sem alterar senhas,
     * usuários, roles ou outras permissões.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'idunidade' => [
                    'required_unless:acao,retirar_todas,liberar_todas',
                    'nullable',
                    'integer',
                    'exists:unidades,idunidade',
                ],

                'dashboard_id' => [
                    'required',
                    'integer',
                    'exists:dashboards,id',
                ],

                'acao' => [
                    'required',
                    'in:liberar,retirar,liberar_todas,retirar_todas',
                ],
            ],
            [
                'idunidade.required_unless' =>
                    'Selecione uma unidade.',

                'idunidade.exists' =>
                    'A unidade selecionada não existe.',

                'dashboard_id.required' =>
                    'Selecione um dashboard.',

                'dashboard_id.exists' =>
                    'O dashboard selecionado não existe.',

                'acao.required' =>
                    'Informe a ação.',

                'acao.in' =>
                    'Ação inválida.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        $dashboard = DB::table('dashboards')
            ->where(
                'id',
                $validated['dashboard_id']
            )
            ->where(
                'ativo',
                true
            )
            ->first();


        if (!$dashboard) {

            return redirect()
                ->route(
                    'admin.unidade.dashboard.index'
                )
                ->with(
                    'error',
                    'O dashboard selecionado está inativo.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | LIBERAR OU RETIRAR DE TODAS AS UNIDADES
        |--------------------------------------------------------------------------
        |
        | A operação global atua somente sobre o dashboard selecionado
        | e somente sobre usuários ativos. Não altera senhas, usuários,
        | cargos, roles ou qualquer outra permissão.
        |
        */

        if (in_array($validated['acao'], ['liberar_todas', 'retirar_todas'], true)) {

            $usuarios = User::query()
                ->where('ativo', true)
                ->get(['id']);

            $adicionados = 0;
            $jaPossuiam = 0;
            $removidos = 0;

            DB::transaction(function () use (
                $usuarios,
                $validated,
                &$adicionados,
                &$jaPossuiam,
                &$removidos
            ) {

                foreach ($usuarios as $usuario) {

                    $consulta = DB::table('dashboard_usuario')
                        ->where('usuario_id', $usuario->id)
                        ->where('dashboard_id', $validated['dashboard_id']);

                    if ($validated['acao'] === 'liberar_todas') {

                        if ($consulta->exists()) {
                            $jaPossuiam++;
                            continue;
                        }

                        $inserido = DB::table('dashboard_usuario')
                            ->insertOrIgnore([
                                'usuario_id' => $usuario->id,
                                'dashboard_id' => $validated['dashboard_id'],
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                        if ($inserido) {
                            $adicionados++;
                        } else {
                            $jaPossuiam++;
                        }

                    } else {

                        $removidos += $consulta->delete();
                    }
                }
            });

            if ($validated['acao'] === 'liberar_todas') {

                return redirect()
                    ->route('admin.unidade.dashboard.index')
                    ->with(
                        'success',
                        'Liberação global concluída. ' .
                        $adicionados .
                        ' usuário(s) receberam acesso ao dashboard e ' .
                        $jaPossuiam .
                        ' já possuíam acesso.'
                    );
            }

            return redirect()
                ->route('admin.unidade.dashboard.index')
                ->with(
                    'success',
                    'Retirada global concluída. ' .
                    $removidos .
                    ' usuário(s) ativo(s) tiveram o acesso ao dashboard retirado de todas as unidades.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Usuários ativos da unidade
        |--------------------------------------------------------------------------
        */

        $usuarios = User::query()
            ->where(
                'idunidade',
                $validated['idunidade']
            )
            ->where(
                'ativo',
                true
            )
            ->get();


        if ($usuarios->isEmpty()) {

            return redirect()
                ->route(
                    'admin.unidade.dashboard.index'
                )
                ->with(
                    'warning',
                    'Não existem usuários ativos nesta unidade.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | LIBERAR
        |--------------------------------------------------------------------------
        */

        if ($validated['acao'] === 'liberar') {

            $adicionados = 0;
            $jaPossuiam = 0;


            DB::transaction(function () use (
                $usuarios,
                $validated,
                &$adicionados,
                &$jaPossuiam
            ) {

                foreach ($usuarios as $usuario) {

                    $possui = DB::table('dashboard_usuario')
                        ->where(
                            'usuario_id',
                            $usuario->id
                        )
                        ->where(
                            'dashboard_id',
                            $validated['dashboard_id']
                        )
                        ->exists();


                    if ($possui) {

                        $jaPossuiam++;

                        continue;
                    }


                    $inserido = DB::table('dashboard_usuario')
                        ->insertOrIgnore([
                            'usuario_id' =>
                                $usuario->id,

                            'dashboard_id' =>
                                $validated['dashboard_id'],

                            'created_at' =>
                                now(),

                            'updated_at' =>
                                now(),
                        ]);


                    if ($inserido) {

                        $adicionados++;

                    } else {

                        $jaPossuiam++;
                    }
                }
            });


            return redirect()
                ->route(
                    'admin.unidade.dashboard.index'
                )
                ->with(
                    'success',
                    'Dashboard liberado. ' .
                    $adicionados .
                    ' usuário(s) receberam a permissão e ' .
                    $jaPossuiam .
                    ' já possuíam acesso.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | RETIRAR DA UNIDADE
        |--------------------------------------------------------------------------
        */

        $removidos = 0;


        DB::transaction(function () use (
            $usuarios,
            $validated,
            &$removidos
        ) {

            foreach ($usuarios as $usuario) {

                $removidos += DB::table(
                    'dashboard_usuario'
                )
                    ->where(
                        'usuario_id',
                        $usuario->id
                    )
                    ->where(
                        'dashboard_id',
                        $validated['dashboard_id']
                    )
                    ->delete();
            }
        });


        return redirect()
            ->route(
                'admin.unidade.dashboard.index'
            )
            ->with(
                'success',
                'Dashboard processado. ' .
                $removidos .
                ' usuário(s) tiveram a permissão retirada.'
            );
    }
}