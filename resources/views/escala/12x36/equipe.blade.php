
@extends('adminlte::page')

@section('title', 'Escala da Equipe 12x36')

@section('css')
<style>
/* SIS20 | Escala 12x36 */
.e12-header{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 0 18px;padding:16px 18px;background:#fff;border:1px solid #e5eaf0;border-radius:8px;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.e12-title-wrap{display:flex;align-items:center;gap:13px;min-width:240px}.e12-title-icon{display:flex;align-items:center;justify-content:center;width:46px;height:46px;flex:0 0 46px;border-radius:10px;background:#eaf2ff;color:#2563eb;font-size:20px}.e12-title-wrap h1{margin:0;color:#1e293b;font-size:21px;font-weight:700;line-height:1.25}.e12-title-wrap p{margin:4px 0 0;color:#64748b;font-size:12px}.e12-header-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.e12-header-actions .btn,.e12-config-button{border-radius:6px;font-size:12px;font-weight:600;padding:7px 11px}
.e12-auto-status{display:flex;align-items:center;gap:9px;padding:7px 11px;border:1px solid #bbf7d0;border-radius:7px;background:#f0fdf4;color:#15803d}.e12-auto-status.is-warning{border-color:#fde68a;background:#fffbeb;color:#a16207}.e12-auto-status>i{font-size:17px}.e12-auto-status strong,.e12-auto-status small{display:block}.e12-auto-status strong{font-size:11px}.e12-auto-status small{font-size:10px;color:#64748b}
.e12-alert{border-radius:7px;font-size:13px}.e12-filter-card,.e12-calendar-card,.e12-side-card,.e12-config-card,.e12-profile-strip{border:1px solid #e5eaf0;border-radius:8px;box-shadow:0 2px 8px rgba(15,23,42,.035);overflow:hidden}.e12-filter-card .card-body{padding:14px 16px}.e12-filter-grid{display:grid;grid-template-columns:minmax(100px,.7fr) minmax(180px,1.4fr) minmax(170px,1.2fr) minmax(220px,1.5fr);gap:13px;align-items:end}.e12-filter-grid label{display:block;margin-bottom:5px;color:#475569;font-size:11px;font-weight:700}.e12-filter-grid .form-control{height:34px;border-color:#dbe2ea;border-radius:5px;font-size:12px}.e12-team-switch{display:flex;gap:4px;padding:3px;border:1px solid #dbe2ea;border-radius:6px;background:#f8fafc}.e12-team-switch a{flex:1;padding:6px 8px;border-radius:4px;color:#475569;text-align:center;text-decoration:none;font-size:11px;font-weight:600;white-space:nowrap}.e12-team-switch a.active{background:#2563eb;color:#fff;box-shadow:0 1px 3px rgba(37,99,235,.2)}
.e12-main-row{align-items:flex-start}.e12-calendar-card .card-header{border-bottom:1px solid #e5eaf0}.e12-month-header{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:76px;padding:13px 16px;background:#fff;text-align:center}.e12-month-header h3{margin:0;color:#1e293b;font-size:16px;font-weight:700}.e12-month-header span,.e12-month-header small{display:block;margin-top:4px;color:#64748b;font-size:11px}.e12-month-arrow{display:flex;align-items:center;justify-content:center;width:32px;height:32px;flex:0 0 32px;border:1px solid #dbe2ea;border-radius:6px;background:#fff;color:#475569;text-decoration:none}.e12-month-arrow:hover{border-color:#2563eb;background:#eff6ff;color:#1d4ed8}.e12-grid-wrap{max-height:calc(100vh - 330px);overflow:auto}.e12-team-table{min-width:850px;margin:0;border-collapse:separate;border-spacing:0;font-size:11px}.e12-team-table th,.e12-team-table td{padding:7px 5px;border-color:#e8edf3;vertical-align:middle;text-align:center}.e12-team-table thead th{position:sticky;top:0;z-index:4;background:#f8fafc;color:#475569;font-size:10px;font-weight:700}.e12-team-table .e12-name-col{left:0;min-width:180px;max-width:180px;text-align:left}.e12-team-table .e12-phone-col{left:180px;min-width:105px;max-width:105px}.e12-team-table .e12-sticky{position:sticky;z-index:3;background:#fff}.e12-team-table thead .e12-sticky{z-index:6;background:#f8fafc}.e12-person-link{display:flex;flex-direction:column;gap:3px;color:#1e293b;text-decoration:none}.e12-person-link strong{font-size:11px}.e12-person-link>span,.e12-person-link small{color:#64748b;font-size:10px}.e12-folguista-badge{display:inline-block!important;width:max-content;padding:2px 5px;border-radius:4px;background:#dcfce7;color:#166534!important}.e12-day-head{min-width:38px}.e12-day-head strong,.e12-day-head small{display:block}.e12-day-head.sat{background:#eff6ff}.e12-day-head.sun{background:#fff1f2}.e12-status-cell{height:48px;min-width:38px;background:#fff;color:#64748b}.e12-status-cell.sun{background:#fff8f8}.e12-status-cell.sat{background:#f8fbff}.e12-status-cell.coverage{background:#f0fdf4;color:#15803d}.e12-status-cell.confirmed{background:#eff6ff;color:#1d4ed8}.e12-status-cell.blocked{background:#f1f5f9;color:#94a3b8}.e12-p,.e12-f{display:inline-flex;align-items:center;justify-content:center;width:23px;height:23px;border-radius:50%;font-size:11px;font-weight:800}.e12-p{background:#dbeafe;color:#1d4ed8}.e12-f{background:#e2e8f0;color:#475569}
.e12-event-code{display:inline-flex;align-items:center;justify-content:center;min-width:25px;height:23px;padding:0 5px;border:0;border-radius:5px;background:#fef3c7;color:#92400e;font-size:10px;font-weight:800;cursor:pointer;transition:transform .15s,box-shadow .15s}.e12-event-code:hover{transform:translateY(-1px);box-shadow:0 2px 6px rgba(15,23,42,.18)}.e12-event-code:focus{outline:2px solid #2563eb;outline-offset:2px}.e12-event-code.ferias{background:#dcfce7;color:#166534}.e12-event-code.afastamento{background:#fee2e2;color:#991b1b}
.e12-coverage-note{display:block;margin-top:2px;font-size:9px;line-height:1.2;color:#64748b}.e12-empty{padding:48px 18px;text-align:center;color:#64748b}.e12-empty>i{margin-bottom:10px;color:#94a3b8;font-size:34px}.e12-empty h4{margin:0 0 6px;color:#334155;font-size:15px;font-weight:700}.e12-empty p{margin:0;font-size:12px}.sis20-e12-mobile-tip{display:none;padding:7px 12px;background:#eff6ff;color:#1d4ed8;font-size:10px}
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
    $diasSemana = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
@endphp

@section('content_header')
<div class="e12-header">
    <div class="e12-title-wrap">
        <div class="e12-title-icon"><i class="fas fa-calendar-alt"></i></div>
        <div>
            <h1>Escala da Equipe 12x36</h1>
            <p>Visão gerencial da competência 12x36, sempre do dia 11 ao dia 10.</p>
        </div>
    </div>
    <div class="e12-header-actions">
        {{-- SIS20_AVISO_AUTOMATICO_REMOVIDO --}}
        @unless($configuracao)
        <div class="e12-auto-status is-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <div><strong>Turno sem data-base</strong><small>Configure a referência antes de utilizar a escala.</small></div>
        </div>
        @endunless
        <a href="{{ route('escala12x36.configuracoes.index') }}" class="btn btn-primary btn-sm e12-config-button"><i class="fas fa-cog mr-1"></i> Configurar Escala</a>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalEscalaEvento">
            <i class="fas fa-plus mr-1"></i> Adicionar ocorrência
        </button>
        <button class="btn btn-light border btn-sm" onclick="window.print()"><i class="fas fa-print mr-1"></i> Imprimir</button>
    </div>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success e12-alert">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger e12-alert">
        @foreach($errors->all() as $erro)<div>{{ $erro }}</div>@endforeach
    </div>
@endif

<div class="alert alert-info e12-alert d-flex align-items-center" role="alert">
    <i class="fas fa-info-circle mr-2"></i>
    <span><strong>Dica:</strong> clique sobre uma ocorrência de <strong>BH</strong>, <strong>Férias</strong> ou <strong>Afastamento</strong> no calendário para editar os dados ou excluir o registro.</span>
</div>

<form method="GET" action="{{ route('escala12x36.index') }}" class="card e12-filter-card">
    <div class="card-body">
        <div class="e12-filter-grid">
            <div class="form-group mb-0">
                <label>Ano</label>
                <select name="ano" class="form-control form-control-sm" onchange="this.form.submit()">
                    @for($a = now()->year - 1; $a <= now()->year + 3; $a++)
                        <option value="{{ $a }}" @selected($ano === $a)>{{ $a }}</option>
                    @endfor
                </select>
            </div>
            <div class="form-group mb-0">
                <label>Competência</label>
                <select name="mes" class="form-control form-control-sm" onchange="this.form.submit()">
                    @foreach($meses as $numero => $nome)
                        @php
                            $fimOpcao = \Carbon\CarbonImmutable::create($ano, $numero, 10);
                            $inicioOpcao = $fimOpcao->subMonthNoOverflow()->addDay();
                        @endphp
                        <option value="{{ $numero }}" @selected($mes === $numero)>{{ $nome }} · {{ $inicioOpcao->format('d/m') }} a {{ $fimOpcao->format('d/m') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-0">
                <label>Turno</label>
                <select name="turno" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="diurno" @selected($turno === 'diurno')>Diurno · 07:00 às 19:00</option>
                    <option value="noturno" @selected($turno === 'noturno')>Noturno · 19:00 às 07:00</option>
                </select>
            </div>
            <div class="form-group mb-0">
                <label>Equipe</label>
                <div class="e12-team-switch">
                    <a href="{{ route('escala12x36.index', ['ano'=>$ano,'mes'=>$mes,'turno'=>$turno,'equipe'=>'A']) }}" class="{{ $equipe === 'A' ? 'active' : '' }}">Equipe A</a>
                    <a href="{{ route('escala12x36.index', ['ano'=>$ano,'mes'=>$mes,'turno'=>$turno,'equipe'=>'B']) }}" class="{{ $equipe === 'B' ? 'active' : '' }}">Equipe B</a>
                    {{-- SIS20_ABA_FOLGUISTA --}}
                    <a href="{{ route('escala12x36.index', ['ano'=>$ano,'mes'=>$mes,'turno'=>$turno,'equipe'=>'FOLGUISTA']) }}" class="{{ $equipe === 'FOLGUISTA' ? 'active' : '' }}">Folguista</a>
                </div>
                <input type="hidden" name="equipe" value="{{ $equipe }}">
            </div>
        </div>
    </div>
</form>

<div class="row e12-main-row">
    <div class="col-xl-9">
        <div class="card e12-calendar-card">
            <div class="card-header e12-month-header">
                @php
                    $anterior = \Carbon\CarbonImmutable::create($ano,$mes,1)->subMonth();
                    $proximo = \Carbon\CarbonImmutable::create($ano,$mes,1)->addMonth();
                @endphp
                <a class="e12-month-arrow" href="{{ route('escala12x36.index', ['ano'=>$anterior->year,'mes'=>$anterior->month,'turno'=>$turno,'equipe'=>$equipe]) }}"><i class="fas fa-chevron-left"></i></a>
                <div>
                    <div class="sis20-e12-mobile-period">
                        <strong>{{ $meses[$mes] }} {{ $ano }}</strong>
                        <small>{{ $periodo['inicio']->format('d/m') }} a {{ $periodo['fim']->format('d/m') }} · {{ ucfirst($turno) }} · {{ $equipe === 'FOLGUISTA' ? 'Folguista' : 'Equipe '.$equipe }}</small>
                    </div>
                    <h3>{{ $periodo['inicio']->format('d/m/Y') }} a {{ $periodo['fim']->format('d/m/Y') }}</h3>
                    <span>Competência {{ $meses[$mes] }} {{ $ano }} · {{ ucfirst($turno) }} · {{ $equipe === 'FOLGUISTA' ? 'Folguista' : 'Equipe '.$equipe }}</span>
                </div>
                <a class="e12-month-arrow" href="{{ route('escala12x36.index', ['ano'=>$proximo->year,'mes'=>$proximo->month,'turno'=>$turno,'equipe'=>$equipe]) }}"><i class="fas fa-chevron-right"></i></a>
            </div>

            @if(!$configuracao)
                <div class="e12-empty">
                    <i class="fas fa-calendar-times"></i>
                    <h4>Data-base ainda não configurada</h4>
                    <p>A escala automática precisa de uma data de plantão de referência para o turno {{ $turno }}.</p>
                </div>
            @elseif($vinculos->isEmpty())
                <div class="e12-empty">
                    <i class="fas fa-users-slash"></i>
                    <h4>Nenhum colaborador nesta equipe</h4>
                    <p>Ainda não há colaboradores vinculados ao turno {{ $turno }} / {{ $equipe === 'FOLGUISTA' ? 'Folguista' : 'Equipe '.$equipe }}.</p>
                </div>
            @else
                <div class="sis20-e12-mobile-tip"><i class="fas fa-hand-point-right" aria-hidden="true"></i> Deslize para ver os próximos dias</div>
                <div class="table-responsive e12-grid-wrap">
                    <table class="table e12-team-table">
                        <thead>
                            <tr>
                                <th class="e12-sticky e12-name-col">Colaborador</th>
                                <th class="e12-sticky e12-phone-col">Telefone</th>
                                @foreach($periodo['datas'] as $data)
                                    <th class="e12-day-head {{ $data->isSaturday() ? 'sat' : '' }} {{ $data->isSunday() ? 'sun' : '' }}">
                                        <strong>{{ $data->format('d') }}</strong>
                                        <small>{{ $diasSemana[$data->dayOfWeek] }} · {{ $data->format('m') }}</small>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vinculos as $vinculo)
                                @php $cal = $calendarios[$vinculo->id]; @endphp
                                <tr>
                                    <td class="e12-sticky e12-name-col">
                                        <a href="{{ route('escala12x36.meu-calendario', ['vinculo'=>$vinculo->id,'ano'=>$ano,'mes'=>$mes]) }}" class="e12-person-link">
                                            <strong>{{ $vinculo->colaborador->nome ?? ('Colaborador #'.$vinculo->id_colab) }}</strong>
                                            @if($vinculo->tipo_escala === 'folguista')
                                                <span class="e12-folguista-badge">Folguista</span>
                                            @else
                                                <span>Equipe {{ $vinculo->equipe }}</span>
                                            @endif
                                            {{-- SIS20-E12-MOBILE-PHONE-V1 --}}
                                            <small class="sis20-e12-mobile-phone"><i class="fas fa-phone" aria-hidden="true"></i> {{ $vinculo->telefone ?: ($vinculo->colaborador->telefone ?? '-') }}</small>
                                        </a>
                                    </td>
                                    <td class="e12-sticky e12-phone-col">{{ $vinculo->telefone ?: ($vinculo->colaborador->telefone ?? '-') }}</td>
                                    @foreach($cal['dias'] as $item)
                                        @php
                                            $classe = $item['domingo'] ? 'sun' : ($item['sabado'] ? 'sat' : '');
                                            if ($item['cobertura']) $classe .= ' coverage';
                                            elseif ($item['evento']) $classe .= ' evento-'.$item['evento']->tipo;
                                            elseif ($item['folga_confirmada']) $classe .= ' confirmed';
                                            elseif ($item['bloqueada_cobertura']) $classe .= ' blocked';
                                        @endphp
                                        <td class="e12-status-cell {{ $classe }}" title="{{ $item['data']->format('d/m/Y') }}">
                                            @if($item['cobertura'])
                                                @if($item['conflito_descanso_cobertura'])
                                                    <small class="e12-coverage-note" title="Conflito: existe cobertura num descanso obrigatorio">Revisar descanso!</small>
                                                @endif
                                                <span class="e12-p">P</span>
                                                <small class="e12-coverage-note" title="Cobrindo folga de {{ $item['cobertura']->substituido->colaborador->nome ?? 'colaborador' }}">Cob. {{ \Illuminate\Support\Str::before($item['cobertura']->substituido->colaborador->nome ?? 'colaborador', ' ') }}</small>
                                            @elseif($item['evento'])
                                                <button
                                                    type="button"
                                                    class="e12-event-code {{ $item['evento']->tipo }} js-editar-evento"
                                                    title="Clique para editar ou excluir esta ocorrência"
                                                    data-id="{{ $item['evento']->id }}"
                                                    data-colaborador="{{ $item['evento']->escala_colaborador_id }}"
                                                    data-tipo="{{ $item['evento']->tipo }}"
                                                    data-inicio="{{ \Illuminate\Support\Carbon::parse($item['evento']->data_inicio)->format('Y-m-d') }}"
                                                    data-fim="{{ \Illuminate\Support\Carbon::parse($item['evento']->data_fim)->format('Y-m-d') }}"
                                                    data-observacao="{{ $item['evento']->observacao ?? '' }}"
                                                    data-nome="{{ $vinculo->colaborador->nome ?? ('Colaborador #'.$vinculo->id_colab) }}"
                                                >
                                                    {{ $item['evento']->codigo }}
                                                </button>
                                            @elseif($item['folga_confirmada'])
                                                <i class="fas fa-lock"></i><span>FC</span>
                                                @if($item['cobertura_recebida'])
                                                    <small class="e12-coverage-note" title="Coberto por {{ $item['cobertura_recebida']->folguista->colaborador->nome ?? 'folguista' }}">Por {{ \Illuminate\Support\Str::before($item['cobertura_recebida']->folguista->colaborador->nome ?? 'folguista', ' ') }}</small>
                                                @else
                                                    <small class="e12-coverage-note" title="Nenhuma cobertura vinculada">Pendente</small>
                                                @endif
                                            @elseif($item['descanso_pos_cobertura'])
                                                <span class="e12-f" title="Descanso apos dois plantoes consecutivos, incluindo cobertura">D</span>
                                                <small class="e12-coverage-note" title="Descanso apos cobertura">Pos-cob.</small>
                                            @elseif($item['bloqueada_cobertura'])
                                                <i class="fas fa-ban"></i>
                                            @elseif($item['status_base'] === 'P')
                                                <span class="e12-p">P</span>
                                            @elseif($item['status_base'] === 'F')
                                                <span class="e12-f">D</span>
                                            @else
                                                <span class="text-muted">–</span>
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
        <div class="card e12-side-card">
            <div class="card-header"><i class="fas fa-users mr-2"></i>Resumo da Equipe</div>
            <div class="card-body">
                <div class="e12-summary-line"><span>Equipe</span><strong>{{ $equipe === 'FOLGUISTA' ? 'Folguista' : 'Equipe '.$equipe }}</strong></div>
                <div class="e12-summary-line"><span>Turno</span><strong>{{ $turno === 'diurno' ? '07:00 às 19:00' : '19:00 às 07:00' }}</strong></div>
                <div class="e12-summary-line"><span>Colaboradores</span><strong>{{ $vinculosEquipe->count() }}</strong></div>
                <div class="e12-summary-line"><span>Folgas confirmadas</span><strong>{{ $folgasConfirmadas }}</strong></div>
                <div class="e12-summary-line"><span>Ocorrências</span><strong>{{ $eventosPeriodo->count() }}</strong></div>
                <div class="e12-summary-line"><span>Datas bloqueadas</span><strong>{{ $datasBloqueadas }}</strong></div>
            </div>
        </div>

        <div class="card e12-side-card">
            <div class="card-header"><i class="fas fa-tasks mr-2"></i>Acompanhamento</div>
            <div class="card-body p-0">
                {{-- SIS20_ACOMPANHAMENTO_FOLGUISTA --}}
                @forelse($vinculos as $vinculo)
                    @php $qtd = $calendarios[$vinculo->id]['total_folgas_periodo']; @endphp
                    <a class="e12-track-person" href="{{ route('escala12x36.meu-calendario', ['vinculo'=>$vinculo->id,'ano'=>$ano,'mes'=>$mes]) }}">
                        <div>
                            <strong>{{ $vinculo->colaborador->nome ?? ('Colaborador #'.$vinculo->id_colab) }}</strong>
                            <small>@if($vinculo->tipo_escala === 'folguista')Folguista · @endif{{ $qtd }} de 2 folgas</small>
                        </div>
                        <div class="e12-mini-progress"><span style="width: {{ min(100, $qtd * 50) }}%"></span></div>
                    </a>
                @empty
                    <div class="p-3 text-muted small">Sem colaboradores cadastrados.</div>
                @endforelse
            </div>
        </div>

        {{-- SIS20_REMOVER_COBERTURA_DO_DIA_V1_5_7_7 --}}
        <div class="card e12-side-card">
            <div class="card-header"><i class="fas fa-info-circle mr-2"></i>Legenda</div>
            <div class="card-body e12-legend">
                <span><b class="tag p">P</b> Plantão</span>
                <span><b class="tag p">P</b> Plantão de cobertura do Folguista</span>
                <span><b class="tag f">D</b> Descanso</span>
                <span><b class="tag bh">BH</b> Banco de Horas</span>
                <span><b class="tag ferias">FER</b> Férias</span>
                <span><b class="tag afastamento">AF</b> Afastamento</span>
                <span><b class="tag lock"><i class="fas fa-lock"></i></b> Folga confirmada</span>
                <span><b class="tag block"><i class="fas fa-ban"></i></b> Data indisponível</span>
            </div>
        </div>
    </div>
</div>

{{-- Modal de cadastro: permanece independente do modal de edição --}}
<div class="modal fade" id="modalEscalaEvento" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content e12-modal">
            <form method="POST" action="{{ route('escala12x36.eventos.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-clipboard-list mr-2"></i>Adicionar ocorrência</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Colaborador</label>
                        <select name="escala_colaborador_id" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach($vinculos as $vinculo)
                                <option value="{{ $vinculo->id }}">{{ $vinculo->colaborador->nome ?? ('Colaborador #'.$vinculo->id_colab) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control" required>
                            <option value="bh">BH - Banco de Horas</option>
                            <option value="ferias">Férias</option>
                            <option value="afastamento">Afastamento</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Data inicial</label>
                            <input type="date" name="data_inicio" class="form-control" value="{{ $periodo['inicio']->toDateString() }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Data final</label>
                            <input type="date" name="data_fim" class="form-control" value="{{ $periodo['inicio']->toDateString() }}" required>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label>Observação</label>
                        <input type="text" name="observacao" maxlength="255" class="form-control" placeholder="Opcional">
                    </div>
                    <small class="form-text text-muted mt-2">Para BH de um único dia, use a mesma data no início e no fim.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Salvar ocorrência</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal de edição --}}
<div class="modal fade" id="modalEditarEscalaEvento" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content e12-modal">
            <form method="POST" id="formEditarEscalaEvento">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Editar ocorrência</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-light border py-2">
                        <small class="text-muted d-block">Colaborador</small>
                        <strong id="editarEventoNome"></strong>
                    </div>

                    <input type="hidden" name="escala_colaborador_id" id="editarEventoColaborador">

                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" id="editarEventoTipo" class="form-control" required>
                            <option value="bh">BH - Banco de Horas</option>
                            <option value="ferias">Férias</option>
                            <option value="afastamento">Afastamento</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Data inicial</label>
                            <input type="date" name="data_inicio" id="editarEventoInicio" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Data final</label>
                            <input type="date" name="data_fim" id="editarEventoFim" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Observação</label>
                        <input type="text" name="observacao" id="editarEventoObservacao" maxlength="255" class="form-control" placeholder="Opcional">
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" id="btnExcluirEscalaEvento">
                        <i class="fas fa-trash mr-1"></i> Excluir
                    </button>

                    <div>
                        <button type="button" class="btn btn-light border" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Salvar alterações
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Formulário independente para exclusão --}}
<form method="POST" id="formExcluirEscalaEvento" class="d-none">
    @csrf
    @method('DELETE')
</form>
@stop

@section('js')
{{-- SweetAlert2 para confirmações visuais no SIS20 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function () {
    const urlAtualizar = @json(route('escala12x36.eventos.update', ['evento' => '__ID__']));
    const urlExcluir = @json(route('escala12x36.eventos.destroy', ['evento' => '__ID__']));

    // Abre a edição ao clicar na ocorrência do calendário.
    $(document).on('click', '.js-editar-evento', function () {
        const evento = $(this).data();

        $('#formEditarEscalaEvento').attr(
            'action',
            urlAtualizar.replace('__ID__', evento.id)
        );

        $('#formExcluirEscalaEvento').attr(
            'action',
            urlExcluir.replace('__ID__', evento.id)
        );

        $('#editarEventoNome').text(evento.nome || 'Colaborador');
        $('#editarEventoColaborador').val(evento.colaborador);
        $('#editarEventoTipo').val(evento.tipo);
        $('#editarEventoInicio').val(evento.inicio);
        $('#editarEventoFim').val(evento.fim);
        $('#editarEventoObservacao').val(evento.observacao || '');

        $('#modalEditarEscalaEvento').modal('show');
    });

    // Confirma a exclusão usando SweetAlert2, sem o alerta nativo do navegador.
    $('#btnExcluirEscalaEvento').on('click', function () {
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 não foi carregado. A exclusão foi cancelada.');
            return;
        }

        Swal.fire({
            title: 'Excluir ocorrência?',
            text: 'Deseja realmente excluir esta ocorrência da escala? Esta ação não poderá ser desfeita.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sim, excluir',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true,
            buttonsStyling: true,
            allowOutsideClick: false
        }).then(function (resultado) {
            if (resultado.isConfirmed) {
                $('#formExcluirEscalaEvento').trigger('submit');
            }
        });
    });

    // Evita que a data final seja anterior à data inicial.
    $('#editarEventoInicio').on('change', function () {
        $('#editarEventoFim').attr('min', $(this).val());

        if ($('#editarEventoFim').val() && $('#editarEventoFim').val() < $(this).val()) {
            $('#editarEventoFim').val($(this).val());
        }
    });
});
</script>
@stop
