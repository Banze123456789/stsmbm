@extends('adminlte::page')

@section('title', 'Meu Calendário 12x36')

@section('css')
<style>
/* SIS20 | Escala 12x36 — estilos locais da tela, sem dependência de CSS externo */
.e12-header{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 0 18px;padding:16px 18px;background:#fff;border:1px solid #e5eaf0;border-radius:8px;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.e12-title-wrap{display:flex;align-items:center;gap:13px;min-width:240px}.e12-title-icon{display:flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border-radius:10px;background:#eaf2ff;color:#2563eb;font-size:20px}.e12-title-wrap h1{margin:0;color:#1e293b;font-size:21px;font-weight:700;line-height:1.25}.e12-title-wrap p{margin:4px 0 0;color:#64748b;font-size:12px}.e12-header-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.e12-header-actions .btn,.e12-config-button{border-radius:6px;font-size:12px;font-weight:600;padding:7px 11px}
.e12-auto-status{display:flex;align-items:center;gap:9px;padding:7px 11px;border:1px solid #bbf7d0;border-radius:7px;background:#f0fdf4;color:#15803d}.e12-auto-status.is-warning{border-color:#fde68a;background:#fffbeb;color:#a16207}.e12-auto-status>i{font-size:17px}.e12-auto-status strong,.e12-auto-status small{display:block}.e12-auto-status strong{font-size:11px}.e12-auto-status small{font-size:10px;color:#64748b}
.e12-alert{border-radius:7px;font-size:13px}.e12-filter-card,.e12-calendar-card,.e12-side-card,.e12-config-card,.e12-profile-strip{border:1px solid #e5eaf0;border-radius:8px;box-shadow:0 2px 8px rgba(15,23,42,.035);overflow:hidden}.e12-filter-card .card-body{padding:14px 16px}.e12-filter-grid{display:grid;grid-template-columns:minmax(100px,.7fr) minmax(180px,1.4fr) minmax(170px,1.2fr) minmax(220px,1.5fr);gap:13px;align-items:end}.e12-filter-grid label{display:block;margin-bottom:5px;color:#475569;font-size:11px;font-weight:700}.e12-filter-grid .form-control{height:34px;border-color:#dbe2ea;border-radius:5px;font-size:12px}.e12-team-switch{display:flex;gap:4px;padding:3px;border:1px solid #dbe2ea;border-radius:6px;background:#f8fafc}.e12-team-switch a{flex:1;padding:6px 8px;border-radius:4px;color:#475569;text-align:center;text-decoration:none;font-size:11px;font-weight:600;white-space:nowrap}.e12-team-switch a.active{background:#2563eb;color:#fff;box-shadow:0 1px 3px rgba(37,99,235,.2)}
.e12-main-row{align-items:flex-start}.e12-calendar-card .card-header{border-bottom:1px solid #e5eaf0}.e12-month-header{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:76px;padding:13px 16px;background:#fff;text-align:center}.e12-month-header h3{margin:0;color:#1e293b;font-size:16px;font-weight:700}.e12-month-header span,.e12-month-header small{display:block;margin-top:4px;color:#64748b;font-size:11px}.e12-month-arrow{display:flex;align-items:center;justify-content:center;width:32px;height:32px;flex:0 0 32px;border:1px solid #dbe2ea;border-radius:6px;background:#fff;color:#475569;text-decoration:none}.e12-month-arrow:hover{border-color:#2563eb;background:#eff6ff;color:#1d4ed8}.e12-grid-wrap{max-height:calc(100vh - 330px);overflow:auto}.e12-team-table{min-width:850px;margin:0;border-collapse:separate;border-spacing:0;font-size:11px}.e12-team-table th,.e12-team-table td{padding:7px 5px;border-color:#e8edf3;vertical-align:middle;text-align:center}.e12-team-table thead th{position:sticky;top:0;z-index:4;background:#f8fafc;color:#475569;font-size:10px;font-weight:700}.e12-team-table .e12-name-col{left:0;min-width:180px;max-width:180px;text-align:left}.e12-team-table .e12-phone-col{left:180px;min-width:105px;max-width:105px}.e12-team-table .e12-sticky{position:sticky;z-index:3;background:#fff}.e12-team-table thead .e12-sticky{z-index:6;background:#f8fafc}.e12-person-link{display:flex;flex-direction:column;gap:3px;color:#1e293b;text-decoration:none}.e12-person-link strong{font-size:11px}.e12-person-link>span,.e12-person-link small{color:#64748b;font-size:10px}.e12-folguista-badge{display:inline-block!important;width:max-content;padding:2px 5px;border-radius:4px;background:#dcfce7;color:#166534!important}.e12-day-head{min-width:38px}.e12-day-head strong,.e12-day-head small{display:block}.e12-day-head.sat{background:#eff6ff}.e12-day-head.sun{background:#fff1f2}.e12-status-cell{height:48px;min-width:38px;background:#fff;color:#64748b}.e12-status-cell.sun{background:#fff8f8}.e12-status-cell.sat{background:#f8fbff}.e12-status-cell.coverage{background:#f0fdf4;color:#15803d}.e12-status-cell.confirmed{background:#eff6ff;color:#1d4ed8}.e12-status-cell.blocked{background:#f1f5f9;color:#94a3b8}.e12-p,.e12-f{display:inline-flex;align-items:center;justify-content:center;width:23px;height:23px;border-radius:50%;font-size:11px;font-weight:800}.e12-p{background:#dbeafe;color:#1d4ed8}.e12-f{background:#e2e8f0;color:#475569}.e12-event-code{display:inline-flex;align-items:center;justify-content:center;min-width:25px;height:23px;padding:0 5px;border-radius:5px;background:#fef3c7;color:#92400e;font-size:10px;font-weight:800}.e12-event-code.ferias{background:#dcfce7;color:#166534}.e12-event-code.afastamento{background:#fee2e2;color:#991b1b}.e12-coverage-note{display:block;margin-top:2px;font-size:9px;line-height:1.2;color:#64748b}.e12-empty{padding:48px 18px;text-align:center;color:#64748b}.e12-empty>i{margin-bottom:10px;color:#94a3b8;font-size:34px}.e12-empty h4{margin:0 0 6px;color:#334155;font-size:15px;font-weight:700}.e12-empty p{margin:0;font-size:12px}.sis20-e12-mobile-tip{display:none;padding:7px 12px;background:#eff6ff;color:#1d4ed8;font-size:10px}
.e12-side-card{margin-bottom:14px}.e12-side-card>.card-header{padding:11px 13px;background:#f8fafc;color:#334155;font-size:12px;font-weight:700}.e12-side-card>.card-body{padding:12px 13px}.e12-summary-line{display:flex;justify-content:space-between;gap:10px;padding:7px 0;border-bottom:1px solid #eef2f6;font-size:11px}.e12-summary-line:last-child{border-bottom:0}.e12-summary-line span{color:#64748b}.e12-summary-line strong{color:#334155;text-align:right}.e12-track-person{display:block;padding:10px 12px;border-bottom:1px solid #eef2f6;color:#334155;text-decoration:none}.e12-track-person:last-child{border-bottom:0}.e12-track-person strong,.e12-track-person small{display:block}.e12-track-person strong{font-size:11px}.e12-track-person small{margin-top:2px;color:#64748b;font-size:10px}.e12-mini-progress{height:5px;margin-top:7px;overflow:hidden;border-radius:5px;background:#e2e8f0}.e12-mini-progress span{display:block;height:100%;border-radius:5px;background:#2563eb}.e12-legend{display:grid;grid-template-columns:1fr 1fr;gap:9px}.e12-legend>span{display:flex;align-items:center;gap:6px;color:#475569;font-size:10px}.e12-legend .tag{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:20px;padding:0 4px;border-radius:4px;font-size:9px}.e12-legend .tag.p{background:#dbeafe;color:#1d4ed8}.e12-legend .tag.f{background:#e2e8f0;color:#475569}.e12-legend .tag.bh{background:#fef3c7;color:#92400e}.e12-legend .tag.ferias{background:#dcfce7;color:#166534}.e12-legend .tag.afastamento{background:#fee2e2;color:#991b1b}.e12-legend .tag.lock{background:#dbeafe;color:#1d4ed8}.e12-legend .tag.block{background:#f1f5f9;color:#64748b}
.e12-config-intro{display:flex;gap:12px;margin-bottom:16px;padding:13px 15px;border:1px solid #bfdbfe;border-radius:7px;background:#eff6ff;color:#1e40af}.e12-config-intro>i{margin-top:2px;font-size:17px}.e12-config-intro strong,.e12-config-intro span{display:block}.e12-config-intro strong{font-size:12px}.e12-config-intro span{margin-top:3px;color:#475569;font-size:11px;line-height:1.5}.e12-config-card{margin-bottom:16px}.e12-config-card>.card-header{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 14px;background:#f8fafc}.e12-config-card-title{display:flex;align-items:center;gap:10px}.e12-config-card-title h3{margin:0;color:#1e293b;font-size:14px;font-weight:700}.e12-config-card-title small{display:block;margin-top:3px;color:#64748b;font-size:10px}.e12-shift-icon{display:flex;align-items:center;justify-content:center;width:35px;height:35px;border-radius:7px;background:#eaf2ff;color:#2563eb}.e12-config-card .card-body{padding:14px}.e12-config-card label{color:#475569;font-size:11px;font-weight:700}.e12-config-card .form-control{border-color:#dbe2ea;border-radius:5px;font-size:12px}.e12-config-card .form-text{font-size:10px}.e12-config-team-choice{display:flex;gap:8px}.e12-team-option{display:flex;align-items:center;gap:7px;flex:1;padding:9px 10px;border:1px solid #dbe2ea;border-radius:6px;background:#fff}.e12-team-option input{margin:0}.e12-config-warning{display:flex;gap:9px;padding:10px;border:1px solid #fde68a;border-radius:6px;background:#fffbeb;color:#92400e;font-size:11px}.e12-config-warning>i{margin-top:2px}.e12-config-warning strong,.e12-config-warning span{display:block}.e12-config-warning span{margin-top:3px;color:#78350f}.e12-config-save{border-radius:5px;font-size:11px;font-weight:600}.e12-user-selector{overflow:hidden;border:1px solid #dbe2ea;border-radius:6px}.e12-user-search-wrap{position:relative;padding:8px;background:#f8fafc;border-bottom:1px solid #e5eaf0}.e12-user-search-wrap>i{position:absolute;top:18px;left:19px;color:#94a3b8;font-size:11px}.e12-user-search-wrap input{height:32px;padding-left:29px}.e12-user-list{max-height:280px;overflow:auto}.e12-user-option{display:block;margin:0;padding:9px 10px;border-bottom:1px solid #eef2f6;cursor:pointer}.e12-user-option:last-child{border-bottom:0}.e12-user-option:hover{background:#f8fafc}.e12-user-option>input{position:absolute;opacity:0}.e12-user-option-body{display:flex;align-items:center;gap:9px}.e12-user-avatar{display:flex;align-items:center;justify-content:center;width:32px;height:32px;flex:0 0 32px;border-radius:50%;background:#eaf2ff;color:#2563eb;font-weight:700}.e12-user-copy{min-width:0;flex:1}.e12-user-copy strong,.e12-user-copy small{display:block}.e12-user-copy strong{color:#334155;font-size:11px}.e12-user-copy small{color:#64748b;font-size:9px}.e12-user-check{display:none;color:#16a34a}.e12-user-option input:checked+.e12-user-option-body .e12-user-check{display:block}.e12-user-empty{padding:20px;text-align:center;color:#64748b;font-size:11px}.e12-user-empty i,.e12-user-empty strong,.e12-user-empty span{display:block}.e12-user-empty i{margin-bottom:7px;font-size:22px}.e12-user-empty strong{color:#475569}.e12-user-empty span{margin-top:4px;font-size:10px}.e12-classification-help{margin-top:5px;color:#64748b;font-size:10px}.e12-config-table{font-size:11px}.e12-config-table thead th{background:#f8fafc;color:#475569;font-size:10px;white-space:nowrap}.e12-config-table td{vertical-align:middle}.e12-config-table td small{display:block;color:#64748b;font-size:9px}.e12-row-inactive{opacity:.6}.e12-profile-strip .card-body{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding:13px 15px}.e12-profile-main{display:flex;align-items:center;gap:9px}.e12-avatar{display:flex;align-items:center;justify-content:center;width:37px;height:37px;border-radius:50%;background:#eaf2ff;color:#2563eb}.e12-profile-main strong,.e12-profile-main span,.e12-profile-meta span,.e12-profile-meta strong{display:block}.e12-profile-main strong{color:#1e293b;font-size:12px}.e12-profile-main span,.e12-profile-meta span{color:#64748b;font-size:10px}.e12-profile-meta strong{color:#334155;font-size:11px}.e12-month-calendar{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:5px;padding:12px}.e12-week-head{padding:7px 3px;border-radius:4px;background:#f1f5f9;color:#475569;text-align:center;font-size:10px;font-weight:700}.e12-week-head.sun{background:#fff1f2;color:#be123c}.e12-week-head.sat{background:#eff6ff;color:#1d4ed8}.e12-date-card{position:relative;min-height:105px;padding:8px;border:1px solid #e5eaf0;border-radius:6px;background:#fff}.e12-date-card.outside{border-color:transparent;background:transparent}.e12-date-card.sun{background:#fffafa}.e12-date-card.sat{background:#fafcff}.e12-date-card.plantao{border-color:#bfdbfe;background:#eff6ff}.e12-date-card.folga{background:#f8fafc}.e12-date-card.confirmed{border-color:#93c5fd;background:#eff6ff}.e12-date-card.coverage{border-color:#86efac;background:#f0fdf4}.e12-date-card.blocked{background:#f1f5f9}.e12-date-number{color:#334155;font-size:11px;font-weight:700}.e12-date-status{display:flex;flex-direction:column;align-items:flex-start;gap:4px;margin-top:8px;color:#475569;font-size:10px}.e12-date-status strong{font-size:10px}.e12-date-status small{color:#64748b;font-size:9px}.e12-date-status .circle{display:inline-flex;align-items:center;justify-content:center;width:23px;height:23px;border-radius:50%;font-size:10px;font-weight:800}.e12-date-status .circle.p{background:#dbeafe;color:#1d4ed8}.e12-date-status .circle.f{background:#e2e8f0;color:#475569}.e12-date-status .circle.evento{background:#fef3c7;color:#92400e}.e12-select-day,.e12-cancel-day{display:inline-flex;align-items:center;gap:5px;margin-top:6px;padding:4px 7px;border:1px solid #bfdbfe;border-radius:4px;background:#fff;color:#1d4ed8;font-size:9px}.e12-cancel-day{border-color:#fecaca;color:#b91c1c}.e12-folga-counter{display:flex;justify-content:space-between;gap:8px;color:#64748b;font-size:11px}.e12-folga-counter strong{color:#1e293b}.e12-progress{height:7px;margin-top:9px;border-radius:8px;background:#e2e8f0}.e12-progress .progress-bar{background:#2563eb}.e12-rule-box{display:flex;gap:9px;margin:9px 0;padding:11px;border:1px solid #e5eaf0;border-radius:6px;background:#fff;color:#475569;font-size:10px;line-height:1.5}.e12-rule-box>i{color:#2563eb}.e12-rule-box.warning>i{color:#d97706}.e12-rule-box.lock>i{color:#64748b}.e12-modal{border:0;border-radius:8px;overflow:hidden}.e12-modal .modal-header{background:#f8fafc}.e12-modal .modal-title{color:#1e293b;font-size:14px;font-weight:700}.e12-modal .modal-body,.e12-modal .modal-footer{font-size:12px}
@media(max-width:1199.98px){.e12-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.e12-grid-wrap{max-height:none}}
@media(max-width:767.98px){.e12-header{align-items:flex-start;padding:12px}.e12-title-wrap h1{font-size:17px}.e12-title-icon{width:39px;height:39px;flex-basis:39px}.e12-header-actions{width:100%;justify-content:flex-start}.e12-header-actions .btn{flex:1}.e12-filter-grid{grid-template-columns:1fr 1fr;gap:10px}.e12-filter-grid>div:nth-child(2){grid-column:span 1}.e12-team-switch{flex-wrap:wrap}.e12-team-switch a{min-width:30%}.e12-month-header{min-height:65px;padding:10px}.e12-month-header h3{font-size:13px}.e12-month-header span{font-size:9px}.sis20-e12-mobile-tip{display:block}.e12-grid-wrap{overflow:auto}.e12-team-table{min-width:760px}.e12-team-table .e12-name-col{min-width:150px;max-width:150px}.e12-team-table .e12-phone-col{left:150px;min-width:85px;max-width:85px}.e12-side-card{margin-top:12px}.e12-legend{grid-template-columns:1fr 1fr}.e12-month-calendar{gap:3px;padding:7px}.e12-date-card{min-height:88px;padding:5px}.e12-date-status{gap:3px;margin-top:5px}.e12-date-status strong{font-size:8px}.e12-date-status small{font-size:8px}.e12-profile-strip .card-body{gap:10px}.e12-profile-main{width:100%}.e12-profile-meta{min-width:28%;flex:1}.e12-config-card .card-footer{display:flex;gap:8px;flex-wrap:wrap}.e12-config-card .card-footer .btn{flex:1}}
@media(max-width:420px){.e12-filter-grid{grid-template-columns:1fr}.e12-filter-grid>div{grid-column:auto!important}.e12-header-actions .btn{flex:1 1 100%}.e12-month-calendar{gap:2px;padding:5px}.e12-date-card{min-height:76px;padding:4px}.e12-week-head{font-size:9px}.e12-date-number{font-size:9px}.e12-date-status .circle{width:19px;height:19px}.e12-date-status strong{font-size:7px}.e12-date-status small{font-size:7px}}
@media print{.e12-header-actions,.e12-filter-card,.e12-month-arrow,.e12-select-day,.e12-cancel-day,.main-footer,.main-sidebar,.main-header{display:none!important}.content-wrapper{margin:0!important}.e12-calendar-card,.e12-side-card{box-shadow:none!important;break-inside:avoid}.e12-grid-wrap{max-height:none;overflow:visible}.e12-team-table{font-size:8px}}
</style>
@stop

@php
    $meses = [1=>'Janeiro',2=>'Fevereiro',3=>'Março',4=>'Abril',5=>'Maio',6=>'Junho',7=>'Julho',8=>'Agosto',9=>'Setembro',10=>'Outubro',11=>'Novembro',12=>'Dezembro'];
    $semana = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
@endphp

@section('content_header')
<div class="e12-header">
    <div class="e12-title-wrap">
        <div class="e12-title-icon"><i class="fas fa-calendar-check"></i></div>
        <div>
            <h1>Meu Calendário 12x36</h1>
            <p>Escala automática por competência, sempre do dia 11 ao dia 10.</p>
        </div>
    </div>
    <div class="e12-header-actions">
        @if($escalaColaborador)
            <div class="e12-auto-status">
                <i class="fas fa-check-circle"></i>
                <div><strong>Escala automática</strong><small>{{ ucfirst($escalaColaborador->turno) }} · Equipe {{ $escalaColaborador->equipe }}</small></div>
            </div>
        @endif
        {{-- ESCALA12X36_BOTAO_VOLTAR_ESCALAS_V1_4_9 --}}
        @if(app(\App\Services\Escala\Escala12x36AcessoService::class)->podeGerir(auth()->user()))
            <a href="{{ route('escala12x36.index') }}" class="btn btn-sm e12-back-scales">
                <i class="fas fa-arrow-left mr-1"></i> Voltar para escalas
            </a>
        @endif

        <button class="btn btn-light border btn-sm" onclick="window.print()"><i class="fas fa-print mr-1"></i> Imprimir</button>
    </div>
</div>
@stop

@section('content')
@php
    $podeCancelarFolga = app(\App\Services\Escala\Escala12x36AcessoService::class)->podeGerir(auth()->user());
    // SIS20_LEMBRETES_FOLGAS_12X36_V1
    $limiteVisual = \Carbon\CarbonImmutable::parse(
        $periodo['inicio']->subDay()->toDateString(),
        'America/Sao_Paulo'
    )->endOfDay();
    $prazoEncerrado = !$podeCancelarFolga && \Carbon\CarbonImmutable::now('America/Sao_Paulo')->gt($limiteVisual);

@endphp
@if(session('success'))
    <div class="alert alert-success e12-alert"><i class="fas fa-check-circle mr-1"></i>{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger e12-alert">
        @foreach($errors->all() as $erro)<div>{{ $erro }}</div>@endforeach
    </div>
@endif

@if(!$escalaColaborador)
    <div class="card e12-calendar-card">
        <div class="e12-empty">
            <i class="fas fa-user-clock"></i>
            <h4>Usuário ainda não vinculado à Escala 12x36</h4>
            <p>O vínculo com o usuário do SIS20 será realizado na etapa de acessos do módulo.</p>
        </div>
    </div>
@else

    {{-- SIS20_LEMBRETES_FOLGAS_12X36_V1: orientacao para o analista --}}
    @if($prazoEncerrado && $calendario['total_folgas_periodo'] < 2)
        <div class="alert alert-warning e12-alert" role="alert">
            <i class="fas fa-lock mr-1" aria-hidden="true"></i>
            <strong>Prazo encerrado.</strong> A seleção de folgas desta competência terminou em
            {{ $limiteVisual->format('d/m/Y') }}. Procure o gestor da escala para regularizar sua situação.
        </div>
    @elseif(!$podeCancelarFolga && !$prazoEncerrado && $calendario['total_folgas_periodo'] < 2)
        <div class="alert alert-info e12-alert" role="status">
            <i class="fas fa-envelope mr-1" aria-hidden="true"></i>
            Selecione suas folgas até {{ $limiteVisual->format('d/m/Y') }}.
            Após esse prazo será necessário procurar o gestor da escala.
        </div>
    @endif

    <div class="row e12-main-row">
        <div class="col-xl-9">
            <div class="card e12-profile-strip">
                <div class="card-body">
                    <div class="e12-profile-main">
                        <div class="e12-avatar"><i class="fas fa-user"></i></div>
                        <div>
                            <strong>{{ $escalaColaborador->colaborador->nome ?? ('Colaborador #'.$escalaColaborador->id_colab) }}</strong>
                            <span>Meu calendário individual</span>
                        </div>
                    </div>
                    <div class="e12-profile-meta"><span>Telefone</span><strong>{{ $escalaColaborador->telefone ?: ($escalaColaborador->colaborador->telefone ?? '-') }}</strong></div>
                    <div class="e12-profile-meta"><span>Turno</span><strong>{{ $escalaColaborador->turno === 'diurno' ? '07:00 às 19:00' : '19:00 às 07:00' }}</strong></div>
                    <div class="e12-profile-meta"><span>Equipe</span><strong>{{ $escalaColaborador->tipo_escala === 'folguista' ? 'Folguista' : 'Equipe '.$escalaColaborador->equipe }}</strong></div>
                </div>
            </div>

            <div class="card e12-calendar-card">
                @php
                    $anterior = \Carbon\CarbonImmutable::create($ano,$mes,1)->subMonth();
                    $proximo = \Carbon\CarbonImmutable::create($ano,$mes,1)->addMonth();
                @endphp
                <div class="card-header e12-month-header">
                    <a class="e12-month-arrow" href="{{ route('escala12x36.meu-calendario', ['vinculo'=>$escalaColaborador->id,'ano'=>$anterior->year,'mes'=>$anterior->month]) }}"><i class="fas fa-chevron-left"></i></a>
                    <div><h3>{{ $periodo['inicio']->format('d/m/Y') }} a {{ $periodo['fim']->format('d/m/Y') }}</h3><span>Competência {{ $meses[$mes] }} {{ $ano }} · Selecione folga somente em dias de Plantão (P)</span></div>
                    <a class="e12-month-arrow" href="{{ route('escala12x36.meu-calendario', ['vinculo'=>$escalaColaborador->id,'ano'=>$proximo->year,'mes'=>$proximo->month]) }}"><i class="fas fa-chevron-right"></i></a>
                </div>

                <div class="e12-month-calendar">
                    <div class="e12-week-head sun">Dom</div><div class="e12-week-head">Seg</div><div class="e12-week-head">Ter</div><div class="e12-week-head">Qua</div><div class="e12-week-head">Qui</div><div class="e12-week-head">Sex</div><div class="e12-week-head sat">Sáb</div>
                    @foreach($semanas as $semanaDias)
                        @foreach($semanaDias as $item)
                            @if(!$item)
                                <div class="e12-date-card outside"></div>
                            @else
                                @php
                                    $classes = [];
                                    if ($item['domingo']) $classes[] = 'sun';
                                    if ($item['sabado']) $classes[] = 'sat';
                                    if ($item['cobertura']) $classes[] = 'coverage';
                                    elseif ($item['descanso_pos_cobertura']) $classes[] = 'folga';
                                    elseif ($item['evento']) $classes[] = 'evento-'.$item['evento']->tipo;
                                    elseif ($item['folga_confirmada']) $classes[] = 'confirmed';
                                    elseif ($item['bloqueada_cobertura']) $classes[] = 'blocked';
                                    elseif ($item['selecionavel'] && !$prazoEncerrado) $classes[] = 'selectable';
                                    elseif ($item['status_base'] === 'P') $classes[] = 'plantao';
                                    elseif ($item['status_base'] === 'F') $classes[] = 'folga';
                                @endphp
                                <div class="e12-date-card {{ implode(' ', $classes) }}">
                                    <div class="e12-date-number">{{ $item['data']->format('d/m') }}</div>
                                    @if($item['cobertura'])
                                        <div class="e12-date-status">
                                            <span class="circle p">P</span>
                                            <strong>Plantão de cobertura</strong>
                                            @if($item['conflito_descanso_cobertura'])
                                                <small style="color:#b91c1c;font-weight:700">Atenção: cobertura conflita com descanso. Acione o gestor.</small>
                                            @endif
                                            <small>Equipe {{ $item['cobertura']->equipe }} · substituindo {{ $item['cobertura']->substituido->colaborador->nome ?? 'colaborador' }}</small>
                                        </div>
                                    @elseif($item['evento'])
                                        <div class="e12-date-status e12-event-status">
                                            <span class="circle evento {{ $item['evento']->tipo }}">{{ $item['evento']->codigo }}</span>
                                            <strong>{{ $item['evento']->rotulo }}</strong>
                                            <small>Registrado pelo gestor</small>
                                        </div>
                                    @elseif($item['folga_confirmada'])
                                        <div class="e12-date-status">
                                            <i class="fas fa-lock"></i>
                                            <strong>Folga confirmada</strong>
                                            @if($item['cobertura_recebida'])
                                                <small>Coberta por {{ $item['cobertura_recebida']->folguista->colaborador->nome ?? 'folguista' }}</small>
                                            @else
                                                <small>Cobertura pendente</small>
                                            @endif
                                            <small>
                                                @if($podeCancelarFolga)
                                                    Cancelamento disponível ao gestor
                                                @else
                                                    Para trocar, solicite ao gestor
                                                @endif
                                            </small>
                                        </div>
                                        @if($podeCancelarFolga && !$item['data']->isBefore(now()->startOfDay()))
                                            <form method="POST"
                                                  action="{{ route('escala12x36.folgas.destroy') }}"
                                                  class="e12-cancel-form"
                                                  onsubmit="return confirm('Cancelar a folga confirmada de {{ $item['data']->format('d/m/Y') }}? O analista poderá selecionar outra data.');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="escala_colaborador_id" value="{{ $escalaColaborador->id }}">
                                                <input type="hidden" name="data" value="{{ $item['data']->toDateString() }}">
                                                <button type="submit"
                                                        class="e12-cancel-day"
                                                        aria-label="Cancelar folga em {{ $item['data']->format('d/m/Y') }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                    <span>Cancelar folga</span>
                                                </button>
                                            </form>
                                        @endif
                                    @elseif($item['descanso_pos_cobertura'])
                                        <div class="e12-date-status">
                                            <span class="circle f">D</span>
                                            <strong>Descanso pós-cobertura</strong>
                                            <small>Após dois plantões consecutivos · não selecionável</small>
                                        </div>
                                    @elseif($item['bloqueada_cobertura'])
                                        <div class="e12-date-status"><i class="fas fa-ban"></i><strong>Indisponível</strong><small>Limite da equipe atingido</small></div>
                                    @elseif($item['status_base'] === 'P')
                                        <div class="e12-date-status"><span class="circle p">P</span><strong>Plantão</strong>
                                            @if($item['selecionavel'] && !$prazoEncerrado)<small>Disponível para folga</small>@endif
                                        </div>
                                        @if($item['selecionavel'] && !$prazoEncerrado)
                                            <button type="button" class="e12-select-day" data-toggle="modal" data-target="#modalConfirmarFolga" data-date="{{ $item['data']->toDateString() }}" data-date-label="{{ $item['data']->format('d/m/Y') }}" aria-label="Selecionar folga em {{ $item['data']->format('d/m/Y') }}"><i class="fas fa-plus"></i></button>
                                        @endif
                                    @elseif($item['status_base'] === 'F')
                                        <div class="e12-date-status"><span class="circle f">D</span><strong>Descanso</strong><small>Não selecionável</small></div>
                                    @else
                                        <div class="e12-date-status"><strong>Sem escala</strong></div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card e12-side-card e12-folgas-card">
                <div class="card-header"><i class="fas fa-calendar-check mr-2"></i>Minhas folgas</div>
                <div class="card-body">
                    <div class="e12-folga-counter">
                        <span>Folgas confirmadas no período</span>
                        <strong>{{ $calendario['total_folgas_periodo'] }} de {{ $calendario['limite_folgas_periodo'] }}</strong>
                    </div>
                    <div class="progress e12-progress"><div class="progress-bar" style="width: {{ min(100, $calendario['total_folgas_periodo'] * 50) }}%"></div></div>
                </div>
            </div>

            <div class="e12-rule-box info"><i class="fas fa-info-circle"></i><div>Você pode selecionar <strong>até 2 folgas por período (11 a 10)</strong>, somente em dias marcados como <strong>Plantão (P)</strong>.</div></div>
            <div class="e12-rule-box lock"><i class="fas fa-lock"></i><div>Após confirmar, o analista <strong>não pode cancelar ou alterar</strong> a folga. Se precisar trocar, deve solicitar ao gestor.</div></div>
            <div class="e12-rule-box warning"><i class="fas fa-users"></i><div>Se já houver 2 folgas confirmadas na mesma data para a equipe, o dia fica indisponível para o terceiro colaborador.</div></div>

            <div class="card e12-side-card mt-3">
                <div class="card-header"><i class="fas fa-info-circle mr-2"></i>Legenda</div>
                <div class="card-body e12-legend">
                    <span><b class="tag p">P</b> Plantão</span>
                    <span><b class="tag f">D</b> Descanso</span>
                    <span><b class="tag bh">BH</b> Banco de Horas</span>
                    <span><b class="tag ferias">FER</b> Férias</span>
                    <span><b class="tag afastamento">AF</b> Afastamento</span>
                    <span><b class="tag lock"><i class="fas fa-lock"></i></b> Folga confirmada</span>
                    <span><b class="tag block"><i class="fas fa-ban"></i></b> Data indisponível</span>
                    <span><b class="tag select"><i class="fas fa-plus"></i></b> Plantão selecionável</span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalConfirmarFolga" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content e12-modal">
                <form method="POST" action="{{ route('escala12x36.folgas.store') }}">
                    @csrf
                    <input type="hidden" name="escala_colaborador_id" value="{{ $escalaColaborador->id }}">
                    <input type="hidden" name="data" id="e12-folga-data">
                    <input type="hidden" name="confirmacao_irreversivel" value="1">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-calendar-check mr-2"></i>Confirmar folga</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Confirmar folga em <strong id="e12-folga-label"></strong>?</p>
                        <div class="alert alert-warning mb-0"><i class="fas fa-lock mr-1"></i>Após a confirmação, o analista não poderá cancelar ou alterar esta folga. Caso precise trocar, solicite ao gestor.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-dismiss="modal">Voltar</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-check mr-1"></i>Confirmar folga</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endif
@stop

@section('js')
<script>
$(function () {
    var $modal = $('#modalConfirmarFolga');

    if (!$modal.length) {
        return;
    }

    // A data vem do botão '+' clicado no calendário (data-date).
    // Não depende de um arquivo JavaScript externo.
    $modal.on('show.bs.modal', function (event) {
        var botao = event.relatedTarget;
        var data = botao ? $(botao).attr('data-date') : '';
        var dataLabel = botao ? $(botao).attr('data-date-label') : '';

        $('#e12-folga-data').val(data || '');
        $('#e12-folga-label').text(dataLabel || '');
    });

    // Impede o envio se, por qualquer motivo, o modal abrir sem uma data.
    $modal.find('form').on('submit', function (event) {
        var data = $('#e12-folga-data').val();

        if (!data) {
            event.preventDefault();
            alert('Não foi possível identificar a data selecionada. Feche a janela e clique novamente no botão + do dia desejado.');
        }
    });

    // Limpa o valor ao fechar para evitar reutilizar uma data anterior.
    $modal.on('hidden.bs.modal', function () {
        $('#e12-folga-data').val('');
        $('#e12-folga-label').text('');
    });
});
</script>
@stop
