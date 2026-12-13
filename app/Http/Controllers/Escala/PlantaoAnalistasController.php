<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;

use App\Models\Escala\EscalaColaborador;
use App\Services\Escala\Escala12x36Service;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PlantaoAnalistasController extends Controller
{
    public function __construct(
        private readonly Escala12x36Service $escala12x36Service
    ) {
    }

    public function index(Request $request)
    {
        // Consulta de plantonistas liberada a qualquer usuário autenticado.
        // A rota permanece protegida pelo middleware auth em routes/web.php.

        $data = $request->filled('data')
            ? CarbonImmutable::parse($request->string('data')->toString())->startOfDay()
            : CarbonImmutable::today();

        if ($data->year < 2020 || $data->year > 2100) {
            abort(422, 'Data inválida.');
        }

        $diurno = $this->plantonistas12x36('diurno', $data);
        $noturno = $this->plantonistas12x36('noturno', $data);
        $quarentaHoras = $this->analistas40h($data);

        // SIS20_FOTOS_PLANTAO_USUARIOS_V1: fotos via vinculo por ID, jamais por nome.
        $todos = $diurno->concat($noturno)->concat($quarentaHoras);
        $usuarios = $this->usuariosParaFotos($todos);
        $diurno = $diurno->map(fn (array $p) => $this->anexarFoto($p, $usuarios));
        $noturno = $noturno->map(fn (array $p) => $this->anexarFoto($p, $usuarios));
        $quarentaHoras = $quarentaHoras->map(fn (array $p) => $this->anexarFoto($p, $usuarios));

        return view('escala.plantao-analistas.index', compact(
            'data',
            'diurno',
            'noturno',
            'quarentaHoras'
        ));
    }

    /**
     * Usa o MESMO calendário da Escala 12x36.
     * Assim, se o folguista aparece como P no calendário dele, ele também
     * aparece nesta página, sem recalcular a escala por uma regra paralela.
     */
    private function plantonistas12x36(
        string $turno,
        CarbonImmutable $data
    ): Collection {
        if (!Schema::hasTable('escala_12x36_colaboradores')) {
            return collect();
        }

        $query = EscalaColaborador::query()
            ->with('colaborador')
            ->where('ativo', true)
            ->where('turno', $turno);

        if (Schema::hasColumn('escala_12x36_colaboradores', 'data_inicio')) {
            $query->where(function ($q) use ($data) {
                $q->whereNull('data_inicio')
                    ->orWhereDate('data_inicio', '<=', $data->toDateString());
            });
        }

        if (Schema::hasColumn('escala_12x36_colaboradores', 'data_fim')) {
            $query->where(function ($q) use ($data) {
                $q->whereNull('data_fim')
                    ->orWhereDate('data_fim', '>=', $data->toDateString());
            });
        }

        $temTipoEscala = Schema::hasColumn(
            'escala_12x36_colaboradores',
            'tipo_escala'
        );

        return $query
            ->orderBy('id')
            ->get()
            ->map(function (EscalaColaborador $vinculo) use ($data, $temTipoEscala) {
                $ehFolguista = $temTipoEscala
                    && strtolower(trim((string) $vinculo->tipo_escala)) === 'folguista';

                $cobertura = $ehFolguista
                    ? $this->coberturaDoFolguista($vinculo->id, $data)
                    : null;

                /*
                 * Cobertura tem prioridade.
                 * O folguista pode estar em D na sequência-base e virar P
                 * especificamente para a cobertura.
                 */
                if ($cobertura) {
                    return [
                        'id_colab' => $vinculo->id_colab,
                        'usuario_id' => $vinculo->usuario_id,
                        'nome' => $vinculo->colaborador?->nome
                            ?? ('Colaborador #'.$vinculo->id_colab),
                        'telefone' => $this->telefone12x36($vinculo),
                        'equipe' => strtoupper((string) ($cobertura->equipe ?? '')),
                        'horario' => $vinculo->turno === 'noturno'
                            ? '19:00 às 07:00'
                            : '07:00 às 19:00',
                        'folguista' => true,
                        'cobertura' => true,
                        'substituindo' => $cobertura->substituido_nome ?? null,
                        'status' => 'Plantão de cobertura',
                    ];
                }

                $diaCalendario = $this->diaNoCalendario12x36($vinculo, $data);

                if (!$diaCalendario) {
                    return null;
                }

                $statusExibicao = strtoupper((string) (
                    $diaCalendario['status_exibicao']
                    ?? $diaCalendario['status_base']
                    ?? ''
                ));

                /*
                 * Não aparece em Descanso/Folga.
                 * Também respeita as ocorrências que o próprio calendário
                 * já mostra: folga confirmada, BH, Férias e Afastamento.
                 */
                if ($statusExibicao !== 'P') {
                    return null;
                }

                if (!empty($diaCalendario['folga_confirmada'])) {
                    return null;
                }

                if (!empty($diaCalendario['evento'])) {
                    return null;
                }

                return [
                    'id_colab' => $vinculo->id_colab,
                    'usuario_id' => $vinculo->usuario_id,
                    'nome' => $vinculo->colaborador?->nome
                        ?? ('Colaborador #'.$vinculo->id_colab),
                    'telefone' => $this->telefone12x36($vinculo),
                    'equipe' => $ehFolguista
                        ? ''
                        : strtoupper((string) $vinculo->equipe),
                    'horario' => $vinculo->turno === 'noturno'
                        ? '19:00 às 07:00'
                        : '07:00 às 19:00',
                    'folguista' => $ehFolguista,
                    'cobertura' => false,
                    'substituindo' => null,
                    'status' => $ehFolguista
                        ? 'Plantão próprio'
                        : 'Plantão',
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * Busca o dia diretamente no calendário oficial do vínculo.
     * Compatível tanto com mês normal quanto com a competência 11 -> 10.
     */
    private function diaNoCalendario12x36(
        EscalaColaborador $vinculo,
        CarbonImmutable $data
    ): ?array {
        if (method_exists($this->escala12x36Service, 'competenciaDaData')) {
            $competencia = $this->escala12x36Service->competenciaDaData($data);

            $calendario = $this->escala12x36Service->calendarioMensal(
                $vinculo,
                (int) $competencia['ano'],
                (int) $competencia['mes']
            );
        } else {
            $calendario = $this->escala12x36Service->calendarioMensal(
                $vinculo,
                $data->year,
                $data->month
            );
        }

        return $calendario['dias'][$data->toDateString()] ?? null;
    }

    private function analistas40h(CarbonImmutable $data): Collection
    {
        if (
            !Schema::hasTable('escala_40h_colaboradores')
            || !class_exists(\App\Models\Escala\Escala40hColaborador::class)
            || !class_exists(\App\Services\Escala\Escala40hService::class)
        ) {
            return collect();
        }

        /** @var \App\Services\Escala\Escala40hService $service */
        $service = app(\App\Services\Escala\Escala40hService::class);
        $feriados = $service->feriadosDoMes($data->year, $data->month);

        return \App\Models\Escala\Escala40hColaborador::query()
            ->with(['colaborador', 'usuario'])
            ->where('ativo', true)
            ->orderBy('id')
            ->get()
            ->map(function ($vinculo) use ($data, $service, $feriados) {
                $calendario = $service->calendarioMensal(
                    $vinculo,
                    $data->year,
                    $data->month,
                    $feriados
                );

                $dia = $calendario['dias'][$data->toDateString()] ?? null;

                if (!$dia || ($dia['codigo'] ?? null) !== 'T') {
                    return null;
                }

                $telefoneEscala = Schema::hasColumn(
                    'escala_40h_colaboradores',
                    'telefone'
                )
                    ? $vinculo->telefone
                    : null;

                return [
                    'id_colab' => $vinculo->id_colab,
                    'usuario_id' => $vinculo->usuario_id,
                    'nome' => $vinculo->colaborador?->nome
                        ?? $vinculo->usuario?->nome
                        ?? ('Colaborador #'.$vinculo->id_colab),
                    'telefone' => $telefoneEscala
                        ?: $vinculo->colaborador?->telefone,
                    'horario' => substr((string) $vinculo->hora_entrada, 0, 5)
                        .' às '.
                        substr((string) $vinculo->hora_saida, 0, 5),
                ];
            })
            ->filter()
            ->values();
    }

    private function telefone12x36(EscalaColaborador $vinculo): ?string
    {
        $telefoneEscala = Schema::hasColumn(
            'escala_12x36_colaboradores',
            'telefone'
        )
            ? $vinculo->telefone
            : null;

        return $telefoneEscala ?: $vinculo->colaborador?->telefone;
    }

    private function coberturaDoFolguista(
        int $vinculoId,
        CarbonImmutable $data
    ): ?object {
        if (
            !Schema::hasTable('escala_12x36_coberturas')
            || !Schema::hasColumn('escala_12x36_coberturas', 'folguista_id')
            || !Schema::hasColumn('escala_12x36_coberturas', 'substituido_id')
            || !Schema::hasColumn('escala_12x36_coberturas', 'data')
        ) {
            return null;
        }

        return DB::table('escala_12x36_coberturas as cob')
            ->leftJoin(
                'escala_12x36_colaboradores as sub',
                'sub.id',
                '=',
                'cob.substituido_id'
            )
            ->leftJoin(
                'colaboradores as colab_sub',
                'colab_sub.id_colab',
                '=',
                'sub.id_colab'
            )
            ->where('cob.folguista_id', $vinculoId)
            ->whereDate('cob.data', $data->toDateString())
            ->select([
                'cob.equipe',
                'colab_sub.nome as substituido_nome',
            ])
            ->first();
    }

    /**
     * Busca usuarios exclusivamente pelos IDs ja vinculados as escalas.
     * Retorna mapa por usuario e por colaborador, sem comparar nomes.
     */
    private function usuariosParaFotos(Collection $pessoas): array
    {
        if (
            $pessoas->isEmpty()
            || !Schema::hasTable('usuarios')
            || !Schema::hasColumn('usuarios', 'id_colab')
            || !Schema::hasColumn('usuarios', 'foto')
        ) {
            return ['porUsuario' => [], 'porColaborador' => []];
        }

        $colaboradores = $pessoas->pluck('id_colab')
            ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
            ->map(fn ($id) => (int) $id)->unique()->values()->all();
        $usuariosVinculados = $pessoas->pluck('usuario_id')
            ->filter(fn ($id) => is_numeric($id) && (int) $id > 0)
            ->map(fn ($id) => (int) $id)->unique()->values()->all();

        if (!$colaboradores && !$usuariosVinculados) {
            return ['porUsuario' => [], 'porColaborador' => []];
        }

        $query = DB::table('usuarios')->select(['id', 'id_colab', 'foto']);
        if ($colaboradores && $usuariosVinculados) {
            $query->where(function ($q) use ($colaboradores, $usuariosVinculados) {
                $q->whereIn('id_colab', $colaboradores)
                    ->orWhereIn('id', $usuariosVinculados);
            });
        } elseif ($colaboradores) {
            $query->whereIn('id_colab', $colaboradores);
        } else {
            $query->whereIn('id', $usuariosVinculados);
        }

        $porId = [];
        $porColaborador = [];
        foreach ($query->get() as $usuario) {
            $porId[(int) $usuario->id] = $usuario;
            if ($usuario->id_colab !== null && (int) $usuario->id_colab > 0) {
                $porColaborador[(int) $usuario->id_colab][] = $usuario;
            }
        }

        return ['porUsuario' => $porId, 'porColaborador' => $porColaborador];
    }

    /**
     * Anexa a foto do usuário vinculado ao colaborador.
     * Mantém o caminho relativo gravado pelo perfil no disco public,
     * por exemplo: usuarios/perfil/foto.jpg.
     */
    private function anexarFoto(array $pessoa, array $usuarios): array
    {
        $colabId = (int) ($pessoa['id_colab'] ?? 0);
        $usuarioId = (int) ($pessoa['usuario_id'] ?? 0);

        $usuario = $usuarios['porUsuario'][$usuarioId] ?? null;

        // Não utilizar foto de usuário vinculado a outro colaborador.
        if (
            $usuario !== null
            && $usuario->id_colab !== null
            && (int) $usuario->id_colab !== $colabId
        ) {
            $usuario = null;
        }

        // Busca alternativa pelo ID do colaborador, somente se for único.
        if ($usuario === null && $colabId > 0) {
            $candidatos = $usuarios['porColaborador'][$colabId] ?? [];

            if (count($candidatos) === 1) {
                $usuario = $candidatos[0];
            }
        }

        // O campo foto contém o caminho relativo no disco public.
        $foto = trim((string) ($usuario->foto ?? ''));
        $foto = str_replace('\\', '/', $foto);
        $foto = ltrim($foto, '/');

        // Aceita somente imagens dentro de usuarios/perfil.
        if (
            $foto === ''
            || !preg_match(
                '~^usuarios/perfil/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_.-]+\.(?:jpe?g|png|webp|gif)$~i',
                $foto
            )
        ) {
            $foto = null;
        }

        unset($pessoa['id_colab'], $pessoa['usuario_id']);

        $pessoa['foto'] = $foto;

        return $pessoa;
    }
}
