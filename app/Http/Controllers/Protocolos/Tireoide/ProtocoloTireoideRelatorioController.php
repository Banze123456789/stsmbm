<?php

namespace App\Http\Controllers\Protocolos\Tireoide;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Tireoide\ProtocoloTireoideAcompanhamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProtocoloTireoideRelatorioController extends Controller
{
    /**
     * Relatório de altas do Protocolo de Tireoide.
     *
     * Regras de alta: 
     * - Oncologia = NÃO: Alta.
     * - Oncologia = SIM + agendado_oncologia preenchido: Alta por Oncologia.
     *
     * O status_paciente não é utilizado para definir a alta.
     */
    public function alta(Request $request)
    {
        $unidade = Auth::user()?->idunidade;

        $acompanhamentos = ProtocoloTireoideAcompanhamento::with([
                'paciente',
                'biopsias',
                'profissional',
            ])
            ->where('unidades_id', $unidade)
            ->where(function ($query) {
                $query->where('oncologia', 'nao')
                    ->orWhere(function ($query) {
                        $query->where('oncologia', 'sim')
                            ->whereNotNull('agendado_oncologia');
                    });
            })
            ->orderByDesc('updated_at')
            ->get();

        $totalAltas = $acompanhamentos->count();

        $altasPorOncologia = $acompanhamentos
            ->where('oncologia', 'sim')
            ->filter(fn ($item) => !empty($item->agendado_oncologia))
            ->count();

        $altas = $totalAltas - $altasPorOncologia;

        return view(
            'protocolos.tireoide.relatorio.alta',
            compact(
                'acompanhamentos',
                'totalAltas',
                'altas',
                'altasPorOncologia'
            )
        );
    }
}
