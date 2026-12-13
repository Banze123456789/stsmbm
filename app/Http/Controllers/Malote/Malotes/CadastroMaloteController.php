<?php

namespace App\Http\Controllers\Malote\Malotes;

use App\Http\Controllers\Controller;
use App\Models\Malote\MaloteCategoriaItem;
use App\Models\Malote\MaloteTipoItem;
use App\Models\Malote\CtaSetorRecebimento;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Models\Unidade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CadastroMaloteController extends Controller
{
    public function create(Request $request): View
    {
        $unidadeOrigemId = (int) $request->user()->idunidade;
        abort_if(!$unidadeOrigemId, 403, 'Seu usuário não possui uma unidade vinculada.');

        $unidadeOrigem = Unidade::query()
            ->where('idunidade', $unidadeOrigemId)
            ->firstOrFail();

        $unidadesDestino = Unidade::query()
            ->where('idunidade', '!=', $unidadeOrigemId)
            ->where(function ($query) {
                $query->where('apagado', false)->orWhereNull('apagado');
            })
            ->whereRaw("LOWER(TRIM(COALESCE(os, ''))) = ?", ['cejam'])
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade', 'is_cta']);

        $setores = CtaSetorRecebimento::query()
            ->with(['usuarios:id,nome'])
            ->where('ativo', true)
            ->orderBy('nome')
            ->get(['id', 'nome']);

        $setoresParaPesquisa = $setores->map(function ($setor) {
            return [
                'id' => $setor->id,
                'nome' => $setor->nome,
                'usuarios' => $setor->usuarios->map(function ($usuario) {
                    return [
                        'id' => $usuario->id,
                        'nome' => $usuario->nome,
                    ];
                })->values(),
            ];
        })->values();

        $categorias = MaloteCategoriaItem::query()
            ->where('ativo', true)
            ->with(['itens' => function ($query) {
                $query->where('ativo', true)
                    ->where('tipo', 'Malote')
                    ->orderBy('descricao');
            }])
            ->orderBy('nome')
            ->get();

        return view('malote.malotes.cadastro.create', compact(
            'unidadeOrigem',
            'unidadesDestino',
            'categorias',
            'setores',
            'setoresParaPesquisa'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $unidadeOrigemId = (int) $request->user()->idunidade;
        $usuarioId = $request->user()->getAuthIdentifier();
        abort_if(!$unidadeOrigemId, 403, 'Seu usuário não possui uma unidade vinculada.');

        $dados = $request->validate([
            'unidade_destino_id' => ['required', 'integer', 'exists:unidades,idunidade'],
            'setor_cta_id' => ['nullable', 'integer', 'exists:malote_cta_setores_recebimento,id'],
            'profissional_cta_id' => ['nullable', 'integer', 'exists:usuarios,id'],
            'aos_cuidados_de' => ['nullable', 'string', 'max:255'],
            'observacao' => ['nullable', 'string', 'max:5000'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.descricao' => ['required', 'string'],
            'itens.*.categoria_id' => ['nullable'],
            'itens.*.categoria_outro' => ['nullable', 'string', 'max:150'],
            'itens.*.tipo_item_id' => ['nullable'],
            'itens.*.tipo_item_outro' => ['nullable', 'string', 'max:255'],
        ], [
            'unidade_destino_id.required' => 'Selecione a unidade de destino.',
            'itens.required' => 'Adicione pelo menos um item ao protocolo.',
            'itens.min' => 'Adicione pelo menos um item ao protocolo.',
            'itens.*.descricao.required' => 'Informe a descrição de todos os itens.',
        ]);

        foreach ($dados['itens'] as $indice => $item) {
            $categoriaOutro = trim((string) ($item['categoria_outro'] ?? ''));
            $tipoOutro = trim((string) ($item['tipo_item_outro'] ?? ''));
            $categoriaId = $item['categoria_id'] ?? null;
            $tipoItemId = $item['tipo_item_id'] ?? null;

            if ($categoriaId === '__outro__' && $categoriaOutro === '') {
                throw ValidationException::withMessages([
                    "itens.{$indice}.categoria_outro" => 'Informe o nome da outra categoria.',
                ]);
            }

            if ($tipoItemId === '__outro__' && $tipoOutro === '') {
                throw ValidationException::withMessages([
                    "itens.{$indice}.tipo_item_outro" => 'Informe o nome do outro tipo.',
                ]);
            }

            if ($categoriaId !== null && $categoriaId !== '' && $categoriaId !== '__outro__'
                && !MaloteCategoriaItem::query()->whereKey($categoriaId)->where('ativo', true)->exists()) {
                throw ValidationException::withMessages([
                    "itens.{$indice}.categoria_id" => 'A categoria selecionada é inválida.',
                ]);
            }

            if ($tipoItemId !== null && $tipoItemId !== '' && $tipoItemId !== '__outro__'
                && !MaloteTipoItem::query()->whereKey($tipoItemId)->where('ativo', true)->exists()) {
                throw ValidationException::withMessages([
                    "itens.{$indice}.tipo_item_id" => 'O tipo selecionado é inválido.',
                ]);
            }
        }

        $unidadeOrigem = Unidade::query()->where('idunidade', $unidadeOrigemId)->firstOrFail();
        $unidadeDestino = Unidade::query()->where('idunidade', $dados['unidade_destino_id'])->firstOrFail();

        if ((int) $unidadeDestino->idunidade === $unidadeOrigemId) {
            throw ValidationException::withMessages([
                'unidade_destino_id' => 'A unidade de destino deve ser diferente da unidade de origem.',
            ]);
        }

        if (strtolower(trim((string) $unidadeDestino->os)) !== 'cejam') {
            throw ValidationException::withMessages([
                'unidade_destino_id' => 'A unidade de destino deve pertencer à OS CEJAM.',
            ]);
        }

        $destinoEhCta = (bool) $unidadeDestino->is_cta;
        $setorCtaId = null;
        $profissionalCtaId = null;

        if ($destinoEhCta) {
            $setorCtaId = $dados['setor_cta_id'] ?? null;
            $profissionalCtaId = $dados['profissional_cta_id'] ?? null;

            if (!$setorCtaId) {
                throw ValidationException::withMessages([
                    'setor_cta_id' => 'Selecione o setor de recebimento da CTA.',
                ]);
            }

            $setorAtivo = CtaSetorRecebimento::query()
                ->whereKey($setorCtaId)
                ->where('ativo', true)
                ->exists();

            if (!$setorAtivo) {
                throw ValidationException::withMessages([
                    'setor_cta_id' => 'O setor de recebimento selecionado não está ativo.',
                ]);
            }

            if ($profissionalCtaId) {
                $usuarioVinculado = CtaSetorRecebimento::query()
                    ->whereKey($setorCtaId)
                    ->whereHas('usuarios', function ($query) use ($profissionalCtaId) {
                        $query->where('usuarios.id', $profissionalCtaId);
                    })
                    ->exists();

                if (!$usuarioVinculado) {
                    throw ValidationException::withMessages([
                        'profissional_cta_id' => 'O usuário selecionado não está vinculado ao setor informado.',
                    ]);
                }
            }
        }

        $protocolo = DB::transaction(function () use (
            $dados, $unidadeOrigem, $unidadeDestino, $usuarioId,
            $setorCtaId, $profissionalCtaId
        ) {
            $protocolo = ProtocoloEnvio::create([
                'numero_protocolo' => $this->gerarNumeroProtocolo(),
                'unidade_origem_id' => $unidadeOrigem->idunidade,
                'unidade_destino_id' => $unidadeDestino->idunidade,
                'setor_cta_id' => $setorCtaId,
                'profissional_cta_id' => $profissionalCtaId,
                'aos_cuidados_de' => $unidadeDestino->is_cta ? null : ($dados['aos_cuidados_de'] ?? null),
                'status' => 'criado',
                'observacao' => $dados['observacao'] ?? null,
                'usuario_criacao_id' => $usuarioId,
                'usuario_atualizacao_id' => $usuarioId,
            ]);

            foreach ($dados['itens'] as $item) {
                $categoriaId = $item['categoria_id'] ?? null;
                $tipoItemId = $item['tipo_item_id'] ?? null;

                if ($categoriaId === '__outro__') {
                    $categoria = MaloteCategoriaItem::query()->firstOrCreate(
                        ['nome' => trim($item['categoria_outro'])],
                        ['ativo' => true]
                    );
                    $categoriaId = $categoria->id;
                } elseif ($categoriaId === '') {
                    $categoriaId = null;
                }

                if ($tipoItemId === '__outro__') {
                    if (!$categoriaId) {
                        throw ValidationException::withMessages([
                            'itens' => 'Selecione ou informe uma categoria antes de cadastrar um tipo personalizado.',
                        ]);
                    }

                    $tipoItem = MaloteTipoItem::query()->firstOrCreate(
                        [
                            'categoria_id' => $categoriaId,
                            'descricao' => trim($item['tipo_item_outro']),
                        ],
                        [
                            'tipo' => 'outro',
                            'ativo' => true,
                        ]
                    );
                    $tipoItemId = $tipoItem->id;
                } elseif ($tipoItemId === '') {
                    $tipoItemId = null;
                }

                if ($tipoItemId && $categoriaId) {
                    $tipoValido = DB::table('malote_tipos_itens')
                        ->where('id', $tipoItemId)
                        ->where('categoria_id', $categoriaId)
                        ->where('ativo', true)
                        ->exists();

                    if (!$tipoValido) {
                        throw ValidationException::withMessages([
                            'itens' => 'O tipo selecionado não pertence à categoria informada.',
                        ]);
                    }
                }

                $protocolo->itens()->create([
                    'descricao' => trim($item['descricao']),
                    'categoria_id' => $categoriaId,
                    'tipo_item_id' => $tipoItemId,
                    'observacao_catalogo' => $tipoItemId ? MaloteTipoItem::query()->whereKey($tipoItemId)->value('observacao') : null,
                ]);
            }

            ProtocoloEnvioMovimentacao::create([
                'protocolo_id' => $protocolo->id,
                'acao' => 'criacao_para_malote',
                'status_anterior' => null,
                'status_novo' => 'criado',
                'unidade_origem_id' => $unidadeOrigem->idunidade,
                'unidade_destino_id' => $unidadeDestino->idunidade,
                'usuario_id' => $usuarioId,
                'justificativa' => 'Protocolo cadastrado e disponibilizado na fila da unidade de destino, aguardando inclusão em malote.',
                'detalhes' => [
                    'itens' => count($dados['itens']),
                    'aguardando_malote' => true,
                    'fila_destino' => true,
                    'unidade_destino' => $unidadeDestino->unidade,
                ],
                'data_movimentacao' => now(),
            ]);

            return $protocolo;
        });

        return redirect()->route('malotes.cadastro.create')->with('success', [
            'titulo' => 'Protocolo cadastrado com sucesso!',
            'mensagem' => 'Protocolo ' . $protocolo->numero_protocolo . ' salvo e disponibilizado na fila da unidade de destino: ' . $unidadeDestino->unidade . '. Ele permanece aguardando inclusão em malote.',
            'numero' => $protocolo->numero_protocolo,
        ]);
    }

    private function gerarNumeroProtocolo(): string
    {
        $data = now()->format('Ymd');
        $prefixo = 'PE-' . $data . '-';

        DB::select('SELECT pg_advisory_xact_lock(?)', [
            crc32('malote-protocolo-' . $data),
        ]);

        $numeros = ProtocoloEnvio::query()
            ->where('numero_protocolo', 'like', $prefixo . '%')
            ->pluck('numero_protocolo');

        $maior = 0;
        foreach ($numeros as $numeroExistente) {
            if (preg_match('/^PE-' . $data . '-(\d+)$/', $numeroExistente, $matches)) {
                $maior = max($maior, (int) $matches[1]);
            }
        }

        $sequencial = $maior + 1;
        do {
            $numero = $prefixo . str_pad((string) $sequencial, 2, '0', STR_PAD_LEFT);
            $sequencial++;
        } while (ProtocoloEnvio::query()->where('numero_protocolo', $numero)->exists());

        return $numero;
    }
}
