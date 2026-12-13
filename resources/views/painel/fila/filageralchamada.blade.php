@extends('adminlte::page')

@section('title', 'Fila Agrupada')

@section('content_header')

<div class="fila-header">

    <div class="fila-header-info">

        <div class="fila-title">
            <i class="fas fa-users"></i>
            <div>
                <h1>Fila Agrupada</h1>
                <span>Histórico de atendimentos por paciente</span>
            </div>
        </div>

    </div>

    <a href="{{ url('/painel-central') }}" class="btn fila-btn-voltar">
        <i class="fas fa-arrow-left"></i>
        Voltar 
    </a>

</div>

@stop


@section('content')

<div class="container-fluid fila-page">

    @php
        $dadosAgrupados = is_iterable($dados ?? null) ? $dados : [];

        $totalPacientes = 0;
        $totalHistoricos = 0;
        $pacientesChamados = 0;
        $pacientesFinalizados = 0;

        foreach ($dadosAgrupados as $historicoPaciente) {
            $totalPacientes++;
            $temChamado = false;
            $temFinalizado = false;

            if (is_iterable($historicoPaciente)) {
                foreach ($historicoPaciente as $registroHistorico) {
                    $totalHistoricos++;

                    if (($registroHistorico->status ?? null) === 'CHAMADO') {
                        $temChamado = true;
                    }

                    if (($registroHistorico->status ?? null) === 'FINALIZADO') {
                        $temFinalizado = true;
                    }
                }
            }

            if ($temChamado) {
                $pacientesChamados++;
            }

            if ($temFinalizado) {
                $pacientesFinalizados++;
            }
        }

        $mediaHistoricoPaciente = $totalPacientes > 0
            ? number_format($totalHistoricos / $totalPacientes, 1, ',', '.')
            : '0,0';
    @endphp

    <div class="fila-total fila-summary">

        <div class="fila-summary-item summary-primary">
            <div class="fila-summary-icon">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span>Pacientes</span>
                <strong>{{ $totalPacientes }}</strong>
                <small>na fila agrupada</small>
            </div>
        </div>

        <div class="fila-summary-item">
            <div class="fila-summary-icon summary-blue">
                <i class="fas fa-history"></i>
            </div>
            <div>
                <span>Movimentações</span>
                <strong>{{ $totalHistoricos }}</strong>
                <small>registros do histórico</small>
            </div>
        </div>

        <div class="fila-summary-item">
            <div class="fila-summary-icon summary-orange">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div>
                <span>Com chamado</span>
                <strong>{{ $pacientesChamados }}</strong>
                <small>pacientes com chamada</small>
            </div>
        </div>

        <div class="fila-summary-item">
            <div class="fila-summary-icon summary-green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <span>Finalizados</span>
                <strong>{{ $pacientesFinalizados }}</strong>
                <small>pacientes com finalização</small>
            </div>
        </div>

        <div class="fila-summary-extra">
            <i class="far fa-chart-bar"></i>
            <span>
                <small>Média</small>
                <strong>{{ $mediaHistoricoPaciente }}</strong>
                <small>movimentações/paciente</small>
            </span>
        </div>

    </div>



    {{-- FILTROS --}}

    <div class="fila-filtros">

        <div class="fila-filtro-pesquisa">
            <label for="filtroFilaAgrupada">
                <i class="fas fa-search"></i>
                Pesquisar
            </label>

            <div class="fila-search-box">
                <input
                    type="text"
                    id="filtroFilaAgrupada"
                    class="form-control"
                    placeholder="Buscar paciente, setor ou profissional..."
                    autocomplete="off"
                >

                <button type="button" id="limparFiltroFilaAgrupada" class="fila-search-clear" title="Limpar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="fila-filtro-info">
            <span id="resultadoFiltroFilaAgrupada">
                {{ count($dados) }} paciente(s)
            </span>
        </div>

    </div>

    <div class="fila-paginacao-topo">

        <div class="fila-paginacao-registros">
            <label for="quantidadeFilaAgrupada">
                Exibir
                <select id="quantidadeFilaAgrupada">
                    <option value="10">10</option>
                    <option value="25" selected>25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">Todos</option>
                </select>
                resultados por página
            </label>
        </div>

    </div>


    <div id="listaFilaAgrupada">

    {{-- PACIENTES --}}

    @foreach($dados as $paciente => $historico)

        <div class="paciente-card" data-filtro-paciente>


            {{-- CABEÇALHO DO PACIENTE --}}

            <div class="paciente-header">

                <div class="paciente-header-left">

                    <div class="paciente-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="paciente-nome-wrapper">

                        <span class="paciente-label">
                            Paciente:
                        </span>

                        <span class="paciente-nome">
                            {{ $paciente }}
                        </span>

                    </div>

                </div>


                <div class="paciente-header-right">

                    <span class="registros-badge">
                        {{ count($historico) }}
                        {{ count($historico) == 1 ? 'registro' : 'registros' }}
                    </span>

                    <i class="fas fa-chevron-up paciente-chevron"></i>

                </div>

            </div>



            {{-- HISTÓRICO --}}

            <div class="paciente-body">

                <div class="table-responsive">

                    <table class="table paciente-table">

                        <thead>

                            <tr>

                                <th>
                                    Setor
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Profissional
                                </th>

                                <th>
                                    <i class="far fa-clock"></i>
                                    Entrada
                                </th>

                                <th>
                                    <i class="fas fa-phone-alt"></i>
                                    Última Chamada
                                </th>

                                <th>
                                    <i class="fas fa-history"></i>
                                    Movimentação
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($historico as $item)

                            <tr>

                                <td>
                                    <span class="setor-text">
                                        {{ $item->setor }}
                                    </span>
                                </td>


                                <td>

                                    @if($item->status == 'AGUARDANDO')

                                        <span class="status-badge status-aguardando">
                                            <i class="fas fa-hourglass-half"></i>
                                            Aguardando
                                        </span>

                                    @elseif($item->status == 'CHAMADO')

                                        <span class="status-badge status-chamado">
                                            <i class="fas fa-bullhorn"></i>
                                            Chamado
                                        </span>

                                    @elseif($item->status == 'FINALIZADO')

                                        <span class="status-badge status-finalizado">
                                            <i class="fas fa-check-circle"></i>
                                            Finalizado
                                        </span>

                                    @else

                                        <span class="status-badge status-outro">
                                            <i class="fas fa-circle"></i>
                                            {{ $item->status }}
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <span class="profissional-text">
                                        {{ $item->profissional ?? '-' }}
                                    </span>

                                </td>


                                <td>

                                    <span class="data-text">
                                        {{ \Carbon\Carbon::parse($item->entrada)->format('d/m/Y H:i') }}
                                    </span>

                                </td>


                                <td>

                                    @if($item->chamado_em)

                                        <span class="data-text">
                                            {{ \Carbon\Carbon::parse($item->chamado_em)->format('d/m/Y H:i') }}
                                        </span>

                                    @else

                                        <span class="sem-data">
                                            -
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <span class="data-text">
                                        {{ \Carbon\Carbon::parse($item->movimentacao_em)->format('d/m/Y H:i') }}
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    @endforeach

    </div>

    <div class="fila-paginacao-bottom">

        <div id="infoPaginacaoFilaAgrupada" class="fila-paginacao-info"></div>

        <div id="paginacaoFilaAgrupada" class="fila-paginacao-botoes"></div>

    </div>


</div>

@stop



@section('css')

<style>

/* =========================================================
   BASE
========================================================= */

.content-wrapper {
    background: #f4f8fc !important;
}

.content-header {
    padding: 20px 24px 8px !important;
}

.fila-page {
    padding: 4px 24px 30px;
    color: #182b49;
}


/* =========================================================
   CABEÇALHO
========================================================= */

.fila-header {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.fila-title {
    display: flex;
    align-items: center;
    gap: 16px;
}

.fila-title > i {
    color: #087fe5;
    font-size: 48px;
}

.fila-title h1 {
    margin: 0;
    color: #102d59;
    font-size: 32px;
    font-weight: 800;
    line-height: 1.1;
}

.fila-title span {
    display: block;
    margin-top: 5px;
    color: #536b87;
    font-size: 15px;
    font-weight: 400;
}

.fila-btn-voltar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 46px;
    padding: 0 20px;
    border: 1px solid #bfd7f4;
    border-radius: 10px;
    background: #ffffff;
    color: #294c78 !important;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(30, 91, 145, .08);
    white-space: nowrap;
}

.fila-btn-voltar:hover {
    background: #f5faff;
    border-color: #9ec6ef;
    color: #126fc4 !important;
}


/* =========================================================
   TOTAL
========================================================= */

.fila-total {
    min-height: 112px;
    margin: 18px 0 20px;
    padding: 18px 26px;
    display: flex;
    align-items: center;
    gap: 22px;
    border: 1px solid #b8dbff;
    border-radius: 13px;
    background: linear-gradient(100deg, #e9f5ff 0%, #f5faff 100%);
    box-shadow: 0 4px 14px rgba(22, 104, 173, .08);
}

.fila-total-icon {
    width: 76px;
    height: 76px;
    flex: 0 0 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #d6ebff;
    color: #087fe5;
    font-size: 34px;
}

.fila-total-number {
    min-width: 195px;
}

.fila-total-label {
    display: block;
    color: #087fe5;
    font-size: 16px;
    font-weight: 600;
}

.fila-total-number strong {
    display: block;
    margin-top: 1px;
    color: #0876d1;
    font-size: 38px;
    line-height: 1;
}

.fila-total-divider {
    width: 1px;
    height: 55px;
    background: #b8d8f5;
}

.fila-total-description {
    flex: 1;
    color: #164d83;
    font-size: 15px;
    line-height: 1.4;
}

.fila-total-calendar {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #d6ebff;
    color: #087fe5;
    font-size: 22px;
}


/* =========================================================
   FILTROS
========================================================= */

.fila-filtros {
    margin-bottom: 18px;
    padding: 13px 16px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    border: 1px solid #dce8f4;
    border-radius: 10px;
    background: #ffffff;
    box-shadow: 0 3px 12px rgba(34, 92, 140, .06);
}

.fila-filtro-pesquisa {
    width: 100%;
    max-width: 430px;
}

.fila-filtro-pesquisa label {
    display: block;
    margin-bottom: 5px;
    color: #526b86;
    font-size: 12px;
    font-weight: 600;
}

.fila-filtro-pesquisa label i {
    margin-right: 5px;
    color: #087fe5;
}

.fila-search-box {
    position: relative;
}

.fila-search-box input {
    height: 38px;
    padding: 7px 38px 7px 12px;
    border: 1px solid #cbd9e7;
    border-radius: 7px;
    color: #243b55;
    font-size: 13px;
    box-shadow: none;
}

.fila-search-box input:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10);
}

.fila-search-clear {
    position: absolute;
    top: 50%;
    right: 5px;
    width: 28px;
    height: 28px;
    transform: translateY(-50%);
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: #91a0b0;
    cursor: pointer;
}

.fila-search-clear:hover {
    background: #eef5fb;
    color: #087fe5;
}

.fila-filtro-info {
    padding-bottom: 9px;
    color: #7a8da3;
    font-size: 12px;
    white-space: nowrap;
}


/* =========================================================
   CARD DO PACIENTE
========================================================= */

.paciente-card {
    margin-bottom: 22px;
    overflow: hidden;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(34, 92, 140, .09);
}

.paciente-header {
    min-height: 64px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(90deg, #0789df 0%, #0877ca 100%);
    color: #ffffff;
}

.paciente-header-left,
.paciente-header-right {
    display: flex;
    align-items: center;
}

.paciente-header-left {
    gap: 14px;
}

.paciente-header-right {
    gap: 15px;
}

.paciente-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, .18);
    font-size: 18px;
}

.paciente-nome-wrapper {
    display: flex;
    align-items: baseline;
    gap: 6px;
}

.paciente-label {
    font-size: 16px;
    font-weight: 400;
}

.paciente-nome {
    font-size: 20px;
    font-weight: 800;
}

.registros-badge {
    padding: 6px 13px;
    border-radius: 20px;
    background: rgba(255, 255, 255, .20);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.paciente-chevron {
    font-size: 15px;
}


/* =========================================================
   TABELA
========================================================= */

.paciente-body {
    padding: 10px 15px 16px;
}

.paciente-table {
    width: 100%;
    margin: 0 !important;
    border: 1px solid #dce8f4;
    border-radius: 9px;
    overflow: hidden;
    color: #172d4d;
    font-size: 14px;
}

.paciente-table thead th {
    padding: 12px 15px !important;
    border: 0 !important;
    border-right: 1px solid rgba(255, 255, 255, .15) !important;
    background: #294154;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

.paciente-table thead th i {
    margin-right: 5px;
}

.paciente-table tbody td {
    padding: 11px 15px !important;
    border-top: 1px solid #e3edf6 !important;
    border-right: 1px solid #e3edf6 !important;
    vertical-align: middle !important;
    white-space: nowrap;
}

.paciente-table tbody tr:nth-child(even) {
    background: #f8fbff;
}

.paciente-table tbody tr:hover {
    background: #eef7ff;
}

.setor-text {
    font-weight: 500;
}

.profissional-text {
    color: #263d5c;
    font-weight: 500;
}

.data-text {
    color: #263d5c;
}

.sem-data {
    color: #8393a5;
    font-weight: 600;
}


/* =========================================================
   STATUS
========================================================= */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.status-aguardando {
    background: #fff1d3;
    color: #ad6b00;
}

.status-chamado {
    background: #dceeff;
    color: #0879d6;
}

.status-finalizado {
    background: #d5f4e4;
    color: #18834a;
}

.status-outro {
    background: #e9edf2;
    color: #657485;
}


/* =========================================================
   PAGINAÇÃO
========================================================= */

.fila-paginacao-topo {
    display: flex;
    justify-content: flex-start;
    margin: 0 0 10px;
}

.fila-paginacao-registros {
    color: #526b86;
    font-size: 12px;
}

.fila-paginacao-registros label {
    margin: 0;
    font-weight: 500;
}

#quantidadeFilaAgrupada {
    height: 32px;
    margin: 0 5px;
    padding: 2px 25px 2px 8px;
    border: 1px solid #cbd9e7;
    border-radius: 6px;
    background: #fff;
    color: #34495e;
    font-size: 12px;
}

.fila-paginacao-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin: 4px 0 20px;
    padding: 10px 2px;
}

.fila-paginacao-info {
    color: #7a8da3;
    font-size: 12px;
}

.fila-paginacao-botoes {
    display: flex;
    align-items: center;
    gap: 4px;
}

.fila-pagina-btn {
    min-width: 31px;
    height: 31px;
    padding: 0 8px;
    border: 1px solid #d5e1ec;
    border-radius: 6px;
    background: #fff;
    color: #526b86;
    font-size: 12px;
    cursor: pointer;
}

.fila-pagina-btn:hover {
    background: #eef7ff;
    border-color: #a9cfee;
    color: #087fe5;
}

.fila-pagina-btn.ativo {
    background: #087fe5;
    border-color: #087fe5;
    color: #fff;
    font-weight: 700;
}

.fila-pagina-btn:disabled {
    opacity: .45;
    cursor: default;
}


/* =========================================================
   RESPONSIVO
========================================================= */

@media (max-width: 992px) {

    .fila-page {
        padding-left: 14px;
        padding-right: 14px;
    }

    .content-header {
        padding-left: 14px !important;
        padding-right: 14px !important;
    }

    .fila-total-description {
        font-size: 14px;
    }

}

@media (max-width: 768px) {

    .fila-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-title > i {
        font-size: 36px;
    }

    .fila-title h1 {
        font-size: 25px;
    }

    .fila-title span {
        font-size: 13px;
    }

    .fila-btn-voltar {
        width: 100%;
    }

    .fila-filtros {
        align-items: stretch;
        flex-direction: column;
        gap: 8px;
        padding: 11px;
    }

    .fila-filtro-pesquisa {
        max-width: none;
    }

    .fila-filtro-info {
        padding-bottom: 0;
    }

    .fila-paginacao-topo {
        width: 100%;
    }

    .fila-paginacao-bottom {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-paginacao-botoes {
        width: 100%;
        flex-wrap: wrap;
    }

    .fila-total {
        padding: 14px;
        gap: 13px;
        flex-wrap: wrap;
    }

    .fila-total-icon {
        width: 55px;
        height: 55px;
        flex-basis: 55px;
        font-size: 25px;
    }

    .fila-total-number {
        min-width: 120px;
    }

    .fila-total-label {
        font-size: 13px;
    }

    .fila-total-number strong {
        font-size: 30px;
    }

    .fila-total-divider {
        display: none;
    }

    .fila-total-description {
        width: 100%;
        flex-basis: 100%;
        padding-top: 4px;
        border-top: 1px solid #c6def4;
        font-size: 12px;
    }

    .fila-total-calendar {
        margin-left: auto;
    }

    .paciente-header {
        min-height: 58px;
        padding: 9px 12px;
    }

    .paciente-nome-wrapper {
        display: block;
    }

    .paciente-label {
        display: block;
        font-size: 12px;
        line-height: 1.1;
    }

    .paciente-nome {
        display: block;
        margin-top: 2px;
        font-size: 15px;
    }

    .paciente-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .registros-badge {
        padding: 5px 8px;
        font-size: 10px;
    }

    .paciente-chevron {
        display: none;
    }

    .paciente-body {
        padding: 7px;
    }

    .paciente-table {
        font-size: 12px;
    }

    .paciente-table thead th,
    .paciente-table tbody td {
        padding: 9px 10px !important;
    }

}


/* =========================================================
   MELHORIA VISUAL — FILA AGRUPADA
========================================================= */

.fila-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
    align-items: stretch;
    gap: 0;
    min-height: 0;
    margin: 10px 0 12px;
    padding: 0;
    border: 1px solid #e2eaf2;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(34, 92, 140, .06);
    overflow: hidden;
}

.fila-summary-item {
    min-height: 84px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-right: 1px solid #edf1f5;
    background: #fff;
}

.fila-summary-item > div:last-child {
    min-width: 0;
}

.fila-summary-item span {
    display: block;
    color: #708196;
    font-size: 10px;
    font-weight: 700;
}

.fila-summary-item strong {
    display: block;
    margin-top: 1px;
    color: #26384d;
    font-size: 23px;
    line-height: 1.1;
}

.fila-summary-item small {
    display: block;
    margin-top: 2px;
    color: #98a5b3;
    font-size: 9px;
}

.fila-summary-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #edf5ff;
    color: #087fe5;
    font-size: 15px;
}

.summary-blue {
    background: #eef4ff;
    color: #376fd1;
}

.summary-orange {
    background: #fff5df;
    color: #dc9800;
}

.summary-green {
    background: #eaf8ef;
    color: #23894a;
}

.fila-summary-extra {
    min-width: 132px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 12px;
    background: #f8fbfe;
    color: #6f8297;
}

.fila-summary-extra > i {
    color: #5d82a7;
    font-size: 14px;
}

.fila-summary-extra span {
    display: flex;
    flex-direction: column;
    line-height: 1.05;
}

.fila-summary-extra small {
    color: #8998a8;
    font-size: 8.5px;
}

.fila-summary-extra strong {
    margin: 2px 0;
    color: #294766;
    font-size: 18px;
}

.fila-header {
    gap: 12px;
}

.fila-title {
    gap: 10px;
}

.fila-title > i {
    font-size: 29px;
}

.fila-title h1 {
    font-size: 24px;
    font-weight: 700;
}

.fila-title span {
    margin-top: 2px;
    font-size: 12px;
}

.fila-btn-voltar {
    min-height: 36px;
    padding: 0 12px;
    gap: 6px;
    border-radius: 7px;
    font-size: 11px;
}

.fila-filtros {
    margin-bottom: 9px;
    padding: 9px 11px;
    border-radius: 8px;
}

.fila-filtro-pesquisa {
    max-width: 390px;
}

.fila-filtro-pesquisa label,
.fila-filtro-info,
.fila-paginacao-registros,
.fila-paginacao-info {
    font-size: 11px;
}

.fila-search-box input {
    height: 33px;
    font-size: 11px;
}

.paciente-card {
    margin-bottom: 11px;
    border-radius: 9px;
    box-shadow: 0 3px 13px rgba(34, 92, 140, .055);
}

.paciente-header {
    min-height: 51px;
    padding: 0 13px;
}

.paciente-header-left {
    gap: 9px;
}

.paciente-icon {
    width: 32px;
    height: 32px;
    font-size: 13px;
}

.paciente-label {
    font-size: 10px;
}

.paciente-nome {
    font-size: 14px;
}

.registros-badge {
    padding: 4px 8px;
    font-size: 10px;
}

.paciente-body {
    padding: 7px 9px 9px;
}

.paciente-table {
    font-size: 12px;
}

.paciente-table thead th {
    padding: 8px 9px !important;
    font-size: 10px;
}

.paciente-table tbody td {
    padding: 8px 9px !important;
}

.status-badge {
    padding: 4px 7px;
    border-radius: 6px;
    font-size: 10px;
}

.fila-paginacao-bottom {
    margin: 1px 0 14px;
    padding: 6px 0;
}

.fila-pagina-btn {
    min-width: 29px;
    height: 29px;
    border-radius: 6px;
    font-size: 10px;
}

@media (max-width: 1100px) {
    .fila-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .fila-summary-item:nth-child(2) {
        border-right: 0;
    }

    .fila-summary-extra {
        grid-column: 1 / -1;
        min-height: 52px;
        justify-content: flex-start;
        padding-left: 14px;
        border-top: 1px solid #edf1f5;
    }
}

@media (max-width: 768px) {
    .fila-summary {
        grid-template-columns: 1fr 1fr;
    }

    .fila-summary-item {
        min-height: 74px;
        padding: 10px;
    }

    .fila-summary-item:nth-child(odd) {
        border-right: 1px solid #edf1f5;
    }

    .fila-summary-item:nth-child(even) {
        border-right: 0;
    }

    .fila-summary-extra {
        grid-column: 1 / -1;
        min-height: 48px;
        border-top: 1px solid #edf1f5;
    }
}

@media (max-width: 480px) {
    .fila-summary {
        grid-template-columns: 1fr;
    }

    .fila-summary-item,
    .fila-summary-item:nth-child(odd),
    .fila-summary-item:nth-child(even) {
        border-right: 0;
        border-bottom: 1px solid #edf1f5;
    }

    .fila-summary-item:last-of-type {
        border-bottom: 0;
    }

    .fila-summary-extra {
        grid-column: auto;
        border-top: 0;
    }
}

/* =========================================================
   PADRÃO SIS20 — COMPACTO
========================================================= */

.content-header {
    padding: 10px 18px 5px !important;
}

.fila-page {
    padding: 2px 18px 20px;
}

.fila-header {
    gap: 12px;
}

.fila-title {
    gap: 10px;
}

.fila-title > i {
    font-size: 28px;
}

.fila-title h1 {
    font-size: 22px;
    font-weight: 700;
}

.fila-title span {
    margin-top: 2px;
    font-size: 11px;
}

.fila-btn-voltar {
    min-height: 34px;
    padding: 0 12px;
    gap: 6px;
    border-radius: 6px;
    font-size: 11px;
}

/* Total */
.fila-total {
    min-height: 72px;
    margin: 10px 0 12px;
    padding: 10px 15px;
    gap: 12px;
    border-radius: 8px;
}

.fila-total-icon {
    width: 46px;
    height: 46px;
    flex-basis: 46px;
    border-radius: 8px;
    font-size: 20px;
}

.fila-total-number {
    min-width: 130px;
}

.fila-total-label {
    font-size: 11px;
}

.fila-total-number strong {
    font-size: 26px;
}

.fila-total-divider {
    height: 38px;
}

.fila-total-description {
    font-size: 11px;
}

.fila-total-calendar {
    width: 38px;
    height: 38px;
    border-radius: 7px;
    font-size: 16px;
}

/* Filtro */
.fila-filtros {
    margin-bottom: 10px;
    padding: 9px 11px;
    gap: 12px;
    border-radius: 7px;
}

.fila-filtro-pesquisa {
    max-width: 360px;
}

.fila-filtro-pesquisa label {
    margin-bottom: 3px;
    font-size: 11px;
}

.fila-search-box input {
    height: 32px;
    padding: 5px 32px 5px 9px;
    border-radius: 5px;
    font-size: 11px;
}

.fila-search-clear {
    width: 24px;
    height: 24px;
}

.fila-filtro-info {
    padding-bottom: 7px;
    font-size: 11px;
}

/* Paginação superior */
.fila-paginacao-topo {
    margin: 0 0 7px;
}

.fila-paginacao-registros {
    font-size: 11px;
}

#quantidadeFilaAgrupada {
    height: 30px;
    font-size: 11px;
}

/* Paciente */
.paciente-card {
    margin-bottom: 12px;
    border-radius: 8px;
}

.paciente-header {
    min-height: 48px;
    padding: 0 12px;
}

.paciente-header-left {
    gap: 8px;
}

.paciente-header-right {
    gap: 8px;
}

.paciente-icon {
    width: 30px;
    height: 30px;
    font-size: 13px;
}

.paciente-nome-wrapper {
    gap: 4px;
}

.paciente-label {
    font-size: 11px;
}

.paciente-nome {
    font-size: 13px;
}

.registros-badge {
    padding: 4px 8px;
    font-size: 10px;
}

.paciente-chevron {
    font-size: 11px;
}

/* Tabela */
.paciente-body {
    padding: 6px 8px 8px;
}

.paciente-table {
    font-size: 11px;
}

.paciente-table thead th {
    padding: 8px 9px !important;
    font-size: 10px;
}

.paciente-table tbody td {
    padding: 7px 9px !important;
}

.status-badge {
    gap: 5px;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: 10px;
}

/* Paginação inferior */
.fila-paginacao-bottom {
    gap: 10px;
    margin: 2px 0 14px;
    padding: 7px 0;
}

.fila-paginacao-info {
    font-size: 11px;
}

.fila-paginacao-botoes {
    gap: 3px;
}

.fila-pagina-btn {
    min-width: 28px;
    height: 28px;
    padding: 0 6px;
    border-radius: 5px;
    font-size: 10px;
}

</style>

@stop


@section('js')

<script>
$(document).ready(function () {

    const $campo = $('#filtroFilaAgrupada');
    const $limpar = $('#limparFiltroFilaAgrupada');
    const $cards = $('[data-filtro-paciente]');
    const $contador = $('#resultadoFiltroFilaAgrupada');
    const $quantidade = $('#quantidadeFilaAgrupada');
    const $lista = $('#listaFilaAgrupada');
    const $paginacao = $('#paginacaoFilaAgrupada');
    const $info = $('#infoPaginacaoFilaAgrupada');

    let paginaAtual = 1;
    let tamanhoPagina = parseInt($quantidade.val(), 10);

    function cardsFiltrados() {

        const termo = $.trim($campo.val()).toLowerCase();
        const encontrados = [];

        $cards.each(function () {

            const $card = $(this);
            const texto = $card.text().toLowerCase();
            const encontrou = !termo || texto.indexOf(termo) !== -1;

            if (encontrou) {
                encontrados.push($card);
            }

            $card.hide();
        });

        return encontrados;
    }

    function desenharPaginacao(total, totalPaginas) {

        $paginacao.empty();

        if (total === 0 || totalPaginas <= 1) {
            return;
        }

        const $anterior = $('<button>', {
            type: 'button',
            class: 'fila-pagina-btn',
            text: '‹',
            title: 'Página anterior'
        });

        $anterior.prop('disabled', paginaAtual === 1);

        $anterior.on('click', function () {
            if (paginaAtual > 1) {
                paginaAtual--;
                renderizar();
            }
        });

        $paginacao.append($anterior);

        let inicio = Math.max(1, paginaAtual - 2);
        let fim = Math.min(totalPaginas, paginaAtual + 2);

        if (fim - inicio < 4) {

            if (inicio === 1) {
                fim = Math.min(totalPaginas, 5);
            } else if (fim === totalPaginas) {
                inicio = Math.max(1, totalPaginas - 4);
            }

        }

        for (let pagina = inicio; pagina <= fim; pagina++) {

            const $botao = $('<button>', {
                type: 'button',
                class: 'fila-pagina-btn' + (pagina === paginaAtual ? ' ativo' : ''),
                text: pagina
            });

            $botao.on('click', function () {
                paginaAtual = pagina;
                renderizar();
            });

            $paginacao.append($botao);
        }

        const $proxima = $('<button>', {
            type: 'button',
            class: 'fila-pagina-btn',
            text: '›',
            title: 'Próxima página'
        });

        $proxima.prop('disabled', paginaAtual === totalPaginas);

        $proxima.on('click', function () {
            if (paginaAtual < totalPaginas) {
                paginaAtual++;
                renderizar();
            }
        });

        $paginacao.append($proxima);
    }

    function renderizar() {

        const encontrados = cardsFiltrados();
        const total = encontrados.length;

        $contador.text(
            total + (total === 1 ? ' paciente' : ' pacientes')
        );

        if (tamanhoPagina === -1) {

            encontrados.forEach(function ($card) {
                $card.show();
            });

            $info.text(
                total === 0
                    ? 'Nenhum registro encontrado'
                    : 'Mostrando 1 a ' + total + ' de ' + total + ' pacientes'
            );

            $paginacao.empty();

            return;
        }

        const totalPaginas = Math.max(1, Math.ceil(total / tamanhoPagina));

        if (paginaAtual > totalPaginas) {
            paginaAtual = totalPaginas;
        }

        const inicio = (paginaAtual - 1) * tamanhoPagina;
        const fim = Math.min(inicio + tamanhoPagina, total);

        encontrados.forEach(function ($card, indice) {

            if (indice >= inicio && indice < fim) {
                $card.show();
            }

        });

        if (total === 0) {

            $info.text('Nenhum registro encontrado');

        } else {

            $info.text(
                'Mostrando ' +
                (inicio + 1) +
                ' a ' +
                fim +
                ' de ' +
                total +
                ' pacientes'
            );
        }

        desenharPaginacao(total, totalPaginas);
    }

    $campo.on('input', function () {
        paginaAtual = 1;
        renderizar();
    });

    $limpar.on('click', function () {
        $campo.val('');
        paginaAtual = 1;
        renderizar();
        $campo.focus();
    });

    $quantidade.on('change', function () {
        tamanhoPagina = parseInt($(this).val(), 10);
        paginaAtual = 1;
        renderizar();
    });

    renderizar();

});
</script>

@stop
