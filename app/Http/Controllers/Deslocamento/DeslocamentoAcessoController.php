<?php

namespace App\Http\Controllers\Deslocamento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DeslocamentoAcessoController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403);

        $busca = trim((string) $request->query('busca', ''));

        $query = DB::table('usuarios as u')
            ->leftJoin('colaboradores as c', 'c.id_colab', '=', 'u.id_colab')
            ->leftJoin('deslocamento_usuarios_acessos as a', 'a.usuario_id', '=', 'u.id')
            ->select([
                'u.id',
                'u.nome',
                'u.login',
                'c.nome as colaborador_nome',
                'a.ativo as acesso_ativo',
            ])
            ->when($busca !== '', function ($q) use ($busca) {
                $q->where(function ($f) use ($busca) {
                    $f->where('u.nome', 'ilike', '%' . $busca . '%')
                      ->orWhere('u.login', 'ilike', '%' . $busca . '%')
                      ->orWhere('c.nome', 'ilike', '%' . $busca . '%');
                });
            })
            ->orderBy('u.nome');

        $totalUsuarios = (clone $query)->count('u.id');
        $usuarios = $query->paginate(20)->withQueryString();

        return view('deslocamento.acessos.index', compact(
            'usuarios', 'busca', 'totalUsuarios'
        ));
    }

    public function atualizar(Request $request, int $usuario)
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403);

        $dados = $request->validate([
            'ativo' => ['required', 'boolean'],
        ]);

        $existe = DB::table('usuarios')->where('id', $usuario)->exists();
        abort_unless($existe, 404, 'Usuário não encontrado.');

        $acesso = DB::table('deslocamento_usuarios_acessos')
            ->where('usuario_id', $usuario)
            ->first();

        if ($acesso) {
            DB::table('deslocamento_usuarios_acessos')
                ->where('usuario_id', $usuario)
                ->update([
                    'ativo' => (bool) $dados['ativo'],
                    'liberado_por' => $request->user()->id,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('deslocamento_usuarios_acessos')->insert([
                'usuario_id' => $usuario,
                'ativo' => (bool) $dados['ativo'],
                'liberado_por' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()
            ->route('deslocamentos.acessos.index', ['busca' => $request->input('busca')])
            ->with('success', $dados['ativo']
                ? 'Acesso ao módulo de Deslocamentos liberado.'
                : 'Acesso ao módulo de Deslocamentos revogado.');
    }
}
