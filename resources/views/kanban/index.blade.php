
@extends('adminlte::page')

@section('title', 'Kanban | SIS20')

@section('content_header')
    <div class="d-flex align-items-center mb-2">
        <div class="kanban-header-icon mr-2">
            <i class="fas fa-columns"></i>
        </div>

        <div>
            <h5 class="font-weight-bold mb-0">Kanban</h5>
            <small class="text-muted">
                Gestão de atividades, equipes e acompanhamento de demandas.
            </small>
        </div>
    </div>
@stop

@section('content')

    <div class="row kanban-modulos">

        {{-- CARD QUADROS --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
            <div class="kanban-card">

                <a href="{{ route('kanban.quadros.index') }}"
                   class="kanban-card-content">

                    <div class="kanban-card-icon bg-primary">
                        <i class="fas fa-columns"></i>
                    </div>

                    <div class="kanban-card-info">
                        <strong>Quadros</strong>
                        <small>
                            Gerencie os quadros e acompanhe as atividades da equipe.
                        </small>
                    </div>

                    <div class="kanban-card-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>

                </a>

                <div class="kanban-card-footer">
                    <a href="{{ route('kanban.quadros.index') }}"
                       class="btn btn-primary btn-xs">
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>
                </div>

            </div>
        </div>

        {{-- CARD RELATÓRIOS --}}
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
            <div class="kanban-card">

                <div class="kanban-card-content">

                    <div class="kanban-card-icon bg-info">
                        <i class="fas fa-chart-bar"></i>
                    </div>

                    <div class="kanban-card-info">
                        <strong>Relatórios</strong>
                        <small>
                            Indicadores, produtividade e desempenho das equipes.
                        </small>
                    </div>

                    <div class="kanban-card-arrow text-muted">
                        <i class="fas fa-chevron-right"></i>
                    </div>

                </div>

                <div class="kanban-card-footer">
                    <button type="button"
                            class="btn btn-secondary btn-xs"
                            disabled>
                        <i class="fas fa-lock mr-1"></i>
                        Em desenvolvimento
                    </button>
                </div>

            </div>
        </div>

    </div>

@stop

@section('css')
    <style>
        /* Cabeçalho do módulo */
        .kanban-header-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            font-size: 15px;
        }

        /* Organização dos módulos */
        .kanban-modulos {
            margin-top: 5px;
            align-items: flex-start;
        }

        .kanban-modulos > div {
            max-width: 300px;
            margin-bottom: 0;
        }

        /* Card */
        .kanban-card {
            width: 100%;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
            transition: transform .2s ease, box-shadow .2s ease;
            margin-bottom: 15px;
        }

        /* Efeito ao passar o mouse */
        .kanban-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, .14);
        }

        /* Área principal */
        .kanban-card-content {
            display: flex;
            align-items: center;
            min-height: 62px;
            padding: 9px 10px;
            color: inherit;
            text-decoration: none !important;
        }

        .kanban-card-content:hover {
            color: inherit;
        }

        /* Ícone */
        .kanban-card-icon {
            width: 32px;
            height: 32px;
            min-width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            color: #fff;
            font-size: 15px;
            margin-right: 9px;
        }

        /* Textos */
        .kanban-card-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }

        .kanban-card-info strong {
            font-size: 12px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 3px;
        }

        .kanban-card-info small {
            font-size: 10px;
            line-height: 1.3;
            color: #83909c;
        }

        /* Seta */
        .kanban-card-arrow {
            color: #007bff;
            font-size: 12px;
            margin-left: 8px;
        }

        /* Rodapé */
        .kanban-card-footer {
            border-top: 1px solid #e9ecef;
            padding: 7px 10px;
            min-height: 32px;
        }

        .kanban-card-footer .btn-xs {
            font-size: 10px;
            padding: 3px 7px;
            line-height: 1.3;
            border-radius: 4px;
        }

        /* Responsividade */
        @media (max-width: 767.98px) {
            .kanban-modulos > div {
                max-width: 100%;
            }
        }

        /* Respeita preferência por movimento reduzido */
        @media (prefers-reduced-motion: reduce) {
            .kanban-card {
                transition: none;
            }

            .kanban-card:hover {
                transform: none;
            }
        }
    </style>
@stop
 