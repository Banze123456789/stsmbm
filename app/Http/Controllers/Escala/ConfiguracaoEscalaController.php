<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaConfiguracao;
use App\Models\Escala\EscalaFolga;
use App\Models\User;
use App\Services\Escala\Escala12x36AcessoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConfiguracaoEscalaController extends Controller
{
    private const CBO_ESCALA = 'Analista de desenvolvimento de sistemas';

    public function index(Request $request, Escala12x36AcessoService $acesso)
    {
        $acesso->exigirGestao(auth()->user());

        $configuracoes = EscalaConfiguracao::query()
            ->whereIn('turno', ['diurno', 'noturno'])
            ->get()
            ->keyBy('turno');

        $vinculos = EscalaColaborador::query()
            ->with(['usuario', 'colaborador'])
            ->orderByDesc('ativo')
            ->orderBy('turno')
            ->orderBy('equipe')
            ->orderBy('id')
            ->get();

        // ESCALA12X36_CORRECAO_FILTRO_CBO_V1_5_8_1
        // usuarios.id_colab -> colaboradores.id_colab
        // colaboradores.codigo -> cbo.codigo
        $usuariosSis20 = User::query()
            ->select([
                'usuarios.id',
                'usuarios.nome',
                'usuarios.login',
                'usuarios.id_colab',
                'usuarios.ativo',
            ])
            ->join('colaboradores', 'colaboradores.id_colab', '=', 'usuarios.id_colab')
            ->join('cbo', 'cbo.codigo', '=', 'colaboradores.codigo')
            ->with(['colaborador' => function ($query) {
                $query->select('id_colab', 'nome', 'telefone', 'ativo', 'codigo');
            }])
            ->where('usuarios.ativo', true)
            ->where('colaboradores.ativo', true)
            ->whereNotNull('usuarios.id_colab')
            ->whereRaw(
                'LOWER(TRIM(cbo.descricao)) = ?',
                [mb_strtolower(self::CBO_ESCALA)]
            )
            ->orderBy('usuarios.nome')
            ->get();

        $editar = null;
        if ($request->filled('editar')) {
            $editar = EscalaColaborador::with(['usuario', 'colaborador'])
                ->find($request->integer('editar'));
        }

        $folgasPorTurno = EscalaFolga::query()
            ->join('escala_12x36_colaboradores as ec', 'ec.id', '=', 'escala_12x36_folgas.escala_colaborador_id')
            ->where('escala_12x36_folgas.status', 'confirmada')
            ->whereIn('ec.turno', ['diurno', 'noturno'])
            ->groupBy('ec.turno')
            ->selectRaw('ec.turno as turno, COUNT(*) as total')
            ->pluck('total', 'turno');

        return view('escala.12x36.configuracoes', compact(
            'configuracoes',
            'vinculos',
            'usuariosSis20',
            'editar',
            'folgasPorTurno'
        ));
    }

    public function salvarTurno(Request $request, string $turno, Escala12x36AcessoService $acesso)
    {
        $acesso->exigirGestao(auth()->user());

        if (!in_array($turno, ['diurno', 'noturno'], true)) {
            abort(404);
        }

        $dados = $request->validate([
            'data_base' => ['required', 'date'],
            'equipe_base' => ['required', Rule::in(['A', 'B'])],
            'confirmar_recalculo' => ['nullable', 'boolean'],
        ]);

        $existente = EscalaConfiguracao::query()
            ->where('turno', $turno)
            ->first();

        $alterouReferencia = $existente
            && (
                optional($existente->data_base)->format('Y-m-d') !== $dados['data_base']
                || strtoupper((string) $existente->equipe_base) !== strtoupper($dados['equipe_base'])
            );

        if ($alterouReferencia) {
            $folgasConfirmadas = EscalaFolga::query()
                ->join('escala_12x36_colaboradores as ec', 'ec.id', '=', 'escala_12x36_folgas.escala_colaborador_id')
                ->where('escala_12x36_folgas.status', 'confirmada')
                ->where('ec.turno', $turno)
                ->count();

            if ($folgasConfirmadas > 0 && !$request->boolean('confirmar_recalculo')) {
                throw ValidationException::withMessages([
                    'data_base' => 'Já existem folgas confirmadas neste turno. Marque a confirmação de recálculo para alterar a data-base.',
                ]);
            }
        }

        $horarios = $turno === 'diurno'
            ? ['inicio' => '07:00:00', 'fim' => '19:00:00']
            : ['inicio' => '19:00:00', 'fim' => '07:00:00'];

        EscalaConfiguracao::query()->updateOrCreate(
            ['turno' => $turno],
            [
                'hora_inicio' => $horarios['inicio'],
                'hora_fim' => $horarios['fim'],
                'data_base' => $dados['data_base'],
                'equipe_base' => strtoupper($dados['equipe_base']),
                'ativo' => true,
            ]
        );

        return redirect()
            ->route('escala12x36.configuracoes.index')
            ->with('success', 'Configuração do turno '.ucfirst($turno).' salva com sucesso.');
    }

    public function salvarColaborador(Request $request, Escala12x36AcessoService $acesso)
    {
        $acesso->exigirGestao(auth()->user());

        $dados = $request->validate([
            'vinculo_id' => ['nullable', 'integer', 'exists:escala_12x36_colaboradores,id'],
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            'turno' => ['required', Rule::in(['diurno', 'noturno'])],
            'classificacao' => ['required', Rule::in(['A', 'B', 'folguista'])],
            'telefone' => ['nullable', 'string', 'max:30'],
            'data_inicio' => ['nullable', 'date'],
            'status_inicio' => ['nullable', 'required_with:data_inicio', Rule::in(['P', 'F'])],
        ]);

        $usuario = User::query()
            ->with('colaborador')
            ->whereKey($dados['usuario_id'])
            ->where('ativo', true)
            ->first();

        if (!$usuario || !$usuario->id_colab || !$usuario->colaborador || !$usuario->colaborador->ativo) {
            throw ValidationException::withMessages([
                'usuario_id' => 'Selecione um usuário ativo do SIS20 que esteja vinculado a um colaborador ativo.',
            ]);
        }

        // ESCALA12X36_CBO_BACKEND_JOIN_V1_5_8_1
        $cboValidoJoin = DB::table('colaboradores')
            ->join('cbo', 'cbo.codigo', '=', 'colaboradores.codigo')
            ->where('colaboradores.id_colab', (int) $usuario->id_colab)
            ->where('colaboradores.ativo', true)
            ->whereRaw(
                'LOWER(TRIM(cbo.descricao)) = ?',
                [mb_strtolower(self::CBO_ESCALA)]
            )
            ->exists();

        if (!$cboValidoJoin) {
            throw ValidationException::withMessages([
                'usuario_id' => 'A Escala 12x36 aceita somente usuários do CBO Analista de desenvolvimento de sistemas.',
            ]);
        }

        $idColab = (int) $usuario->id_colab;

        // ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7
        $ehFolguista = $dados['classificacao'] === 'folguista';
        if ($ehFolguista && (empty($dados['data_inicio']) || empty($dados['status_inicio']))) {
            throw ValidationException::withMessages([
                'data_inicio' => 'Para Folguista, informe a data de início e se a sequência começa em Plantão (P) ou Descanso (D).',
            ]);
        }

        DB::transaction(function () use ($dados, $usuario, $idColab, $ehFolguista) {
            $vinculo = !empty($dados['vinculo_id'])
                ? EscalaColaborador::query()->findOrFail($dados['vinculo_id'])
                : EscalaColaborador::query()
                    ->where(function ($query) use ($usuario, $idColab) {
                        $query->where('usuario_id', $usuario->id)
                            ->orWhere('id_colab', $idColab);
                    })
                    ->first();

            if (!$vinculo) {
                $vinculo = new EscalaColaborador();
                $vinculo->created_by = auth()->id();
            } else {
                $duplicado = EscalaColaborador::query()
                    ->where('id', '<>', $vinculo->id)
                    ->where(function ($query) use ($usuario, $idColab) {
                        $query->where('usuario_id', $usuario->id)
                            ->orWhere('id_colab', $idColab);
                    })
                    ->exists();

                if ($duplicado) {
                    throw ValidationException::withMessages([
                        'usuario_id' => 'Este usuário/colaborador já possui vínculo com a Escala 12x36.',
                    ]);
                }
            }

            $vinculo->usuario_id = (int) $usuario->id;
            $vinculo->id_colab = $idColab;
            $vinculo->turno = $dados['turno'];
            $vinculo->tipo_escala = $ehFolguista ? 'folguista' : 'equipe';
            // A coluna equipe continua A/B por compatibilidade com a estrutura já existente.
            // Para Folguista ela não representa equipe fixa e não é exibida na interface.
            $vinculo->equipe = $ehFolguista
                ? (in_array(strtoupper((string) $vinculo->equipe), ['A', 'B'], true) ? strtoupper((string) $vinculo->equipe) : 'A')
                : strtoupper($dados['classificacao']);
            $vinculo->telefone = $dados['telefone'] ?: ($usuario->colaborador->telefone ?: null);
            $vinculo->data_inicio = $dados['data_inicio'] ?: null;
            $vinculo->status_inicio = !empty($dados['data_inicio'])
                ? strtoupper((string) ($dados['status_inicio'] ?? ''))
                : null;
            $vinculo->data_fim = null;
            $vinculo->ativo = true;
            $vinculo->updated_by = auth()->id();
            $vinculo->save();
        });

        return redirect()
            ->route('escala12x36.configuracoes.index')
            ->with('success', $ehFolguista ? 'Colaborador configurado como Folguista.' : 'Usuário do SIS20 vinculado à Escala 12x36 com sucesso.');
    }

    public function desativarColaborador(EscalaColaborador $vinculo, Escala12x36AcessoService $acesso)
    {
        $acesso->exigirGestao(auth()->user());

        $vinculo->update([
            'ativo' => false,
            'data_fim' => now()->toDateString(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('escala12x36.configuracoes.index')
            ->with('success', 'Colaborador desativado da Escala 12x36.');
    }
}
