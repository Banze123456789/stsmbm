@extends('adminlte::page')

@section('title', 'Votações')

@section('content_header')

<div class="votacao-header">

    <div class="votacao-header-main">

        <div class="votacao-header-icon">

            <i class="fas fa-vote-yea"></i>

        </div>

        <div>

            <h1>Eventos de Votação</h1>

            <div class="votacao-header-subtitle">

                Gerencie os eventos de votação do sistema

            </div>

        </div>

    </div>

    <a href="{{ route('votacao-eventos.create') }}"

       class="btn btn-success votacao-btn-novo"

       data-toggle="tooltip"

       title="Criar novo evento de votação">

        <i class="fas fa-plus"></i>

        Novo Evento

    </a>

</div>

@stop

@section('content')

<div class="votacao-page">

    @if (session('success'))

        <div class="alert alert-success votacao-alert">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

        </div>

    @endif

    @if (session('error'))

        <div class="alert alert-danger votacao-alert">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif

    <div class="votacao-card">

        <div class="votacao-card-header">

            <div class="votacao-card-title-wrap">

                <div class="votacao-card-icon">

                    <i class="fas fa-list-ul"></i>

                </div>

                <div>

                    <h3>Lista de Eventos</h3>

                    <span>Visualize, edite e gerencie os eventos de votação</span>

                </div>

            </div>

            <div class="votacao-total">

                <i class="fas fa-calendar-check"></i>

                {{ $eventos->total() }} {{ $eventos->total() == 1 ? 'evento' : 'eventos' }}

            </div>

        </div>

        <div class="votacao-categorias" role="tablist" aria-label="Categorias de eventos">
            <a href="{{ route('votacao-eventos.index', ['categoria' => 'vigentes']) }}"
               class="votacao-categoria {{ $categoria === 'vigentes' ? 'active' : '' }}">
                <span class="votacao-categoria-ponto vigente"></span>
                <span>Vigentes</span>
                <span class="votacao-categoria-contador">{{ $totaisEventos['vigentes'] }}</span>
            </a>
            <a href="{{ route('votacao-eventos.index', ['categoria' => 'futuros']) }}"
               class="votacao-categoria {{ $categoria === 'futuros' ? 'active' : '' }}">
                <span class="votacao-categoria-ponto futuro"></span>
                <span>Futuros</span>
                <span class="votacao-categoria-contador">{{ $totaisEventos['futuros'] }}</span>
            </a>
            <a href="{{ route('votacao-eventos.index', ['categoria' => 'encerrados']) }}"
               class="votacao-categoria {{ $categoria === 'encerrados' ? 'active' : '' }}">
                <span class="votacao-categoria-ponto encerrado"></span>
                <span>Encerrados</span>
                <span class="votacao-categoria-contador">{{ $totaisEventos['encerrados'] }}</span>
            </a>
        </div>

        <div class="votacao-card-body">

            @if ($eventos->count() == 0)

                <div class="votacao-empty">

                    <div class="votacao-empty-icon">

                        <i class="fas fa-calendar-times"></i>

                    </div>

                    <strong>Nenhuma votação encontrada.</strong>

                    <span>Não existem eventos nesta categoria.</span>

                </div>

            @else

                <div class="table-responsive votacao-table-wrap">

                    <table class="table votacao-table">

                        <thead>

                            <tr>

                                <th class="col-foto">Foto</th>

                                <th>Nome</th>

                                <th>Descrição</th>

                                <th>Início</th>

                                <th>Fim</th>

                                <th>Resultado</th>

                                <th class="text-center">Status</th>

                                <th class="text-center col-acoes">Ações</th>

                            </tr>

                        </thead>

                        <tbody>

                        @foreach ($eventos as $evento)

                            <tr>

                                {{-- FOTO --}}

                                <td data-label="Foto" class="col-foto">

                                    @if (!empty($evento->foto))

                                        <img src="{{ asset('storage/' . $evento->foto) }}"

                                             width="50"

                                             height="50"

                                             class="evento-foto">

                                    @else

                                        <img src="{{ asset('assets/img/photo1.png') }}"

                                             width="50"

                                             height="50"

                                             class="evento-foto">

                                    @endif

                                </td>

                                {{-- NOME --}}

                                <td data-label="Nome" class="evento-nome">

                                    <div class="evento-nome-wrap">

                                        <strong>{{ $evento->titulo }}</strong>

                                    </div>

                                </td>

                                {{-- DESCRIÇÃO --}}

                                <td data-label="Descrição" class="evento-descricao">

                                    <span title="{{ $evento->descricao }}">

                                        {{ Str::limit($evento->descricao, 40) }}

                                    </span>

                                </td>

                                {{-- INÍCIO --}}

                                <td data-label="Início" class="evento-data">

                                    @if($evento->inicio)

                                        <span class="data-linha">

                                            <i class="far fa-calendar-alt"></i>

                                            {{ \Carbon\Carbon::parse($evento->inicio)->format('d/m/Y') }}

                                        </span>

                                        <span class="hora-linha">

                                            {{ \Carbon\Carbon::parse($evento->inicio)->format('H:i') }}

                                        </span>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </td>

                                {{-- FIM --}}

                                <td data-label="Fim" class="evento-data">

                                    @if($evento->fim)

                                        <span class="data-linha">

                                            <i class="far fa-calendar-alt"></i>

                                            {{ \Carbon\Carbon::parse($evento->fim)->format('d/m/Y') }}

                                        </span>

                                        <span class="hora-linha">

                                            {{ \Carbon\Carbon::parse($evento->fim)->format('H:i') }}

                                        </span>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif

                                </td>

                                {{-- RESULTADO --}}

                                <td data-label="Resultado" class="evento-data">

                                    @if($evento->resultado_em)

                                        <span class="data-linha">

                                            <i class="far fa-calendar-check"></i>

                                            {{ \Carbon\Carbon::parse($evento->resultado_em)->format('d/m/Y') }}

                                        </span>

                                        <span class="hora-linha">

                                            {{ \Carbon\Carbon::parse($evento->resultado_em)->format('H:i') }}

                                        </span>

                                    @else

                                        <span class="resultado-nao-definido">

                                            <i class="fas fa-minus-circle"></i>

                                            Não definido

                                        </span>

                                    @endif

                                </td>

                                {{-- STATUS --}}

                                <td data-label="Status" class="text-center">

                                    @if ($evento->fim < now())

                                        <span class="status-badge status-encerrado">

                                            <span class="status-dot"></span>

                                            Encerrado

                                        </span>

                                    @elseif($evento->ativo)

                                        <span class="status-badge status-ativo">

                                            <span class="status-dot"></span>

                                            Ativo

                                        </span>

                                    @else

                                        <span class="status-badge status-inativo">

                                            <span class="status-dot"></span>

                                            Inativo

                                        </span>

                                    @endif

                                </td>

                                {{-- AÇÕES --}}

                                <td data-label="Ações" class="text-center col-acoes">

                                    <div class="evento-acoes">

                                        {{-- CANDIDATOS --}}

                                        @if ($evento->ativo && $evento->fim >= now())

                                            <a href="{{ route('votacao-candidatos.index', ['evento' => $evento->id]) }}"

                                               class="evento-acao evento-acao-candidatos"

                                               data-toggle="tooltip"

                                               title="Gerenciar candidatos">

                                                <i class="fas fa-users"></i>

                                            </a>

                                        @else

                                            <button type="button"

                                                    class="evento-acao evento-acao-bloqueado"

                                                    disabled

                                                    title="Candidatos bloqueados após encerramento">

                                                <i class="fas fa-lock"></i>

                                            </button>

                                        @endif

                                        {{-- EDITAR --}}

                                        <a href="{{ route('votacao-eventos.edit', $evento->id) }}"

                                           class="evento-acao evento-acao-editar"

                                           data-toggle="tooltip"

                                           title="Editar evento">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                        {{-- RESULTADO --}}

                                        @if(

                                            $evento->resultado_em &&

                                            now()->gte($evento->resultado_em)

                                        )

                                            <a href="{{ route('resultado.apuracao', $evento->id) }}"

                                               class="evento-acao evento-acao-resultado"

                                               data-toggle="tooltip"

                                               title="Visualizar resultado da votação">

                                                <i class="fas fa-chart-bar"></i>

                                            </a>

                                        @else

                                            <button type="button"

                                                    class="evento-acao evento-acao-bloqueado"

                                                    disabled

                                                    data-toggle="tooltip"

                                                    title="Resultado disponível em {{ $evento->resultado_em ? \Carbon\Carbon::parse($evento->resultado_em)->format('d/m/Y H:i') : 'data não definida' }}">

                                                <i class="fas fa-lock"></i>

                                            </button>

                                        @endif

                                        {{-- EXCLUIR --}}

                                        <form action="{{ route('votacao-eventos.destroy', $evento->id) }}"

                                              method="POST"

                                              class="form-excluir-evento">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit"

                                                    class="evento-acao evento-acao-excluir"

                                                    data-toggle="tooltip"

                                                    title="Excluir evento">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="votacao-pagination">

                    {{ $eventos->onEachSide(1)->links('pagination::bootstrap-4') }}

                </div>

            @endif

        </div>

    </div>

</div>

@stop

@section('css')

<style>

/\* ==========================================================

   SIS20 • EVENTOS DE VOTAÇÃO

   Visual moderno, compacto e responsivo.

   Somente visual/estrutura HTML. Regras e rotas preservadas.

   ========================================================== \*/

.content-header {

    padding: 12px 20px 8px !important;

}

.content {

    padding: 0 20px 20px !important;

}

.votacao-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    margin-bottom: 12px;

}

.votacao-header-main {

    display: flex;

    align-items: center;

    gap: 11px;

    min-width: 0;

}

.votacao-header-icon {

    width: 42px;

    height: 42px;

    flex: 0 0 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: #e9f2ff;

    color: #2563eb;

    font-size: 16px;

}

.votacao-header h1 {

    margin: 0;

    color: #172554;

    font-size: 24px;

    line-height: 1.15;

    font-weight: 700;

}

.votacao-header-subtitle {

    margin-top: 3px;

    color: #64748b;

    font-size: 12px;

    line-height: 1.3;

}

.votacao-btn-novo {

    min-height: 36px;

    padding: 8px 14px;

    border: 0;

    border-radius: 7px;

    font-size: 12px;

    font-weight: 700;

    box-shadow: 0 2px 6px rgba(22,163,74,.12);

    white-space: nowrap;

}

.votacao-btn-novo i {

    margin-right: 5px;

    font-size: 12px;

}

/\* Alertas \*/

.votacao-alert {

    margin: 0 0 10px;

    padding: 8px 11px;

    border-radius: 7px;

    border-width: 1px;

    font-size: 12px;

}

/\* Card principal \*/

.votacao-card {

    border: 1px solid #dbe4ee;

    border-radius: 10px;

    background: #fff;

    box-shadow: 0 4px 18px rgba(15,23,42,.055);

    overflow: hidden;

}

/\* Cabeçalho da listagem \*/

.votacao-card-header {

    min-height: 58px;

    padding: 9px 13px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    background: #fff;

    border-bottom: 1px solid #e7edf3;

}

.votacao-card-title-wrap {

    display: flex;

    align-items: center;

    gap: 9px;

    min-width: 0;

}

.votacao-card-icon {

    width: 34px;

    height: 34px;

    flex: 0 0 34px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 8px;

    background: #eef5ff;

    color: #2563eb;

    font-size: 14px;

}

.votacao-card-title-wrap h3 {

    margin: 0;

    color: #172554;

    font-size: 15px;

    line-height: 1.2;

    font-weight: 700;

}

.votacao-card-title-wrap span {

    display: block;

    margin-top: 2px;

    color: #64748b;

    font-size: 11px;

    line-height: 1.25;

}

.votacao-total {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 6px 9px;

    border: 1px solid #dbe7f2;

    border-radius: 6px;

    background: #f8fbfe;

    color: #475569;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;

}

.votacao-total i {

    color: #2563eb;

}

/\* Corpo \*/

.votacao-card-body {

    padding: 10px 12px 11px;

}

/\* Tabela \*/

.votacao-table-wrap {

    overflow-x: auto;

}

.votacao-table {

    width: 100%;

    margin: 0;

    border-collapse: separate;

    border-spacing: 0;

    font-size: 12px;

}

.votacao-table thead th {

    padding: 8px 9px;

    background: #eef4f9;

    color: #334155;

    border: 0;

    border-bottom: 1px solid #dbe4ee;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.2;

    white-space: nowrap;

}

.votacao-table thead th:first-child {

    border-radius: 6px 0 0 6px;

}

.votacao-table thead th:last-child {

    border-radius: 0 6px 6px 0;

}

.votacao-table tbody td {

    padding: 8px 9px;

    border-top: 1px solid #edf1f5;

    color: #334155;

    vertical-align: middle;

    line-height: 1.25;

}

.votacao-table tbody tr {

    transition: *background* .12s ease;

}

.votacao-table tbody tr:hover {

    background: #f8fbff;

}

.col-foto {

    width: 62px;

}

.col-acoes {

    width: 155px;

}

.evento-foto {

    width: 44px;

    height: 44px;

    display: block;

    object-fit: cover;

    border-radius: 8px;

    border: 1px solid #e2e8f0;

}

.evento-nome {

    min-width: 145px;

    color: #1e293b !important;

}

.evento-nome-wrap strong {

    display: block;

    color: #172554;

    font-size: 12px;

    line-height: 1.3;

    font-weight: 700;

}

.evento-descricao {

    max-width: 220px;

    min-width: 145px;

    color: #64748b !important;

    font-size: 11.5px;

}

.evento-descricao span {

    display: block;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}

.evento-data {

    min-width: 105px;

    white-space: nowrap;

}

.data-linha {

    display: flex;

    align-items: center;

    gap: 5px;

    color: #334155;

    font-size: 11.5px;

    font-weight: 600;

}

.data-linha i {

    color: #64748b;

    font-size: 10px;

}

.hora-linha {

    display: block;

    margin-left: 15px;

    margin-top: 1px;

    color: #64748b;

    font-size: 10.5px;

}

.resultado-nao-definido {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    color: #94a3b8;

    font-size: 10.5px;

    font-weight: 600;

}

/\* Status \*/

.status-badge {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 8px;

    border-radius: 999px;

    font-size: 10.5px;

    line-height: 1;

    font-weight: 700;

    white-space: nowrap;

}

.status-dot {

    width: 6px;

    height: 6px;

    border-radius: 50%;

    display: inline-block;

}

.status-ativo {

    background: #eafaf1;

    color: #15803d;

}

.status-ativo .status-dot {

    background: #16a34a;

}

.status-encerrado {

    background: #eef2f7;

    color: #475569;

}

.status-encerrado .status-dot {

    background: #64748b;

}

.status-inativo {

    background: #fff0f1;

    color: #dc2626;

}

.status-inativo .status-dot {

    background: #ef4444;

}

/\* Ações \*/

.evento-acoes {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

}

.evento-acoes form {

    display: inline-flex;

    margin: 0;

}

.evento-acao {

    width: 31px;

    height: 31px;

    padding: 0;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border: 0;

    border-radius: 6px;

    font-size: 12px;

    text-decoration: none !important;

    transition: transform .12s ease, box-shadow .12s ease;

}

.evento-acao:hover:not(:disabled) {

    transform: translateY(-1px);

    box-shadow: 0 3px 8px rgba(15,23,42,.10);

}

.evento-acao-candidatos {

    background: #fff3d6;

    color: #d97706;

}

.evento-acao-editar {

    background: #e8f2ff;

    color: #2563eb;

}

.evento-acao-resultado {

    background: #e9edf3;

    color: #334155;

}

.evento-acao-excluir {

    background: #ffe9eb;

    color: #dc2626;

}

.evento-acao-bloqueado {

    background: #e9edf3;

    color: #94a3b8;

    cursor: not-allowed;

}

/\* Paginação \*/

.votacao-pagination {

    display: flex;

    justify-content: flex-end;

    width: 100%;

    padding-top: 10px;

    overflow-x: auto;

}

.votacao-pagination nav {

    max-width: 100%;

}

.votacao-pagination .pagination {

    display: flex;

    flex-wrap: wrap;

    justify-content: flex-end;

    margin: 0;

    gap: 3px;

}

.votacao-pagination .page-item {

    margin: 0;

}

.votacao-pagination .page-link {

    min-width: 32px;

    height: 32px;

    padding: 6px 9px;

    display: flex;

    align-items: center;

    justify-content: center;

    border: 1px solid #dbe4ee;

    color: #475569;

    font-size: 11px;

    border-radius: 5px;

    margin-left: 3px;

}

.votacao-pagination .page-item.active .page-link {

    background: #2563eb;

    border-color: #2563eb;

    color: #fff;

}

/\* Estado vazio \*/

.votacao-empty {

    min-height: 170px;

    display: flex;

    align-items: center;

    justify-content: center;

    flex-direction: column;

    gap: 4px;

    border: 1px dashed #dbe4ee;

    border-radius: 8px;

    background: #f8fafc;

    color: #64748b;

    font-size: 12px;

}

.votacao-empty strong {

    color: #334155;

    font-size: 13px;

}

.votacao-empty-icon {

    width: 42px;

    height: 42px;

    margin-bottom: 3px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eef2f7;

    color: #64748b;

    font-size: 16px;

}

/\* ==========================================================

   TABLET

   ========================================================== \*/

@media (max-width: 1100px) {

    .content {

        padding: 0 14px 16px !important;

    }

    .votacao-header h1 {

        font-size: 22px;

    }

    .votacao-table {

        min-width: 930px;

    }

    .votacao-table-wrap {

        border: 1px solid #edf1f5;

        border-radius: 7px;

    }

}

/\* ==========================================================

   MOBILE

   A tabela vira cards sem alterar dados ou ações.

   ========================================================== \*/

@media (max-width: 767.98px) {

    .content-header {

        padding: 9px 10px 8px !important;

    }

    .content {

        padding: 0 9px 12px !important;

    }

    .votacao-header {

        align-items: stretch;

        flex-direction: column;

        gap: 8px;

        margin-bottom: 9px;

    }

    .votacao-header-main {

        gap: 9px;

    }

    .votacao-header-icon {

        width: 38px;

        height: 38px;

        flex-basis: 38px;

        border-radius: 9px;

        font-size: 14px;

    }

    .votacao-header h1 {

        font-size: 19px;

    }

    .votacao-header-subtitle {

        font-size: 11px;

    }

    .votacao-btn-novo {

        width: 100%;

        min-height: 38px;

        justify-content: center;

        text-align: center;

    }

    .votacao-card-header {

        min-height: auto;

        padding: 9px;

        align-items: flex-start;

    }

    .votacao-card-icon {

        width: 31px;

        height: 31px;

        flex-basis: 31px;

        font-size: 12px;

    }

    .votacao-card-title-wrap h3 {

        font-size: 14px;

    }

    .votacao-card-title-wrap span {

        font-size: 10.5px;

    }

    .votacao-total {

        padding: 5px 7px;

        font-size: 10px;

    }

    .votacao-card-body {

        padding: 8px;

    }

    .votacao-table-wrap {

        overflow: visible;

        border: 0;

    }

    .votacao-table,

    .votacao-table tbody,

    .votacao-table tr,

    .votacao-table td {

        display: block;

        width: 100%;

    }

    .votacao-table {

        min-width: 0;

        border-collapse: separate;

    }

    .votacao-table thead {

        display: none;

    }

    .votacao-table tbody tr {

        position: relative;

        margin-bottom: 8px;

        padding: 10px;

        border: 1px solid #e2e8f0;

        border-radius: 9px;

        background: #fff;

        box-shadow: 0 2px 8px rgba(15,23,42,.035);

    }

    .votacao-table tbody tr:hover {

        background: #fff;

    }

    .votacao-table tbody td {

        min-width: 0;

        max-width: none;

        padding: 4px 0;

        border: 0;

        text-align: left !important;

    }

    .votacao-table tbody td[data-label]:not(.col-foto):not(.evento-nome) {

        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 10px;

    }

    .votacao-table tbody td[data-label]:not(.col-foto):not(.evento-nome)::before {

        content: attr(data-label);

        flex: 0 0 72px;

        color: #64748b;

        font-size: 10px;

        font-weight: 700;

    }

    .votacao-table .col-foto {

        width: 100%;

        padding: 0;

        margin-bottom: 5px;

    }

    .evento-foto {

        width: 48px;

        height: 48px;

        border-radius: 8px;

    }

    .evento-nome {

        width: 100%;

        padding: 0 0 6px !important;

        margin-bottom: 2px;

        border-bottom: 1px solid #edf1f5 !important;

    }

    .evento-nome::before {

        display: none;

    }

    .evento-nome-wrap strong {

        font-size: 13px;

    }

    .evento-descricao {

        font-size: 11px;

    }

    .evento-descricao span {

        white-space: normal;

        text-align: right;

        max-width: calc(100% - 82px);

    }

    .evento-data {

        min-width: 0;

    }

    .data-linha {

        font-size: 10.5px;

        justify-content: flex-end;

    }

    .hora-linha {

        margin-left: 0;

        text-align: right;

        font-size: 10px;

    }

    .resultado-nao-definido {

        justify-content: flex-end;

        font-size: 10px;

    }

    .evento-acoes {

        width: 100%;

        justify-content: flex-end;

        padding-top: 7px;

        margin-top: 4px;

        border-top: 1px solid #edf1f5;

    }

    .evento-acao {

        width: 34px;

        height: 34px;

        font-size: 12px;

    }

    .votacao-pagination {

        justify-content: center;

        padding-top: 5px;

    }

}

/\* ==========================================================

   MOBILE PEQUENO

   ========================================================== \*/

@media (max-width: 400px) {

    .votacao-header h1 {

        font-size: 18px;

    }

    .votacao-header-subtitle {

        font-size: 10.5px;

    }

    .votacao-card-title-wrap span {

        display: none;

    }

    .votacao-total {

        display: none;

    }

    .votacao-card-header {

        align-items: center;

    }

    .votacao-card-body {

        padding: 6px;

    }

    .votacao-table tbody tr {

        padding: 9px;

    }

}



/* Categorias de eventos: vigentes, futuros e encerrados */
.votacao-categorias {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 14px 16px 0;
}
.votacao-categoria {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid #dbe3ef;
    border-radius: 9px;
    background: #fff;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    transition: background .15s ease, border-color .15s ease;
}
.votacao-categoria:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #1e293b;
}
.votacao-categoria.active {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #1d4ed8;
}
.votacao-categoria-ponto {
    width: 8px;
    height: 8px;
    display: inline-block;
    border-radius: 50%;
}
.votacao-categoria-ponto.vigente { background: #16a34a; }
.votacao-categoria-ponto.futuro { background: #2563eb; }
.votacao-categoria-ponto.encerrado { background: #94a3b8; }
.votacao-categoria-contador {
    min-width: 22px;
    padding: 2px 6px;
    border-radius: 10px;
    background: #eef2f7;
    color: #475569;
    text-align: center;
    font-size: 11px;
}
.votacao-categoria.active .votacao-categoria-contador {
    background: #dbeafe;
    color: #1d4ed8;
}
@media (max-width: 575.98px) {
    .votacao-categorias { padding: 12px 10px 0; gap: 6px; }
    .votacao-categoria { padding: 8px 10px; }
}

/* Correção localizada para os botões de ação da votação */
.votacao-table-wrap {
    position: relative;
}

.votacao-table .col-acoes,
.votacao-table .evento-acoes {
    position: relative;
    z-index: 10;
}

.votacao-table .evento-acao {
    position: relative;
    z-index: 11;
    pointer-events: auto;
    cursor: pointer;
}

.votacao-table .evento-acao-bloqueado {
    cursor: not-allowed;
    pointer-events: auto;
}

.votacao-table .evento-acao:focus-visible {
    outline: 2px solid #2563eb;
    outline-offset: 2px;
}
/* Impede que o tooltip bloqueie os cliques nos botões de ação */
.tooltip {
    pointer-events: none !important;
}

</style>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function(){

    $('[data-toggle="tooltip"]').tooltip();

    document

    .querySelectorAll('.form-excluir-evento')

    .forEach(function(form){

        form.addEventListener('submit', function(e){

            e.preventDefault();

            Swal.fire({

                title:'Excluir evento?',

                text:'O evento será removido permanentemente caso não possua votos registrados.',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#dc3545',

                cancelButtonColor:'#6c757d',

                confirmButtonText:'Sim, excluir',

                cancelButtonText:'Cancelar',

                reverseButtons:true

            }).then(function(result){

                if(result.isConfirmed){

                    form.submit();

                }

            });

        });

    });

});

</script>

@stop
