@extends('adminlte::page')



@section('title', 'Agenda: Espaço e Coffee Break')



@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="m-0" style="color:#1C4587;font-weight:700;">

            Agenda: Espaço e Coffee Break

        </h1>

        <small class="text-muted">

            Agenda mensal da Copa

        </small>

    </div>



    <div class="mt-2 mt-md-0">

        <a href="{{ url('/reserva-salas/admin/central') }}"

           class="btn btn-secondary">

            <i class="fas fa-arrow-left mr-1"></i>

            Voltar

        </a>

    </div>

</div>

@stop



@section('content')



<div class="card">



    <div class="card-body">



        <form method="GET"

              action="{{ route('reserva-salas.admin.relatorio.copa') }}"

              class="mb-3">



            <div class="row align-items-end">



                <div class="col-12 col-md-3">

                    <div class="form-group mb-md-0">

                        <label for="data_inicial">Data inicial</label>

                        <input

                            type="date"

                            id="data_inicial"

                            name="data_inicial"

                            class="form-control"

                            value="{{ $dataInicial }}"

                        >

                    </div>

                </div>



                <div class="col-12 col-md-3">

                    <div class="form-group mb-md-0">

                        <label for="data_final">Data final</label>

                        <input

                            type="date"

                            id="data_final"

                            name="data_final"

                            class="form-control"

                            value="{{ $dataFinal }}"

                        >

                    </div>

                </div>



                <div class="col-12 col-md-auto mt-2 mt-md-0">

                    <button

                        type="submit"

                        class="btn btn-primary mr-2"

                    >

                        <i class="fas fa-search mr-1"></i>

                        Consultar

                    </button>



                    <a

                        href="{{ route(

                            'reserva-salas.admin.relatorio.copa.excel',

                            [

                                'data_inicial' => $dataInicial,

                                'data_final' => $dataFinal

                            ]

                        ) }}"

                        class="btn btn-success"
                        id="btnExportarExcel"

                    >

                        <i class="fas fa-file-excel mr-1"></i>

                        Excel

                    </a>

                </div>



            </div>



        </form>

        <div class="copa-alerta-limite" role="note">
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
            <span><strong>Atenção:</strong> período máximo permitido para consulta: <strong>3 meses.</strong></span>
        </div>

        @if(session('error'))
            <div class="copa-alerta-limite copa-alerta-erro" role="alert">
                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div id="erroPeriodoCopa" class="copa-alerta-limite copa-alerta-erro" role="alert" hidden>
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
            <span>O período informado ultrapassa o limite permitido de 3 meses. Ajuste as datas para continuar.</span>
        </div>

        @if(session('warning'))
            <div class="copa-alerta-limite" role="alert">
                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif




        <div class="copa-agenda-wrap">



            <table class="table table-bordered copa-agenda">



                <thead>

                    <tr>

                        <th colspan="17" class="copa-titulo">

                            Agenda: Espaço e Coffee Break

                        </th>

                    </tr>



                    <tr>

                        <th colspan="17" class="copa-mes">

                            {{ $inicioMes->format('d/m/Y') }}

                            a

                            {{ $fimMes->format('d/m/Y') }}

                        </th>

                    </tr>



                    <tr>

                        <th>Data</th>

                        <th>Horário<br>Início</th>

                        <th>Horário<br>Fim</th>

                        <th>Qtd<br>Part</th>

                        <th>Tema</th>

                        <th>Local</th>

                        <th>Especificar</th>

                        <th>Solicitante</th>

                        <th>Agendado<br>Por:</th>

                        <th>Status</th>

                        <th>Solicitação<br>de Café</th>

                        <th>Toalha<br>ou TNT</th>

                        <th>Necessário<br>Copeira</th>

                        <th>Necessário<br>Transporte</th>

                        <th>Saída<br>Carro</th>

                        <th>Retorno<br>Carro</th>

                        <th>Agenda<br>Eventos</th>

                    </tr>

                </thead>



                <tbody>



                @php

                    $diasSemana = [

                        0 => 'domingo',

                        1 => 'segunda-feira',

                        2 => 'terça-feira',

                        3 => 'quarta-feira',

                        4 => 'quinta-feira',

                        5 => 'sexta-feira',

                        6 => 'sábado',

                    ];



                    $grupos = $agendamentos->groupBy(

                        fn ($item) => $item->data_reuniao->format('Y-m-d')

                    );



                    $feriados = [

                        '2026-01-01' => 'Ano Novo - Confraternização Universal',

                        '2026-04-21' => 'Feriado de Tiradentes',

                        '2026-05-01' => 'Feriado Nacional - Dia do Trabalho',

                        '2026-09-07' => 'Feriado - Dia da Independência do Brasil',

                        '2026-10-12' => 'Feriado - Nossa Senhora Aparecida',

                        '2026-11-02' => 'Feriado - Finados',

                        '2026-11-15' => 'Feriado - Proclamação da República',

                        '2026-11-20' => 'Feriado - Consciência Negra',

                        '2026-12-25' => 'Feriado - Natal',

                    ];



                    $diaAtual = $inicioMes->copy()->startOfDay();

                @endphp



                @while($diaAtual->lte($fimMes))



                    @php

                        $chave = $diaAtual->format('Y-m-d');

                        $reservasDoDia = $grupos->get($chave, collect());

                    @endphp



                    @if(isset($feriados[$chave]))



                        <tr class="feriado">

                            <td colspan="17">

                                Feriado - {{ $feriados[$chave] }}

                            </td>

                        </tr>



                    @elseif($reservasDoDia->isEmpty())



                        <tr class="{{ $diaAtual->isWeekend() ? 'fim-semana' : 'dia-vazio' }}">

                            <td colspan="17">

                                {{ $diasSemana[$diaAtual->dayOfWeek] }}

                                {{ $diaAtual->format('d/m/Y') }}

                            </td>

                        </tr>



                    @else



                        @foreach($reservasDoDia as $indice => $agendamento)



                            @php

                                $status = match ($agendamento->status) {

                                    'pre_solicitada' => 'Solicitada',

                                    'agendado' => 'Agendada',

                                    'cancelada' => 'Cancelada',

                                    'realizada' => 'Realizada',

                                    default => ucfirst(str_replace('_', ' ', $agendamento->status ?? 'NA')),

                                };



                                $local = match ($agendamento->local) {

                                    'sala_cta' => 'Sala de Reunião CTA',

                                    'sala_area_tecnica' => 'Sala Área Técnica',

                                    'externo' => 'Externo',

                                    default => $agendamento->local ?: 'NA',

                                };



                                $especificar = $agendamento->local === 'externo'

                                    ? ($agendamento->local_externo ?: 'NA')

                                    : ($agendamento->local_externo ?: 'NA');



                                $cafe = match ($agendamento->cafe) {

                                    'sem_cafe' => 'Sem Café',

                                    'so_cafe' => 'Só Café',

                                    'cafe_acompanhamento' => 'Café e acompanhamento',

                                    'cafe_diferenciado' => 'Café Diferenciado',

                                    default => $agendamento->cafe ?: 'NA',

                                };

                            @endphp



                            <tr class="{{ $agendamento->status === 'cancelada' ? 'cancelada' : 'normal' }}">



                                <td>

                                    @if($indice === 0)

                                        {{ $diasSemana[$diaAtual->dayOfWeek] }}

                                        {{ $diaAtual->format('d/m/Y') }}

                                    @endif

                                </td>



                                <td>{{ $agendamento->hora_inicio ? substr($agendamento->hora_inicio, 0, 5) : '' }}</td>

                                <td>{{ $agendamento->hora_fim ? substr($agendamento->hora_fim, 0, 5) : '' }}</td>

                                <td>{{ $agendamento->quantidade_pessoas ?? '' }}</td>

                                <td>{{ $agendamento->tema_reuniao ?? '' }}</td>

                                <td>{{ $local }}</td>

                                <td>{{ $especificar }}</td>

                                <td>{{ $usuarios->get($agendamento->idusuario, 'NA') }}</td>

                                <td>{{ $usuarios->get($agendamento->idadministrador, 'NA') }}</td>

                                <td>{{ $status }}</td>

                                <td>{{ $cafe }}</td>

                                <td>
                                    @if($agendamento->toalha_tnt == '0' || $agendamento->toalha_tnt === 0)
                                        Não
                                    @elseif($agendamento->toalha_tnt === 'toalha')
                                        Toalha
                                    @elseif($agendamento->toalha_tnt === 'tnt')
                                        TNT
                                    @else
                                        {{ $agendamento->toalha_tnt ?: 'NA' }}
                                    @endif
                                </td>

                                <td>{{ $agendamento->necessario_copa ? 'Sim' : 'Não' }}</td>

                                <td>{{ $agendamento->necessario_transporte ? 'Sim' : 'Não' }}</td>

                                <td>

                                    {{ $agendamento->necessario_transporte && $agendamento->hora_saida_transporte

                                        ? substr($agendamento->hora_saida_transporte, 0, 5)

                                        : '' }}

                                </td>

                                <td>

                                    {{ $agendamento->necessario_transporte && $agendamento->hora_retorno_transporte

                                        ? substr($agendamento->hora_retorno_transporte, 0, 5)

                                        : '' }}

                                </td>

                                <td>OK</td>



                            </tr>



                        @endforeach



                    @endif



                    @php

                        $diaAtual->addDay();

                    @endphp



                @endwhile



                </tbody>



            </table>



        </div>



    </div>



</div>



@stop



@section('css')

<style>

    .sis20-page-header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}

    .sis20-page-heading{display:flex;align-items:center;gap:10px;min-width:0}

    .sis20-page-icon{width:40px;height:40px;flex:0 0 40px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:#eaf2ff;color:#0d6efd;font-size:17px}

    .sis20-page-header h1{margin:0;color:#172554;font-size:24px;font-weight:700;line-height:1.2}

    .sis20-page-header small{display:block;margin-top:2px;color:#64748b;font-size:12px;line-height:1.4}

    .sis20-btn-voltar{min-height:36px;padding:7px 14px;border:0;border-radius:6px;background:#64748b;color:#fff!important;font-size:12px;font-weight:700;white-space:nowrap}

    .sis20-btn-voltar:hover{background:#475569;color:#fff!important}

    .sis20-btn-voltar i{margin-right:5px;font-size:13px}

    .content-wrapper .content{font-size:12.5px}
    /* Aviso no mesmo padrão visual do relatório Ranking: amarelo-claro e discreto. */
    .copa-alerta-limite{
        display:flex;align-items:center;gap:7px;width:100%;min-height:32px;
        margin:0 0 12px;padding:7px 9px;border:1px solid #ffe08a;border-radius:6px;
        background:#fff8e1!important;color:#856404!important;font-size:11px;
        font-weight:400;line-height:1.4;box-shadow:none;
    }
    .copa-alerta-limite i{flex:0 0 auto;color:#856404!important;font-size:12px}
    .copa-alerta-limite strong{font-weight:700}
    .copa-alerta-limite[hidden]{display:none!important}

    .card{border:1px solid #dbe4ee;border-radius:9px;box-shadow:0 2px 8px rgba(15,23,42,.05);overflow:hidden;margin-bottom:12px}

    .card-body{padding:14px}

    .form-group{margin-bottom:10px}

    .form-group label{display:block;margin-bottom:4px;color:#334155;font-size:12px;font-weight:700;line-height:1.3}

    .form-control{min-height:38px;height:38px;padding:7px 10px;border:1px solid #cbd7e3;border-radius:6px;color:#1e293b;background:#fff;font-size:12px;line-height:1.4;box-shadow:none}

    .form-control:focus{border-color:#86b7fe;box-shadow:0 0 0 .12rem rgba(13,110,253,.10)}

    .btn{min-height:36px;padding:7px 14px;border-radius:6px;font-size:12px;font-weight:700;line-height:1.4}

    .btn i{font-size:13px}

    .copa-agenda-wrap{width:100%;overflow-x:auto;border:1px solid #dbe4ee;border-radius:8px;background:#fff;-webkit-overflow-scrolling:touch}

    .copa-agenda{width:100%;min-width:1500px;margin:0;table-layout:fixed;border-collapse:separate;border-spacing:0;font-family:inherit;font-size:12px}

    .copa-agenda th,.copa-agenda td{border-right:1px solid #dbe4ee!important;border-bottom:1px solid #dbe4ee!important;border-left:0!important;border-top:0!important;text-align:center;vertical-align:middle;padding:6px 5px;word-break:normal}

    .copa-agenda tr>*:last-child{border-right:0!important}

    .copa-agenda thead .copa-titulo{height:44px;padding:8px 10px;background:#f8fafc;color:#172554;border-right:0!important;font-family:inherit;font-size:15px;font-weight:700;line-height:1.25}

    .copa-agenda thead .copa-mes{height:34px;padding:6px 10px;background:#173b68;color:#fff;border-right:0!important;font-family:inherit;font-size:12px;font-weight:700;line-height:1.3}

    .copa-agenda thead tr:last-child th{height:48px;padding:6px 5px;background:#eef4f9;color:#334155;font-family:inherit;font-size:11.5px;font-weight:700;line-height:1.15}

    .copa-agenda tbody td{height:34px;color:#334155;background:#fff;font-size:12px;line-height:1.3}

    .copa-agenda tbody tr.normal td{background:#fff;color:#334155}

    .copa-agenda tbody tr.normal:hover td{background:#f8fafc}

    .copa-agenda tbody tr.cancelada td{background:#fef2f2;color:#b91c1c;font-weight:700}

    .copa-agenda tbody tr.dia-vazio td{background:#f8fafc;color:#64748b;height:30px;text-align:left;font-size:11.5px;font-weight:600}

    .copa-agenda tbody tr.fim-semana td{background:#eef4f9;color:#173b68;font-weight:700;height:30px;text-align:left;font-size:11.5px}

    .copa-agenda tbody tr.feriado td{background:#ecfdf3;color:#15803d;font-weight:700;height:30px;font-size:11.5px}

    .copa-agenda th:nth-child(1),.copa-agenda td:nth-child(1){width:145px}

    .copa-agenda th:nth-child(2),.copa-agenda td:nth-child(2){width:75px}

    .copa-agenda th:nth-child(3),.copa-agenda td:nth-child(3){width:70px}

    .copa-agenda th:nth-child(4),.copa-agenda td:nth-child(4){width:50px}

    .copa-agenda th:nth-child(5),.copa-agenda td:nth-child(5){width:190px}

    .copa-agenda th:nth-child(6),.copa-agenda td:nth-child(6){width:100px}

    .copa-agenda th:nth-child(7),.copa-agenda td:nth-child(7){width:130px}

    .copa-agenda th:nth-child(8),.copa-agenda td:nth-child(8){width:105px}

    .copa-agenda th:nth-child(9),.copa-agenda td:nth-child(9){width:110px}

    .copa-agenda th:nth-child(10),.copa-agenda td:nth-child(10){width:100px}

    .copa-agenda th:nth-child(11),.copa-agenda td:nth-child(11){width:100px}

    .copa-agenda th:nth-child(12),.copa-agenda td:nth-child(12){width:80px}

    .copa-agenda th:nth-child(13),.copa-agenda td:nth-child(13){width:95px}

    .copa-agenda th:nth-child(14),.copa-agenda td:nth-child(14){width:100px}

    .copa-agenda th:nth-child(15),.copa-agenda td:nth-child(15){width:80px}

    .copa-agenda th:nth-child(16),.copa-agenda td:nth-child(16){width:85px}

    .copa-agenda th:nth-child(17),.copa-agenda td:nth-child(17){width:80px}

    @media(max-width:767.98px){

        .sis20-page-header{align-items:flex-start;flex-direction:column}

        .sis20-page-heading{align-items:flex-start}

        .sis20-page-header h1{font-size:21px}

        .sis20-page-icon{width:36px;height:36px;flex-basis:36px;font-size:15px}

        .sis20-btn-voltar{width:100%;text-align:center}

        .card-body{padding:11px}

        .copa-agenda{min-width:1500px}

    }

</style>

@stop


@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action="{{ route('reserva-salas.admin.relatorio.copa') }}"]');
    const campoInicial = document.getElementById('data_inicial');
    const campoFinal = document.getElementById('data_final');
    const botaoExcel = document.getElementById('btnExportarExcel');
    const mensagemErro = document.getElementById('erroPeriodoCopa');

    if (!campoInicial || !campoFinal) return;

    function adicionarTresMeses(dataTexto) {
        if (!dataTexto) return null;
        const [ano, mes, dia] = dataTexto.split('-').map(Number);
        if (!ano || !mes || !dia) return null;

        const destino = new Date(Date.UTC(ano, mes - 1 + 3, 1));
        const ultimoDia = new Date(Date.UTC(
            destino.getUTCFullYear(), destino.getUTCMonth() + 1, 0
        )).getUTCDate();
        destino.setUTCDate(Math.min(dia, ultimoDia));

        return destino.getUTCFullYear() + '-' +
            String(destino.getUTCMonth() + 1).padStart(2, '0') + '-' +
            String(destino.getUTCDate()).padStart(2, '0');
    }

    function periodoValido() {
        const inicial = campoInicial.value;
        const final = campoFinal.value;
        if (!inicial || !final) return true;

        const menorData = inicial <= final ? inicial : final;
        const maiorData = inicial <= final ? final : inicial;
        const limite = adicionarTresMeses(menorData);
        return !limite || maiorData <= limite;
    }

    function validarPeriodo(event) {
        const valido = periodoValido();
        if (mensagemErro) mensagemErro.hidden = valido;

        if (!valido) {
            if (event) event.preventDefault();
            if (mensagemErro) mensagemErro.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return false;
        }

        return true;
    }

    [campoInicial, campoFinal].forEach(function (campo) {
        campo.addEventListener('change', function () {
            if (periodoValido() && mensagemErro) mensagemErro.hidden = true;
        });
    });

    if (form) form.addEventListener('submit', validarPeriodo);
    if (botaoExcel) botaoExcel.addEventListener('click', validarPeriodo);
});
</script>
@stop
