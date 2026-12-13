@extends('adminlte::page')

@section('title', 'Escala 40h')

@section('css')
<style>
/* SIS20 — Escala 40h | CSS local da view */
.content-wrapper { background:#f3f6fa; }
.content-header { padding:14px 1.5rem 8px; }
.content { padding:0 1.5rem 1.5rem; }

.e40-header {
    display:flex; align-items:center; justify-content:space-between;
    gap:16px; margin-bottom:16px;
}
.e40-title-wrap { display:flex; align-items:center; gap:12px; min-width:0; }
.e40-title-icon {
    display:flex; align-items:center; justify-content:center;
    width:42px; height:42px; flex:0 0 42px; border-radius:10px;
    color:#0878df; background:#e6f1ff; font-size:19px;
}
.e40-title-wrap h1 {
    margin:0; color:#173b61; font-size:20px; line-height:1.25; font-weight:700;
}
.e40-title-wrap p { margin:3px 0 0; color:#71839a; font-size:11px; }
.e40-header-actions { display:flex; align-items:center; gap:8px; }
.e40-month-nav {
    display:flex; align-items:center; overflow:hidden;
    border:1px solid #d8e3ef; border-radius:7px; background:#fff;
}
.e40-month-nav > a {
    display:flex; align-items:center; justify-content:center;
    width:36px; height:34px; color:#1769aa; text-decoration:none;
}
.e40-month-nav > a:hover { background:#edf5ff; }
.e40-month-nav form { margin:0; }
.e40-month-nav select {
    height:34px; min-width:142px; padding:0 10px;
    border:0; border-right:1px solid #d8e3ef; border-left:1px solid #d8e3ef;
    color:#294866; background:#fff; font-size:11px; font-weight:700;
}
.e40-config-btn {
    display:flex; align-items:center; justify-content:center;
    width:36px; height:36px; padding:0; border-radius:7px;
    color:#34516d; background:#fff;
}
.e40-alert { margin-bottom:12px; border-radius:7px; font-size:12px; }

.e40-indicators { margin:0 -6px 11px; }
.e40-indicators > [class*="col-"] { padding:0 6px; margin-bottom:0; }
.e40-kpi {
    display:flex; align-items:center; gap:12px; min-height:78px;
    padding:12px 14px; border:1px solid #dce6f0; border-radius:10px;
    background:#fff; box-shadow:0 2px 8px rgba(30,58,86,.045);
}
.e40-kpi .icon {
    display:flex; align-items:center; justify-content:center;
    flex:0 0 42px; width:42px; height:42px; border-radius:9px; font-size:17px;
}
.e40-kpi .icon.blue { color:#0878df; background:#e6f1ff; }
.e40-kpi .icon.green { color:#159447; background:#e4f6eb; }
.e40-kpi .icon.navy { color:#315f91; background:#edf2f7; }
.e40-kpi .icon.red { color:#e53945; background:#fff0f0; }
.e40-kpi > div { display:flex; flex-direction:column; min-width:0; }
.e40-kpi small { color:#526b85; font-size:10px; font-weight:700; }
.e40-kpi strong { color:#173b61; font-size:21px; line-height:1.15; font-weight:800; }
.e40-kpi em { margin-top:2px; color:#8a9aae; font-size:9px; font-style:normal; }

.e40-legend-card {
    margin-bottom:12px; border:1px solid #dce6f0; border-radius:9px;
    box-shadow:0 2px 8px rgba(30,58,86,.035);
}
.e40-legend {
    display:flex; align-items:center; justify-content:space-around;
    flex-wrap:wrap; gap:8px 16px; padding:9px 12px !important;
}
.e40-legend > span {
    display:inline-flex; align-items:center; gap:7px;
    color:#637991; font-size:10px; white-space:nowrap;
}
.e40-legend .tag, .e40-summary .tag {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:28px; height:24px; padding:0 5px; border-radius:6px;
    font-size:9px; font-weight:800; font-style:normal;
}
.tag.t { color:#16834a; background:#c9f2d9; }
.tag.bh { color:#1766b6; background:#cfe5ff; }
.tag.fer { color:#9a6500; background:#ffe29b; }
.tag.af { color:#a12b86; background:#f4c9eb; }
.tag.ds { color:#45617e; background:#dfe7f0; }
.tag.fh { color:#c52d36; background:#ffd2d4; }

.e40-main-row { margin:0 -6px; }
.e40-main-row > [class*="col-"] { padding:0 6px; }
.e40-calendar-card, .e40-side-card {
    overflow:hidden; border:1px solid #dce6f0; border-radius:10px;
    box-shadow:0 3px 10px rgba(30,58,86,.045);
}
.e40-calendar-title {
    padding:10px 15px !important; border-bottom:1px solid #dce6f0;
    background:#fff;
}
.e40-calendar-title h3 {
    margin:0; color:#173b61; font-size:16px; font-weight:700;
}
.e40-grid-wrap { width:100%; overflow:auto; }
.e40-table {
    width:100%; min-width:1050px; margin:0; table-layout:fixed;
    border-collapse:separate; border-spacing:0; background:#fff;
}
.e40-table th, .e40-table td {
    padding:5px 3px !important; border-top:1px solid #e8eef4 !important;
    border-right:1px solid #e8eef4; text-align:center; vertical-align:middle;
}
.e40-table thead th {
    height:46px; color:#49627d; background:#fbfcfe;
    border-top:0 !important; border-bottom:1px solid #dce6f0 !important;
}
.e40-table .e40-person-col {
    width:190px; min-width:190px; max-width:190px;
    text-align:left; background:#fff;
}
.e40-table thead .e40-person-col {
    padding-left:9px !important; color:#294866; font-size:10px;
    font-weight:700; background:#fff;
}
.e40-table .e40-day-head { width:35px; min-width:35px; }
.e40-day-head small, .e40-day-head strong {
    display:block; line-height:1.25;
}
.e40-day-head small { color:#8292a5; font-size:8px; font-weight:500; }
.e40-day-head strong { margin-top:3px; color:#294866; font-size:9px; }
.e40-day-head.weekend { background:#f7f9fc; }
.e40-day-head.holiday { background:#fff0f0; }
.e40-table tbody tr { height:58px; }
.e40-table tbody tr:hover td { background-color:#f8fbff; }
.e40-table .e40-sticky {
    position:sticky; left:0; z-index:2; background:#fff;
    box-shadow:2px 0 4px rgba(31,58,85,.035);
}
.e40-table thead .e40-sticky { z-index:4; }
.e40-person { display:flex; align-items:center; gap:8px; min-width:0; }
.e40-person .avatar, .e40-detail-person .avatar {
    display:flex; align-items:center; justify-content:center;
    flex:0 0 29px; width:29px; height:29px; border-radius:50%;
    color:#1672ad; background:#e5f2fc; font-size:12px;
}
.e40-person > div { display:flex; flex-direction:column; min-width:0; }
.e40-person strong {
    overflow:hidden; color:#173b61; font-size:9px; font-weight:700;
    line-height:1.25; text-overflow:ellipsis; white-space:nowrap;
}
.e40-person small { margin-top:2px; color:#71839a; font-size:8px; }
.e40-person em { margin-top:2px; color:#8a9aae; font-size:8px; font-style:normal; }
.e40-status-cell { height:58px; background:#fff; }
.e40-status-cell.weekend { background:#fbfcfe; }
.e40-status-cell a {
    display:inline-flex; align-items:center; justify-content:center;
    width:24px; height:32px; border-radius:5px;
    color:#294866; font-size:8px; font-weight:800; text-decoration:none;
}
.e40-status-cell a:hover { outline:2px solid #8ab9f2; }
.e40-status-cell button.js-editar-evento-40h {
    display:inline-flex; align-items:center; justify-content:center;
    width:24px; height:32px; padding:0; border:0; border-radius:5px;
    font-size:8px; font-weight:800; cursor:pointer;
}
.e40-status-cell button.js-editar-evento-40h:hover,
.e40-status-cell button.js-editar-evento-40h:focus { outline:2px solid #8ab9f2; outline-offset:1px; }
.e40-status-cell.code-t a, .e40-status-cell.code-t button.js-editar-evento-40h { color:#16834a; background:#c9f2d9; }
.e40-status-cell.code-bh a, .e40-status-cell.code-bh button.js-editar-evento-40h { color:#1766b6; background:#cfe5ff; }
.e40-status-cell.code-fer a, .e40-status-cell.code-fer button.js-editar-evento-40h { color:#9a6500; background:#ffe29b; }
.e40-status-cell.code-af a, .e40-status-cell.code-af button.js-editar-evento-40h { color:#a12b86; background:#f4c9eb; }
.e40-status-cell.code-ds a, .e40-status-cell.code-ds button.js-editar-evento-40h { color:#45617e; background:#dfe7f0; }
.e40-status-cell.code-fh a, .e40-status-cell.code-fh button.js-editar-evento-40h { color:#c52d36; background:#ffd2d4; }
.e40-status-cell.selected a {
    outline:2px solid #0878df; outline-offset:2px;
}
.e40-empty {
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    min-height:260px; padding:25px; color:#8798aa; text-align:center;
}
.e40-empty i { margin-bottom:10px; font-size:28px; }
.e40-empty h4 { margin:0 0 5px; color:#294866; font-size:14px; font-weight:700; }
.e40-empty p { margin:0; font-size:11px; }

.e40-side-card { margin-bottom:12px; }
.e40-side-card > .card-header {
    padding:11px 13px; border-bottom:1px solid #e3ebf3;
    color:#294866; background:#fff; font-size:11px; font-weight:700;
}
.e40-side-card > .card-body { padding:13px; }
.e40-detail-date { display:flex; flex-direction:column; margin-bottom:12px; }
.e40-detail-date small { color:#8292a5; font-size:9px; }
.e40-detail-date strong { color:#e53945; font-size:13px; font-weight:800; }
.e40-day-status {
    display:flex; align-items:center; gap:9px; padding:9px;
    margin-bottom:11px; border-radius:7px; background:#f4f7fa;
}
.e40-day-status > b {
    display:flex; align-items:center; justify-content:center;
    width:27px; height:27px; border-radius:6px;
    color:#fff; background:#64748b; font-size:9px;
}
.e40-day-status.code-fh { background:#fff0f0; }
.e40-day-status.code-fh > b { background:#e53945; }
.e40-day-status.code-t { background:#effaf3; }
.e40-day-status.code-t > b { background:#1eaa60; }
.e40-day-status.code-ds { background:#f0f4f8; }
.e40-day-status.code-ds > b { background:#647f9b; }
.e40-day-status > div { display:flex; flex-direction:column; gap:2px; }
.e40-day-status strong { color:#294866; font-size:10px; }
.e40-day-status small { color:#8a9aae; font-size:8px; }
.e40-detail-person { display:flex; align-items:center; gap:9px; margin:10px 0; }
.e40-detail-person > div { display:flex; flex-direction:column; gap:2px; }
.e40-detail-person small, .e40-info-box small { color:#8a9aae; font-size:8px; }
.e40-detail-person strong, .e40-info-box strong { color:#294866; font-size:10px; }
.e40-info-box {
    display:flex; align-items:center; gap:9px; padding:10px;
    border-radius:7px; background:#f2f7fc;
}
.e40-info-box > i { color:#1769aa; font-size:16px; }
.e40-info-box > div { display:flex; flex-direction:column; gap:2px; }
.e40-summary { display:flex; flex-direction:column; gap:0; }
.e40-summary > div {
    display:flex; align-items:center; justify-content:space-between;
    min-height:34px; border-bottom:1px solid #edf1f5;
}
.e40-summary > div:last-child { border-bottom:0; }
.e40-summary > div > span {
    display:inline-flex; align-items:center; gap:7px;
    color:#71839a; font-size:9px;
}
.e40-summary .tag { min-width:26px; height:22px; }
.e40-summary strong { color:#173b61; font-size:10px; }

@media (max-width: 1199.98px) {
    .e40-main-row > .col-xl-9, .e40-main-row > .col-xl-3 {
        flex:0 0 100%; max-width:100%;
    }
    .e40-side-card { margin-top:2px; }
}
@media (max-width: 767.98px) {
    .content-header { padding:12px 1rem 7px; }
    .content { padding:0 1rem 1rem; }
    .e40-header { align-items:flex-start; flex-direction:column; }
    .e40-header-actions { width:100%; justify-content:flex-end; }
    .e40-title-wrap h1 { font-size:18px; }
    .e40-indicators > [class*="col-"] { margin-bottom:9px; }
    .e40-legend { justify-content:flex-start; }
    .e40-table .e40-person-col { width:165px; min-width:165px; max-width:165px; }
}
@media (max-width: 480px) {
    .e40-month-nav { flex:1; }
    .e40-month-nav form { flex:1; }
    .e40-month-nav select { width:100%; min-width:0; }
    .e40-header-actions { justify-content:space-between; }
}
</style>
@stop

@php
    $meses = [1=>'Janeiro',2=>'Fevereiro',3=>'Março',4=>'Abril',5=>'Maio',6=>'Junho',7=>'Julho',8=>'Agosto',9=>'Setembro',10=>'Outubro',11=>'Novembro',12=>'Dezembro'];
    $diasSemana = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
    $podeGerir40h = app(\App\Services\Escala\Escala12x36AcessoService::class)->podeGerir(auth()->user());
    $anterior = \Carbon\CarbonImmutable::create($ano,$mes,1)->subMonth();
    $proximo = \Carbon\CarbonImmutable::create($ano,$mes,1)->addMonth();
@endphp

@section('content_header')
<div class="e40-header">
    <div class="e40-title-wrap">
        <div class="e40-title-icon"><i class="far fa-calendar-alt"></i></div>
        <div>
            <h1>{{ $podeGerir40h ? 'Escala 40h' : 'Meu Calendário 40h' }}</h1>
            <p>Jornada de segunda a sexta-feira · Mês: {{ $meses[$mes] }} {{ $ano }}</p>
        </div>
    </div>

    <div class="e40-header-actions">
        <div class="e40-month-nav">
            <a href="{{ route('escala40h.index', ['ano'=>$anterior->year,'mes'=>$anterior->month]) }}"><i class="fas fa-chevron-left"></i></a>
            <form method="GET" action="{{ route('escala40h.index') }}">
                <input type="hidden" name="ano" value="{{ $ano }}">
                <select name="mes" onchange="this.form.submit()">
                    @foreach($meses as $numero => $nome)
                        <option value="{{ $numero }}" @selected($mes === $numero)>{{ $nome }} {{ $ano }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('escala40h.index', ['ano'=>$proximo->year,'mes'=>$proximo->month]) }}"><i class="fas fa-chevron-right"></i></a>
        </div>

        {{-- ESCALA40H_REMOVER_GERAR_ESCALA_V1_0_2 --}}

        @if($podeGerir40h)
            <a href="{{ route('escala40h.configuracoes') }}" class="btn btn-light border e40-config-btn" title="Configurar Escala 40h">
                <i class="fas fa-cog"></i>
            </a>
        @endif
    </div>
</div>
@stop

@section('content')
{{-- SIS20_ESCALA40H_CALENDARIO_INDIVIDUAL_V1 --}}
@if($podeGerir40h)
@if(session('success'))
    <div class="alert alert-success e40-alert">{{ session('success') }}</div>
@endif

<div class="row e40-indicators">
    <div class="col-md-3">
        <div class="e40-kpi">
            <span class="icon blue"><i class="fas fa-users"></i></span>
            <div><small>Colaboradores</small><strong>{{ $vinculos->count() }}</strong><em>Ativos na escala 40h</em></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="e40-kpi">
            <span class="icon green"><i class="far fa-calendar-check"></i></span>
            <div><small>Dias úteis</small><strong>{{ $indicadores['dias_uteis'] }}</strong><em>Segunda a sexta</em></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="e40-kpi">
            <span class="icon navy"><i class="far fa-calendar"></i></span>
            <div><small>Sábados e Domingos</small><strong>{{ $indicadores['finais_semana'] }}</strong><em>Descanso</em></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="e40-kpi">
            <span class="icon red"><i class="far fa-calendar-times"></i></span>
            <div><small>Feriados</small><strong>{{ $indicadores['feriados'] }}</strong><em>Não trabalha</em></div>
        </div>
    </div>
</div>

<div class="alert alert-info e40-alert d-flex align-items-center" role="alert">
    <i class="fas fa-info-circle mr-2"></i>
    <span><strong>Dica:</strong> clique sobre uma ocorrência de <strong>BH</strong>, <strong>Férias</strong> ou <strong>Afastamento</strong> no calendário para editar os dados ou excluir o registro.</span>
</div>

<div class="card e40-legend-card">
    <div class="card-body e40-legend">
        <span><b class="tag t">T</b> Trabalho</span>
        <span><b class="tag bh">BH</b> Banco de Horas</span>
        <span><b class="tag fer">FER</b> Férias</span>
        <span><b class="tag af">AF</b> Afastamento</span>
        <span><b class="tag ds">DS</b> Descanso (Sáb/Dom)</span>
        <span><b class="tag fh">FH</b> Feriado</span>
    </div>
</div>

<div class="row e40-main-row">
    <div class="col-xl-9">
        <div class="card e40-calendar-card">
            <div class="card-header e40-calendar-title">
                <h3>{{ $meses[$mes] }} {{ $ano }}</h3>
            </div>

            @if($vinculos->isEmpty())
                <div class="e40-empty">
                    <i class="fas fa-users-slash"></i>
                    <h4>Nenhum colaborador configurado</h4>
                    <p>Abra a configuração da Escala 40h para adicionar os colaboradores e horários.</p>
                </div>
            @else
                <div class="table-responsive e40-grid-wrap">
                    <table class="table e40-table">
                        <thead>
                            <tr>
                                <th class="e40-sticky e40-person-col">Colaborador</th>
                                @foreach($periodo['datas'] as $data)
                                    <th class="e40-day-head {{ $data->isWeekend() ? 'weekend' : '' }} {{ $feriados->has($data->toDateString()) ? 'holiday' : '' }}">
                                        <small>{{ $diasSemana[$data->dayOfWeek] }}</small>
                                        <strong>{{ $data->format('d') }}</strong>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vinculos as $vinculo)
                                @php $cal = $calendarios[$vinculo->id]; @endphp
                                <tr>
                                    <td class="e40-sticky e40-person-col">
                                        <div class="e40-person">
                                            <span class="avatar"><i class="fas fa-user"></i></span>
                                            <div>
                                                <strong>{{ $vinculo->colaborador->nome ?? $vinculo->usuario->nome ?? ('Colaborador #'.$vinculo->id_colab) }}</strong>
                                                <small>Suporte de T.I</small>
                                                <em>{{ substr($vinculo->hora_entrada,0,5) }} às {{ substr($vinculo->hora_saida,0,5) }}</em>
                                            </div>
                                        </div>
                                    </td>

                                    @foreach($cal['dias'] as $item)
                                        @php
                                            $urlDia = route('escala40h.index', [
                                                'ano'=>$ano,
                                                'mes'=>$mes,
                                                'data'=>$item['data']->toDateString(),
                                                'colaborador'=>$vinculo->id,
                                            ]);
                                        @endphp
                                        <td class="e40-status-cell code-{{ strtolower($item['codigo']) }} {{ $dataSelecionada->isSameDay($item['data']) && $vinculoSelecionado?->id === $vinculo->id ? 'selected' : '' }}">
                                            @if($podeGerir40h && !empty($item['evento']))
                                                @php $eventoDia = $item['evento']; @endphp
                                                <button
                                                    type="button"
                                                    class="js-editar-evento-40h"
                                                    title="Clique para editar ou excluir esta ocorrência"
                                                    data-id="{{ $eventoDia->id }}"
                                                    data-colaborador="{{ $eventoDia->escala40h_colaborador_id }}"
                                                    data-tipo="{{ $eventoDia->tipo }}"
                                                    data-inicio="{{ \Illuminate\Support\Carbon::parse($eventoDia->data_inicio)->format('Y-m-d') }}"
                                                    data-fim="{{ \Illuminate\Support\Carbon::parse($eventoDia->data_fim)->format('Y-m-d') }}"
                                                    data-observacao="{{ $eventoDia->observacao ?? '' }}"
                                                    data-nome="{{ $vinculo->colaborador->nome ?? $vinculo->usuario->nome ?? ('Colaborador #'.$vinculo->id_colab) }}">
                                                    {{ $item['codigo'] }}
                                                </button>
                                            @else
                                                <a href="{{ $urlDia }}" title="{{ $item['data']->format('d/m/Y') }} · {{ $item['rotulo'] }}">{{ $item['codigo'] }}</a>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card e40-side-card">
            <div class="card-header"><i class="far fa-calendar mr-2"></i>Detalhes do dia</div>
            <div class="card-body">
                <div class="e40-detail-date">
                    <small>{{ ucfirst($dataSelecionada->locale('pt_BR')->dayName) }}</small>
                    <strong>{{ $dataSelecionada->format('d/m/Y') }}</strong>
                </div>

                @php
                    $feriadoSelecionado = $feriados->get($dataSelecionada->toDateString());
                @endphp

                @if($vinculoSelecionado && $diaSelecionado)
                    <div class="e40-day-status code-{{ strtolower($diaSelecionado['codigo']) }}">
                        <b>{{ $diaSelecionado['codigo'] }}</b>
                        <div>
                            <strong>{{ $diaSelecionado['rotulo'] }}</strong>
                            <small>{{ $diaSelecionado['evento']?->observacao ?: 'Situação do dia' }}</small>
                        </div>
                    </div>

                    <div class="e40-detail-person">
                        <span class="avatar"><i class="fas fa-user"></i></span>
                        <div>
                            <small>Colaborador</small>
                            <strong>{{ $vinculoSelecionado->colaborador->nome ?? $vinculoSelecionado->usuario->nome }}</strong>
                        </div>
                    </div>

                    <div class="e40-info-box">
                        <i class="far fa-clock"></i>
                        <div>
                            <small>Horário de trabalho</small>
                            <strong>{{ substr($vinculoSelecionado->hora_entrada,0,5) }} às {{ substr($vinculoSelecionado->hora_saida,0,5) }}</strong>
                        </div>
                    </div>
                @elseif($feriadoSelecionado)
                    <div class="e40-day-status code-fh">
                        <b>FH</b>
                        <div>
                            <strong>{{ $feriadoSelecionado['nome'] }}</strong>
                            <small>{{ ($feriadoSelecionado['origem'] ?? '') === 'nacional' ? 'Feriado nacional' : 'Feriado cadastrado' }}</small>
                        </div>
                    </div>
                    <div class="text-muted small">Feriado válido para todos os colaboradores da Escala 40h.</div>
                @else
                    <div class="text-muted small">Selecione um colaborador.</div>
                @endif
            </div>
        </div>

        <div class="card e40-side-card">
            <div class="card-header"><i class="fas fa-chart-bar mr-2"></i>Resumo do mês</div>
            <div class="card-body e40-summary">
                @if($resumoSelecionado)
                    <div><span><b class="tag t">T</b> Trabalhos</span><strong>{{ $resumoSelecionado['T'] }}</strong></div>
                    <div><span><b class="tag bh">BH</b> Banco de Horas</span><strong>{{ $resumoSelecionado['BH'] }}</strong></div>
                    <div><span><b class="tag fer">FER</b> Férias</span><strong>{{ $resumoSelecionado['FER'] }}</strong></div>
                    <div><span><b class="tag af">AF</b> Afastamentos</span><strong>{{ $resumoSelecionado['AF'] }}</strong></div>
                    <div><span><b class="tag ds">DS</b> Descansos</span><strong>{{ $resumoSelecionado['DS'] }}</strong></div>
                    <div><span><b class="tag fh">FH</b> Feriados</span><strong>{{ $resumoSelecionado['FH'] }}</strong></div>
                @else
                    <div class="text-muted small">Sem dados para resumir.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal para editar ocorrência da Escala 40h --}}
<div class="modal fade" id="modalEditarEvento40h" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border:0;border-radius:9px;overflow:hidden;">
            <form method="POST" id="formEditarEvento40h">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background:#f8fafc;">
                    <h5 class="modal-title" style="font-size:14px;font-weight:700;color:#173b61;">
                        <i class="fas fa-edit mr-2"></i>Editar ocorrência · Escala 40h
                    </h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body" style="font-size:12px;">
                    <div class="alert alert-light border py-2">
                        <small class="text-muted d-block">Colaborador</small>
                        <strong id="editarEvento40hNome"></strong>
                    </div>
                    <input type="hidden" name="escala40h_colaborador_id" id="editarEvento40hColaborador">
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" id="editarEvento40hTipo" class="form-control" required>
                            <option value="bh">BH - Banco de Horas</option>
                            <option value="ferias">Férias</option>
                            <option value="afastamento">Afastamento</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Data inicial</label>
                            <input type="date" name="data_inicio" id="editarEvento40hInicio" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Data final</label>
                            <input type="date" name="data_fim" id="editarEvento40hFim" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label>Observação</label>
                        <input type="text" name="observacao" id="editarEvento40hObservacao" maxlength="255" class="form-control" placeholder="Opcional">
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" id="btnExcluirEvento40h">
                        <i class="fas fa-trash mr-1"></i> Excluir
                    </button>
                    <div>
                        <button type="button" class="btn btn-light border" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Salvar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<form method="POST" id="formExcluirEvento40h" class="d-none">
    @csrf
    @method('DELETE')
</form>

@else
    @include('escala.40h.calendario-individual-sis20')
@endif
@stop

@section('js')
@if($podeGerir40h)
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function () {
    const urlAtualizarEvento40h = @json(route('escala40h.eventos.update', ['evento' => '__ID__']));
    const urlExcluirEvento40h = @json(route('escala40h.eventos.destroy', ['evento' => '__ID__']));

    $(document).on('click', '.js-editar-evento-40h', function () {
        const evento = this.dataset;

        $('#formEditarEvento40h').attr('action', urlAtualizarEvento40h.replace('__ID__', evento.id));
        $('#formExcluirEvento40h').attr('action', urlExcluirEvento40h.replace('__ID__', evento.id));
        $('#editarEvento40hNome').text(evento.nome || 'Colaborador');
        $('#editarEvento40hColaborador').val(evento.colaborador);
        $('#editarEvento40hTipo').val(evento.tipo);
        $('#editarEvento40hInicio').val(evento.inicio);
        $('#editarEvento40hFim').val(evento.fim).attr('min', evento.inicio);
        $('#editarEvento40hObservacao').val(evento.observacao || '');
        $('#modalEditarEvento40h').modal('show');
    });

    $('#editarEvento40hInicio').on('change', function () {
        const inicio = $(this).val();
        $('#editarEvento40hFim').attr('min', inicio);
        if ($('#editarEvento40hFim').val() && $('#editarEvento40hFim').val() < inicio) {
            $('#editarEvento40hFim').val(inicio);
        }
    });

    $('#btnExcluirEvento40h').on('click', function () {
        if (typeof Swal === 'undefined') {
            return;
        }

        Swal.fire({
            title: 'Excluir ocorrência?',
            text: 'Deseja realmente excluir esta ocorrência da Escala 40h? Esta ação não poderá ser desfeita.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true
        }).then((resultado) => {
            if (resultado.isConfirmed) {
                $('#formExcluirEvento40h').trigger('submit');
            }
        });
    });
});
</script>
@endif
@stop
