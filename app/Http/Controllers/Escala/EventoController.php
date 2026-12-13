<?php
namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaEvento;
use App\Models\Escala\EscalaFolga;
use App\Services\Escala\Escala12x36AcessoService;
use App\Services\Escala\Escala12x36Service;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EventoController extends Controller
{
    /**
     * Registrar nova ocorrência.
     */
    public function store(
        Request $request,
        Escala12x36AcessoService $acesso,
        Escala12x36Service $service
    ) {
        $acesso->exigirGestao(auth()->user());

        $dados = $this->validarDados($request);

        $vinculo = EscalaColaborador::query()
            ->where('ativo', true)
            ->findOrFail($dados['escala_colaborador_id']);

        $inicio = CarbonImmutable::parse($dados['data_inicio'])->startOfDay();
        $fim = CarbonImmutable::parse($dados['data_fim'])->startOfDay();

        $this->validarConflitos(
            $vinculo->id,
            $inicio,
            $fim
        );

        EscalaEvento::query()->create([
            'escala_colaborador_id' => $vinculo->id,
            'tipo' => $dados['tipo'],
            'data_inicio' => $inicio->toDateString(),
            'data_fim' => $fim->toDateString(),
            'observacao' => $dados['observacao'] ?? null,
            'ativo' => true,
            'criado_por' => auth()->id(),
        ]);

        return $this->redirecionarEscala(
            $service,
            $inicio,
            $vinculo,
            'Ocorrência registrada na escala.'
        );
    }

    /**
     * Atualizar ocorrência existente.
     */
    public function update(
        Request $request,
        EscalaEvento $evento,
        Escala12x36AcessoService $acesso,
        Escala12x36Service $service
    ) {
        $acesso->exigirGestao(auth()->user());

        $dados = $this->validarDados($request);

        $vinculo = EscalaColaborador::query()
            ->where('ativo', true)
            ->findOrFail($dados['escala_colaborador_id']);

        $inicio = CarbonImmutable::parse($dados['data_inicio'])->startOfDay();
        $fim = CarbonImmutable::parse($dados['data_fim'])->startOfDay();

        $this->validarConflitos(
            $vinculo->id,
            $inicio,
            $fim,
            $evento->id
        );

        $evento->update([
            'escala_colaborador_id' => $vinculo->id,
            'tipo' => $dados['tipo'],
            'data_inicio' => $inicio->toDateString(),
            'data_fim' => $fim->toDateString(),
            'observacao' => $dados['observacao'] ?? null,
        ]);

        return $this->redirecionarEscala(
            $service,
            $inicio,
            $vinculo,
            'Ocorrência atualizada com sucesso.'
        );
    }

    /**
     * Excluir ocorrência.
     */
    public function destroy(
        EscalaEvento $evento,
        Escala12x36AcessoService $acesso,
        Escala12x36Service $service
    ) {
        $acesso->exigirGestao(auth()->user());

        $evento->load('escalaColaborador');

        $vinculo = $evento->escalaColaborador;

        $competencia = $service->competenciaDaData(
            CarbonImmutable::parse($evento->data_inicio)
        );

        $evento->delete();

        return redirect()
            ->route('escala12x36.index', [
                'ano' => $competencia['ano'],
                'mes' => $competencia['mes'],
                'turno' => $vinculo?->turno ?? 'diurno',
                'equipe' => $vinculo?->equipe ?? 'A',
            ])
            ->with('success', 'Ocorrência removida da escala.');
    }

    /**
     * Validar os dados recebidos.
     */
    private function validarDados(Request $request): array
    {
        return $request->validate([
            'escala_colaborador_id' => [
                'required',
                'integer',
                'exists:escala_12x36_colaboradores,id',
            ],
            'tipo' => [
                'required',
                'in:bh,ferias,afastamento',
            ],
            'data_inicio' => [
                'required',
                'date',
            ],
            'data_fim' => [
                'required',
                'date',
                'after_or_equal:data_inicio',
            ],
            'observacao' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);
    }

    /**
     * Verificar conflitos com outras ocorrências e folgas.
     */
    private function validarConflitos(
        int $colaboradorId,
        CarbonImmutable $inicio,
        CarbonImmutable $fim,
        ?int $eventoId = null
    ): void {

        $consulta = EscalaEvento::query()
            ->where('escala_colaborador_id', $colaboradorId)
            ->where('ativo', true)
            ->whereDate('data_inicio', '<=', $fim->toDateString())
            ->whereDate('data_fim', '>=', $inicio->toDateString());

        // Na edição, não considerar a própria ocorrência.
        if ($eventoId !== null) {
            $consulta->where('id', '<>', $eventoId);
        }

        if ($consulta->exists()) {
            throw ValidationException::withMessages([
                'data_inicio' => 'Já existe BH, Férias ou Afastamento nesse período para o colaborador.',
            ]);
        }

        $sobrepoeFolga = EscalaFolga::query()
            ->where('escala_colaborador_id', $colaboradorId)
            ->where('status', 'confirmada')
            ->whereBetween('data', [
                $inicio->toDateString(),
                $fim->toDateString(),
            ])
            ->exists();

        if ($sobrepoeFolga) {
            throw ValidationException::withMessages([
                'data_inicio' => 'O período possui uma folga confirmada. Cancele a folga antes de registrar a ocorrência.',
            ]);
        }
    }

    /**
     * Redirecionar para a competência correspondente.
     */
    private function redirecionarEscala(
        Escala12x36Service $service,
        CarbonImmutable $inicio,
        EscalaColaborador $vinculo,
        string $mensagem
    ) {
        $competencia = $service->competenciaDaData($inicio);

        return redirect()
            ->route('escala12x36.index', [
                'ano' => $competencia['ano'],
                'mes' => $competencia['mes'],
                'turno' => $vinculo->turno,
                'equipe' => $vinculo->equipe,
            ])
            ->with('success', $mensagem);
    }
}
