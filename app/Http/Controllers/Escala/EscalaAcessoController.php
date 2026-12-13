<?php
namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaUsuarioAcesso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscalaAcessoController extends Controller
{
    /**
     * Central de Gestão de Acesso.
     */
    public function index()
    {
        return view('acesso.index');
    }

    /**
     * Lista somente os usuários vinculados ao CBO
     * de Analista de Desenvolvimento de Sistemas.
     */
    private function escalaElegiveis(string $busca = '')
    {
        return User::query()
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('colaboradores')
                    ->join('cbo', 'cbo.codigo', '=', 'colaboradores.codigo')
                    ->whereColumn('colaboradores.id_colab', 'usuarios.id_colab')
                    ->whereRaw(
                        'LOWER(TRIM(cbo.descricao)) = ?',
                        ['analista de desenvolvimento de sistemas']
                    );
            })
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($filtro) use ($busca) {
                    $filtro->where('nome', 'like', '%' . $busca . '%')
                        ->orWhere('login', 'like', '%' . $busca . '%');
                });
            });
    }

    /**
     * Tela de administração de acesso às escalas.
     */
    public function escalasIndex(Request $request)
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403);

        $busca = trim((string) $request->query('busca', ''));

        $query = $this->escalaElegiveis($busca);

        $totalSelecionavel = (clone $query)->count();

        $usuarios = $query
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        // Carrega os acessos somente dos usuários da página atual.
        $acessos = EscalaUsuarioAcesso::query()
            ->whereIn('usuario_id', $usuarios->getCollection()->pluck('id'))
            ->get()
            ->keyBy('usuario_id');

        return view('escala.acesso.index', compact(
            'usuarios',
            'acessos',
            'busca',
            'totalSelecionavel'
        ));
    }

    /**
     * Aplica um dos três perfis exclusivos do módulo de Escalas.
     *
     * Não altera a tabela usuarios nem as roles do Spatie.
     */
    private function escalaAplicar(User $usuario, string $perfil): void
    {
        EscalaUsuarioAcesso::query()->updateOrCreate(
            [
                'usuario_id' => $usuario->id,
            ],
            [
                'perfil' => $perfil,
            ]
        );
    }

    /**
     * Atualização individual.
     */
    public function escalasUpdate(Request $request, User $usuario)
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403);

        $dados = $request->validate([
            'perfil' => [
                'required',
                'in:super-admin,analista,sem-acesso',
            ],
        ]);

        abort_unless(
            $this->escalaElegiveis()
                ->whereKey($usuario->getKey())
                ->exists(),
            403,
            'Usuário não pertence ao CBO autorizado para as escalas.'
        );

        DB::transaction(function () use ($usuario, $dados) {
            $this->escalaAplicar($usuario, $dados['perfil']);
        });

        return back()->with(
            'success',
            'Acesso às escalas atualizado.'
        );
    }

    /**
     * Atualização em lote:
     * somente usuários selecionados ou todos os resultados filtrados.
     */
    public function escalasLote(Request $request)
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403);

        $dados = $request->validate([
            'perfil' => [
                'required',
                'in:super-admin,analista,sem-acesso',
            ],
            'todos' => [
                'required',
                'boolean',
            ],
            'busca' => [
                'nullable',
                'string',
                'max:255',
            ],
            'usuarios' => [
                'required_if:todos,0',
                'array',
                'max:20',
            ],
            'usuarios.*' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],
        ]);

        $quantidade = DB::transaction(function () use ($dados) {
            $query = $this->escalaElegiveis(
                trim($dados['busca'] ?? '')
            );

            if (!$dados['todos']) {
                $query->whereKey($dados['usuarios'] ?? []);
            }

            $usuarios = $query
                ->lockForUpdate()
                ->get();

            abort_if(
                $usuarios->isEmpty(),
                422,
                'Selecione ao menos um usuário.'
            );

            if (!$dados['todos']) {
                abort_unless(
                    $usuarios->count() === count($dados['usuarios'] ?? []),
                    422,
                    'A seleção contém usuários indisponíveis. Atualize a página.'
                );
            }

            foreach ($usuarios as $usuario) {
                $this->escalaAplicar(
                    $usuario,
                    $dados['perfil']
                );
            }

            return $usuarios->count();
        });

        return redirect()
            ->route('acesso.escalas.index', [
                'busca' => $dados['busca'] ?? '',
            ])
            ->with(
                'success',
                "Acesso atualizado para {$quantidade} usuário(s)."
            );
    }
}
