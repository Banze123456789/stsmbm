<?php
namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\Equipe;
use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\Quadro;
use App\Services\Kanban\PermissaoKanbanService;
use App\Services\Kanban\QuadroService;
use Illuminate\Http\Request;

class QuadroController extends KanbanController
{
    public function index(Request $request)
    {
        $usuario = $this->usuario();

        $service = app(PermissaoKanbanService::class);

        $query = Quadro::with(['equipe', 'colunas'])
            ->where('ativo', true);

        // Bloqueio geral explícito impede qualquer acesso ao Kanban.
        if ($service->acessoGeralBloqueado($usuario)) {

            $query->whereRaw('1 = 0');

        } elseif (!$this->possuiVisualizacaoGlobal()) {

            // Consulta direta à tabela de autorizações individuais.
            // Evita possíveis interferências de escopos do model QuadroUsuario.
            $query->whereExists(function ($subquery) use ($usuario) {
                $subquery
                    ->selectRaw('1')
                    ->from('kanban_quadro_usuarios as qu')
                    ->whereColumn('qu.quadro_id', 'kanban_quadros.id')
                    ->where('qu.usuario_id', $usuario->id)
                    ->where('qu.ativo', true)
                    ->where(function ($permissao) {
                        $permissao->where('qu.visualizar', true)
                            ->orWhere('qu.gerenciar', true);
                    });
            });

            // Quadros vinculados a equipes exigem vínculo ativo.
            $query->where(function ($quadroQuery) use ($usuario) {

                $quadroQuery
                    ->whereNull('kanban_quadros.equipe_id')
                    ->orWhereExists(function ($vinculoQuery) use ($usuario) {
                        $vinculoQuery
                            ->selectRaw('1')
                            ->from('kanban_equipe_usuarios as keu')
                            ->whereColumn(
                                'keu.equipe_id',
                                'kanban_quadros.equipe_id'
                            )
                            ->where('keu.usuario_id', $usuario->id)
                            ->where('keu.ativo', true);
                    });
            });
        }

        // Filtro opcional por equipe.
        if ($request->filled('equipe_id')) {
            $query->where('equipe_id', $request->integer('equipe_id'));
        }

        // Listagem dos quadros autorizados.
        $quadros = $query
            ->orderBy('ordem')
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        // Verifica se o usuário é administrador global.
        $administradorGlobal = $service->podeExecutar(
            $usuario,
            'gerenciar_quadros'
        );

        // Identifica as equipes administradas pelo usuário.
        $equipesGerenciadas = $administradorGlobal
            ? []
            : EquipeUsuario::query()
                ->where('usuario_id', $usuario->id)
                ->where('perfil', 'gestor')
                ->where('ativo', true)
                ->pluck('equipe_id')
                ->map(fn ($id) => (int) $id)
                ->all();

        $podeVerDesativados = $administradorGlobal
            || !empty($equipesGerenciadas);

        // Define a permissão de exclusão de cada quadro.
        foreach ($quadros as $quadro) {
            $quadro->pode_excluir = $administradorGlobal
                || (
                    (int) $quadro->criado_por === (int) $usuario->id
                    && $quadro->equipe_id !== null
                    && in_array(
                        (int) $quadro->equipe_id,
                        $equipesGerenciadas,
                        true
                    )
                );
        }

        return view(
            'kanban.quadros.index',
            compact('quadros', 'podeVerDesativados')
        );
    }

    public function desativados()
    {
        $usuario = $this->usuario();

        $service = app(PermissaoKanbanService::class);

        $administradorGlobal = $service->podeExecutar(
            $usuario,
            'gerenciar_quadros'
        );

        $query = Quadro::with(['equipe'])
            ->withCount(['colunas', 'cartoes'])
            ->where('ativo', false);

        if (!$administradorGlobal) {

            $equipesGerenciadas = EquipeUsuario::query()
                ->where('usuario_id', $usuario->id)
                ->where('perfil', 'gestor')
                ->where('ativo', true)
                ->pluck('equipe_id');

            $query->whereIn('equipe_id', $equipesGerenciadas)
                ->where('criado_por', $usuario->id);
        }

        $quadros = $query
            ->orderBy('nome')
            ->paginate(20);

        return view(
            'kanban.quadros.desativados',
            compact('quadros')
        );
    }

    public function reativar(Quadro $quadro, QuadroService $service)
    {
        $service->reativar($quadro, $this->usuario());

        return redirect()
            ->route('kanban.quadros.desativados')
            ->with(
                'success',
                'Quadro reativado com sucesso. Ele já está disponível na listagem principal.'
            );
    }

    public function create()
    {
        $usuario = $this->usuario();

        $permissaoService = app(PermissaoKanbanService::class);

        $administradorGlobal = $permissaoService->podeExecutar(
            $usuario,
            'gerenciar_quadros'
        );

        if ($administradorGlobal) {

            $equipes = Equipe::query()
                ->where('ativo', true)
                ->orderBy('nome')
                ->get();

        } else {

            $equipesGestor = EquipeUsuario::query()
                ->where('usuario_id', $usuario->id)
                ->where('perfil', 'gestor')
                ->where('ativo', true)
                ->select('equipe_id');

            $equipes = Equipe::query()
                ->where('ativo', true)
                ->whereIn('id', $equipesGestor)
                ->orderBy('nome')
                ->get();

            abort_if(
                $equipes->isEmpty(),
                403,
                'Você não possui vínculo ativo como gestor de nenhuma equipe.'
            );
        }

        return view(
            'kanban.quadros.create',
            compact('equipes')
        );
    }

    public function store(Request $request, QuadroService $service)
    {
        // A autorização é validada no serviço considerando a equipe escolhida.
        $dados = $request->validate([
            'equipe_id' => [
                'nullable',
                'integer',
                'exists:kanban_equipes,id'
            ],
            'nome' => [
                'required',
                'string',
                'max:150'
            ],
            'descricao' => [
                'nullable',
                'string'
            ],
            'cor' => [
                'nullable',
                'string',
                'max:30'
            ],
            'ordem' => [
                'nullable',
                'integer',
                'min:0'
            ],
        ]);

        $quadro = $service->criar($dados, $this->usuario());

        return redirect()
            ->route('kanban.quadros.show', $quadro)
            ->with('success', 'Quadro criado com sucesso.');
    }

    public function show(Quadro $quadro)
    {
        $this->autorizarVisualizacaoQuadro($quadro);

        $quadro->load([
            'equipe',
            'colunas' => fn ($query) => $query
                ->where('ativo', true)
                ->orderBy('ordem'),

            'colunas.cartoes' => fn ($query) => $query
                ->orderBy('ordem'),

            'colunas.cartoes.responsaveis',
        ]);

        $service = app(PermissaoKanbanService::class);

        // Mantém a regra atual de acesso à administração do quadro.
        $podeGerenciarAcessos =
            $service->podeExecutar(
                $this->usuario(),
                'gerenciar_quadros'
            )
            || $service->podeGerenciarQuadro(
                $this->usuario(),
                $quadro
            );

        return view(
            'kanban.quadros.show',
            compact('quadro', 'podeGerenciarAcessos')
        );
    }

    public function edit(Quadro $quadro)
    {
        $this->autorizarEdicaoQuadro(
            $quadro,
            'gerenciar_quadros'
        );

        $equipes = Equipe::query()
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view(
            'kanban.quadros.edit',
            compact('quadro', 'equipes')
        );
    }

    public function update(
        Request $request,
        Quadro $quadro,
        QuadroService $service
    ) {
        $this->autorizarEdicaoQuadro(
            $quadro,
            'gerenciar_quadros'
        );

        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:150'
            ],
            'descricao' => [
                'nullable',
                'string'
            ],
            'cor' => [
                'nullable',
                'string',
                'max:30'
            ],
            'ordem' => [
                'nullable',
                'integer',
                'min:0'
            ],
            'ativo' => [
                'required',
                'boolean'
            ],
        ]);

        $service->atualizar(
            $quadro,
            $dados,
            $this->usuario()
        );

        return redirect()
            ->route('kanban.quadros.show', $quadro)
            ->with('success', 'Quadro atualizado com sucesso.');
    }

    public function destroy(
        Quadro $quadro,
        QuadroService $service
    ) {
        $resultado = $service->excluir(
            $quadro,
            $this->usuario()
        );

        $mensagem = $resultado === 'desativado'
            ? 'Quadro desativado com sucesso. Os dados e o histórico foram preservados.'
            : 'Quadro excluído permanentemente com sucesso.';

        return redirect()
            ->route('kanban.quadros.index')
            ->with('success', $mensagem);
    }
}
