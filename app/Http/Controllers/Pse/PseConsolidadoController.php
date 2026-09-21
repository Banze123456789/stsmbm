<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Models\Pse\PseConsolidadoEscola;
use App\Models\Pse\PseAvaliacao;
use App\Models\Unidade;
use App\Services\Pse\PseConsolidadoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PseConsolidadoController extends Controller
{

    protected PseConsolidadoService $service;


    public function __construct(PseConsolidadoService $service)
    {
        $this->service = $service;
    }


    private function unidadeFiltro(Request $request)
    {
        if (Auth::user()->can('pse-unidades')) {
            return Auth::user()->idunidade;
        }

        if (Auth::user()->can('pse-gestao')) {
            return $request->get('idunidade');
        }

        abort(403);
    }


    private function ehGestao()
    {
        return Auth::user()->can('pse-gestao');
    }
private function periodos($idunidade = null)
{


    $query = PseAvaliacao::selectRaw(
            '
            EXTRACT(YEAR FROM data_avaliacao) as ano,
            EXTRACT(MONTH FROM data_avaliacao) as mes
            '
        )

        ->whereIn(
            'tipo',
            [
                'PSE',
                'Mutirão'
            ]
        )

        ->distinct();



    if ($idunidade) {


        $query->where(
            'idunidade',
            $idunidade
        );


    }



    return $query

        ->orderByDesc('ano')

        ->orderByDesc('mes')

        ->get();


}

    public function index(Request $request)
    {
        $gestao = $this->ehGestao();

        $idunidade = $this->unidadeFiltro($request);

        $unidades = collect();

        if ($gestao) {
            $unidades = Unidade::where('os','cejam')
                ->orderBy('unidade')
                ->get();
        }

        $periodos = $this->periodos($idunidade);

        $ano = $request->get('ano', optional($periodos->first())->ano);
        $mes = $request->get('mes', optional($periodos->first())->mes);

        $dados = $this->service->consolidado(
            $ano,
            $mes,
            $idunidade
        );

        $totalAlunos = $this->service->totalAlunosUBS(
            $idunidade
        );

return view(
    'pse.relatorios.consolidado',
    compact(
        'dados',
        'totalAlunos',
        'ano',
        'mes',
        'gestao',
        'unidades',
        'periodos'
    )
);
    }


    public function escola(Request $request, $idescola)
    {
        $idunidade = $this->unidadeFiltro($request);

        $ano = $request->get('ano');
        $mes = $request->get('mes');

        $dados = $this->service->detalheEscola(
            $idescola,
            $ano,
            $mes,
            $idunidade
        );

        return view(
            'pse.consolidado.escola',
            compact(
                'dados',
                'ano',
                'mes'
            )
        );
    }


    public function salvar(Request $request)
    {
        $request->validate([
            'idescola' => 'required',
            'ano' => 'required',
            'mes' => 'required',
        ]);

        PseConsolidadoEscola::updateOrCreate(
            [
                'ano' => $request->ano,
                'mes' => $request->mes,
                'idescola' => $request->idescola,
                'idunidade' => Auth::user()->idunidade,
            ],
            [
                'cd_sem_auxiliar' => $request->cd_sem_auxiliar,
                'cd_asb' => $request->cd_asb,
                'cd_asb_tsb' => $request->cd_asb_tsb,
                'grupo_pais' => $request->grupo_pais,
                'grupo_professores_funcionarios' => $request->grupo_professores_funcionarios,
                'grupo_alunos' => $request->grupo_alunos,
                'escovacao_supervisionada' => $request->escovacao_supervisionada,
                'aplicacao_fluor_gel' => $request->aplicacao_fluor_gel,
                'usuario_id' => Auth::id(),
            ]
        );

        return redirect()
            ->route('pse.consolidado', [
                'ano' => $request->ano,
                'mes' => $request->mes
            ])
            ->with(
                'success',
                'Informações da escola salvas com sucesso!'
            );
    }

}