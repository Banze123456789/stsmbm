@extends('adminlte::page')

@section('title', 'Visualizar Avaliação PSE')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-tooth text-primary"></i>
        Visualizar Avaliação PSE
    </h1>


    <div>

        <a href="{{ route('pse.edit', $avaliacao->id) }}"
           class="btn btn-warning">

            <i class="fas fa-edit"></i>

            Editar

        </a>


        <a href="{{ route('pse.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop



@section('content')



{{-- DADOS DA AVALIAÇÃO --}}

<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-clipboard-check"></i>

            Dados da Avaliação

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-2">

                <strong>Data</strong>

                <p>
                    {{ $avaliacao->data_avaliacao?->format('d/m/Y') }}
                </p>

            </div>



            <div class="col-md-2">

                <strong>Tipo</strong>

                <p>
                    {{ $avaliacao->tipo }}
                </p>

            </div>



            <div class="col-md-2">

                <strong>Período</strong>

                <p>
                    {{ $avaliacao->periodo }}
                </p>

            </div>



            <div class="col-md-2">

                <strong>ESB</strong>

                <p>
                    {{ $avaliacao->id_esb }}
                </p>

            </div>



            <div class="col-md-4">

                <strong>Turma</strong>

                <p>
                    {{ $avaliacao->turma }}
                </p>

            </div>


        </div>


        <hr>


        <div class="row">


            <div class="col-md-6">

                <strong>

                    <i class="fas fa-school"></i>

                    Escola

                </strong>

                <p>

                    {{ $avaliacao->escola->descricao ?? '' }}

                    @if($avaliacao->escola?->inep)

                        <br>

                        <small class="text-muted">

                            INEP:
                            {{ $avaliacao->escola->inep }}

                        </small>

                    @endif

                </p>

            </div>




            <div class="col-md-6">

                <strong>

                    <i class="fas fa-user-md"></i>

                    Dentista

                </strong>

                <p>

                    {{ $avaliacao->colaborador->nome ?? '' }}


                    @if($avaliacao->colaborador?->nr_conselho)

                        <br>

                        <small class="text-muted">

                            Conselho:
                            {{ $avaliacao->colaborador->nr_conselho }}

                        </small>

                    @endif

                </p>

            </div>


        </div>



        <div class="row">


            <div class="col-md-6">


                <strong>

                    <i class="fas fa-user"></i>

                    Paciente

                </strong>


                <p>

                    {{ $avaliacao->paciente->paciente ?? '' }}

                </p>


            </div>


        </div>


    </div>

</div>





{{-- TRIAGEM --}}

<div class="card card-info">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-stethoscope"></i>

            Triagem

        </h3>

    </div>



    <div class="card-body">


        <div class="row">


            <div class="col-md-2">

                <strong>TCLE</strong>

                <p>
                    {{ $avaliacao->tcle ? 'Sim' : 'Não' }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Triagem</strong>

                <p>
                    {{ $avaliacao->realizou_triagem ? 'Sim' : 'Não' }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Sangramento</strong>

                <p>
                    {{ $avaliacao->sangramento ? 'Sim' : 'Não' }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>PD</strong>

                <p>
                    {{ $avaliacao->pd }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>PP</strong>

                <p>
                    {{ $avaliacao->pp }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Risco</strong>

                <p>

                    <span class="badge badge-warning">

                        {{ $avaliacao->risco ?? '-' }}

                    </span>

                </p>

            </div>


        </div>


    </div>


</div>





{{-- CÁRIE --}}

<div class="card card-warning">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-tooth"></i>

            Avaliação de Cárie

        </h3>

    </div>


    <div class="card-body">


        @if($avaliacao->carie)


        <div class="row">


            @foreach([
                'a',
                'bd',
                'bp',
                'cd',
                'cp',
                'dd',
                'dp',
                'ed',
                'ep',
                'fd',
                'fp',
                'gd',
                'gp'
            ] as $campo)


            <div class="col-md-2">


                <strong>

                    {{ strtoupper($campo) }}

                </strong>


                <p>

                    {{ $avaliacao->carie->$campo }}

                </p>


            </div>


            @endforeach


        </div>


        <hr>


        <strong>Risco:</strong>

        <span class="badge badge-danger">

            {{ $avaliacao->carie->risco }}

        </span>


        @else

            <p>
                Sem registro de cárie.
            </p>

        @endif


    </div>


</div>





{{-- PERIODONTAL --}}

<div class="card card-success">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-teeth"></i>

            Avaliação Periodontal

        </h3>

    </div>


    <div class="card-body">


        @if($avaliacao->periodontal)


        <div class="row">


            @foreach([
                'dp16',
                'dp11',
                'dp24',
                'dp44',
                'dp31',
                'dp36'
            ] as $campo)


            <div class="col-md-2">


                <strong>

                    {{ strtoupper($campo) }}

                </strong>


                <p>

                    {{ $avaliacao->periodontal->$campo }}

                </p>


            </div>


            @endforeach


            <div class="col-md-2">

                <strong>P Perio</strong>

                <p>

                    {{ $avaliacao->periodontal->p_perio }}

                </p>

            </div>


        </div>


        @else

            <p>
                Sem registro periodontal.
            </p>

        @endif


    </div>


</div>





{{-- CONDIÇÕES E PROCEDIMENTOS --}}

<div class="card card-secondary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-notes-medical"></i>

            Condições e Procedimentos

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-3">

                <strong>Ca Boca</strong>

                <p>
                    {{ $avaliacao->ca_boca }}
                </p>

            </div>


            <div class="col-md-3">

                <strong>Condição Oclusal</strong>

                <p>
                    {{ $avaliacao->condicao_oclusal }}
                </p>

            </div>


            <div class="col-md-3">

                <strong>Necessidade Prótese</strong>

                <p>
                    {{ $avaliacao->necessidade_protese }}
                </p>

            </div>


            <div class="col-md-3">

                <strong>Tecido Mole</strong>

                <p>
                    {{ $avaliacao->tecido_mole }}
                </p>

            </div>


        </div>


        <hr>


        <div class="row">


            <div class="col-md-2">

                <strong>Verniz</strong>

                <p>
                    {{ $avaliacao->verniz_fluor ? 'Sim':'Não' }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>ART</strong>

                <p>
                    {{ $avaliacao->recebeu_art ? 'Sim':'Não' }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Qtd ART</strong>

                <p>
                    {{ $avaliacao->qtd_art }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Cariostático</strong>

                <p>
                    {{ $avaliacao->qtd_cariostatico }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Selante</strong>

                <p>
                    {{ $avaliacao->qtd_selante }}
                </p>

            </div>


            <div class="col-md-2">

                <strong>Encaminhado UBS</strong>

                <p>
                    {{ $avaliacao->encaminhado_ubs ? 'Sim':'Não' }}
                </p>

            </div>


        </div>


        <hr>


        <strong>Observação</strong>

        <p>

            {{ $avaliacao->observacao ?? 'Sem observação' }}

        </p>


    </div>


</div>



@stop