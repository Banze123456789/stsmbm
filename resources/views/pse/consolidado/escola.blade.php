@extends('adminlte::page')

@section('title', 'Detalhamento Escola PSE')


@section('content_header')

<h1>

    <i class="fas fa-school text-primary"></i>

    {{ $dados['escola']->descricao }}

</h1>

@stop



@section('content')


<div class="row">


    <div class="col-md-3">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>
                    {{ $dados['alunos_total'] }}
                </h3>

                <p>
                    Alunos cadastrados
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>

        </div>

    </div>



    <div class="col-md-3">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>
                    {{ $dados['total_avaliacoes'] }}
                </h3>

                <p>
                    Avaliações realizadas
                </p>

            </div>


            <div class="icon">
                <i class="fas fa-tooth"></i>
            </div>

        </div>

    </div>



    <div class="col-md-3">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>
                    {{ $dados['tcle'] }}
                </h3>

                <p>
                    TCLE autorizados
                </p>

            </div>

        </div>

    </div>



    <div class="col-md-3">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>
                    {{ $dados['triagem'] }}
                </h3>

                <p>
                    Triagens
                </p>

            </div>

        </div>

    </div>


</div>



<div class="card">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users"></i>

            Avaliações realizadas

        </h3>

    </div>



    <div class="card-body table-responsive">


        <table class="table table-bordered table-striped">


            <thead>

                <tr>

                    <th>Aluno</th>

                    <th>Data</th>

                    <th>Dentista</th>

                    <th>Risco</th>

                </tr>

            </thead>


            <tbody>


            @foreach($dados['avaliacoes'] as $avaliacao)


                <tr>

                    <td>

                        {{ $avaliacao->paciente->paciente ?? '' }}

                    </td>


                    <td>

                        {{ \Carbon\Carbon::parse($avaliacao->data_avaliacao)->format('d/m/Y') }}

                    </td>


                    <td>

                        {{ $avaliacao->colaborador->nome ?? '' }}

                    </td>


                    <td>

                        {{ $avaliacao->carie->risco ?? '-' }}

                    </td>


                </tr>


            @endforeach


            </tbody>


        </table>


    </div>


</div>


<div class="text-right">

<a href="{{ route('pse.consolidado',[
    'ano'=>$ano,
    'mes'=>$mes
]) }}"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Voltar

</a>

</div>


@stop