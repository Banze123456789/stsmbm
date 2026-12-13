@extends('adminlte::page')

@section('title', 'Reserva de Salas')

@section('content_header')
    <div class="reserva-page-header">

        <div class="reserva-title-area">
            <div class="reserva-title-icon">
                <i class="fas fa-door-open"></i>
            </div>

            <div>
                <h1>Reserva de Salas</h1>
                <small>Gerencie suas solicitações de reserva de salas</small>
            </div>
        </div>

        <div class="reserva-header-actions">

            {{-- <a href="{{ route('reserva-salas.create') }}"
               class="btn btn-primary btn-nova-solicitacao">
                <i class="fas fa-plus mr-1"></i>
                Nova Solicitação
            </a> --}}

            <a href="{{ url('/reserva-salas/central') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>

        </div>

    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @php
        $totalSolicitacoes = $solicitacoes->count();
        $totalAgendadas = $solicitacoes->where('status', 'agendado')->count();
        $totalPreSolicitadas = $solicitacoes->where('status', 'pre_solicitada')->count();
        $totalCanceladas = $solicitacoes->where('status', 'cancelada')->count();
    @endphp

    <div class="reserva-resumo">

        <div class="reserva-resumo-card resumo-total">
            <div class="resumo-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div class="resumo-conteudo">
                <span>Total de Solicitações</span>
                <strong>{{ $totalSolicitacoes }}</strong>
                <small>Todas as solicitações</small>
            </div>
        </div>

        <div class="reserva-resumo-card resumo-agendadas">
            <div class="resumo-icon">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="resumo-conteudo">
                <span>Agendadas</span>
                <strong>{{ $totalAgendadas }}</strong>
                <small>
                    {{ $totalSolicitacoes > 0 ? round(($totalAgendadas / $totalSolicitacoes) * 100) : 0 }}% do total
                </small>
            </div>
        </div>

        <div class="reserva-resumo-card resumo-pendentes">
            <div class="resumo-icon">
                <i class="fas fa-clock"></i>
            </div>

            <div class="resumo-conteudo">
                <span>Pré-solicitadas</span>
                <strong>{{ $totalPreSolicitadas }}</strong>
                <small>
                    {{ $totalSolicitacoes > 0 ? round(($totalPreSolicitadas / $totalSolicitacoes) * 100) : 0 }}% do total
                </small>
            </div>
        </div>

        <div class="reserva-resumo-card resumo-canceladas">
            <div class="resumo-icon">
                <i class="fas fa-times-circle"></i>
            </div>

            <div class="resumo-conteudo">
                <span>Canceladas</span>
                <strong>{{ $totalCanceladas }}</strong>
                <small>
                    {{ $totalSolicitacoes > 0 ? round(($totalCanceladas / $totalSolicitacoes) * 100) : 0 }}% do total
                </small>
            </div>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                Minhas Solicitações
            </h3>

            <div class="card-tools">
                <a href="{{ route('reserva-salas.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i>
                    Nova Solicitação
                </a>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table id="tabelaSolicitacoes"
                       class="table table-bordered table-hover w-100">

                    <thead>
                        <tr>
                            <th>Data da Reunião</th>
                            <th>Horário</th>
                            <th>Local</th>
                            <th>Tema</th>
                            <th>Responsável</th>
                            <th>Status</th>
                            <th style="width: 80px;">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($solicitacoes as $solicitacao)

                            <tr>

                                <td>
                                    {{ $solicitacao->data_reuniao->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ substr($solicitacao->hora_inicio, 0, 5) }}
                                    às
                                    {{ substr($solicitacao->hora_fim, 0, 5) }}
                                </td>

                                <td>
                                    @if($solicitacao->local === 'sala_terreo')
                                        Sala de Reunião Térreo
                                    @elseif($solicitacao->local === 'sala_primeiro_andar')
                                        Sala de Reunião 1ª Andar
                                    @elseif($solicitacao->local === 'sala_cta')
                                        Sala de Reunião CTA
                                    @elseif($solicitacao->local === 'sala_alinhamento_interno_cta')
                                        Sala de Alinhamento Interno - CTA
                                    @elseif($solicitacao->local === 'sala_area_tecnica')
                                        Sala Área Técnica
                                    @elseif($solicitacao->local === 'externo')
                                        {{ $solicitacao->local_externo }}
                                    @else
                                        {{ $solicitacao->local }}
                                    @endif
                                </td>

                                <td>
                                    {{ $solicitacao->tema_reuniao }}
                                </td>

                                <td>
                                    {{ $solicitacao->responsavel_reuniao }}
                                </td>

                                <td>

                                    @if($solicitacao->status === 'pre_solicitada')

                                        <span class="badge badge-warning">
                                            Pré-solicitada
                                        </span>

                                    @elseif($solicitacao->status === 'agendado')

                                        <span class="badge badge-success">
                                            Agendada
                                        </span>

                                    @elseif($solicitacao->status === 'cancelada')

                                        <span class="badge badge-danger">
                                            Cancelada
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $solicitacao->status }}
                                        </span>

                                    @endif

                                </td>

                                <td class="text-center">

                                    <a href="{{ route('reserva-salas.show', $solicitacao->id) }}"
                                       class="btn btn-sm btn-info"
                                       title="Visualizar / Editar">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Nenhuma solicitação encontrada.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop

@section('css')
<style>
/* =========================================================
   RESERVA DE SALAS — VISUAL FINAL
   Somente layout/CSS + cards de resumo.
   Sem área de filtros.
   ========================================================= */

.content-wrapper {
    background: #f3f7fb;
}

.content {
    padding-left: 20px;
    padding-right: 20px;
}

/* =========================================================
   CABEÇALHO
   ========================================================= */

.content-header {
    background: #fff;
    border-bottom: 1px solid #dce6ef;
    padding: 14px 20px;
    margin-bottom: 15px;
}

.reserva-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.reserva-title-area {
    display: flex;
    align-items: center;
    gap: 11px;
}

.reserva-title-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f2ff;
    color: #087df0;
    font-size: 1.3rem;
}

.reserva-title-area h1 {
    margin: 0;
    color: #102a56;
    font-size: 1.48rem;
    font-weight: 700;
    line-height: 1.2;
}

.reserva-title-area small {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: .76rem;
}

.reserva-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.reserva-header-actions .btn {
    min-height: 38px;
    border-radius: 6px;
    padding: 8px 13px;
    font-size: .77rem;
    font-weight: 700;
}

.btn-nova-solicitacao {
    box-shadow: 0 3px 8px rgba(8,125,240,.18);
}

/* =========================================================
   RESUMO
   ========================================================= */

.reserva-resumo {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}

.reserva-resumo-card {
    min-height: 82px;
    display: flex;
    align-items: center;
    padding: 12px 14px;
    background: #fff;
    border: 1px solid #dce5ef;
    border-radius: 8px;
    box-shadow: 0 3px 11px rgba(20,45,75,.055);
}

.resumo-icon {
    width: 47px;
    height: 47px;
    flex: 0 0 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    border-radius: 7px;
    color: #fff;
    font-size: 1.15rem;
}

.resumo-conteudo {
    min-width: 0;
}

.resumo-conteudo span {
    display: block;
    color: #1e3553;
    font-size: .72rem;
    font-weight: 700;
    line-height: 1.2;
}

.resumo-conteudo strong {
    display: block;
    color: #111f38;
    font-size: 1.55rem;
    line-height: 1.1;
    margin-top: 3px;
}

.resumo-conteudo small {
    display: block;
    color: #718096;
    font-size: .65rem;
    margin-top: 3px;
}

.resumo-total .resumo-icon {
    background: #087df0;
}

.resumo-agendadas .resumo-icon {
    background: #16a34a;
}

.resumo-pendentes .resumo-icon {
    background: #f5b301;
    color: #332500;
}

.resumo-canceladas .resumo-icon {
    background: #dc3545;
}

/* =========================================================
   CARD DA LISTA
   ========================================================= */

.content > .card {
    border: 1px solid #d7e1eb !important;
    border-radius: 9px !important;
    background: #fff;
    box-shadow: 0 3px 13px rgba(20,45,75,.065) !important;
    overflow: hidden;
    margin-bottom: 16px;
}

.content > .card > .card-header {
    min-height: 50px;
    padding: 9px 14px !important;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #087df0 !important;
    color: #fff !important;
    border: 0 !important;
}

.content > .card > .card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    font-size: .94rem;
    font-weight: 700;
}

.content > .card > .card-header .card-title i {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.15);
}

.content > .card > .card-header .card-tools .btn {
    min-height: 34px;
    border-radius: 5px;
    padding: 6px 10px;
    font-size: .72rem;
    font-weight: 700;
    background: #fff;
    border-color: #fff;
    color: #087df0;
}

.content > .card > .card-header .card-tools .btn:hover {
    background: #eaf4ff;
}

/* =========================================================
   TABELA
   ========================================================= */

#tabelaSolicitacoes {
    width: 100% !important;
    border: 1px solid #d8e2ec;
    border-collapse: separate;
    border-spacing: 0;
}

#tabelaSolicitacoes thead th {
    background: #edf3f8 !important;
    color: #243b5a !important;
    border-color: #d4dfe9 !important;
    font-size: .73rem;
    font-weight: 700;
    white-space: nowrap;
    padding: 10px 8px;
    vertical-align: middle;
}

#tabelaSolicitacoes tbody td {
    color: #405a76;
    background: #fff;
    border-color: #e0e7ef !important;
    font-size: .76rem;
    padding: 11px 8px;
    vertical-align: middle;
}

#tabelaSolicitacoes tbody tr:nth-child(even) td {
    background: #fbfcfd;
}

#tabelaSolicitacoes tbody tr:hover td {
    background: #f0f7ff;
}

#tabelaSolicitacoes .badge {
    display: inline-block;
    border-radius: 5px;
    padding: 5px 7px;
    font-size: .67rem;
    font-weight: 700;
    line-height: 1.15;
}

#tabelaSolicitacoes .badge-success {
    background: #16a34a;
}

#tabelaSolicitacoes .badge-warning {
    background: #f5b301;
    color: #332500;
}

#tabelaSolicitacoes .badge-danger {
    background: #dc3545;
}

#tabelaSolicitacoes .badge-secondary {
    background: #64748b;
}

#tabelaSolicitacoes tbody td:last-child {
    min-width: 72px;
    text-align: center;
}

#tabelaSolicitacoes tbody td:last-child .btn {
    width: 36px;
    height: 34px;
    min-height: 34px;
    padding: 5px;
    border-radius: 6px;
}

/* =========================================================
   DATATABLES
   ========================================================= */

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 10px;
    color: #475569;
    font-size: .72rem;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #cbd6e2 !important;
    border-radius: 5px !important;
    min-height: 32px;
    box-shadow: none !important;
}

.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #1687ef !important;
    outline: none;
}

.dataTables_wrapper .dataTables_info {
    color: #64748b;
    font-size: .72rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 5px !important;
    border: 1px solid #d6e0ea !important;
    background: #fff !important;
    color: #36506f !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #087df0 !important;
    color: #fff !important;
    border-color: #087df0 !important;
}

/* =========================================================
   RESPONSIVO
   ========================================================= */

@media (max-width: 992px) {
    .reserva-resumo {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {

    .content {
        padding-left: 10px;
        padding-right: 10px;
    }

    .content-header {
        padding: 12px 10px;
    }

    .reserva-page-header {
        display: block;
    }

    .reserva-title-area h1 {
        font-size: 1.25rem;
    }

    .reserva-title-area small {
        font-size: .70rem;
    }

    .reserva-header-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
        margin-top: 10px;
    }

    .reserva-header-actions .btn {
        width: 100%;
    }

    .reserva-resumo {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .reserva-resumo-card {
        min-height: 72px;
        padding: 9px;
    }

    .resumo-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        margin-right: 8px;
    }

    .resumo-conteudo strong {
        font-size: 1.2rem;
    }

    .content > .card > .card-header {
        min-height: 46px;
        padding: 8px 11px !important;
    }

    .content > .card > .card-body {
        padding: 12px !important;
    }

    #tabelaSolicitacoes {
        min-width: 760px;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}

@media (max-width: 480px) {

    .reserva-title-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        font-size: 1.05rem;
    }

    .reserva-title-area h1 {
        font-size: 1.12rem;
    }

    .reserva-header-actions {
        grid-template-columns: 1fr;
    }

    .reserva-resumo {
        grid-template-columns: 1fr;
    }

    #tabelaSolicitacoes {
        min-width: 720px;
    }
}
</style>
@stop

@section('js')
    <script>
        $(document).ready(function () {

            if ($('#tabelaSolicitacoes').length) {

                $('#tabelaSolicitacoes').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    order: [[0, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });

            }

        });
    </script>
@stop
