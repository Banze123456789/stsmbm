@extends('adminlte::page')

@section('title', 'Visualizar Atividade Externa')

@section('content_header')
    <div class="page-header-custom">

        <div class="page-title-wrapper">
            <div class="page-title-icon">
                <i class="fas fa-external-link-alt"></i>
            </div>

            <div>
                <h1>Visualizar Atividade Externa</h1>
                <p>Detalhes da atividade externa registrada.</p>
            </div>
        </div>

        <div class="page-header-actions">
            <a href="{{ route('atividades_externas.edit', $atividade->id) }}"
               class="btn btn-warning btn-header-action">
                <i class="fas fa-edit mr-1"></i>
                Editar
            </a>

            <a href="{{ route('atividades_externas.index') }}"
               class="btn btn-secondary btn-header-action">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>

    </div>
@stop


@section('content')

    {{-- DADOS DA ATIVIDADE --}}
    <div class="card card-primary card-outline show-section-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle mr-1"></i>
                Dados da Atividade
            </h3>
        </div>

        <div class="card-body">

            {{-- TIPO E INSTITUIÇÃO --}}
            <div class="row">

                {{-- TIPO --}}
                <div class="col-md-6">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-primary">
                            <i class="fas fa-briefcase"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">
                                Tipo da atividade
                            </span>

                            <span class="info-box-number">
                                {{ $atividade->tipo_atividade }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- INSTITUIÇÃO --}}
                <div class="col-md-6">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-info">
                            <i class="fas fa-building"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">
                                Instituição responsável
                            </span>

                            <span class="info-box-number">
                                {{ $atividade->instituicao_responsavel }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- OUTRA INSTITUIÇÃO --}}
            @if(
                $atividade->instituicao_responsavel === 'Outros'
                && $atividade->outra_instituicao
            )
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-building mr-1"></i>
                                Informe a instituição
                            </label>

                            <div class="form-control bg-light"
                                 style="height: auto; min-height: 38px;">
                                {{ $atividade->outra_instituicao }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- DESCRIÇÃO --}}
            @if(
                $atividade->tipo_atividade === 'Outros'
                && $atividade->descricao_atividade
            )
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-align-left mr-1"></i>
                                Descrição da atividade
                            </label>

                            <div class="form-control bg-light"
                                 style="height: auto; min-height: 38px;">
                                {{ $atividade->descricao_atividade }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- MODALIDADE --}}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Modalidade</label>
                        <div class="form-control bg-light">
                            {{ $atividade->modalidade ?? '-' }}
                        </div>
                    </div>
                </div>

                @if($atividade->modalidade === 'Presencial' && $atividade->endereco_evento)
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Endereço do evento</label>
                            <div class="form-control bg-light">
                                {{ $atividade->endereco_evento }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>


    {{-- HORÁRIOS --}}
    <div class="card card-primary card-outline show-section-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clock mr-1"></i>
                Data e Horário
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- DATA --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Data</label>
                        <div class="form-control bg-light">
                            @if($atividade->data)
                                {{ $atividade->data->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>

                {{-- PERÍODO --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Período</label>
                        <div>
                            <span class="badge badge-primary"
                                  style="font-size: 14px;">
                                {{ $atividade->periodo ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- INÍCIO --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora de início</label>
                        <div class="form-control bg-light">
                            @if($atividade->hora_inicio)
                                {{ \Carbon\Carbon::parse($atividade->hora_inicio)->format('H:i') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>

                {{-- FIM --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Hora de término</label>
                        <div class="form-control bg-light">
                            @if($atividade->hora_fim)
                                {{ \Carbon\Carbon::parse($atividade->hora_fim)->format('H:i') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>


    {{-- PARTICIPANTES --}}
    <div class="card card-primary card-outline show-section-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-users mr-1"></i>
                Participantes
            </h3>
        </div>

        <div class="card-body">

            @if($atividade->participantes->count())

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Nome</th>
                                <th style="width: 150px;">CPF</th>
                                <th style="width: 200px;">CBO</th>
                                <th style="width: 220px;">Função</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($atividade->participantes as $indice => $participante)

                                <tr>

                                    <td>
                                        {{ $indice + 1 }}
                                    </td>

                                    <td>
                                        <i class="fas fa-user mr-1 text-muted"></i>

                                        {{ $participante->colaborador->nome
                                            ?? 'Colaborador não encontrado' }}
                                    </td>

                                    <td>
                                        {{ $participante->colaborador->cpf
                                            ?? '-' }}
                                    </td>

                                    <td>
                                        @if(
                                            $participante->colaborador
                                            && !empty($participante->colaborador->cbo_descricao)
                                        )

                                            {{ $participante->colaborador->cbo_descricao }}

                                        @else

                                            -

                                        @endif
                                    </td>

                                    <td>
                                        @if(
                                            $participante->colaborador
                                            && !empty($participante->colaborador->funcao_descricao)
                                        )
                                            {{ $participante->colaborador->funcao_descricao }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-warning mb-0">

                    <i class="fas fa-exclamation-triangle mr-1"></i>

                    Nenhum participante foi registrado nesta atividade.

                </div>

            @endif

        </div>

    </div>


    {{-- DESLOCAMENTO --}}
    <div class="card card-primary card-outline show-section-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-car mr-1"></i>
                Deslocamento
            </h3>
        </div>

        <div class="card-body">

            @if($atividade->contabiliza_deslocamento)

                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-1"></i>
                    O tempo de deslocamento está sendo contabilizado.
                </div>

                {{-- ORIGEM --}}
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Origem</label>
                            <div class="form-control bg-light">
                                {{ $atividade->origem_deslocamento ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if($atividade->origem_deslocamento === 'Outro local' && $atividade->origem_outro_local)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Descreva a origem</label>
                                <div class="form-control bg-light">
                                    {{ $atividade->origem_outro_local }}
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- TRAJETO ATÉ O EVENTO --}}
                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Hora de saída da origem</label>
                            <div class="form-control bg-light">
                                @if($atividade->hora_saida_unidade)
                                    {{ \Carbon\Carbon::parse($atividade->hora_saida_unidade)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Hora de chegada ao evento</label>
                            <div class="form-control bg-light">
                                @if($atividade->hora_chegada_local)
                                    {{ \Carbon\Carbon::parse($atividade->hora_chegada_local)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Hora de saída do evento</label>
                            <div class="form-control bg-light">
                                @if($atividade->hora_saida_local)
                                    {{ \Carbon\Carbon::parse($atividade->hora_saida_local)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DESTINO --}}
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Destino após o evento</label>
                            <div class="form-control bg-light">
                                {{ $atividade->destino_deslocamento ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if(
                        in_array(
                            $atividade->destino_deslocamento,
                            ['Outro evento', 'Outro local'],
                            true
                        )
                        && $atividade->destino_outro_local
                    )
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Descreva o destino</label>
                                <div class="form-control bg-light">
                                    {{ $atividade->destino_outro_local }}
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- CHEGADA AO DESTINO --}}
                @if($atividade->destino_deslocamento !== 'Não retorna')
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Hora de chegada ao destino</label>
                                <div class="form-control bg-light">
                                    @if($atividade->hora_retorno_unidade)
                                        {{ \Carbon\Carbon::parse($atividade->hora_retorno_unidade)->format('H:i') }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                @endif

            @else

                <div class="alert alert-secondary mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Esta atividade não possui tempo de deslocamento contabilizado.
                </div>

            @endif

        </div>
    </div>


    {{-- INFORMAÇÕES DO REGISTRO --}}
    <div class="card card-secondary card-outline show-section-card show-registration-card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-edit mr-1"></i>
                Informações do Registro
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- UNIDADE --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label>
                            Unidade
                        </label>

                        <div class="form-control bg-light">

                            {{ $atividade->unidade->unidade
                                ?? 'Unidade não encontrada' }}

                        </div>

                    </div>

                </div>


                {{-- USUÁRIO --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label>
                            Registrado por
                        </label>

                        <div class="form-control bg-light">

                            {{ $atividade->usuario->nome
                                ?? 'Usuário não encontrado' }}

                        </div>

                    </div>

                </div>


                {{-- DATA REGISTRO --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label>
                            Data do registro
                        </label>

                        <div class="form-control bg-light">

                            @if($atividade->created_at)
                                {{ $atividade->created_at->format('d/m/Y H:i') }}
                            @else
                                -
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- BOTÕES --}}
    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-end">

                <a href="{{ route('atividades_externas.index') }}"
                   class="btn btn-secondary mr-2">

                    <i class="fas fa-arrow-left mr-1"></i>
                    Voltar

                </a>

                <a href="{{ route('atividades_externas.edit', $atividade->id) }}"
                   class="btn btn-warning">

                    <i class="fas fa-edit mr-1"></i>
                    Editar

                </a>

            </div>

        </div>

    </div>

@stop


@section('css')

<style>

/* =========================================================
   LAYOUT GERAL
   ========================================================= */

.content-wrapper {
    background: #f4f6f9 !important;
}

.content-header {
    padding-bottom: 8px !important;
}


/* =========================================================
   CABEÇALHO
   ========================================================= */

.page-header-custom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 14px;
}

.page-title-wrapper {
    display: flex;
    align-items: center;
    gap: 13px;
}

.page-title-icon {
    width: 44px;
    height: 44px;
    border-radius: 9px;
    background: #eaf3ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.page-title-wrapper h1 {
    margin: 0;
    color: #172b4d;
    font-size: 24px;
    font-weight: 600;
    line-height: 1.15;
}

.page-title-wrapper p {
    margin: 4px 0 0;
    color: #7b8794;
    font-size: 12px;
}

.page-header-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.btn-header-action {
    height: 34px;
    padding: 7px 13px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}


/* =========================================================
   CARDS / SEÇÕES
   ========================================================= */

.show-section-card {
    margin-bottom: 12px;
    border-radius: 6px;
    border-top: 2px solid #007bff !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    overflow: hidden;
}

.show-registration-card {
    border-top-color: #6c757d !important;
}

.show-section-card .card-header {
    min-height: 40px;
    display: flex;
    align-items: center;
    background: #fff;
    border-bottom: 1px solid #e5e9ed !important;
    padding: 9px 14px;
}

.show-section-card .card-header .card-title {
    margin: 0;
    color: #172b4d;
    font-size: 13px;
    font-weight: 700;
}

.show-section-card .card-header .card-title i {
    color: #007bff;
    width: 18px;
    text-align: center;
}

.show-registration-card .card-header .card-title i {
    color: #6c757d;
}

.show-section-card .card-body {
    padding: 15px !important;
}


/* =========================================================
   INFO BOXES
   ========================================================= */

.show-section-card .info-box {
    min-height: 76px;
    margin-bottom: 12px;
    border: 1px solid #e2e7ec;
    border-radius: 6px;
    background: #f8fafc !important;
    box-shadow: none;
}

.show-section-card .info-box-icon {
    width: 65px;
    min-height: 74px;
    font-size: 19px;
}

.show-section-card .info-box-content {
    padding: 10px 12px;
}

.show-section-card .info-box-text {
    color: #7b8794;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
}

.show-section-card .info-box-number {
    margin-top: 3px;
    color: #172b4d;
    font-size: 14px;
    font-weight: 700;
    white-space: normal;
    line-height: 1.35;
}


/* =========================================================
   CAMPOS DE INFORMAÇÃO
   ========================================================= */

.show-section-card .form-group {
    margin-bottom: 12px;
}

.show-section-card .form-group label {
    color: #243b53;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 5px;
}

.show-section-card .form-control.bg-light {
    min-height: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    background: #f8fafc !important;
    border: 1px solid #dce2e8;
    border-radius: 4px;
    color: #334e68;
    font-size: 12px;
    box-shadow: none;
}

.show-section-card textarea.form-control.bg-light,
.show-section-card div.form-control.bg-light[style*="height"] {
    height: auto !important;
    min-height: 38px;
    line-height: 1.45;
    padding: 8px 10px;
}


/* =========================================================
   PERÍODO
   ========================================================= */

.show-section-card .badge.badge-primary {
    display: inline-flex;
    align-items: center;
    background: #eaf3ff;
    color: #007bff;
    border: 1px solid #d3e6ff;
    border-radius: 5px;
    padding: 7px 10px;
    font-size: 11px !important;
    font-weight: 700;
}


/* =========================================================
   PARTICIPANTES
   ========================================================= */

.show-section-card .table-responsive {
    border-radius: 5px;
}

.show-section-card table {
    margin-bottom: 0;
    font-size: 12.5px;
}

.show-section-card table thead th {
    background: #f7f9fb;
    color: #52606d;
    border-color: #dce2e8;
    padding: 9px 10px;
    font-size: 11.5px;
    font-weight: 700;
    vertical-align: middle;
}

.show-section-card table tbody td {
    color: #334e68;
    border-color: #e1e6eb;
    padding: 9px 10px;
    vertical-align: middle;
}

.show-section-card table tbody tr:hover {
    background: #f8fbff;
}

.show-section-card table tbody td .fa-user {
    color: #7b8794;
}

.show-section-card .alert {
    border-radius: 5px;
    font-size: 12px;
}


/* =========================================================
   DESLOCAMENTO
   ========================================================= */

.show-section-card .alert-success {
    background: #e8f7ef;
    border: 1px solid #c8ead7;
    color: #18794e;
}

.show-section-card .alert-secondary {
    background: #f4f6f8;
    border: 1px solid #e0e4e8;
    color: #52606d;
}


/* =========================================================
   BOTÕES FINAIS
   ========================================================= */

.show-section-card + .card:last-child {
    margin-top: 2px;
    border: 0;
    border-radius: 6px;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}

.show-section-card + .card:last-child .card-body {
    padding: 11px 15px !important;
}

.show-section-card + .card:last-child .btn {
    min-width: 100px;
    height: 34px;
    padding: 7px 13px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}


/* =========================================================
   RESPONSIVIDADE
   ========================================================= */

@media (max-width: 991.98px) {

    .page-title-wrapper h1 {
        font-size: 24px;
    }

    .show-section-card .card-body {
        padding: 14px !important;
    }

}


@media (max-width: 767.98px) {

    .page-header-custom {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .page-title-wrapper {
        width: 100%;
    }

    .page-title-wrapper h1 {
        font-size: 22px;
    }

    .page-header-actions {
        width: 100%;
    }

    .btn-header-action {
        flex: 0 0 auto;
    }

    .show-section-card {
        margin-bottom: 10px;
    }

    .show-section-card .card-body {
        padding: 13px !important;
    }

    .show-section-card .info-box {
        margin-bottom: 9px;
    }

    .show-section-card .table-responsive {
        overflow-x: auto;
    }

    .show-section-card table {
        min-width: 700px;
    }

    .show-section-card + .card:last-child .d-flex {
        flex-direction: column-reverse;
    }

    .show-section-card + .card:last-child .btn {
        width: 100%;
        margin: 0 0 7px 0 !important;
    }

}


@media (max-width: 575.98px) {

    .page-title-icon {
        width: 40px;
        height: 40px;
        font-size: 17px;
    }

    .page-title-wrapper h1 {
        font-size: 20px;
    }

    .page-title-wrapper p {
        font-size: 11px;
    }

    .page-header-actions {
        flex-wrap: wrap;
    }

    .show-section-card .card-header {
        padding: 9px 12px;
    }

    .show-section-card .card-body {
        padding: 12px !important;
    }

    .show-section-card .info-box-icon {
        width: 55px;
    }

}

</style>

@stop

