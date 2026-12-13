<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaCobertura;
use App\Models\Escala\EscalaConfiguracao;
use App\Models\Escala\EscalaFolga;
use App\Services\Escala\Escala12x36Service;
use App\Services\Escala\Escala12x36AcessoService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FolgaController extends Controller
{
    public function store(
        Request $request,
        Escala12x36Service $service,
        Escala12x36AcessoService $acesso
    ) {
        // SIS20_GESTOR_FOLGUISTA
        $acesso->exigirAcessoModulo(auth()->user());
        $gestor = $acesso->podeGerir(auth()->user());
        $vinculoAnalista = $gestor ? null : $acesso->exigirAnalista(auth()->user());

        $dados = $request->validate([
            'escala_colaborador_id' => [
                'required',
                'integer',
                'exists:escala_12x36_colaboradores,id',
            ],
            'data' => ['required', 'date'],
            'confirmacao_irreversivel' => ['accepted'],
        ]);

        $vinculo = EscalaColaborador::with(['usuario', 'colaborador'])
            ->findOrFail($dados['escala_colaborador_id']);

        abort_unless($vinculo->ativo, 422, 'O vínculo está inativo.');

        if (!$gestor && (int) $vinculoAnalista->id !== (int) $vinculo->id) {
            throw ValidationException::withMessages([
                'data' => 'Você só pode selecionar folga no seu próprio calendário.',
            ]);
        }

        $data = CarbonImmutable::parse($dados['data'])->startOfDay();
        // SIS20_LEMBRETES_FOLGAS_12X36_V1: prazo da competencia inicia em 11, fecha dia 10 anterior.
        $competenciaPrazo = $service->competenciaDaData($data);
        $periodoPrazo = $service->periodo($competenciaPrazo['ano'], $competenciaPrazo['mes']);
        $limitePrazo = CarbonImmutable::parse(
            $periodoPrazo['inicio']->subDay()->toDateString(),
            'America/Sao_Paulo'
        )->endOfDay();
        if (!$gestor && CarbonImmutable::now('America/Sao_Paulo')->gt($limitePrazo)) {
            throw ValidationException::withMessages([
                'data' => 'Prazo encerrado no dia 10 para esta competência. Procure o gestor da escala 12x36 para regularizar as folgas.',
            ]);
        }


        DB::transaction(function () use ($vinculo, $data, $service) {
            /*
             * IMPORTANTE:
             * A linha de configuração do turno funciona como mutex da transação.
             * PostgreSQL não permite FOR UPDATE em SELECT COUNT()/EXISTS agregado.
             * Ao bloquear esta linha primeiro, as confirmações do mesmo turno são
             * serializadas e os COUNTs abaixo podem ser executados sem FOR UPDATE.
             */
            $config = EscalaConfiguracao::query()
                ->where('turno', $vinculo->turno)
                ->where('ativo', true)
                ->lockForUpdate()
                ->first();

            if (!$config) {
                throw ValidationException::withMessages([
                    'data' => 'O turno ainda não possui uma data-base configurada.',
                ]);
            }

            if ($vinculo->isFolguista() && $service->coberturaDoFolguistaNaData($vinculo, $data)) {
                throw ValidationException::withMessages(['data' => 'O folguista possui cobertura atribuída nesta data. Ajuste a cobertura antes de selecionar folga.']);
            }

            if ($vinculo->isFolguista() && $service->descansoPosCobertura($vinculo, $data)) {
                throw ValidationException::withMessages([
                    'data' => 'Este dia é descanso após cobertura e não pode receber folga ou novo plantão.',
                ]);
            }

            if ($service->statusBase($vinculo, $data) !== 'P') {
                throw ValidationException::withMessages([
                    'data' => 'A folga só pode ser selecionada em um dia de Plantão (P).',
                ]);
            }

            if ($data->isBefore(now()->startOfDay())) {
                throw ValidationException::withMessages([
                    'data' => 'Não é possível selecionar uma folga em uma data passada.',
                ]);
            }

            if ($service->eventoNaData($vinculo, $data)) {
                throw ValidationException::withMessages([
                    'data' => 'Esta data possui BH, Férias ou Afastamento registrado e não pode receber uma folga.',
                ]);
            }

            $competencia = $service->competenciaDaData($data);
            $periodo = $service->periodo($competencia['ano'], $competencia['mes']);

            $totalPeriodo = EscalaFolga::query()
                ->where('escala_colaborador_id', $vinculo->id)
                ->where('status', 'confirmada')
                ->whereDate('data', '>=', $periodo['inicio']->toDateString())
                ->whereDate('data', '<=', $periodo['fim']->toDateString())
                ->count();

            if ($totalPeriodo >= Escala12x36Service::LIMITE_FOLGAS_MES) {
                throw ValidationException::withMessages([
                    'data' => 'Você já confirmou as 2 folgas permitidas neste período (11 a 10).',
                ]);
            }

            $jaExiste = EscalaFolga::query()
                ->where('escala_colaborador_id', $vinculo->id)
                ->whereDate('data', $data->toDateString())
                ->where('status', 'confirmada')
                ->exists();

            if ($jaExiste) {
                throw ValidationException::withMessages([
                    'data' => 'Esta folga já está confirmada e não pode ser alterada.',
                ]);
            }

            $totalEquipeNaData = $vinculo->isFolguista() ? 0 : $service->totalIndisponiveisEquipeNaData(
                $vinculo->turno,
                $vinculo->equipe,
                $data
            );

            if (
                $totalEquipeNaData
                >= Escala12x36Service::LIMITE_FOLGAS_MESMA_DATA
            ) {
                throw ValidationException::withMessages([
                    'data' => 'Esta data está indisponível: a cobertura mínima da equipe já foi atingida por folgas/BH/Férias/Afastamento.',
                ]);
            }

            $folga = EscalaFolga::query()->create([
                'escala_colaborador_id' => $vinculo->id,
                'data' => $data->toDateString(),
                'tipo' => 'folga_selecionada',
                'status' => 'confirmada',
                'confirmada_em' => now(),
                'confirmada_por' => auth()->id(),
            ]);

            // ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7
            // Se houver exatamente um Folguista disponível no mesmo turno,
            // a cobertura é vinculada automaticamente à equipe do colaborador.
            if (!$vinculo->isFolguista()) {
                $service->atribuirFolguistaAutomatico($vinculo, $data, $folga);
            }
        });

        $competencia = $service->competenciaDaData($data);

        return redirect()
            ->route('escala12x36.meu-calendario', [
                'vinculo' => $gestor ? $vinculo->id : null,
                'ano' => $competencia['ano'],
                'mes' => $competencia['mes'],
            ])
            ->with(
                'success',
                'Folga confirmada. Após a confirmação, a data não pode ser alterada.'
            );
    }

    public function destroy(
        Request $request,
        Escala12x36Service $service,
        Escala12x36AcessoService $acesso
    ) {
        $dados = $request->validate([
            'escala_colaborador_id' => [
                'required',
                'integer',
                'exists:escala_12x36_colaboradores,id',
            ],
            'data' => ['required', 'date'],
        ]);

        $user = auth()->user();

        // REGRA V1.4.2:
        // O Analista pode confirmar sua folga, mas NÃO pode cancelar/trocar
        // uma folga já confirmada. Somente Gestor/Admin da Escala pode fazê-lo.
        $acesso->exigirGestao($user);

        $vinculo = EscalaColaborador::with(['usuario', 'colaborador'])
            ->findOrFail($dados['escala_colaborador_id']);

        $data = CarbonImmutable::parse($dados['data'])->startOfDay();

        if ($data->isBefore(now()->startOfDay())) {
            throw ValidationException::withMessages([
                'data' => 'Não é possível cancelar uma folga em uma data passada.',
            ]);
        }

        DB::transaction(function () use ($vinculo, $data) {
            $config = EscalaConfiguracao::query()
                ->where('turno', $vinculo->turno)
                ->where('ativo', true)
                ->lockForUpdate()
                ->first();

            if (!$config) {
                throw ValidationException::withMessages([
                    'data' => 'O turno não possui configuração ativa.',
                ]);
            }

            $folga = EscalaFolga::query()
                ->where('escala_colaborador_id', $vinculo->id)
                ->whereDate('data', $data->toDateString())
                ->where('status', 'confirmada')
                ->first();

            if (!$folga) {
                throw ValidationException::withMessages([
                    'data' => 'Não foi encontrada uma folga confirmada nesta data.',
                ]);
            }

            EscalaCobertura::query()->where('folga_id', $folga->id)->delete();
            $folga->delete();
        });

        $competencia = $service->competenciaDaData($data);

        return redirect()
            ->route('escala12x36.meu-calendario', [
                'vinculo' => $vinculo->id,
                'ano' => $competencia['ano'],
                'mes' => $competencia['mes'],
            ])
            ->with(
                'success',
                'Folga cancelada pelo gestor. O analista já pode escolher outra data disponível.'
            );
    }

}
