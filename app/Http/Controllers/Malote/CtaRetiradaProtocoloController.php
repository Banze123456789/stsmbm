<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Models\Malote\CtaSetorRecebimento;
use App\Models\Malote\MaloteProtocoloRetirada;
use App\Models\Malote\ProtocoloEnvio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CtaRetiradaProtocoloController extends Controller
{
    public function index()
    {
        $setores = $this->setoresAtivos();

        return view('malote.cta.retirada-protocolo', compact('setores'));
    }

    /**
     * Primeiro carrega a fila do setor. Depois valida o CPF dos protocolos
     * selecionados, sem alterar o recebimento eletrônico.
     */
    public function buscar(Request $request)
    {
        $dados = $request->validate([
            'setor_id' => ['required', 'integer'],
            'protocolo_ids' => ['sometimes', 'array', 'min:1'],
            'protocolo_ids.*' => ['required', 'integer', 'distinct'],
            'cpf' => ['required_with:protocolo_ids', 'string', 'regex:/^[0-9]{11}$/'],
        ], [
            'setor_id.required' => 'Selecione o setor CTA.',
            'protocolo_ids.min' => 'Selecione ao menos um protocolo.',
            'cpf.required_with' => 'Informe o CPF de quem está retirando os protocolos.',
            'cpf.regex' => 'O CPF deve conter exatamente 11 números, sem pontos ou traços.',
        ]);

        $setor = $this->setoresAtivos()
            ->firstWhere('id', (int) $dados['setor_id']);

        if (!$setor) {
            throw ValidationException::withMessages([
                'setor_id' => 'O setor selecionado não está ativo ou não foi encontrado.',
            ]);
        }

        // Sem protocolos selecionados: apenas pesquisa e exibe a fila do setor.
        if (empty($dados['protocolo_ids'])) {
            $protocolos = $this->consultaAguardandoRecebimento($request, $setor->id)
                ->with(['itens.categoria', 'itens.tipoItem'])
                ->whereNotIn('malote_protocolos.id', function ($query) {
                    $query->select('protocolo_id')
                        ->from('malote_protocolo_retiradas');
                })
                ->orderBy('numero_protocolo')
                ->get(['malote_protocolos.id', 'malote_protocolos.numero_protocolo']);

            return redirect()
                ->route('malote.cta.retirada-protocolo.index')
                ->with('lista_retirada', [
                    'setor_id' => $setor->id,
                    'setor_nome' => $setor->nome,
                    'protocolos' => $protocolos->map(function ($protocolo) {
                        return [
                            'id' => $protocolo->id,
                            'numero_protocolo' => $protocolo->numero_protocolo,
                            'itens' => $protocolo->itens->map(function ($item) {
                                return [
                                    'categoria' => $item->categoria->nome ?? null,
                                    'item' => $item->tipoItem->descricao ?? null,
                                    'descricao' => $item->descricao,
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ]);
        }

        // Com protocolos selecionados: valida o CPF do profissional.
        $cpf = (string) $dados['cpf'];

        $colaborador = DB::table('colaboradores')
            ->where('cpf', $cpf)
            ->where('ativo', true)
            ->first();

        if (!$colaborador) {
            throw ValidationException::withMessages([
                'cpf' => 'Não foi encontrado colaborador ativo com este CPF.',
            ]);
        }

        $ids = array_map('intval', $dados['protocolo_ids']);

        $protocolosSelecionados = $this->consultaAguardandoRecebimento($request, $setor->id)
            ->whereIn('malote_protocolos.id', $ids)
            ->whereNotIn('malote_protocolos.id', function ($query) {
                $query->select('protocolo_id')
                    ->from('malote_protocolo_retiradas');
            })
            ->orderBy('numero_protocolo')
            ->get(['malote_protocolos.id', 'malote_protocolos.numero_protocolo']);

        if ($protocolosSelecionados->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'protocolo_ids' => 'Um ou mais protocolos não estão mais disponíveis na fila de recebimento deste setor. Pesquise novamente.',
            ]);
        }

        return redirect()
            ->route('malote.cta.retirada-protocolo.index')
            ->with('confirmacao_retirada', [
                'setor_id' => $setor->id,
                'setor_nome' => $setor->nome,
                'cpf' => $cpf,
                'nome' => $colaborador->nome,
                'protocolo_ids' => $protocolosSelecionados->pluck('id')->all(),
                'protocolos' => $protocolosSelecionados->pluck('numero_protocolo')->all(),
            ])
            ->with('lista_retirada', [
                'setor_id' => $setor->id,
                'setor_nome' => $setor->nome,
                'protocolos' => $this->consultaAguardandoRecebimento($request, $setor->id)
                    ->with(['itens.categoria', 'itens.tipoItem'])
                    ->whereNotIn('malote_protocolos.id', function ($query) {
                        $query->select('protocolo_id')
                            ->from('malote_protocolo_retiradas');
                    })
                    ->orderBy('numero_protocolo')
                    ->get(['malote_protocolos.id', 'malote_protocolos.numero_protocolo'])
                    ->map(function ($protocolo) {
                        return [
                            'id' => $protocolo->id,
                            'numero_protocolo' => $protocolo->numero_protocolo,
                        ];
                    })->values()->all(),
            ]);
    }

    /**
     * Registra cada protocolo selecionado como uma retirada física.
     * Não altera status, data_recebimento ou movimentações do protocolo.
     */
    public function registrar(Request $request)
    {
        $dados = $request->validate([
            'setor_id' => ['required', 'integer'],
            'protocolo_ids' => ['required', 'array', 'min:1'],
            'protocolo_ids.*' => ['required', 'integer', 'distinct'],
            'cpf' => ['required', 'string', 'regex:/^[0-9]{11}$/'],
        ], [
            'protocolo_ids.required' => 'Nenhum protocolo foi selecionado.',
            'protocolo_ids.min' => 'Selecione ao menos um protocolo.',
            'cpf.required' => 'CPF não informado.',
            'cpf.regex' => 'O CPF deve conter exatamente 11 números.',
        ]);

        $setor = $this->setoresAtivos()
            ->firstWhere('id', (int) $dados['setor_id']);

        if (!$setor) {
            throw ValidationException::withMessages([
                'setor_id' => 'O setor selecionado não está ativo ou não foi encontrado.',
            ]);
        }

        $cpf = (string) $dados['cpf'];

        $colaborador = DB::table('colaboradores')
            ->where('cpf', $cpf)
            ->where('ativo', true)
            ->first();

        if (!$colaborador) {
            throw ValidationException::withMessages([
                'cpf' => 'Não foi encontrado colaborador ativo com este CPF.',
            ]);
        }

        DB::transaction(function () use ($request, $dados, $setor, $cpf, $colaborador) {
            $ids = array_map('intval', $dados['protocolo_ids']);

            $protocolos = $this->consultaAguardandoRecebimento($request, $setor->id)
                ->whereIn('malote_protocolos.id', $ids)
                ->orderBy('malote_protocolos.id')
                ->lockForUpdate()
                ->get(['malote_protocolos.id']);

            if ($protocolos->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'protocolo_ids' => 'Um ou mais protocolos não estão mais aguardando recebimento neste setor.',
                ]);
            }

            $jaRetirados = MaloteProtocoloRetirada::query()
                ->whereIn('protocolo_id', $ids)
                ->exists();

            if ($jaRetirados) {
                throw ValidationException::withMessages([
                    'protocolo_ids' => 'Um ou mais protocolos já possuem retirada registrada. Pesquise novamente.',
                ]);
            }

            $dataRetirada = now();

            foreach ($protocolos as $protocolo) {
                MaloteProtocoloRetirada::create([
                    'protocolo_id' => $protocolo->id,
                    'setor_id' => $setor->id,
                    'cpf_retirada' => $cpf,
                    'nome_retirada' => $colaborador->nome,
                    'usuario_registro_id' => auth()->id(),
                    'data_retirada' => $dataRetirada,
                ]);
            }
        });

        return redirect()
            ->route('malote.cta.retirada-protocolo.index')
            ->with('success', 'Retirada física registrada para todos os protocolos selecionados.');
    }

    /**
     * Replica a regra da aba Aguardando Recebimento da CTA:
     * status enviado sem não conformidade aberta/devolvida à origem;
     * ou retorno de não conformidade respondida aguardando validação da CTA.
     */
    private function consultaAguardandoRecebimento(Request $request, int $setorId)
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        return ProtocoloEnvio::query()
            ->where('malote_protocolos.setor_cta_id', $setorId)
            ->where('malote_protocolos.unidade_destino_id', $unidadeAtivaId)
            ->where(function ($query) use ($unidadeAtivaId) {
                $query->where(function ($normal) {
                    $normal->where('malote_protocolos.status', 'enviado')
                        ->whereDoesntHave('naoConformidades', function ($nc) {
                            $nc->whereIn('status', ['aberto', 'devolvido_origem']);
                        });
                })->orWhere(function ($retornoCta) use ($unidadeAtivaId) {
                    $retornoCta->where('malote_protocolos.status', 'nao_conforme')
                        ->where('malote_protocolos.unidade_recebimento_atual_id', $unidadeAtivaId)
                        ->whereHas('naoConformidades', function ($nc) use ($unidadeAtivaId) {
                            $nc->where('status', 'aberto')
                                ->where('unidade_validacao_id', $unidadeAtivaId)
                                ->where('unidade_responsavel_id', $unidadeAtivaId)
                                ->whereNotNull('resposta')
                                ->where('resposta', '<>', '')
                                ->whereNotNull('item_snapshot');
                        });
                });
            });
    }

    /**
     * Lista todos os setores CTA ativos.
     * Esta tela não restringe os setores pelo usuário logado.
     */
    private function setoresAtivos()
    {
        return CtaSetorRecebimento::query()
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();
    }
}
