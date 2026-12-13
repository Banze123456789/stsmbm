<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;

use App\Models\Colaboradores;

use App\Models\Malote\ProtocoloEnvio;

use App\Models\Malote\ProtocoloTransporteFisico;

use App\Models\Malote\ProtocoloTransporteMovimentacao;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\Unidade;

use Illuminate\Validation\ValidationException;

class TransporteFisicoController extends Controller

{

    private function numeroSomenteDigitos(string $valor): string

    {

        return preg_replace('/\D+/', '', $valor) ?? '';

    }

    private function localizarProtocolo(string $numero): ProtocoloEnvio

    {

        $digitos = $this->numeroSomenteDigitos($numero);

        if ($digitos === '') {

            throw ValidationException::withMessages([

                'numero_protocolo' => 'Informe a parte numérica do protocolo.',

            ]);

        }

        return ProtocoloEnvio::query()

            ->with(['unidadeDestino', 'itens.categoria', 'itens.tipoItem'])

            ->whereNotNull('data_envio')

            ->where(function ($query) {

                $query->whereNull('lacre')->orWhere('lacre', '');

            })

            ->whereRaw("regexp_replace(numero_protocolo, '[^0-9]', '', 'g') = ?", [$digitos])

            ->firstOrFail();

    }

    private function registrarMovimentacao(

        ProtocoloTransporteFisico $transporte,

        string $acao,

        ?string $statusAnterior,

        string $statusNovo,

        ?int $colaboradorId = null,

        ?string $cpf = null,

        ?string $nome = null

    ): void {

        $usuario = auth()->user();

        ProtocoloTransporteMovimentacao::create([

            'transporte_fisico_id' => $transporte->id,

            'protocolo_id' => $transporte->protocolo_id,

            'numero_protocolo' => $transporte->numero_protocolo,

            'acao' => $acao,

            'status_anterior' => $statusAnterior,

            'status_novo' => $statusNovo,

            'palete_numero' => $transporte->palete_numero,

            'usuario_id' => $usuario?->id,

            'usuario_nome' => $usuario?->name ?? $usuario?->nome ?? 'Usuário SIS20',

            'colaborador_recebedor_id' => $colaboradorId,

            'cpf_recebedor' => $cpf,

            'nome_recebedor' => $nome,

            'data_movimentacao' => now(),

        ]);

    }

            public function motoristaIndex(Request $request)
    {
        $filtros = $request->validate([
            'unidade_destino_id' => ['nullable', 'integer'],
        ]);
        $unidadeDestinoId = $filtros['unidade_destino_id'] ?? null;

        $consultaBase = function () {
            return ProtocoloEnvio::query()
                ->leftJoin(
                    'protocolo_transporte_fisico as tf',
                    'tf.protocolo_id',
                    '=',
                    'malote_protocolos.id'
                )
                ->with(['unidadeOrigem', 'unidadeDestino'])
                ->whereNotNull('malote_protocolos.data_envio')
                ->where(function ($query) {
                    $query->whereNull('malote_protocolos.lacre')
                        ->orWhere('malote_protocolos.lacre', '');
                })
                ->select(
                    'malote_protocolos.*',
                    'tf.id as transporte_fisico_id',
                    'tf.status as transporte_status',
                    'tf.motorista_id as transporte_motorista_id',
                    'tf.motorista_nome as transporte_motorista',
                    'tf.updated_at as transporte_atualizado_em'
                )
                ->distinct();
        };

        // Destinos presentes nas duas listas, antes de aplicar o filtro.
        $unidadesDestino = Unidade::query()
            ->whereIn('idunidade', function ($query) use ($consultaBase) {
                $query->fromSub(
                    $consultaBase()
                        ->where(function ($q) {
                            // Sem registro de transporte: disponível, desde que não concluído.
                            $q->where(function ($disponivel) {
                                $disponivel->whereNull('tf.id')
                                    ->where(function ($status) {
                                        $status->whereNull('malote_protocolos.status')
                                            ->orWhere('malote_protocolos.status', '!=', 'concluido');
                                    });
                            })
                            // Em transporte: permanece visível mesmo se o protocolo for concluído.
                            ->orWhere('tf.status', 'em_transporte')
                            // Devolvido ao palete: só volta à lista se ainda não estiver concluído.
                            ->orWhere(function ($devolvido) {
                                $devolvido->where('tf.status', 'no_palete')
                                    ->where(function ($status) {
                                        $status->whereNull('malote_protocolos.status')
                                            ->orWhere('malote_protocolos.status', '!=', 'concluido');
                                    });
                            });
                        })
                        ->select('malote_protocolos.unidade_destino_id'),
                    'destinos_disponiveis'
                )->select('unidade_destino_id');
            })
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade']);

        // Disponíveis para retirada: concluídos não podem aparecer.
        $protocolosRetirar = $consultaBase()
            ->where(function ($query) {
                $query->whereNull('tf.id')
                    ->orWhere('tf.status', 'no_palete');
            })
            ->where(function ($query) {
                $query->whereNull('malote_protocolos.status')
                    ->orWhere('malote_protocolos.status', '!=', 'concluido');
            });

        if ($unidadeDestinoId) {
            $protocolosRetirar->where('malote_protocolos.unidade_destino_id', $unidadeDestinoId);
        }

        $protocolosRetirar = $protocolosRetirar
            ->orderByDesc('malote_protocolos.data_envio')
            ->paginate(10, ['*'], 'pagina_retirar')
            ->withQueryString();

        // Já retirados: continuam visíveis mesmo se o protocolo for concluído.
        // A devolução continua autorizada exclusivamente pelo motorista_id.
        $protocolosRetirados = $consultaBase()
            ->where('tf.status', 'em_transporte');

        if ($unidadeDestinoId) {
            $protocolosRetirados->where('malote_protocolos.unidade_destino_id', $unidadeDestinoId);
        }

        $protocolosRetirados = $protocolosRetirados
            ->orderByDesc('transporte_atualizado_em')
            ->paginate(10, ['*'], 'pagina_retirados')
            ->withQueryString();

        return view(
            'malote.transporte-fisico.motorista',
            compact('protocolosRetirar', 'protocolosRetirados', 'unidadesDestino', 'unidadeDestinoId')
        );
    }

    public function buscarMotorista(Request $request)

    {

        $dados = $request->validate([

            'numero_protocolo' => ['required', 'string', 'max:40'],

        ]);

        $protocolo = $this->localizarProtocolo($dados['numero_protocolo']);

        $transporteEmAndamento = ProtocoloTransporteFisico::query()

            ->where('protocolo_id', $protocolo->id)

            ->where('status', 'em_transporte')

            ->orderByDesc('id')

            ->first();

        if ($transporteEmAndamento) {

            if ((string) $transporteEmAndamento->motorista_id !== (string) auth()->id()) {

                return back()->withErrors([

                    'numero_protocolo' => 'Este protocolo já foi retirado por outro motorista. Somente o motorista responsável pode devolvê-lo ao palete.',

                ]);

            }

            return back()->withErrors([

                'numero_protocolo' => 'Este protocolo já está sob sua responsabilidade. Utilize a opção Devolver, se necessário.',

            ]);

        }

        $jaEntregue = ProtocoloTransporteFisico::query()

            ->where('protocolo_id', $protocolo->id)

            ->where('status', 'entregue')

            ->exists();

        if ($jaEntregue) {

            return back()->withErrors([

                'numero_protocolo' => 'Este protocolo já possui entrega física registrada.',

            ]);

        }

        $transporte = ProtocoloTransporteFisico::query()

            ->where('protocolo_id', $protocolo->id)

            ->where('status', 'no_palete')

            ->orderByDesc('id')

            ->first();

        return view('malote.transporte-fisico.retira', compact('protocolo', 'transporte'));

    }

    public function retirar(Request $request)

    {

        $dados = $request->validate([

            'protocolo_id' => ['required', 'integer', 'exists:malote_protocolos,id'],

        ]);

        DB::transaction(function () use ($dados) {

            $protocolo = ProtocoloEnvio::query()

                ->whereKey($dados['protocolo_id'])

                ->whereNotNull('data_envio')

                ->where(function ($query) {

                    $query->whereNull('lacre')->orWhere('lacre', '');

                })

                ->lockForUpdate()

                ->firstOrFail();

            $transportes = ProtocoloTransporteFisico::query()

                ->where('protocolo_id', $protocolo->id)

                ->orderByDesc('id')

                ->lockForUpdate()

                ->get();

            $emTransporte = $transportes->firstWhere('status', 'em_transporte');

            if ($emTransporte) {

                if ((string) $emTransporte->motorista_id !== (string) auth()->id()) {

                    throw ValidationException::withMessages([

                        'protocolo_id' => 'Este protocolo já foi retirado por outro motorista. Não é permitido retirá-lo novamente.',

                    ]);

                }

                throw ValidationException::withMessages([

                    'protocolo_id' => 'Este protocolo já está sob sua responsabilidade.',

                ]);

            }

            if ($transportes->contains('status', 'entregue')) {

                throw ValidationException::withMessages([

                    'protocolo_id' => 'Este protocolo já foi entregue fisicamente.',

                ]);

            }

            $usuario = auth()->user();

            $transporte = $transportes->firstWhere('status', 'no_palete');

            if (!$transporte) {

                $transporte = new ProtocoloTransporteFisico();

                $transporte->protocolo_id = $protocolo->id;

                $transporte->numero_protocolo = $protocolo->numero_protocolo;

            }

            $anterior = $transporte->status ?? 'no_palete';

            $transporte->status = 'em_transporte';

            $transporte->motorista_id = $usuario->id;

            $transporte->motorista_nome = $usuario->name ?? $usuario->nome ?? 'Motorista';

            $transporte->retirado_em = now();

            $transporte->save();

            $this->registrarMovimentacao($transporte, 'retirada', $anterior, 'em_transporte');

        });

        return redirect()->route('malote.transporte-fisico.motorista')

            ->with('success', 'Protocolo retirado para entrega física.');

    }

    public function devolver(Request $request, int $id)

    {

        DB::transaction(function () use ($id) {

            $transporte = ProtocoloTransporteFisico::whereKey($id)->lockForUpdate()->firstOrFail();

            if (

                $transporte->status !== 'em_transporte'

                || (string) $transporte->motorista_id !== (string) auth()->id()

            ) {

                abort(403, 'Somente o motorista que retirou este protocolo pode devolvê-lo ao palete.');

            }

            $anterior = $transporte->status;

            $transporte->status = 'no_palete';

            $transporte->motorista_id = null;

            $transporte->motorista_nome = null;

            $transporte->retirado_em = null;

            $transporte->save();

            $this->registrarMovimentacao($transporte, 'devolucao_palete', $anterior, 'no_palete');

        });

        return back()->with('success', 'Protocolo devolvido ao palete.');

    }

   public function recebimentoIndex(Request $request)

{

    $filtros = $request->validate([

        'unidade_id' => ['nullable', 'integer'],

        'numero_protocolo' => ['nullable', 'string', 'max:40'],

    ]);

    $consulta = ProtocoloEnvio::query()

        ->join(

            'protocolo_transporte_fisico as tf',

            'tf.protocolo_id',

            '=',

            'malote_protocolos.id'

        )

        ->with([

            'unidadeOrigem',

            'unidadeDestino',

            'itens',

        ])

        ->where('tf.status', 'em_transporte')

        ->where('tf.motorista_id', auth()->id())

        ->whereNotNull('malote_protocolos.data_envio')

        ->where(function ($query) {

            $query->whereNull('malote_protocolos.lacre')

                ->orWhere('malote_protocolos.lacre', '');

        })

        ->select('malote_protocolos.*');

    if (!empty($filtros['unidade_id'])) {

        $consulta->where(

            'malote_protocolos.unidade_destino_id',

            $filtros['unidade_id']

        );

    }

    if (!empty($filtros['numero_protocolo'])) {

        $numero = preg_replace(

            '/\D+/',

            '',

            $filtros['numero_protocolo']

        );

        $consulta->whereRaw(

            "regexp_replace(malote_protocolos.numero_protocolo, '[^0-9]', '', 'g') = ?",

            [$numero]

        );

    }

    $protocolos = $consulta

        ->orderByDesc('malote_protocolos.data_envio')

        ->paginate(15)

        ->withQueryString();

    $unidades = Unidade::query()

        ->join(

            'malote_protocolos as p',

            'p.unidade_destino_id',

            '=',

            'unidades.idunidade'

        )

        ->join(

            'protocolo_transporte_fisico as tf',

            'tf.protocolo_id',

            '=',

            'p.id'

        )

        ->where('unidades.apagado', false)

        ->where('tf.status', 'em_transporte')

        ->where('tf.motorista_id', auth()->id())

        ->whereNotNull('p.data_envio')

        ->where(function ($query) {

            $query->whereNull('p.lacre')

                ->orWhere('p.lacre', '');

        })

        ->select('unidades.idunidade', 'unidades.unidade')

        ->distinct()

        ->orderBy('unidades.unidade')

        ->get();

    return view(

        'malote.transporte-fisico.recebimento',

        compact('protocolos', 'unidades', 'filtros')

    );

}

    public function buscarRecebimento(Request $request)

    {

        $dados = $request->validate([

            'numero_protocolo' => ['required', 'string', 'max:40'],

            'cpf' => ['required', 'string', 'max:20'],

        ]);

        $protocolo = $this->localizarProtocolo($dados['numero_protocolo']);

        $cpf = $this->numeroSomenteDigitos($dados['cpf']);

        if (strlen($cpf) !== 11) {

            return back()->withErrors(['cpf' => 'Informe um CPF válido com 11 números.'])->withInput();

        }

        $colaborador = Colaboradores::query()

            ->where('id_unidade_exercicio', $protocolo->unidade_destino_id)

            ->where('ativo', true)

            ->whereRaw("regexp_replace(cpf, '[^0-9]', '', 'g') = ?", [$cpf])

            ->first();

        if (!$colaborador) {

            return back()->withErrors(['cpf' => 'CPF não localizado entre os profissionais ativos da unidade de destino deste protocolo.'])->withInput();

        }

        $transporte = ProtocoloTransporteFisico::query()

            ->where('protocolo_id', $protocolo->id)

            ->where('status', 'em_transporte')

            ->where('motorista_id', auth()->id())

            ->orderByDesc('id')

            ->first();

        if (!$transporte) {

            return back()->withErrors([

                'numero_protocolo' => 'Este protocolo não está sob sua responsabilidade. Somente o motorista que realizou a retirada pode confirmar a entrega física.',

            ])->withInput();

        }

        return view('malote.transporte-fisico.confirmar', compact('protocolo', 'colaborador', 'transporte', 'cpf'));

    }

    public function confirmarRecebimento(Request $request)

    {

        $dados = $request->validate([

            'protocolo_id' => ['required', 'integer', 'exists:malote_protocolos,id'],

            'colaborador_id' => ['required', 'integer', 'exists:colaboradores,id_colab'],

            'cpf' => ['required', 'digits:11'],

        ]);

        DB::transaction(function () use ($dados) {

            $protocolo = ProtocoloEnvio::with('unidadeDestino')->findOrFail($dados['protocolo_id']);

            $colaborador = Colaboradores::where('id_colab', $dados['colaborador_id'])

                ->where('id_unidade_exercicio', $protocolo->unidade_destino_id)

                ->where('ativo', true)

                ->whereRaw("regexp_replace(cpf, '[^0-9]', '', 'g') = ?", [$dados['cpf']])

                ->firstOrFail();

            $transporte = ProtocoloTransporteFisico::where('protocolo_id', $protocolo->id)

                ->lockForUpdate()->firstOrFail();

            if (

                $transporte->status !== 'em_transporte'

                || (string) $transporte->motorista_id !== (string) auth()->id()

            ) {

                throw ValidationException::withMessages([

                    'protocolo_id' => 'Somente o motorista responsável pela retirada pode confirmar a entrega física deste protocolo.',

                ]);

            }

            $anterior = $transporte->status;

            $transporte->status = 'entregue';

            $transporte->colaborador_recebedor_id = $colaborador->id_colab;

            $transporte->cpf_recebedor = $dados['cpf'];

            $transporte->nome_recebedor = $colaborador->nome;

            $transporte->recebido_em = now();

            $transporte->save();

            $this->registrarMovimentacao(

                $transporte,

                'entrega_confirmada',

                $anterior,

                'entregue',

                $colaborador->id_colab,

                $dados['cpf'],

                $colaborador->nome

            );

        });

        return redirect()->route('malote.transporte-fisico.recebimento')

            ->with('success', 'Recebimento físico confirmado com sucesso.');

    }

    public function consulta()

    {

        $movimentacoes = ProtocoloTransporteMovimentacao::query()

            ->with('colaboradorRecebedor')

            ->orderByDesc('data_movimentacao')

            ->paginate(30);

        return view('malote.transporte-fisico.consulta', compact('movimentacoes'));

    }

}
