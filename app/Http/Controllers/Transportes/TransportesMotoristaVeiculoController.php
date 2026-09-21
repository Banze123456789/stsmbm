<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\TransportesMotoristaVeiculo;
use App\Models\Transportes\Veiculo;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransportesMotoristaVeiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vinculos = TransportesMotoristaVeiculo::with([
            'motorista',
            'veiculo',
        ])
            ->orderByDesc('ativo')
            ->orderByDesc('data_inicio')
            ->get();

        return view(
            'transportes.motoristas_veiculos.index',
            compact('vinculos')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $motoristas = Motorista::where('ativo', true)
            ->where('tipo', 'MOTORISTA')
            ->orderBy('nome')
            ->get();

        $veiculos = Veiculo::where('ativo', true)
            ->orderBy('descricao')
            ->orderBy('placa')
            ->get();

        return view(
            'transportes.motoristas_veiculos.create',
            compact('motoristas', 'veiculos')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'motorista_id' => [
                'required',
                'integer',
                'exists:transportes_motoristas,id',
            ],
            'veiculo_id' => [
                'required',
                'integer',
                'exists:transportes_veiculos,id',
            ],
            'data_inicio' => [
                'required',
                'date',
            ],
            'data_fim' => [
                'nullable',
                'date',
                'after_or_equal:data_inicio',
            ],
            'ativo' => [
                'nullable',
                'boolean',
            ],
            'observacao' => [
                'nullable',
                'string',
            ],
        ]);

        $this->verificarSobreposicao(
            $validated['motorista_id'],
            $validated['veiculo_id'],
            $validated['data_inicio'],
            $validated['data_fim'] ?? null
        );

        TransportesMotoristaVeiculo::create([
            'motorista_id' => $validated['motorista_id'],
            'veiculo_id' => $validated['veiculo_id'],
            'data_inicio' => $validated['data_inicio'],
            'data_fim' => $validated['data_fim'] ?? null,
            'ativo' => $request->boolean('ativo', true),
            'observacao' => $validated['observacao'] ?? null,
        ]);

        return redirect()
            ->route('transportes.motoristas_veiculos.index')
            ->with('success', 'Vínculo entre motorista e veículo cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vinculo = TransportesMotoristaVeiculo::with([
            'motorista',
            'veiculo',
        ])->findOrFail($id);

        return view(
            'transportes.motoristas_veiculos.show',
            compact('vinculo')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vinculo = TransportesMotoristaVeiculo::findOrFail($id);

        $motoristas = Motorista::where('ativo', true)
            ->where('tipo', 'MOTORISTA')
            ->orderBy('nome')
            ->get();

        $veiculos = Veiculo::where('ativo', true)
            ->orderBy('descricao')
            ->orderBy('placa')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Inclui o motorista e veículo atualmente vinculados
        |--------------------------------------------------------------------------
        |
        | Isso permite editar um vínculo mesmo que algum deles tenha sido
        | posteriormente marcado como inativo.
        |
        */

        if (
            $vinculo->motorista_id &&
            !$motoristas->contains('id', $vinculo->motorista_id)
        ) {
            $motoristaAtual = Motorista::find($vinculo->motorista_id);

            if ($motoristaAtual) {
                $motoristas->push($motoristaAtual);
                $motoristas = $motoristas->sortBy('nome')->values();
            }
        }

        if (
            $vinculo->veiculo_id &&
            !$veiculos->contains('id', $vinculo->veiculo_id)
        ) {
            $veiculoAtual = Veiculo::find($vinculo->veiculo_id);

            if ($veiculoAtual) {
                $veiculos->push($veiculoAtual);
                $veiculos = $veiculos
                    ->sortBy(function ($veiculo) {
                        return ($veiculo->descricao ?? '') . ' ' . ($veiculo->placa ?? '');
                    })
                    ->values();
            }
        }

        return view(
            'transportes.motoristas_veiculos.edit',
            compact('vinculo', 'motoristas', 'veiculos')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vinculo = TransportesMotoristaVeiculo::findOrFail($id);

        $validated = $request->validate([
            'motorista_id' => [
                'required',
                'integer',
                'exists:transportes_motoristas,id',
            ],
            'veiculo_id' => [
                'required',
                'integer',
                'exists:transportes_veiculos,id',
            ],
            'data_inicio' => [
                'required',
                'date',
            ],
            'data_fim' => [
                'nullable',
                'date',
                'after_or_equal:data_inicio',
            ],
            'ativo' => [
                'nullable',
                'boolean',
            ],
            'observacao' => [
                'nullable',
                'string',
            ],
        ]);

        $this->verificarSobreposicao(
            $validated['motorista_id'],
            $validated['veiculo_id'],
            $validated['data_inicio'],
            $validated['data_fim'] ?? null,
            $vinculo->id
        );

        $vinculo->update([
            'motorista_id' => $validated['motorista_id'],
            'veiculo_id' => $validated['veiculo_id'],
            'data_inicio' => $validated['data_inicio'],
            'data_fim' => $validated['data_fim'] ?? null,
            'ativo' => $request->boolean('ativo', false),
            'observacao' => $validated['observacao'] ?? null,
        ]);

        return redirect()
            ->route('transportes.motoristas_veiculos.index')
            ->with('success', 'Vínculo atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * O vínculo não é apagado fisicamente.
     * Ele é encerrado para preservar o histórico.
     */
    public function destroy(string $id)
    {
        $vinculo = TransportesMotoristaVeiculo::findOrFail($id);

        $vinculo->update([
            'ativo' => false,
            'data_fim' => $vinculo->data_fim ?? now()->toDateString(),
        ]);

        return redirect()
            ->route('transportes.motoristas_veiculos.index')
            ->with('success', 'Vínculo encerrado com sucesso.');
    }

    /**
     * Verifica se motorista ou veículo já possuem vínculo
     * com período sobreposto.
     *
     * Regra:
     *
     * 08:00 -> 10:00
     * 10:00 -> 12:00
     *
     * Não existe sobreposição.
     *
     * Esta verificação trata apenas a vigência do vínculo.
     * A ocupação por horário de viagem será tratada posteriormente
     * na integração com as viagens/agendamentos.
     */
    private function verificarSobreposicao(
        int $motoristaId,
        int $veiculoId,
        string $dataInicio,
        ?string $dataFim = null,
        ?int $ignorarId = null
    ): void {
        $query = TransportesMotoristaVeiculo::query()
            ->where('ativo', true)
            ->where(function ($query) use ($motoristaId, $veiculoId) {
                $query
                    ->where('motorista_id', $motoristaId)
                    ->orWhere('veiculo_id', $veiculoId);
            });

        if ($ignorarId !== null) {
            $query->where('id', '!=', $ignorarId);
        }

        $vinculos = $query->get();

        foreach ($vinculos as $vinculo) {
            $novoInicio = $dataInicio;
            $novoFim = $dataFim;

            $existenteInicio = $vinculo->data_inicio?->format('Y-m-d');
            $existenteFim = $vinculo->data_fim?->format('Y-m-d');

            /*
            |--------------------------------------------------------------------------
            | Verifica sobreposição de datas
            |--------------------------------------------------------------------------
            |
            | Sem data_fim significa que o vínculo permanece aberto.
            |
            */

            $sobrepoe = false;

            if ($novoFim === null && $existenteFim === null) {
                $sobrepoe = true;
            } elseif ($novoFim === null) {
                $sobrepoe = $novoInicio <= $existenteFim;
            } elseif ($existenteFim === null) {
                $sobrepoe = $existenteInicio <= $novoFim;
            } else {
                $sobrepoe =
                    $novoInicio <= $existenteFim &&
                    $novoFim >= $existenteInicio;
            }

            if (!$sobrepoe) {
                continue;
            }

            if ((int) $vinculo->motorista_id === $motoristaId) {
                throw ValidationException::withMessages([
                    'motorista_id' =>
                        'Este motorista já possui outro vínculo ativo dentro deste período.',
                ]);
            }

            if ((int) $vinculo->veiculo_id === $veiculoId) {
                throw ValidationException::withMessages([
                    'veiculo_id' =>
                        'Este veículo já possui outro vínculo ativo dentro deste período.',
                ]);
            }
        }
    }
}