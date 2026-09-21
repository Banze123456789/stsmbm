<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AniversariantesWidgetService
{
    /**
     * Retorna os dados das visões disponíveis
     * para o usuário logado.
     *
     * As permissões são controladas através de:
     *
     * aniversariantes_unidade
     * aniversariantes_consolidado
     */
    public function dados(): array
    {
        return [
            'tem_unidade' => $this->temVisao(
                'aniversariantes_unidade'
            ),

            'tem_consolidado' => $this->temVisao(
                'aniversariantes_consolidado'
            ),

            'unidade' => $this->dadosUnidade(),

            'consolidado' => $this->dadosConsolidado(),
        ];
    }

    /**
     * Verifica se o usuário possui determinada visão.
     */
    public function temVisao(string $chave): bool
    {
        $usuario = Auth::user();

        if (!$usuario) {
            return false;
        }

        return $usuario
            ->dashboards()
            ->where(
                'dashboards.chave',
                $chave
            )
            ->where(
                'dashboards.ativo',
                true
            )
            ->exists();
    }

    /**
     * Dados da visão Unidade.
     *
     * Mostra somente os colaboradores da unidade
     * do usuário logado que fazem aniversário no
     * mês atual e possuem acesso ao sistema.
     */
    public function dadosUnidade()
    {
        $usuario = Auth::user();

        if (!$usuario || !$usuario->idunidade) {
            return collect();
        }

        return $this->dadosUnidadePorId(
            (int) $usuario->idunidade
        );
    }

    /**
     * Dados dos aniversariantes de uma unidade específica.
     *
     * Método utilizado pelo evento de atualização em tempo real
     * para atualizar a unidade que sofreu alteração.
     */
    public function dadosUnidadePorId(int $idunidade)
    {
        if ($idunidade <= 0) {
            return collect();
        }

        return $this->consultaAniversariantes()

            ->where(
                'u.idunidade',
                $idunidade
            )

            ->orderBy(
                DB::raw(
                    'EXTRACT(DAY FROM c.datanasc)'
                )
            )

            ->get();
    }

    /**
     * Dados da visão Consolidado.
     *
     * Mostra os aniversariantes de todas as unidades
     * que possuem acesso ao sistema.
     */
    public function dadosConsolidado()
    {
        return $this->consultaAniversariantes()

            ->orderBy(
                DB::raw(
                    'EXTRACT(DAY FROM c.datanasc)'
                )
            )

            ->get();
    }

    /**
     * Consulta base dos aniversariantes.
     *
     * Somente usuários que possuem acesso ao sistema
     * são considerados.
     *
     * Relacionamentos:
     *
     * usuarios
     *     ↓
     * colaboradores
     *     ↓
     * cbo
     *
     * e
     *
     * usuarios
     *     ↓
     * unidades
     */
    private function consultaAniversariantes()
    {
        $mesAtual = now()->month;

        return DB::table('usuarios as u')

            /*
            |--------------------------------------------------------------------------
            | Usuário precisa estar vinculado a um colaborador
            |--------------------------------------------------------------------------
            */

            ->whereNotNull(
                'u.id_colab'
            )

            /*
            |--------------------------------------------------------------------------
            | Colaborador
            |--------------------------------------------------------------------------
            */

            ->join(
                'colaboradores as c',
                'c.id_colab',
                '=',
                'u.id_colab'
            )

            /*
            |--------------------------------------------------------------------------
            | CBO
            |--------------------------------------------------------------------------
            */

            ->join(
                'cbo',
                'cbo.codigo',
                '=',
                'c.codigo'
            )

            /*
            |--------------------------------------------------------------------------
            | Unidade
            |--------------------------------------------------------------------------
            */

            ->leftJoin(
                'unidades as un',
                'un.idunidade',
                '=',
                'u.idunidade'
            )

            /*
            |--------------------------------------------------------------------------
            | Somente usuário ativo
            |--------------------------------------------------------------------------
            */

            ->where(
                'u.ativo',
                true
            )

            /*
            |--------------------------------------------------------------------------
            | Somente colaborador ativo
            |--------------------------------------------------------------------------
            */

            ->where(
                'c.ativo',
                true
            )

            /*
            |--------------------------------------------------------------------------
            | Precisa possuir data de nascimento
            |--------------------------------------------------------------------------
            */

            ->whereNotNull(
                'c.datanasc'
            )

            /*
            |--------------------------------------------------------------------------
            | SOMENTE ANIVERSARIANTES DO MÊS ATUAL
            |--------------------------------------------------------------------------
            */

            ->whereMonth(
                'c.datanasc',
                $mesAtual
            )

            ->select(

                'u.id',

                'u.id_colab',

                'u.idunidade',

                'u.foto',

                'c.nome',

                'c.datanasc',

                'c.codigo as codigo_cbo',

                'cbo.descricao as cargo',

                'un.unidade'

            );
    }
}