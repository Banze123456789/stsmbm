@extends('adminlte::page')

@section('title', 'Listar Escolas')

@section('content_header')

<div class="sis20-page-header d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1><i class="fas fa-school text-primary mr-2"></i>Listar Escolas</h1>
        <div class="sis20-page-subtitle">Gestão das escolas cadastradas e acompanhamento dos alunos.</div>
    </div>

    <a href="{{ route('escolas.create') }}"
       class="btn btn-success sis20-btn">

        <i class="fas fa-plus"></i>

        Nova Escola

    </a>

</div>

@stop

@section('content')

<div class="container-fluid">

    <div class="row sis20-kpis">
        <div class="col-6 col-lg-3">
            <div class="sis20-kpi">
                <div class="sis20-kpi-icon bg-primary"><i class="fas fa-school"></i></div>
                <div><div class="sis20-kpi-label">Total de escolas</div><div class="sis20-kpi-value">{{ $escolas->count() }}</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sis20-kpi">
                <div class="sis20-kpi-icon bg-success"><i class="fas fa-check-circle"></i></div>
                <div><div class="sis20-kpi-label">Escolas ativas</div><div class="sis20-kpi-value">{{ $escolas->where('ativo', true)->count() }}</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sis20-kpi">
                <div class="sis20-kpi-icon bg-danger"><i class="fas fa-ban"></i></div>
                <div><div class="sis20-kpi-label">Escolas inativas</div><div class="sis20-kpi-value">{{ $escolas->where('ativo', false)->count() }}</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="sis20-kpi">
                <div class="sis20-kpi-icon bg-info"><i class="fas fa-users"></i></div>
                <div><div class="sis20-kpi-label">Total de alunos</div><div class="sis20-kpi-value">{{ number_format($escolas->sum('alunos_total'), 0, ',', '.') }}</div></div>
            </div>
        </div>
    </div>

<div class="card card-primary sis20-card">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-list text-primary mr-2"></i> Relação de Escolas
        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                <i class="fas fa-check"></i>

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table id="table-escolas"
                   class="table table-bordered table-hover table-striped nowrap"
                   style="width:100%">

                <thead>

                    <tr>

                        <th>Descrição</th>

                        <th>Unidade</th>

                        <th>INEP</th>

                        <th>Tipo</th>

                        <th class="text-center">Infantil</th>

                        <th class="text-center">Fundamental</th>

                        <th class="text-center">Médio</th>

                        <th class="text-center">EJA</th>

                        <th class="text-center">Total</th>

                        <th>Status</th>

                        <th width="130">Ações</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($escolas as $escola)

                    <tr>

                        <td>

                            {{ $escola->descricao }}

                        </td>

                        <td>

                            {{ optional($escola->unidade)->unidade ?? 'Não informada' }}

                        </td>

                        <td>

                            {{ $escola->inep }}

                        </td>

                        <td>

                            {{ $escola->tipo }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_infantil ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_fundamental ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_medio ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $escola->alunos_eja ?? '-' }}

                        </td>

                        <td class="text-center">

                            <span class="badge badge-primary px-3 py-2">

                                {{ $escola->alunos_total ?? '-' }}

                            </span>

                        </td>

                        <td>

                            @if($escola->ativo)

                                <span class="badge badge-success">

                                    <i class="fas fa-check"></i>

                                    Ativo

                                </span>

                            @else

                                <span class="badge badge-danger">

                                    <i class="fas fa-times"></i>

                                    Inativo

                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('escolas.edit',$escola->id) }}"
                               class="btn btn-warning btn-sm"
                               title="Editar">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form action="{{ route('escolas.destroy',$escola->id) }}"
                                  method="POST"
                                  style="display:inline-block;">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Excluir"
                                        onclick="return confirm('Deseja excluir esta escola?')">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>

@stop

@section('css')
<style>
.sis20-page-header{margin-bottom:16px}
.sis20-page-header h1{font-size:24px;font-weight:700;margin:0;letter-spacing:-.2px}
.sis20-page-subtitle{font-size:12px;color:#6c757d;margin-top:3px}
.sis20-card{border:0!important;border-radius:12px!important;box-shadow:0 3px 14px rgba(0,0,0,.07)!important;overflow:hidden}
.sis20-card .card-header{background:#fff;border-bottom:1px solid #edf0f3;padding:14px 18px}
.sis20-card .card-title{font-size:15px;font-weight:700;margin:0}
.sis20-card .card-body{padding:16px 18px}
.sis20-kpis{margin-bottom:14px}
.sis20-kpi{background:#fff;border-radius:11px;padding:13px 14px;display:flex;align-items:center;gap:11px;min-height:72px;box-shadow:0 3px 12px rgba(0,0,0,.06);border:1px solid #eef1f4;transition:.18s}
.sis20-kpi:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,.09)}
.sis20-kpi-icon{width:38px;height:38px;border-radius:9px;color:#fff;display:flex;align-items:center;justify-content:center;font-size:15px;flex:0 0 38px}
.sis20-kpi-label{font-size:11px;color:#6c757d;font-weight:600;line-height:1.2}
.sis20-kpi-value{font-size:24px;font-weight:700;line-height:1.05;margin-top:3px;color:#343a40}
#table-escolas{font-size:12.5px!important}
#table-escolas thead th{font-size:11.5px!important;text-transform:uppercase;letter-spacing:.25px;white-space:nowrap}
#table-escolas tbody td{vertical-align:middle!important}
#table-escolas tbody tr{transition:background .15s}
#table-escolas tbody tr:hover{background:#f7f9fb}
#table-escolas .badge{font-size:11px!important;padding:5px 8px!important;border-radius:6px}
#table-escolas .btn-sm{font-size:11px;padding:5px 7px;border-radius:6px}
.dataTables_wrapper{font-size:12px}
.dataTables_wrapper .dataTables_filter input,.dataTables_wrapper .dataTables_length select{font-size:11px;border-radius:6px}
.dataTables_wrapper .dataTables_info,.dataTables_wrapper .dataTables_paginate{font-size:11px}
@media(max-width:767.98px){
 .sis20-page-header{align-items:stretch!important}
 .sis20-page-header .btn{width:100%;margin-top:10px}
 .sis20-page-header h1{font-size:22px}
 .sis20-card .card-header{text-align:left;padding:12px 14px}
 .sis20-card .card-body{padding:12px}
 .sis20-kpi{min-height:68px;padding:11px}
 .sis20-kpi-value{font-size:22px}
}
</style>
@stop

@section('js')

<script>

$(document).ready(function(){

    $('#table-escolas').DataTable({

        responsive:true,

        autoWidth:false,

        pageLength:25,

        scrollX:true,

        order:[[0,'asc']],

        language:{

            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        }

    });

});

</script>

@stop