@extends('adminlte::page')

@section('title', 'Consolidado PSE')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-chart-line text-primary"></i>

            Consolidado Mensal PSE + Multirão

        </h1>


        <small class="text-muted">

            {{ \Carbon\Carbon::create()
                ->month((int) $mes)
                ->locale('pt_BR')
                ->monthName
            }} / {{ $ano }}

        </small>


        <br>


        <small class="text-info">

            <i class="fas fa-info-circle"></i>

            Dados consolidados considerando PSE + Mutirão.

        </small>


    </div>

</div>

@stop



@section('content')



<div class="row">


    <div class="col-md-3">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>
                    {{ number_format($totalAlunos,0,',','.') }}
                </h3>

                <p>
                    Nº de alunos inscritos por UBS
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
                    {{ $dados->sum('avaliacoes') }}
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
                    {{ $dados->sum('tcle') }}
                </h3>

                <p>
                    TCLE autorizados
                </p>

            </div>


            <div class="icon">

                <i class="fas fa-file-signature"></i>

            </div>


        </div>

    </div>





    <div class="col-md-3">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>
                    {{ $dados->sum('triagem') }}
                </h3>

                <p>
                    Triagens realizadas
                </p>

            </div>


            <div class="icon">

                <i class="fas fa-notes-medical"></i>

            </div>


        </div>

    </div>


</div>







<div class="card card-primary card-outline">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtros

        </h3>

    </div>




    <div class="card-body">


        <form method="GET"
              action="{{ route('pse.consolidado') }}">


            <div class="row">



                <div class="col-md-3">

                    <label>Ano</label>

                    <select name="ano"
                            class="form-control">


                        @for($i = date('Y'); $i >= date('Y')-5; $i--)

                            <option value="{{ $i }}"
                                {{ $ano == $i ? 'selected' : '' }}>

                                {{ $i }}

                            </option>

                        @endfor


                    </select>


                </div>





                <div class="col-md-3">

                    <label>Mês</label>


                    <select name="mes"
                            class="form-control">


                        @for($m = 1; $m <= 12; $m++)


                            <option value="{{ $m }}"
                                {{ $mes == $m ? 'selected' : '' }}>


                                {{ str_pad($m,2,'0',STR_PAD_LEFT) }}


                            </option>


                        @endfor


                    </select>


                </div>





                <div class="col-md-3">


                    <label>UBS</label>


                    <input
                        type="text"
                        class="form-control"
                        value="{{ Auth::user()->unidade->unidade ?? '' }}"
                        readonly>


                </div>





                <div class="col-md-3">


                    <label>&nbsp;</label>


                    <button type="submit"
                            class="btn btn-primary btn-block">


                        <i class="fas fa-search"></i>


                        Gerar Consolidado


                    </button>


                </div>




            </div>


        </form>


    </div>


</div>
<div class="card">


    <div class="card-header bg-primary">

        <h3 class="card-title">

            <i class="fas fa-school"></i>

            Escolas

        </h3>


    </div>





    <div class="card-body table-responsive p-0">


        <table class="table table-bordered table-striped table-hover">


            <thead>

                <tr>

                    <th width="50">
                        +
                    </th>


                    <th>
                        Escola
                    </th>


                    <th>
                        Período
                    </th>


                    <th>
                        Alunos Cadastrados
                    </th>


                    <th>
                        TCLE
                    </th>


                    <th>
                        Triagem
                    </th>


                    <th>
                        Avaliações
                    </th>


                    <th>
                        Status
                    </th>


                </tr>

            </thead>




            <tbody>



            @forelse($dados as $escola)



                <tr>


                    <td class="text-center">


                        <button
                            type="button"
                            class="btn btn-sm btn-primary btn-expandir"
                            data-id="{{ $escola['idescola'] }}">


                            <i class="fas fa-plus"></i>


                        </button>


                    </td>





                    <td>

                        {{ $escola['escola'] }}

                    </td>





                    <td class="text-center">


                        {{ \Carbon\Carbon::create()
                            ->month((int)$mes)
                            ->locale('pt_BR')
                            ->monthName
                        }}/{{ $ano }}


                    </td>





                    <td class="text-center">

                        {{ number_format($escola['alunos_total'],0,',','.') }}

                    </td>





                    <td class="text-center">

                        {{ $escola['tcle'] }}

                    </td>





                    <td class="text-center">

                        {{ $escola['triagem'] }}

                    </td>





                    <td class="text-center">

                        {{ $escola['avaliacoes'] }}

                    </td>





                    <td>


                        @if(!empty($escola['consolidado']))


                            <span class="badge badge-primary">

                                Consolidado informado

                            </span>


                        @elseif($escola['avaliacoes'] > 0)


                            <span class="badge badge-success">

                                Em andamento

                            </span>


                        @else


                            <span class="badge badge-secondary">

                                Não iniciado

                            </span>


                        @endif


                    </td>



                </tr>







                <tr
                    id="detalhe-{{ $escola['idescola'] }}"
                    class="linha-detalhe"
                    style="display:none;">


                    <td colspan="8">



                        <div class="card card-outline card-primary mb-0">


                            <div class="card-header">


                                <h5 class="mb-0">

                                    <i class="fas fa-edit"></i>

                                    Informações da Escola

                                </h5>


                            </div>




                            <div class="card-body">



                                <form method="POST"
                                      action="{{ route('pse.consolidado.salvar') }}">


                                    @csrf



                                    <input type="hidden"
                                           name="idescola"
                                           value="{{ $escola['idescola'] }}">


                                    <input type="hidden"
                                           name="ano"
                                           value="{{ $ano }}">


                                    <input type="hidden"
                                           name="mes"
                                           value="{{ $mes }}">





                                    <div class="row">



                                        <div class="col-md-4">

                                            <label>
                                                CD sem auxiliar
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="cd_sem_auxiliar"
                                                value="{{ $escola['consolidado']->cd_sem_auxiliar ?? '' }}">


                                        </div>





                                        <div class="col-md-4">

                                            <label>
                                                CD + 1 ASB
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="cd_asb"
                                                value="{{ $escola['consolidado']->cd_asb ?? '' }}">


                                        </div>





                                        <div class="col-md-4">

                                            <label>
                                                CD + 1 ASB + 1 TSB
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="cd_asb_tsb"
                                                value="{{ $escola['consolidado']->cd_asb_tsb ?? '' }}">


                                        </div>


                                    </div>





                                    <hr>



                                    <h5>

                                        <i class="fas fa-users"></i>

                                        Ações Educativas

                                    </h5>




                                    <div class="row">



                                        <div class="col-md-4">


                                            <label>
                                                Pais / Responsáveis
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="grupo_pais"
                                                value="{{ $escola['consolidado']->grupo_pais ?? '' }}">


                                        </div>





                                        <div class="col-md-4">


                                            <label>
                                                Professores / Funcionários
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="grupo_professores_funcionarios"
                                                value="{{ $escola['consolidado']->grupo_professores_funcionarios ?? '' }}">


                                        </div>





                                        <div class="col-md-4">


                                            <label>
                                                Alunos
                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="grupo_alunos"
                                                value="{{ $escola['consolidado']->grupo_alunos ?? '' }}">


                                        </div>



                                    </div>
                                       <hr>




                                    <h5>

                                        <i class="fas fa-tooth"></i>

                                        Procedimentos Coletivos

                                    </h5>





                                    <div class="row">



                                        <div class="col-md-6">


                                            <label>

                                                Escovação supervisionada

                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="escovacao_supervisionada"
                                                value="{{ $escola['consolidado']->escovacao_supervisionada ?? '' }}">


                                        </div>





                                        <div class="col-md-6">


                                            <label>

                                                Aplicação tópica de flúor gel

                                            </label>


                                            <input
                                                type="number"
                                                class="form-control"
                                                name="aplicacao_fluor_gel"
                                                value="{{ $escola['consolidado']->aplicacao_fluor_gel ?? '' }}">


                                        </div>



                                    </div>





                                    <div class="text-right mt-3">


                                        <button
                                            type="submit"
                                            class="btn btn-success">


                                            <i class="fas fa-save"></i>


                                            Salvar


                                        </button>


                                    </div>



                                </form>



                            </div>


                        </div>



                    </td>


                </tr>



            @empty


                <tr>


                    <td colspan="8"
                        class="text-center">


                        Nenhuma escola encontrada.


                    </td>


                </tr>


            @endforelse



            </tbody>


        </table>



    </div>


</div>

@stop






@section('js')


<script>


$(document).on('click','.btn-expandir',function(){


    let id = $(this).data('id');


    let linha = $('#detalhe-' + id);



    linha.toggle();



    $(this)
        .find('i')
        .toggleClass(
            'fa-plus fa-minus'
        );


});



</script>


@endsection                                 