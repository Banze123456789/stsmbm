<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UsuariosAtivosWidgetService
{
    /**
     * Retorna os dados das visões disponíveis
     * para o usuário logado.
     *
     * As permissões são controladas através de:
     *
     * usuarios_unidade
     * usuarios_consolidado
     */
    public function dados(): array
    {
        return [
            'tem_unidade' => $this->temVisao('usuarios_unidade'),

            'tem_consolidado' => $this->temVisao(
                'usuarios_consolidado'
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
     * Mostra somente os usuários ativos
     * da unidade do usuário logado.
     */
    public function dadosUnidade(): array
    {
        $usuario = Auth::user();

        if (!$usuario || !$usuario->idunidade) {
            return [
                'total' => 0,
                'unidade' => '-',
            ];
        }

        return [
            'total' => DB::table('usuarios')
                ->where(
                    'idunidade',
                    $usuario->idunidade
                )
                ->where(
                    'ativo',
                    true
                )
                ->count(),

            'unidade' => $usuario->unidade->unidade ?? '-',
        ];
    }

    /**
     * Dados da visão Consolidado.
     *
     * Mostra usuários ativos de todas as unidades.
     */
    public function dadosConsolidado(): array
    {
        return [
            'total' => DB::table('usuarios')
                ->where(
                    'ativo',
                    true
                )
                ->count(),

            'porUnidade' => $this->ativosPorUnidade(),
        ];
    }

    /**
     * Usuários ativos agrupados por unidade.
     */
    private function ativosPorUnidade()
    {
        return DB::table('usuarios as u')

            ->join(
                'unidades as un',
                'un.idunidade',
                '=',
                'u.idunidade'
            )

            ->leftJoin(
                'sts',
                'sts.id_sts',
                '=',
                'un.id_sts'
            )

            ->where(
                'u.ativo',
                true
            )

            ->select(
                'un.idunidade',
                'un.unidade',
                'un.id_sts',
                'sts.descricao as sts_descricao',
                DB::raw(
                    'count(u.id) as total'
                )
            )

            ->groupBy(
                'un.idunidade',
                'un.unidade',
                'un.id_sts',
                'sts.descricao'
            )

            ->orderBy(
                'sts.descricao'
            )

            ->orderBy(
                'un.unidade'
            )

            ->get();
    }
}