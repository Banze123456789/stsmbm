@extends('adminlte::page')

@section('title', 'Relatório Geral - Banco de Dentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px; margin-bottom: 12px;">
        <div>
            <h1 class="mb-1" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                <i class="fas fa-tooth mr-2"></i>
                Relatório Geral - Banco de Dentes
            </h1>

            <p class="mb-0" style="font-size: 12px; color: #64748b;">
                Consulta geral dos registros cadastrados no Banco de Dentes.
            </p>
        </div>

        <div>
            <a href="{{ route('banco-dente-central.index') }}"
               class="btn btn-secondary"
               style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

    <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 12px;">

        <div class="card-header bg-white" style="border-bottom: 1px solid #dbe4ee; padding: 12px 16px;">

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                
                <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fas fa-filter mr-1 text-primary"></i>
                    Filtros
                </h3>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-left: auto;">
                    
                    <a href="{{ route('banco-dentes.relatorios.excel', request()->query()) }}"
                       class="btn btn-success"
                       style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">
                        <i class="fas fa-file-excel mr-1"></i>
                        Excel resumido
                    </a>

                    <a href="{{ route('banco-dentes.relatorios.excel.dentes', request()->query()) }}"
                       class="btn btn-primary"
                       style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">
                        <i class="fas fa-tooth mr-1"></i>
                        Excel por dente
                    </a>

                </div>

            </div>

        </div>

        <form method="GET" action="{{ route('banco-dentes.relatorios.index') }}">

            <div class="card-body" style="background-color: #f8fafc; padding: 16px;">

                <div class="row">

                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="idunidade" style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">Unidade</label>
                            <select name="idunidade" id="idunidade"
                                    class="form-control"
                                    style="font-size: 12px; height: 38px; border-radius: 6px; border-color: #dbe4ee;">
                                <option value="">Todas as unidades</option>
                                @foreach($unidades as $unidade)
                                    <option value="{{ $unidade->idunidade }}"
                                        {{ request('idunidade') == $unidade->idunidade ? 'selected' : '' }}>
                                        {{ $unidade->unidade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-2">
                        <div class="form-group">
                            <label for="data_inicial" style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">Data inicial</label>
                            <input type="date" name="data_inicial" id="data_inicial"
                                   value="{{ request('data_inicial') }}"
                                   class="form-control"
                                   style="font-size: 12px; height: 38px; border-radius: 6px; border-color: #dbe4ee;">
                        </div>
                    </div>

                    <div class="col-12 col-md-2">
                        <div class="form-group">
                            <label for="data_final" style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">Data final</label>
                            <input type="date" name="data_final" id="data_final"
                                   value="{{ request('data_final') }}"
                                   class="form-control"
                                   style="font-size: 12px; height: 38px; border-radius: 6px; border-color: #dbe4ee;">
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="codigo_rastreabilidade" style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">Código de rastreabilidade</label>
                            <input type="text" name="codigo_rastreabilidade"
                                   id="codigo_rastreabilidade"
                                   value="{{ request('codigo_rastreabilidade') }}"
                                   class="form-control"
                                   style="font-size: 12px; height: 38px; border-radius: 6px; border-color: #dbe4ee;"
                                   placeholder="Digite o código">
                        </div>
                    </div>

                    <div class="col-12 col-md-2">
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 30px;">

                            <button type="submit" class="btn btn-primary" style="font-size: 12px; height: 36px; border-radius: 6px; flex: 1; display: inline-flex; align-items: center; justify-content: center; min-width: 100px;">
                                <i class="fas fa-search mr-1"></i>
                                Pesquisar
                            </button>

                            <a href="{{ route('banco-dentes.relatorios.index') }}"
                               class="btn btn-secondary"
                               style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; min-width: 85px;"
                               title="Limpar filtros">
                                <i class="fas fa-eraser mr-1"></i>
                                Limpar
                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

    {{-- KPIs --}}
    <div class="row" style="margin-bottom: 12px;">

        <div class="col-12 col-sm-6 col-xl-3" style="margin-bottom: 8px;">
            <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; border-left: 4px solid #0d6efd; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 0;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px;">Registros</span>
                        <strong style="font-size: 24px; color: #172554;">{{ $totalRegistros }}</strong>
                    </div>
                    <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: #eff6ff; color: #0d6efd; font-size: 18px;">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" style="margin-bottom: 8px;">
            <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; border-left: 4px solid #16a34a; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 0;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px;">Unidades</span>
                        <strong style="font-size: 24px; color: #172554;">{{ $totalUnidades }}</strong>
                    </div>
                    <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: #ecfdf5; color: #16a34a; font-size: 18px;">
                        <i class="fas fa-hospital"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" style="margin-bottom: 8px;">
            <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; border-left: 4px solid #0891b2; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 0;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px;">Com TCLE</span>
                        <strong style="font-size: 24px; color: #172554;">{{ $totalComTCLE }}</strong>
                    </div>
                    <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: #ecfeff; color: #0891b2; font-size: 18px;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3" style="margin-bottom: 8px;">
            <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; border-left: 4px solid #d97706; padding: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 0;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px;">Registros com odontograma</span>
                        <strong style="font-size: 24px; color: #172554;">{{ $totalDentes }}</strong>
                    </div>
                    <div style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: #fffbeb; color: #d97706; font-size: 18px;">
                        <i class="fas fa-tooth"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabela de Registros --}}
    <div class="card" style="border: 1px solid #dbe4ee; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.05);">

        <div class="card-header bg-white" style="border-bottom: 1px solid #dbe4ee; padding: 12px 16px;">

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                
                <div style="display: flex; align-items: center; gap: 8px;">
                    <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin: 0;">
                        <i class="fas fa-list mr-1 text-primary"></i>
                        Registros
                    </h3>
                    <span class="badge badge-primary" style="font-size: 11px; padding: 4px 8px; background-color: #0d6efd; color: #fff; border-radius: 4px;">
                        {{ $registros->total() }}
                    </span>
                </div>

                <span style="color: #64748b; font-size: 11px; font-weight: 600;">
                    Exibindo {{ $registros->firstItem() ?? 0 }} a {{ $registros->lastItem() ?? 0 }}
                    de {{ $registros->total() }} registros
                </span>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover table-striped mb-0" style="font-size: 12px;">

                    <thead>
                        <tr style="background-color: #f8fafc;">
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Código</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Unidade</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Paciente</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Data</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Permanentes</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Decíduos</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Supranumerários</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle; text-align: center;">TCLE</th>
                            <th style="font-size: 11.5px; font-weight: 700; color: #334155; border-bottom: 1px solid #dbe4ee; padding: 10px 12px; vertical-align: middle;">Observações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($registros as $registro)

                            <tr style="border-top: 1px solid #f1f5f9;">

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    <strong style="color: #1e293b;">{{ $registro->codigo_rastreabilidade }}</strong>
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    {{ optional($unidades->firstWhere('idunidade', $registro->idunidade))->unidade ?? $registro->idunidade }}
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    {{ optional($registro->paciente)->paciente ?? '-' }}
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    {{ optional($registro->data_extracao)->format('d/m/Y') ?? '-' }}
                                </td>

                                @php
                                    $textoOdontograma = (string) ($registro->dentes_extraidos ?? '');
                                    $dentesPermanentes = [];
                                    $dentesDeciduos = [];
                                    $supranumerarios = [];

                                    if (preg_match('/Permanentes:\\s*([^|]*)/iu', $textoOdontograma, $matchPermanentes)) {
                                        $dentesPermanentes = array_values(array_filter(array_map('trim', explode(',', trim($matchPermanentes[1]))), function ($valor) {
                                            return $valor !== '' && $valor !== '-';
                                        }));
                                    }

                                    if (preg_match('/Dec[ií]duos:\\s*([^|]*)/iu', $textoOdontograma, $matchDeciduos)) {
                                        $dentesDeciduos = array_values(array_filter(array_map('trim', explode(',', trim($matchDeciduos[1]))), function ($valor) {
                                            return $valor !== '' && $valor !== '-';
                                        }));
                                    }

                                    if (preg_match('/Supranumer[aá]rios:\\s*([^|]*)/iu', $textoOdontograma, $matchSupranumerarios)) {
                                        preg_match_all('/Q([1-4])\\s*=\\s*(\\d+)/iu', $matchSupranumerarios[1], $matchesSupranumerarios, PREG_SET_ORDER);
                                        foreach ($matchesSupranumerarios as $itemSupranumerario) {
                                            $supranumerarios[(int) $itemSupranumerario[1]] = (int) $itemSupranumerario[2];
                                        }
                                    }

                                    $totalSupranumerarios = array_sum($supranumerarios);
                                @endphp

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    {{ $dentesPermanentes ? implode(', ', $dentesPermanentes) : '-' }}
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    {{ $dentesDeciduos ? implode(', ', $dentesDeciduos) : '-' }}
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    @if($totalSupranumerarios > 0)
                                        <small style="font-size: 11px;">
                                            Q1: {{ $supranumerarios[1] ?? 0 }} |
                                            Q2: {{ $supranumerarios[2] ?? 0 }} |
                                            Q3: {{ $supranumerarios[3] ?? 0 }} |
                                            Q4: {{ $supranumerarios[4] ?? 0 }}
                                            <strong>({{ $totalSupranumerarios }})</strong>
                                        </small>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle; text-align: center;">

                                    @if($registro->tcle_pep)
                                        <span style="display: inline-flex; align-items: center; justify-content: center; min-height: 24px; min-width: 42px; padding: 4px 9px; border-radius: 5px; font-size: 11px; font-weight: 700; background-color: #dcfce7; color: #166534;">
                                            SIM
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; justify-content: center; min-height: 24px; min-width: 42px; padding: 4px 9px; border-radius: 5px; font-size: 11px; font-weight: 700; background-color: #e2e8f0; color: #475569;">
                                            NÃO
                                        </span>
                                    @endif

                                </td>

                                <td style="padding: 10px 12px; vertical-align: middle;">
                                    <span title="{{ $registro->observacoes ?? '' }}">
                                        {{ $registro->observacoes ? \Illuminate\Support\Str::limit($registro->observacoes, 50, '...') : '-' }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" style="padding: 40px 20px; text-align: center; color: #64748b;">
                                    <i class="fas fa-inbox" style="font-size: 24px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                    <span style="font-size: 12px;">Nenhum registro encontrado.</span>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($registros->hasPages())

            <div class="card-footer bg-white" style="border-top: 1px solid #dbe4ee; padding: 12px 16px; display: flex; justify-content: flex-end;">
                {{ $registros->links() }}
            </div>

        @endif

    </div>

@stop

@section('css')

<style>
    * {
        box-sizing: border-box;
    }

    body {
        background-color: #f8fafc;
    }

    .content-wrapper {
        background-color: #f8fafc;
    }

    .content {
        padding: 0 18px 18px;
    }

    .card {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        border: 1px solid #dbe4ee;
        border-radius: 8px;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #dbe4ee;
        padding: 12px 16px;
    }

    .card-body {
        padding: 16px;
    }

    .card-footer {
        border-top: 1px solid #dbe4ee;
        background-color: #fff;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
    }

    .form-control {
        display: block;
        width: 100%;
        height: 38px;
        padding: 7px 10px;
        color: #1e293b;
        background: #fff;
        border: 1px solid #dbe4ee;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.4;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        color: #1e293b;
    }

    .table {
        margin-bottom: 0;
        font-size: 12px;
    }

    .table thead th {
        white-space: nowrap;
        vertical-align: middle;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-primary {
        background-color: #0d6efd;
        color: #fff;
    }

    .btn {
        border-radius: 6px;
        font-weight: 700;
        border: none;
        transition: all 0.2s ease;
        cursor: pointer;
        font-size: 12px;
        height: 36px;
        padding: 7px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #0d6efd;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
        color: #fff;
    }

    .btn-secondary {
        background-color: #64748b;
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: #475569;
        color: #fff;
    }

    .btn-success {
        background-color: #16a34a;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #15803d;
        color: #fff;
    }

    .text-primary {
        color: #0d6efd !important;
    }

    .row {
        margin-left: -12px;
        margin-right: -12px;
    }

    .col-12, .col-md-2, .col-md-3 {
        padding-left: 12px;
        padding-right: 12px;
    }

    .d-flex {
        display: flex;
    }

    .justify-content-between {
        justify-content: space-between;
    }

    .align-items-center {
        align-items: center;
    }

    .flex-wrap {
        flex-wrap: wrap;
    }

    .mr-1 {
        margin-right: 4px;
    }

    .mr-2 {
        margin-right: 8px;
    }

    .mb-0 {
        margin-bottom: 0;
    }

    .mb-1 {
        margin-bottom: 4px;
    }

    .gap-12 {
        gap: 12px;
    }

    .p-0 {
        padding: 0;
    }

    @media (max-width: 767.98px) {
        .content {
            padding: 0 12px 12px;
        }

        .card {
            border-radius: 6px;
        }

        .table {
            font-size: 11px;
        }

        .table thead th {
            padding: 8px 6px;
            font-size: 10.5px;
        }

        .table tbody td {
            padding: 8px 6px;
            font-size: 11px;
        }

        .btn {
            font-size: 11px;
            padding: 6px 10px;
            height: auto;
        }

        .form-control {
            height: auto;
            min-height: 36px;
        }

        .row {
            margin-left: -8px;
            margin-right: -8px;
        }

        .col-12, .col-md-2, .col-md-3 {
            padding-left: 8px;
            padding-right: 8px;
        }
    }
</style>

@stop