<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProtocoloMamaRelatorioAssistenteSocialController extends Controller
{
    public function index(Request $request)
    {
        $dados = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ], [
            'data_inicio.date' => 'A data inicial é inválida.',
            'data_fim.date' => 'A data final é inválida.',
            'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $dataInicio = $dados['data_inicio'] ?? null;
        $dataFim = $dados['data_fim'] ?? null;

        $consulta = DB::table('protocolo_mama_assistente_social as social')
            ->leftJoin(
                'protocolo_mama_acompanhamento as acompanhamento',
                'acompanhamento.id',
                '=',
                'social.protocolo_mama_acompanhamento_id'
            )
            ->leftJoin(
                'pacientes',
                'pacientes.idpaciente',
                '=',
                'acompanhamento.idpaciente'
            )
            ->select([
                'social.id as atendimento_id',
                'social.created_at as data_insercao_sistema',
                'social.data_entrada',
                'social.data_atendimento',
                'social.tratamento',
                'social.desfecho',
                'social.realizado_contato',
                'social.observacoes',
                'acompanhamento.idpaciente',
                'pacientes.paciente as nome_paciente',
            ])
            ->when($dataInicio, function ($query) use ($dataInicio) {
                $query->whereDate('social.created_at', '>=', $dataInicio);
            })
            ->when($dataFim, function ($query) use ($dataFim) {
                $query->whereDate('social.created_at', '<=', $dataFim);
            })
            ->orderByDesc('social.created_at')
            ->orderByDesc('social.id');

        $atendimentos = $consulta->get();

        $totalPacientes = $atendimentos
            ->pluck('idpaciente')
            ->filter()
            ->unique()
            ->count();

        $totalAtendimentos = $atendimentos->count();

        $tratamentos = $atendimentos
            ->groupBy(function ($item) {
                return $item->tratamento ?: 'nao_informado';
            })
            ->map(function ($itens, $tipo) {
                return (object) [
                    'codigo' => $tipo,
                    'nome' => $this->nomeTratamento($tipo),
                    'quantidade' => $itens->count(),
                    'pacientes' => $itens
                        ->pluck('idpaciente')
                        ->filter()
                        ->unique()
                        ->count(),
                ];
            })
            ->sortBy('nome')
            ->values();

        $desfechos = $atendimentos
            ->groupBy(function ($item) {
                return $item->desfecho ?: 'nao_informado';
            })
            ->map(function ($itens, $tipo) {
                return (object) [
                    'codigo' => $tipo,
                    'nome' => $this->nomeDesfecho($tipo),
                    'quantidade' => $itens->count(),
                    'pacientes' => $itens
                        ->pluck('idpaciente')
                        ->filter()
                        ->unique()
                        ->count(),
                ];
            })
            ->sortBy('nome')
            ->values();

        return view(
            'protocolos.mama.relatorios.relatorio_assistente_social.index',
            compact(
                'atendimentos',
                'totalPacientes',
                'totalAtendimentos',
                'tratamentos',
                'desfechos',
                'dataInicio',
                'dataFim'
            )
        );
    }

    private function nomeTratamento(?string $valor): string
    {
        return match ($valor) {
            'indicado_cirurgia' => 'Indicado cirurgia',
            'tratamento_quimioterapia_radioterapia' => 'Tratamento quimioterapia/radioterapia',
            'paliativo' => 'Paliativo',
            'nao_informado' => 'Não informado',
            default => ucfirst(str_replace('_', ' ', (string) $valor)),
        };
    }

    private function nomeDesfecho(?string $valor): string
    {
        return match ($valor) {
            'em_acompanhamento_oncologia' => 'Em acompanhamento na Oncologia',
            'dificuldades_servico_oncologia' => 'Teve dificuldades no serviço de Oncologia',
            'desistencia' => 'Desistência',
            'obito' => 'Óbito',
            'nao_informado' => 'Não informado',
            default => ucfirst(str_replace('_', ' ', (string) $valor)),
        };
    }
}