<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardSeeder extends Seeder
{
    /**
     * Executa o cadastro das visões disponíveis no sistema.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PAINEL
        |--------------------------------------------------------------------------
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'painel_unidade',
            ],
            [
                'modulo' => 'painel',
                'nome' => 'Visão Unidade',
                'descricao' => 'Exibe os indicadores do Painel somente da unidade do usuário logado.',
                'icone' => 'fas fa-hospital',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'painel_consolidado',
            ],
            [
                'modulo' => 'painel',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os indicadores do Painel de todas as unidades que utilizam o Painel.',
                'icone' => 'fas fa-chart-bar',
                'ordem' => 2,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | USUÁRIOS
        |--------------------------------------------------------------------------
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'usuarios_unidade',
            ],
            [
                'modulo' => 'usuarios',
                'nome' => 'Visão Unidade',
                'descricao' => 'Exibe os usuários ativos somente da unidade do usuário logado.',
                'icone' => 'fas fa-user',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'usuarios_consolidado',
            ],
            [
                'modulo' => 'usuarios',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os usuários ativos de todas as unidades.',
                'icone' => 'fas fa-users',
                'ordem' => 2,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ANIVERSARIANTES
        |--------------------------------------------------------------------------
        |
        | Possui duas visões:
        |
        | aniversariantes_unidade:
        |     Mostra somente os aniversariantes da unidade
        |     do usuário logado.
        |
        | aniversariantes_consolidado:
        |     Mostra os aniversariantes de todas as unidades.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'aniversariantes_unidade',
            ],
            [
                'modulo' => 'aniversariantes',
                'nome' => 'Visão Unidade',
                'descricao' => 'Exibe os aniversariantes do mês somente da unidade do usuário logado.',
                'icone' => 'fas fa-birthday-cake',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'aniversariantes_consolidado',
            ],
            [
                'modulo' => 'aniversariantes',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os aniversariantes do mês de todas as unidades.',
                'icone' => 'fas fa-birthday-cake',
                'ordem' => 2,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ALMOXARIFADO
        |--------------------------------------------------------------------------
        |
        | O Almoxarifado possui somente visão consolidada.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'almoxarifado_consolidado',
            ],
            [
                'modulo' => 'almoxarifado',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os indicadores consolidados do TI Almoxarifado.',
                'icone' => 'fas fa-boxes',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | EQUIPAMENTOS
        |--------------------------------------------------------------------------
        |
        | Equipamentos possui somente visão consolidada.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'equipamentos_consolidado',
            ],
            [
                'modulo' => 'equipamentos',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os indicadores consolidados de TI Equipamentos.',
                'icone' => 'fas fa-desktop',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | PASSA PLANTÃO
        |--------------------------------------------------------------------------
        |
        | Passa Plantão possui somente visão consolidada.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'passaplantao_consolidado',
            ],
            [
                'modulo' => 'passaplantao',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os últimos registros do Passa Plantão de todas as unidades.',
                'icone' => 'fas fa-clipboard-check',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | PSE — PROGRAMA SAÚDE NA ESCOLA
        |--------------------------------------------------------------------------
        |
        | O PSE possui duas visões:
        |
        | pse_unidade:
        |     Mostra os indicadores do PSE somente da unidade
        |     do usuário logado.
        |
        | pse_consolidado:
        |     Mostra os indicadores do PSE de todas as unidades.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'pse_unidade',
            ],
            [
                'modulo' => 'pse',
                'nome' => 'Visão Unidade',
                'descricao' => 'Exibe os indicadores do PSE somente da unidade do usuário logado.',
                'icone' => 'fas fa-school',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'pse_consolidado',
            ],
            [
                'modulo' => 'pse',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os indicadores do PSE de todas as unidades.',
                'icone' => 'fas fa-chart-line',
                'ordem' => 2,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | TRANSPORTES
        |--------------------------------------------------------------------------
        |
        | O módulo Transportes possui duas visões:
        |
        | transportes_unidade:
        |     Mostra os indicadores de Transportes somente da unidade
        |     do usuário logado.
        |
        | transportes_consolidado:
        |     Mostra os indicadores consolidados de Transportes,
        |     sem detalhamento por unidade.
        |
        */

        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'transportes_unidade',
            ],
            [
                'modulo' => 'transportes',
                'nome' => 'Visão Unidade',
                'descricao' => 'Exibe os indicadores de Transportes somente da unidade do usuário logado.',
                'icone' => 'fas fa-route',
                'ordem' => 1,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );


        DB::table('dashboards')->updateOrInsert(
            [
                'chave' => 'transportes_consolidado',
            ],
            [
                'modulo' => 'transportes',
                'nome' => 'Visão Consolidado',
                'descricao' => 'Exibe os indicadores consolidados de Transportes, sem detalhamento por unidade.',
                'icone' => 'fas fa-chart-line',
                'ordem' => 2,
                'ativo' => true,
                'updated_at' => now(),
            ]
        );
    }
}