<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\Escala40hColaborador;
use App\Models\Escala\Escala40hEvento;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class Evento40hController extends Controller
{
    private function exigirGestor(): void
    {
        $user = auth()->user();

        $permitido = app(\App\Services\Escala\Escala12x36AcessoService::class)
            ->podeGerir($user);

        abort_unless($permitido, 403);
    }

    /** Cadastrar ocorrência. */
    public function store(Request $request)
    {
        $this->exigirGestor();

        $dados = $this->validarDados($request);

        $vinculo = Escala40hColaborador::query()
            ->where('ativo', true)
            ->findOrFail($dados['escala40h_colaborador_id']);

        $this->validarConflitos(
            $vinculo->id,
            $dados['data_inicio'],
            $dados['data_fim']
        );

        Escala40hEvento::query()->create([
            ...$dados,
            'criado_por' => auth()->id(),
        ]);

        return back()->with('success', 'Ocorrência registrada na Escala 40h.');
    }

    /** Atualizar ocorrência existente. */
    public function update(Request $request, Escala40hEvento $evento)
    {
        $this->exigirGestor();

        $dados = $this->validarDados($request);

        $vinculo = Escala40hColaborador::query()
            ->where('ativo', true)
            ->findOrFail($dados['escala40h_colaborador_id']);

        $this->validarConflitos(
            $vinculo->id,
            $dados['data_inicio'],
            $dados['data_fim'],
            $evento->id
        );

        $evento->update([
            'escala40h_colaborador_id' => $vinculo->id,
            'tipo' => $dados['tipo'],
            'data_inicio' => $dados['data_inicio'],
            'data_fim' => $dados['data_fim'],
            'observacao' => $dados['observacao'] ?? null,
        ]);

        return back()->with('success', 'Ocorrência atualizada na Escala 40h.');
    }

    /** Excluir ocorrência. */
    public function destroy(Escala40hEvento $evento)
    {
        $this->exigirGestor();

        $evento->delete();

        return back()->with('success', 'Ocorrência removida da Escala 40h.');
    }

    private function validarDados(Request $request): array
    {
        return $request->validate([
            'escala40h_colaborador_id' => [
                'required',
                'integer',
                'exists:escala_40h_colaboradores,id',
            ],
            'tipo' => ['required', 'in:bh,ferias,afastamento'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function validarConflitos(
        int $colaboradorId,
        string $dataInicio,
        string $dataFim,
        ?int $eventoId = null
    ): void {
        $consulta = Escala40hEvento::query()
            ->where('escala40h_colaborador_id', $colaboradorId)
            ->whereDate('data_inicio', '<=', $dataFim)
            ->whereDate('data_fim', '>=', $dataInicio);

        if ($eventoId !== null) {
            $consulta->where('id', '<>', $eventoId);
        }

        if ($consulta->exists()) {
            throw ValidationException::withMessages([
                'data_inicio' => 'Já existe BH, Férias ou Afastamento nesse período para o colaborador.',
            ]);
        }
    }
}
