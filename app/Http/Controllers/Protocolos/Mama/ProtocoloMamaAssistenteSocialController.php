<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Mama\ProtocoloMamaAssistenteSocial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProtocoloMamaAssistenteSocialController extends Controller
{
    /**
     * Lista a fila da Assistente Social.
     *
     * A fila recebe somente pacientes encaminhadas para Oncologia
     * com resultado de biópsia POSITIVO, conforme a alta realizada
     * no acompanhamento do Protocolo de Mama.
     */
    public function index()
    {
        $assistentesSociais = ProtocoloMamaAssistenteSocial::with([
            'acompanhamento.paciente',
        ])
            ->where('ativo', true)
            ->orderByDesc('data_entrada')
            ->get();

        $totalPacientes = $assistentesSociais->count();

        return view(
            'protocolos.mama.assistente-social.index',
            compact('assistentesSociais', 'totalPacientes')
        );
    }

    /**
     * Abre o atendimento da Assistente Social.
     *
     * Todo o histórico original do Protocolo de Mama é carregado
     * somente para consulta. Os únicos dados editáveis são os campos
     * próprios da Assistente Social.
     */
    public function atender(
        ProtocoloMamaAssistenteSocial $assistenteSocial
    ) {
        $assistenteSocial->load([
            'acompanhamento.paciente',
            'acompanhamento.resultadosBiopsia',
        ]);

        return view(
            'protocolos.mama.assistente-social.atender',
            compact('assistenteSocial')
        );
    }

    /**
     * Salva o atendimento da Assistente Social.
     */
    public function salvar(
        Request $request,
        ProtocoloMamaAssistenteSocial $assistenteSocial
    ) {
        $dados = $request->validate([
            'tratamento' => [
                'required',
                'string',
                Rule::in([
                    'indicado_cirurgia',
                    'tratamento_quimioterapia_radioterapia',
                    'paliativo',
                ]),
            ],

            'desfecho' => [
                'required',
                'string',
                Rule::in([
                    'em_acompanhamento_oncologia',
                    'dificuldades_servico_oncologia',
                    'desistencia',
                    'obito',
                ]),
            ],

            'realizado_contato' => [
                'required',
                'string',
                Rule::in([
                    'sim',
                    'nao',
                ]),
            ],

            'observacoes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ], [
            'tratamento.required' =>
                'Informe o tratamento.',
            'tratamento.in' =>
                'O tratamento informado é inválido.',
            'desfecho.required' =>
                'Informe o desfecho.',
            'desfecho.in' =>
                'O desfecho informado é inválido.',
            'realizado_contato.required' =>
                'Informe se foi realizado contato.',
            'realizado_contato.in' =>
                'A informação sobre contato é inválida.',
            'observacoes.max' =>
                'A observação pode ter no máximo 5000 caracteres.',
        ]);

        $assistenteSocial->update([
            'tratamento' => $dados['tratamento'],
            'desfecho' => $dados['desfecho'],
            'realizado_contato' => $dados['realizado_contato'],
            'observacoes' => trim((string) ($dados['observacoes'] ?? '')) ?: null,
            'ativo' => false,
            'data_atendimento' => now(),
            'usuario_id' => Auth::id(),
        ]);

        return redirect()
            ->route('protocolos.mama.assistente-social.index')
            ->with(
                'success',
                'Atendimento da Assistente Social salvo com sucesso.'
            );
    }
}
