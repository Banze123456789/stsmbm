@extends('adminlte::page')

@section('title', 'Relatório de Deslocamentos')

@section('content_header')
    <div class="relatorio-header">
        <div class="d-flex align-items-center">
            <div class="relatorio-header-icon">
                <i class="fas fa-file-excel"></i>
            </div>
            <div>
                <h1>Relatório de Deslocamentos</h1>
                <small>Consulta e exportação para prestação de contas</small>
            </div>
        </div>

        <a href="{{ route('deslocamentos.index') }}" class="btn btn-light btn-voltar">
            <i class="fas fa-arrow-left mr-1"></i> Voltar aos deslocamentos
        </a>
    </div>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show relatorio-alerta">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errors->first() }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card relatorio-filtro">
        <div class="card-header">
            <div class="secao-titulo">
                <span class="secao-icone"><i class="fas fa-filter"></i></span>
                <div>
                    <h3 class="card-title">Período do relatório</h3>
                    <small>Informe as datas para consultar os deslocamentos</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('deslocamentos.relatorios') }}" id="formRelatorio">
                <input type="hidden" name="buscar" value="1">

                <div class="row align-items-end">
                    <div class="col-lg-4 col-md-5">
                        <div class="form-group">
                            <label for="data_inicio">Data inicial <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="far fa-calendar-alt"></i>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                                       value="{{ $dataInicio }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-5">
                        <div class="form-group">
                            <label for="data_fim">Data final <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="far fa-calendar-alt"></i>
                                <input type="date" class="form-control" id="data_fim" name="data_fim"
                                       value="{{ $dataFim }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-2">
                        <div class="form-group">
                            <label class="d-none d-md-block">&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-buscar btn-block">
                                <i class="fas fa-search mr-1"></i> Buscar relatório
                            </button>
                        </div>
                    </div>
                </div>

                <div class="filtro-rodape">
                    <span><i class="fas fa-info-circle mr-1"></i> Período máximo permitido: <strong>3 meses</strong></span>
                    <span>Os dados são carregados somente após clicar em Buscar relatório.</span>
                </div>
            </form>
        </div>
    </div>

    <div class="card relatorio-lista">
        <div class="card-header">
            <div class="secao-titulo">
                <span class="secao-icone secao-icone-lista"><i class="fas fa-list-ul"></i></span>
                <div>
                    <h3 class="card-title">Lista de deslocamentos</h3>
                    <small>
                        @if($buscou)
                            Registros encontrados para o período selecionado
                        @else
                            Resultado da consulta por período
                        @endif
                    </small>
                </div>
            </div>

            @if($buscou)
                <div class="card-tools d-flex align-items-center">
                    <span class="contador-registros mr-2">
                        {{ $registros->count() }} {{ $registros->count() === 1 ? 'registro' : 'registros' }}
                    </span>
                    <a class="btn btn-success btn-exportar"
                       href="{{ route('deslocamentos.relatorios.exportar', ['data_inicio' => $dataInicio, 'data_fim' => $dataFim]) }}">
                        <i class="fas fa-file-excel mr-1"></i> Exportar Excel
                    </a>
                </div>
            @else
                <span class="contador-registros">Aguardando consulta</span>
            @endif
        </div>

        <div class="card-body p-0">
            @if(!$buscou)
                <div class="estado-vazio">
                    <div class="estado-icone"><i class="far fa-calendar-alt"></i></div>
                    <h5>Informe o período para consultar</h5>
                    <p>Escolha a data inicial e a data final e clique em <strong>Buscar relatório</strong>.</p>
                </div>
            @elseif($registros->isEmpty())
                <div class="estado-vazio">
                    <div class="estado-icone estado-icone-neutro"><i class="fas fa-search"></i></div>
                    <h5>Nenhum deslocamento encontrado</h5>
                    <p>Não existem registros no período informado. Verifique as datas e tente novamente.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 tabela-relatorio">
                        <thead>
                            <tr>
                                <th>Número do chamado</th>
                                <th>Colaborador</th>
                                <th>Tipo</th>
                                <th>Origem</th>
                                <th>Destino</th>
                                <th>Data e hora da saída</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registros as $registro)
                                <tr>
                                    <td>
                                        <span class="chamado-tag">{{ $registro->numero_chamado ?: '—' }}</span>
                                    </td>
                                    <td class="colaborador-cell">{{ $registro->colaborador?->nome ?? '—' }}</td>
                                    <td><span class="tipo-tag">{{ $registro->tipo_deslocamento }}</span></td>
                                    <td>{{ $registro->unidadeOrigem?->unidade ?? '—' }}</td>
                                    <td>{{ $registro->unidadeDestino?->unidade ?? '—' }}</td>
                                    <td class="text-nowrap">
                                        <i class="far fa-clock text-muted mr-1"></i>
                                        {{ $registro->saida_em?->format('d/m/Y H:i:s') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="resumo-relatorio">
                    <div>
                        <span class="resumo-label">Total de deslocamentos</span>
                        <strong>{{ $registros->count() }}</strong>
                    </div>
                    <div class="text-md-right">
                        <span class="resumo-label">Período consultado</span>
                        <strong>{{ \Carbon\Carbon::parse($dataInicio)->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($dataFim)->format('d/m/Y') }}</strong>
                    </div>
                </div>
            @endif
        </div>
    </div>
@stop

@section('css')
<style>
    .content-header { padding: 12px 0 8px !important; }
    .content { padding-top: 4px !important; }
    .relatorio-header {
        display:flex; align-items:center; justify-content:space-between;
        gap:14px; padding:3px 0 13px; margin-bottom:13px;
        border-bottom:1px solid #e8edf3;
    }
    .relatorio-header h1 {
        margin:0; color:#26364a; font-size:1.35rem;
        font-weight:700; letter-spacing:-.35px;
    }
    .relatorio-header small { display:block; margin-top:4px; color:#8390a0; font-size:11px; }
    .relatorio-header-icon {
        display:flex; align-items:center; justify-content:center;
        width:43px; height:43px; margin-right:12px; border-radius:11px;
        color:#fff; background:linear-gradient(140deg,#25a66a,#16844f);
        box-shadow:0 4px 10px rgba(31,145,91,.2); font-size:19px;
    }
    .btn-voltar {
        padding:7px 11px; border:1px solid #dce3eb; border-radius:6px;
        color:#58687b; background:#fff; font-size:11px; font-weight:600;
    }
    .btn-voltar:hover { background:#f5f8fb; color:#34465d; }
    .relatorio-filtro, .relatorio-lista {
        border:1px solid #e4eaf1 !important; border-top:3px solid #1680df !important;
        border-radius:8px !important; box-shadow:0 3px 11px rgba(31,45,61,.05) !important;
        overflow:hidden;
    }
    .relatorio-filtro { margin-bottom:14px; }
    .relatorio-filtro .card-header, .relatorio-lista .card-header {
        display:flex; align-items:center; justify-content:space-between;
        min-height:52px; padding:9px 14px; background:#fff;
        border-bottom:1px solid #edf1f5;
    }
    .secao-titulo { display:flex; align-items:center; min-width:0; }
    .secao-icone {
        display:flex; align-items:center; justify-content:center;
        flex:0 0 33px; width:33px; height:33px; margin-right:10px;
        border-radius:8px; color:#1676c5; background:#edf5fd; font-size:13px;
    }
    .secao-icone-lista { color:#65778d; background:#f0f3f7; }
    .secao-titulo .card-title {
        display:block; margin:0; color:#34445a; font-size:12px; font-weight:700;
    }
    .secao-titulo small { display:block; margin-top:3px; color:#8995a4; font-size:10px; }
    .relatorio-filtro .card-body { padding:15px 16px 11px; }
    .relatorio-filtro .form-group { margin-bottom:8px; }
    .relatorio-filtro label {
        margin-bottom:5px; color:#526176; font-size:10px;
        font-weight:700; letter-spacing:.25px; text-transform:uppercase;
    }
    .input-icon-wrap { position:relative; }
    .input-icon-wrap > i {
        position:absolute; top:50%; left:11px; z-index:2;
        color:#8795a6; font-size:12px; transform:translateY(-50%);
        pointer-events:none;
    }
    .input-icon-wrap .form-control {
        height:36px; padding:6px 10px 6px 32px; border:1px solid #dfe5ed;
        border-radius:6px; background:#fbfcfe; color:#34445a; font-size:11px;
        box-shadow:none;
    }
    .input-icon-wrap .form-control:focus {
        border-color:#80b9f1; background:#fff;
        box-shadow:0 0 0 3px rgba(0,123,255,.08);
    }
    .btn-buscar {
        height:36px; padding:7px 12px; border:0; border-radius:6px;
        font-size:11px; font-weight:700; box-shadow:0 2px 5px rgba(0,123,255,.15);
    }
    .filtro-rodape {
        display:flex; align-items:center; justify-content:space-between;
        gap:10px; padding-top:8px; border-top:1px solid #f0f3f6;
        color:#8793a2; font-size:10px;
    }
    .filtro-rodape i { color:#6d8eae; }
    .contador-registros {
        display:inline-flex; align-items:center; padding:5px 9px;
        border-radius:20px; background:#f0f4f8; color:#63748a;
        font-size:9px; font-weight:700; white-space:nowrap;
    }
    .btn-exportar {
        padding:6px 10px; border:0; border-radius:6px;
        font-size:10px; font-weight:700;
    }
    .estado-vazio {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        min-height:190px; padding:28px 16px; text-align:center;
    }
    .estado-icone {
        display:flex; align-items:center; justify-content:center;
        width:46px; height:46px; margin-bottom:11px; border-radius:13px;
        background:#edf5fd; color:#4786bd; font-size:19px;
    }
    .estado-icone-neutro { background:#f1f4f7; color:#8492a2; }
    .estado-vazio h5 { margin:0 0 5px; color:#42536a; font-size:12px; font-weight:700; }
    .estado-vazio p { margin:0; color:#8793a2; font-size:10px; }
    .tabela-relatorio { min-width:850px; }
    .tabela-relatorio thead th {
        padding:11px 12px; border-top:0; border-bottom:1px solid #e7edf3;
        background:#f6f8fb; color:#748196; font-size:9px;
        font-weight:800; letter-spacing:.4px; text-transform:uppercase; white-space:nowrap;
    }
    .tabela-relatorio tbody td {
        padding:10px 12px; border-top:1px solid #eff2f6;
        color:#4b5a6e; font-size:10.5px; vertical-align:middle;
    }
    .tabela-relatorio tbody tr:hover { background:#f8fbff; }
    .colaborador-cell { color:#30435a !important; font-weight:700; }
    .chamado-tag, .tipo-tag {
        display:inline-block; padding:4px 7px; border-radius:5px;
        background:#f0f4f8; color:#52657b; font-size:9px; font-weight:700;
    }
    .tipo-tag { background:#eef5fd; color:#3676b5; }
    .resumo-relatorio {
        display:flex; align-items:center; justify-content:space-between;
        gap:12px; padding:12px 15px; border-top:1px solid #e9eef3;
        background:#fafbfd;
    }
    .resumo-relatorio > div { display:flex; flex-direction:column; gap:3px; }
    .resumo-label { color:#8793a2; font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:.3px; }
    .resumo-relatorio strong { color:#405168; font-size:11px; }
    .relatorio-alerta { padding:9px 12px; border-radius:6px; font-size:11px; }
    @media(max-width:767px) {
        .relatorio-header { align-items:flex-start; flex-direction:column; }
        .relatorio-header h1 { font-size:1.15rem; }
        .relatorio-header .btn-voltar { align-self:flex-start; }
        .relatorio-filtro .card-body { padding:12px; }
        .filtro-rodape { align-items:flex-start; flex-direction:column; gap:4px; }
        .relatorio-lista .card-header { align-items:flex-start; gap:8px; flex-wrap:wrap; }
        .resumo-relatorio { align-items:flex-start; flex-direction:column; }
    }
</style>
@stop

@section('js')
<script>
$(function () {
    $('#formRelatorio').on('submit', function (event) {
        const inicio = $('#data_inicio').val();
        const fim = $('#data_fim').val();
        if (!inicio || !fim) return;

        const dataInicio = new Date(inicio + 'T00:00:00');
        const limite = new Date(dataInicio);
        limite.setMonth(limite.getMonth() + 3);
        const dataFim = new Date(fim + 'T00:00:00');

        if (dataFim < dataInicio) {
            event.preventDefault();
            alert('A data final deve ser igual ou posterior à data inicial.');
        } else if (dataFim > limite) {
            event.preventDefault();
            alert('O período do relatório não pode ultrapassar 3 meses.');
        }
    });
});
</script>
@stop
