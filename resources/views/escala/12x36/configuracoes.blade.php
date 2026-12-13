@extends('adminlte::page')

@section('title', 'Configurar Escala 12x36')
 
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

@section('content_header')
<div class="e12-header">
    <div class="e12-title-wrap">
        <div class="e12-title-icon"><i class="fas fa-cogs"></i></div>
        <div>
            <h1>Configurar Escala 12x36</h1>
            <p>Defina as referências dos turnos e vincule os colaboradores às Equipes A e B.</p>
        </div>
    </div>
    <div class="e12-header-actions">
        <a href="{{ route('escala12x36.index') }}" class="btn btn-light border">
            <i class="fas fa-arrow-left mr-1"></i> Voltar para a escala
        </a>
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

<div class="e12-config-intro">
    <i class="fas fa-info-circle"></i>
    <div>
        <strong>Como funciona</strong>
        <span>Informe uma data em que você sabe qual equipe estava de plantão em cada turno. A partir dessa referência, o SIS20 calcula a sequência 12x36 continuamente, inclusive na troca de mês e de ano.</span>
    </div>
</div>

<div class="row">
    @foreach(['diurno' => ['07:00 às 19:00', 'sun'], 'noturno' => ['19:00 às 07:00', 'moon']] as $turno => $dadosTurno)
        @php
            $config = $configuracoes->get($turno);
            $folgasTurno = (int) ($folgasPorTurno[$turno] ?? 0);
        @endphp
        <div class="col-lg-6">
            <div class="card e12-config-card">
                <div class="card-header">
                    <div class="e12-config-card-title">
                        <span class="e12-shift-icon"><i class="fas fa-{{ $dadosTurno[1] }}"></i></span>
                        <div>
                            <h3>Turno {{ ucfirst($turno) }}</h3>
                            <small>{{ $dadosTurno[0] }}</small>
                        </div>
                    </div>
                    <span class="badge {{ $config ? 'badge-success' : 'badge-warning' }}">
                        {{ $config ? 'Configurado' : 'Pendente' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('escala12x36.configuracoes.turno.salvar', $turno) }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Data-base do plantão</label>
                            <input type="date" name="data_base" class="form-control" required
                                   value="{{ old('data_base', $config?->data_base?->format('Y-m-d')) }}">
                            <small class="form-text text-muted">Escolha uma data em que o plantão dessa equipe seja conhecido com certeza.</small>
                        </div>
                        <div class="form-group mb-0">
                            <label>Equipe que estava de plantão nessa data</label>
                            <div class="e12-config-team-choice">
                                @foreach(['A','B'] as $eq)
                                    <label class="e12-team-option">
                                        <input type="radio" name="equipe_base" value="{{ $eq }}"
                                               {{ old('equipe_base', $config?->equipe_base ?? 'A') === $eq ? 'checked' : '' }}>
                                        <span>Equipe {{ $eq }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        @if($folgasTurno > 0)
                            <div class="e12-config-warning mt-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div>
                                    <strong>{{ $folgasTurno }} folga(s) confirmada(s) neste turno.</strong>
                                    <span>Alterar a referência recalcula a escala-base. As folgas já confirmadas serão preservadas como exceções.</span>
                                    <label class="mt-2 mb-0 d-block">
                                        <input type="checkbox" name="confirmar_recalculo" value="1">
                                        Confirmo a alteração da referência mesmo com folgas existentes.
                                    </label>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white text-right">
                        <button type="submit" class="btn btn-primary e12-config-save">
                            <i class="fas fa-save mr-1"></i> Salvar turno {{ ucfirst($turno) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>

<div class="row mt-2">
    <div class="col-xl-5">
        <div class="card e12-config-card">
            <div class="card-header">
                <div class="e12-config-card-title">
                    <span class="e12-shift-icon"><i class="fas fa-user-cog"></i></span>
                    <div>
                        <h3>{{ $editar ? 'Editar colaborador' : 'Adicionar colaborador' }}</h3>
                        <small>Usuário SIS20 + turno + classificação + início da sequência 12x36</small>
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('escala12x36.configuracoes.colaborador.salvar') }}">
                @csrf
                @if($editar)<input type="hidden" name="vinculo_id" value="{{ $editar->id }}">@endif
                <div class="card-body">
                    @php
                        $usuarioSelecionadoId = old('usuario_id', $editar?->usuario_id);
                        if (!$usuarioSelecionadoId && $editar?->id_colab) {
                            $usuarioSelecionadoId = optional($usuariosSis20->firstWhere('id_colab', (int) $editar->id_colab))->id;
                        }
                    @endphp
                    <div class="form-group">
                        <label>Usuário / Colaborador do SIS20</label>
                        <div class="e12-user-selector">
                            <div class="e12-user-search-wrap">
                                <i class="fas fa-search"></i>
                                <input type="search" id="e12-user-filter" class="form-control" placeholder="Pesquisar por nome ou login..." autocomplete="off">
                            </div>
                            <div class="e12-user-list" id="e12-user-list">
                                @forelse($usuariosSis20 as $usuarioSis20)
                                    @php
                                        $nomeColab = $usuarioSis20->colaborador?->nome ?: $usuarioSis20->nome;
                                        $telefoneColab = $usuarioSis20->colaborador?->telefone;
                                        $searchText = mb_strtolower(($usuarioSis20->nome ?? '').' '.($nomeColab ?? '').' '.($usuarioSis20->login ?? ''));
                                    @endphp
                                    <label class="e12-user-option" data-search="{{ $searchText }}">
                                        <input type="radio" name="usuario_id" value="{{ $usuarioSis20->id }}"
                                               {{ (int) $usuarioSelecionadoId === (int) $usuarioSis20->id ? 'checked' : '' }} required>
                                        <span class="e12-user-option-body">
                                            <span class="e12-user-avatar">{{ mb_strtoupper(mb_substr($nomeColab ?: '?', 0, 1)) }}</span>
                                            <span class="e12-user-copy">
                                                <strong>{{ $nomeColab }}</strong>
                                                <small>Login: {{ $usuarioSis20->login }} · Usuário #{{ $usuarioSis20->id }} · Colab. #{{ $usuarioSis20->id_colab }}</small>
                                                @if($telefoneColab)<small>Telefone: {{ $telefoneColab }}</small>@endif
                                            </span>
                                            <span class="e12-user-check"><i class="fas fa-check"></i></span>
                                        </span>
                                    </label>
                                @empty
                                    <div class="e12-user-empty">
                                        <i class="fas fa-user-slash"></i>
                                        <strong>Nenhum usuário elegível encontrado.</strong>
                                        <span>O usuário precisa estar ativo no SIS20, possuir colaborador ativo e pertencer ao CBO Analista de desenvolvimento de sistemas.</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <small class="form-text text-muted">Exibindo somente usuários do CBO <strong>Analista de desenvolvimento de sistemas</strong>.</small>
                        @error('usuario_id')<div class="text-danger mt-1" style="font-size:12px;font-weight:600;">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Turno</label>
                                <select name="turno" class="form-control" required>
                                    <option value="diurno" {{ old('turno', $editar?->turno ?? 'diurno') === 'diurno' ? 'selected' : '' }}>Diurno · 07:00 às 19:00</option>
                                    <option value="noturno" {{ old('turno', $editar?->turno) === 'noturno' ? 'selected' : '' }}>Noturno · 19:00 às 07:00</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7 --}}
                                <label>Classificação</label>
                                @php
                                    $classificacaoAtual = old('classificacao', ($editar?->tipo_escala === 'folguista') ? 'folguista' : ($editar?->equipe ?? 'A'));
                                @endphp
                                <select name="classificacao" id="e12-classificacao" class="form-control" required>
                                    <option value="A" {{ $classificacaoAtual === 'A' ? 'selected' : '' }}>Equipe A</option>
                                    <option value="B" {{ $classificacaoAtual === 'B' ? 'selected' : '' }}>Equipe B</option>
                                    <option value="folguista" {{ $classificacaoAtual === 'folguista' ? 'selected' : '' }}>Folguista</option>
                                </select>
                                <div class="e12-classification-help">Folguista não pertence fixamente à Equipe A ou B. A equipe é definida somente na cobertura.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-md-0">
                                <label>Telefone / ramal</label>
                                <input type="text" name="telefone" maxlength="30" class="form-control"
                                       value="{{ old('telefone', $editar?->telefone) }}" placeholder="Opcional">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-md-0">
                                <label>Início na escala</label>
                                <input type="date" name="data_inicio" id="e12-data-inicio" class="form-control"
                                       value="{{ old('data_inicio', $editar?->data_inicio?->format('Y-m-d')) }}">
                                <small class="form-text text-muted">Data que servirá de referência para a sequência deste analista.</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label>Iniciar como</label>
                                <select name="status_inicio" id="e12-status-inicio" class="form-control">
                                    <option value="">Selecione...</option>
                                    <option value="P" {{ old('status_inicio', $editar?->status_inicio) === 'P' ? 'selected' : '' }}>Plantão (P)</option>
                                    <option value="F" {{ old('status_inicio', $editar?->status_inicio) === 'F' ? 'selected' : '' }}>Descanso (D)</option>
                                </select>
                                <small class="form-text text-muted">Obrigatório quando houver data de início.</small>
                                @error('status_inicio')<div class="text-danger mt-1" style="font-size:12px;font-weight:600;">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                    @if($editar)
                        <a href="{{ route('escala12x36.configuracoes.index') }}" class="btn btn-light border">Cancelar edição</a>
                    @else
                        <span></span>
                    @endif
                    <button class="btn btn-primary e12-config-save" type="submit">
                        <i class="fas fa-save mr-1"></i> {{ $editar ? 'Salvar alterações' : 'Adicionar colaborador' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="card e12-config-card">
            <div class="card-header">
                <div class="e12-config-card-title">
                    <span class="e12-shift-icon"><i class="fas fa-users"></i></span>
                    <div>
                        <h3>Colaboradores configurados</h3>
                        <small>{{ $vinculos->where('ativo', true)->count() }} ativo(s) no módulo</small>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover e12-config-table mb-0">
                    <thead>
                        <tr>
                            <th>Colaborador</th>
                            <th>Turno</th>
                            <th>Equipe</th>
                            <th>Telefone</th>
                            <th>Status</th>
                            <th class="text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vinculos as $vinculo)
                            <tr class="{{ !$vinculo->ativo ? 'e12-row-inactive' : '' }}">
                                <td>
                                    <strong>{{ $vinculo->colaborador->nome ?? $vinculo->usuario->nome ?? ('Colaborador #'.$vinculo->id_colab) }}</strong>
                                    @if($vinculo->usuario)<small>Login: {{ $vinculo->usuario->login }}</small>@endif
                                    @if($vinculo->data_inicio)<small>Desde {{ $vinculo->data_inicio->format('d/m/Y') }} · inicia em {{ $vinculo->status_inicio === 'F' ? 'Descanso (D)' : ($vinculo->status_inicio === 'P' ? 'Plantão (P)' : 'padrão da equipe') }}</small>@endif
                                </td>
                                <td>{{ $vinculo->turno === 'diurno' ? 'Diurno' : 'Noturno' }}</td>
                                <td>
                                    @if($vinculo->tipo_escala === 'folguista')
                                        <span class="badge badge-success">Folguista</span>
                                    @else
                                        <span class="badge badge-primary">Equipe {{ $vinculo->equipe }}</span>
                                    @endif
                                </td>
                                <td>{{ $vinculo->telefone ?: ($vinculo->colaborador->telefone ?? '-') }}</td>
                                <td>
                                    <span class="badge {{ $vinculo->ativo ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $vinculo->ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="{{ route('escala12x36.configuracoes.index', ['editar'=>$vinculo->id]) }}" class="btn btn-sm btn-light border" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    @if($vinculo->ativo)
                                        <form method="POST" action="{{ route('escala12x36.configuracoes.colaborador.desativar', $vinculo) }}" class="d-inline" onsubmit="return confirm('Desativar este colaborador da Escala 12x36?');">
                                            @csrf
                                            <button class="btn btn-sm btn-light border text-danger" title="Desativar"><i class="fas fa-user-slash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Nenhum colaborador configurado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filter = document.getElementById('e12-user-filter');
    const options = Array.from(document.querySelectorAll('.e12-user-option'));
    const dataInicio = document.getElementById('e12-data-inicio');
    const statusInicio = document.getElementById('e12-status-inicio');

    function syncStatusInicio() {
        if (!dataInicio || !statusInicio) return;
        const temData = Boolean(dataInicio.value);
        statusInicio.required = temData;
        statusInicio.disabled = !temData;
        if (!temData) statusInicio.value = '';
    }

    if (dataInicio && statusInicio) {
        syncStatusInicio();
        dataInicio.addEventListener('change', syncStatusInicio);
        dataInicio.addEventListener('input', syncStatusInicio);
    }

    const classificacao = document.getElementById('e12-classificacao');

    function syncFolguista() {
        if (!classificacao || !dataInicio || !statusInicio) return;
        if (classificacao.value === 'folguista') {
            dataInicio.required = true;
            statusInicio.required = true;
        }
    }

    if (classificacao) {
        syncFolguista();
        classificacao.addEventListener('change', syncFolguista);
    }

    if (!filter || !options.length) return;

    const normalize = value => String(value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();

    filter.addEventListener('input', function () {
        const term = normalize(filter.value);
        options.forEach(function (option) {
            const haystack = normalize(option.dataset.search);
            option.style.display = !term || haystack.includes(term) ? '' : 'none';
        });
    });
});
</script>
@stop
