<?php
namespace App\Services\Escala;

use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaUsuarioAcesso;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;

class Escala12x36AcessoService
{
    public const PERMISSAO_ANALISTA = 'escala12x36.analista';
    public const PERMISSAO_GESTOR = 'escala12x36.gestor';
    public const PERMISSAO_ADMIN = 'escala12x36.admin';

    /**
     * Apresenta a tela personalizada de bloqueio da Escala.
     */
    private function negarAcesso(string $mensagem): void
    {
        throw new HttpResponseException(
            response()->view(
                'escala.errors.403',
                ['mensagem' => $mensagem],
                403
            )
        );
    }

    /**
     * Retorna o registro de acesso do usuário.
     */
    private function acessoDoUsuario(?User $user): ?EscalaUsuarioAcesso
    {
        if (!$user) {
            return null;
        }

        return EscalaUsuarioAcesso::query()
            ->where('usuario_id', $user->id)
            ->first();
    }

    /**
     * Retorna o vínculo ativo do usuário com a Escala.
     */
    public function vinculoDoUsuario(?User $user): ?EscalaColaborador
    {
        if (!$user) {
            return null;
        }

        $query = EscalaColaborador::query()
            ->with(['usuario', 'colaborador'])
            ->where('ativo', true);

        $vinculo = (clone $query)
            ->where('usuario_id', $user->id)
            ->first();

        if ($vinculo) {
            return $vinculo;
        }

        if ($user->id_colab) {
            return (clone $query)
                ->whereNull('usuario_id')
                ->where('id_colab', $user->id_colab)
                ->first();
        }

        return null;
    }

    /**
     * Identifica o Super Admin geral do SIS20.
     * Não concede acesso automático à Escala.
     */
    public function ehAdministradorSistema(?User $user): bool
    {
        return $user && $user->hasRole('super-admin');
    }

    /**
     * Verifica se possui perfil Super Admin das Escalas.
     */
    public function podeGerir(?User $user): bool
    {
        $acesso = $this->acessoDoUsuario($user);

        return $acesso !== null
            && $acesso->perfil === EscalaUsuarioAcesso::PERFIL_SUPER_ADMIN;
    }

    /**
     * Verifica acesso ao calendário individual.
     */
    public function temPermissaoAnalista(?User $user): bool
    {
        $acesso = $this->acessoDoUsuario($user);

        if (!$acesso) {
            return false;
        }

        return in_array($acesso->perfil, [
            EscalaUsuarioAcesso::PERFIL_SUPER_ADMIN,
            EscalaUsuarioAcesso::PERFIL_ANALISTA,
        ], true);
    }

    /**
     * Identifica exclusivamente o perfil Analista.
     */
    public function ehAnalista(?User $user): bool
    {
        $acesso = $this->acessoDoUsuario($user);

        return $acesso !== null
            && $acesso->perfil === EscalaUsuarioAcesso::PERFIL_ANALISTA;
    }

    /**
     * Retorna o vínculo individual do usuário.
     */
    public function vinculoAnalista(?User $user): ?EscalaColaborador
    {
        if (!$this->temPermissaoAnalista($user)) {
            return null;
        }

        return $this->vinculoDoUsuario($user);
    }

    /**
     * Exige acesso ao módulo Escala.
     */
    public function exigirAcessoModulo(?User $user): void
    {
        if (!$user) {
            abort(401);
        }

        if (!$this->podeGerir($user) && !$this->ehAnalista($user)) {
            $this->negarAcesso(
                'Você não possui permissão para acessar o módulo de Escala de Plantão.'
            );
        }
    }

    /**
     * Exige perfil Super Admin das Escalas.
     */
    public function exigirGestao(?User $user): void
    {
        if (!$user) {
            abort(401);
        }

        if (!$this->podeGerir($user)) {
            $this->negarAcesso(
                'Seu acesso à Escala permite apenas o calendário individual.'
            );
        }
    }

    /**
     * Exige acesso ao calendário individual e vínculo ativo.
     */
    public function exigirAnalista(?User $user): EscalaColaborador
    {
        $this->exigirAcessoModulo($user);

        if (!$this->temPermissaoAnalista($user)) {
            $this->negarAcesso(
                'Seu usuário não possui permissão de Analista na Escala 12x36.'
            );
        }

        $vinculo = $this->vinculoDoUsuario($user);

        if (!$vinculo) {
            $this->negarAcesso(
                'Seu usuário não possui um vínculo de Analista ativo na Escala 12x36.'
            );
        }

        return $vinculo;
    }

    /**
     * Compatibilidade com controllers anteriores.
     */
    public function bloquearGestaoParaAnalista(?User $user): void
    {
        $this->exigirGestao($user);
    }
}
