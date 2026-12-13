<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\Escala40hColaborador;
use App\Models\Escala\Escala40hEvento;
use App\Models\Escala\Escala40hFeriado;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Configuracao40hController extends Controller
{
    private const CBO_ESCALA = 'Analista de desenvolvimento de sistemas';

    private function exigirGestor(): void
    {
        $user = auth()->user();

        $permitido = app(\App\Services\Escala\Escala12x36AcessoService::class)->podeGerir($user);

        abort_unless($permitido, 403);
    }

    public function index()
    {
        $this->exigirGestor();

        $usuariosDisponiveis = User::query()
            ->select([
                'usuarios.id',
                'usuarios.nome',
                'usuarios.login',
                'usuarios.id_colab',
                'usuarios.ativo',
            ])
            ->join(
                'colaboradores',
                'colaboradores.id_colab',
                '=',
                'usuarios.id_colab'
            )
            ->join(
                'cbo',
                'cbo.codigo',
                '=',
                'colaboradores.codigo'
            )
            ->with('colaborador')
            ->where('usuarios.ativo', true)
            ->where('colaboradores.ativo', true)
            ->whereNotNull('usuarios.id_colab')
            ->whereRaw(
                'LOWER(TRIM(cbo.descricao)) = ?',
                [mb_strtolower(self::CBO_ESCALA)]
            )
            ->orderBy('usuarios.nome')
            ->get();

        $vinculos = Escala40hColaborador::query()
            ->with(['usuario', 'colaborador'])
            ->orderBy('ativo', 'desc')
            ->orderBy('id')
            ->get();

        $eventos = Escala40hEvento::query()
            ->with('colaboradorEscala.colaborador')
            ->whereDate('data_fim', '>=', now()->startOfMonth()->toDateString())
            ->orderBy('data_inicio')
            ->limit(100)
            ->get();

        $feriados = Escala40hFeriado::query()
            ->whereDate('data', '>=', now()->startOfYear()->toDateString())
            ->orderBy('data')
            ->limit(100)
            ->get();

        return view('escala.40h.configuracoes', compact(
            'usuariosDisponiveis',
            'vinculos',
            'eventos',
            'feriados'
        ));
    }

    public function store(Request $request)
    {
        $this->exigirGestor();

        $dados = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            'hora_entrada' => ['required', 'date_format:H:i'],
            'hora_saida' => ['required', 'date_format:H:i', 'after:hora_entrada'],
            'telefone' => ['nullable', 'string', 'max:30'],
        ]);

        $usuario = User::query()
            ->with('colaborador')
            ->findOrFail($dados['usuario_id']);

        if (
            !$usuario->ativo
            || !$usuario->id_colab
            || !$usuario->colaborador?->ativo
        ) {
            throw ValidationException::withMessages([
                'usuario_id' => 'Selecione um usuário ativo vinculado a colaborador ativo.',
            ]);
        }

        $cboValido = DB::table('colaboradores')
            ->join(
                'cbo',
                'cbo.codigo',
                '=',
                'colaboradores.codigo'
            )
            ->where('colaboradores.id_colab', $usuario->id_colab)
            ->whereRaw(
                'LOWER(TRIM(cbo.descricao)) = ?',
                [mb_strtolower(self::CBO_ESCALA)]
            )
            ->exists();

        if (!$cboValido) {
            throw ValidationException::withMessages([
                'usuario_id' => 'A Escala 40h aceita somente o CBO Analista de desenvolvimento de sistemas.',
            ]);
        }

        Escala40hColaborador::query()->updateOrCreate(
            ['id_colab' => $usuario->id_colab],
            [
                'usuario_id' => $usuario->id,
                'hora_entrada' => $dados['hora_entrada'],
                'hora_saida' => $dados['hora_saida'],
                // ESCALA40H_TELEFONE_CONFIGURAVEL_V1_0_1
                'telefone' => $dados['telefone'] ?: $usuario->colaborador?->telefone,
                'ativo' => true,
            ]
        );

        return back()->with('success', 'Colaborador incluído na Escala 40h.');
    }

    public function update(Request $request, Escala40hColaborador $vinculo)
    {
        $this->exigirGestor();

        $dados = $request->validate([
            'hora_entrada' => ['required', 'date_format:H:i'],
            'hora_saida' => ['required', 'date_format:H:i', 'after:hora_entrada'],
            'telefone' => ['nullable', 'string', 'max:30'],
        ]);

        $vinculo->update([
            'hora_entrada' => $dados['hora_entrada'],
            'hora_saida' => $dados['hora_saida'],
            'telefone' => $dados['telefone'] ?: null,
            'ativo' => true,
        ]);

        return back()->with('success', 'Horário atualizado.');
    }

    public function destroy(Escala40hColaborador $vinculo)
    {
        $this->exigirGestor();
        $vinculo->delete();

        return back()->with('success', 'Colaborador removido da Escala 40h.');
    }
}
