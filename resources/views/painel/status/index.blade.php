@extends('adminlte::page')

@section('title', 'Status de Atendimento')

@section('content_header')
<div class="sis20-index-header">
    <div class="sis20-title-zone">
        <div class="sis20-title-icon">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <div class="sis20-kicker">PAINEL DE ATENDIMENTO</div>
            <h1>Status de Atendimento</h1>
            <p>Gerencie os status e as cores utilizadas na identificação dos atendimentos.</p>
        </div>
    </div>

    <a href="{{ route('painelstatus.create') }}" class="btn btn-primary sis20-head-button">
        <i class="fas fa-plus"></i>
        <span>Novo Status</span>
    </a>
</div>
@stop

@section('content')
@php
    $statusList = collect($status ?? []);
    $totalStatus = $statusList->count();
    $totalCores = $statusList
        ->pluck('cor')
        ->filter(function ($cor) {
            return trim((string) $cor) !== '';
        })
        ->unique()
        ->count();

    $comCor = $statusList->filter(function ($item) {
        return trim((string) ($item->cor ?? '')) !== '';
    })->count();

    $semCor = $totalStatus - $comCor;
@endphp

<div class="container-fluid px-0">

    <div class="row sis20-kpis">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-blue">
                <div class="sis20-kpi-icon"><i class="fas fa-tags"></i></div>
                <div class="sis20-kpi-content">
                    <span>Total de Status</span>
                    <strong>{{ $totalStatus }}</strong>
                    <small>status cadastrados</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-purple">
                <div class="sis20-kpi-icon"><i class="fas fa-palette"></i></div>
                <div class="sis20-kpi-content">
                    <span>Cores Utilizadas</span>
                    <strong>{{ $totalCores }}</strong>
                    <small>cores diferentes</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-green">
                <div class="sis20-kpi-icon"><i class="fas fa-check-circle"></i></div>
                <div class="sis20-kpi-content">
                    <span>Com Cor</span>
                    <strong>{{ $comCor }}</strong>
                    <small>identificação definida</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-orange">
                <div class="sis20-kpi-icon"><i class="fas fa-exclamation-circle"></i></div>
                <div class="sis20-kpi-content">
                    <span>Sem Cor</span>
                    <strong>{{ $semCor }}</strong>
                    <small>cadastros sem cor</small>
                </div>
            </div>
        </div>
    </div>

    <div class="sis20-main-card">
        <div class="sis20-card-head">
            <div class="sis20-card-title">
                <div class="sis20-card-title-icon">
                    <i class="fas fa-list"></i>
                </div>
                <div>
                    <span>CADASTRO</span>
                    <h2>Relação de Status</h2>
                </div>
            </div>

            <div class="sis20-card-meta">
                <i class="fas fa-layer-group"></i>
                {{ $totalStatus }} registro(s)
            </div>
        </div>

        <div class="sis20-card-body">
            <div class="sis20-table-toolbar">
                <div>
                    <strong>Status de atendimento</strong>
                    <span>Nome, identificação por cor e ações disponíveis.</span>
                </div>
            </div>

            <div class="table-responsive">
                <table id="table-status" class="table sis20-table nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-tag"></i> Nome</th>
                            <th><i class="fas fa-palette"></i> Cor</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($statusList as $s)
                            <tr>
                                <td>
                                    <span class="sis20-id-chip">#{{ $s->id }}</span>
                                </td>
                                <td>
                                    <div class="sis20-status-name">
                                        <span class="sis20-status-dot"
                                              style="background-color: {{ $s->cor ?: '#adb5bd' }}"></span>
                                        {{ $s->nome }}
                                    </div>
                                </td>
                                <td>
                                    <span class="sis20-color-chip">
                                        <span class="sis20-color-box"
                                              style="background-color: {{ $s->cor ?: '#adb5bd' }}"></span>
                                        <span>{{ $s->cor ?: 'Sem cor' }}</span>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('painelstatus.edit', $s->id) }}"
                                       class="btn btn-sm sis20-action-btn edit-btn"
                                       title="Editar">
                                        <i class="fas fa-pen"></i>
                                        <span>Editar</span>
                                    </a>

                                    <form action="{{ route('painelstatus.destroy', $s->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm sis20-action-btn delete-btn"
                                                title="Excluir"
                                                onclick="return confirm('Deseja excluir este status?')">
                                            <i class="fas fa-trash"></i>
                                            <span>Apagar</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sis20-empty">
                                    <div class="sis20-empty-icon">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <strong>Nenhum status encontrado</strong>
                                    <span>Cadastre o primeiro status para começar.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.sis20-index-header{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:19px}.sis20-title-zone{display:flex;align-items:center;gap:13px}.sis20-title-icon{width:48px;height:48px;border-radius:14px;background:#eef5ff;color:#007bff;display:flex;align-items:center;justify-content:center;font-size:20px}.sis20-kicker{font-size:10px;font-weight:700;letter-spacing:.9px;color:#7c8793}.sis20-index-header h1{margin:2px 0 0;font-size:24px;font-weight:700;color:#283542}.sis20-index-header p{margin:3px 0 0;font-size:12px;color:#6c757d}.sis20-head-button{height:38px;border-radius:10px;font-size:12px;font-weight:600;padding:0 15px;display:inline-flex;align-items:center;gap:7px;box-shadow:0 5px 14px rgba(0,123,255,.18)}.sis20-kpis{margin-left:-7px;margin-right:-7px;margin-bottom:16px}.sis20-kpis>[class*="col-"]{padding-left:7px;padding-right:7px;margin-bottom:14px}.sis20-kpi{height:100%;min-height:104px;padding:16px;border:1px solid #e7ebf0;border-radius:15px;background:#fff;box-shadow:0 4px 16px rgba(33,37,41,.045);display:flex;align-items:center;gap:13px;position:relative;overflow:hidden}.sis20-kpi:after{content:"";position:absolute;width:64px;height:64px;border-radius:50%;right:-20px;top:-20px;background:rgba(0,0,0,.018)}.sis20-kpi-icon{width:42px;height:42px;min-width:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:17px}.kpi-blue .sis20-kpi-icon{background:#edf5ff;color:#007bff}.kpi-green .sis20-kpi-icon{background:#ecf9f0;color:#28a745}.kpi-purple .sis20-kpi-icon{background:#f2edff;color:#6f42c1}.kpi-orange .sis20-kpi-icon{background:#fff4e8;color:#e67e22}.sis20-kpi-content span{display:block;font-size:10.5px;color:#7b8794;font-weight:600}.sis20-kpi-content strong{display:block;font-size:24px;line-height:1.15;color:#273442;margin-top:2px}.sis20-kpi-content small{display:block;font-size:10px;color:#9aa3ad;margin-top:3px}.sis20-main-card{background:#fff;border:1px solid #e6eaee;border-radius:16px;box-shadow:0 5px 20px rgba(33,37,41,.055);overflow:hidden}.sis20-card-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:17px 20px;border-bottom:1px solid #edf0f3}.sis20-card-title{display:flex;align-items:center;gap:11px}.sis20-card-title-icon{width:36px;height:36px;border-radius:10px;background:#f1f5f9;color:#536273;display:flex;align-items:center;justify-content:center;font-size:14px}.sis20-card-title span{display:block;font-size:9.5px;font-weight:700;letter-spacing:.8px;color:#99a3ad}.sis20-card-title h2{margin:2px 0 0;font-size:15px;color:#2d3946;font-weight:700}.sis20-card-meta{font-size:10.5px;color:#7a8591;background:#f7f8fa;border:1px solid #e9edf1;padding:6px 9px;border-radius:20px;white-space:nowrap}.sis20-card-meta i{margin-right:4px;color:#6c757d}.sis20-card-body{padding:18px 20px 20px}.sis20-table-toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding:10px 12px;border-radius:10px;background:#fafbfc;border:1px solid #edf0f2}.sis20-table-toolbar strong{font-size:11.5px;color:#465260}.sis20-table-toolbar span{display:block;margin-top:2px;font-size:10px;color:#8d98a3}.sis20-table{margin-bottom:0;border-collapse:separate;border-spacing:0}.sis20-table thead th{background:#f7f9fb;border-top:0;border-bottom:1px solid #e8edf1;color:#6e7985;font-size:10.5px;text-transform:uppercase;letter-spacing:.35px;padding:11px 10px;white-space:nowrap}.sis20-table thead th i{margin-right:4px;font-size:10px;color:#8a96a2}.sis20-table tbody td{font-size:12px;color:#37424e;padding:11px 10px;border-top:1px solid #f0f2f4;vertical-align:middle}.sis20-table tbody tr{transition:background .16s ease}.sis20-table tbody tr:hover{background:#fbfdff}.sis20-id-chip{display:inline-flex;align-items:center;padding:4px 7px;border-radius:7px;background:#f4f6f8;color:#697580;font-size:10.5px;font-weight:700}.sis20-status-name{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:#34404d}.sis20-status-dot{width:9px;height:9px;border-radius:50%;display:inline-block;box-shadow:0 0 0 4px rgba(108,117,125,.08)}.sis20-color-chip{display:inline-flex;align-items:center;gap:7px;padding:5px 8px;border-radius:8px;background:#f6f8fa;border:1px solid #e9edf1;font-size:10.5px;color:#566372}.sis20-color-box{width:14px;height:14px;border-radius:4px;display:inline-block;border:1px solid rgba(0,0,0,.08)}.sis20-action-btn{min-width:30px;height:30px;border-radius:8px;padding:0 8px;border:0;font-size:11px;display:inline-flex;align-items:center;justify-content:center;gap:5px}.sis20-action-btn span{font-size:10.5px;font-weight:600}.edit-btn{background:#fff4d9;color:#9a6a00}.edit-btn:hover{background:#f4e3b8;color:#795500}.delete-btn{background:#fff0f1;color:#c82333}.delete-btn:hover{background:#f7dcdf;color:#a71d2a}.sis20-empty{height:220px!important;text-align:center;padding:35px!important}.sis20-empty-icon{width:50px;height:50px;margin:0 auto 10px;border-radius:15px;background:#f1f4f7;color:#8a96a2;display:flex;align-items:center;justify-content:center;font-size:20px}.sis20-empty strong{display:block;font-size:13px;color:#4b5763}.sis20-empty span{display:block;font-size:11px;color:#8c97a2;margin-top:3px}.dataTables_wrapper .dataTables_filter,.dataTables_wrapper .dataTables_length{margin-bottom:10px}.dataTables_wrapper .dataTables_filter label,.dataTables_wrapper .dataTables_length label,.dataTables_wrapper .dataTables_info,.dataTables_wrapper .dataTables_paginate{font-size:11px;color:#707b86}.dataTables_wrapper .dataTables_filter input,.dataTables_wrapper .dataTables_length select{font-size:11px;border:1px solid #dfe5eb;border-radius:8px;padding:4px 7px;box-shadow:none}.dataTables_wrapper .dataTables_paginate .paginate_button{font-size:11px!important;border-radius:7px!important}.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:#007bff!important;border-color:#007bff!important;color:#fff!important}.dataTables_wrapper .dataTables_paginate .paginate_button:hover{background:#eef5ff!important;border-color:#dbe9ff!important;color:#007bff!important}@media(max-width:767px){.sis20-index-header{align-items:flex-start;flex-direction:column}.sis20-head-button{width:100%;justify-content:center}.sis20-title-icon{width:42px;height:42px;border-radius:12px;font-size:18px}.sis20-index-header h1{font-size:21px}.sis20-card-head{align-items:flex-start;flex-direction:column;padding:15px}.sis20-card-body{padding:14px}.sis20-action-btn{width:30px;padding:0}.sis20-action-btn span{display:none}.sis20-kpi{min-height:92px}.sis20-kpi-content strong{font-size:22px}}
</style>
@stop

@section('js')
<script>
$(function(){
    $('#table-status').DataTable({
        responsive: true,
        autoWidth: false,
        paging: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        pagingType: 'full_numbers',
        searching: true,
        info: true,
        order: [[1, 'asc']],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
        }
    });
});
</script>
@stop
