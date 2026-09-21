@extends('adminlte::page')

@section('title', 'Registro Mensal Mutirão Apoio')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-tooth text-primary"></i>

            Registro Mensal Mutirão Apoio

        </h1>


        <small class="text-muted">

            UBS:
            {{ Auth::user()->unidade->unidade ?? '' }}

            |

            {{ \Carbon\Carbon::create()
                ->month((int) $mes)
                ->locale('pt_BR')
                ->monthName
            }} / {{ $ano }}

        </small>


    </div>

</div>

@stop




@section('content')



@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="fas fa-check-circle"></i>

    {{ session('success') }}


    <button type="button"
            class="close"
            data-dismiss="alert">

        <span>&times;</span>

    </button>


</div>

@endif







<div class="row">



    <div class="col-md-3">


        <div class="small-box bg-info">


            <div class="inner">


                <h3>
                    {{ $dados['triagens'] }}
                </h3>


                <p>
                    Triagens realizadas (Dia B)
                </p>


            </div>


            <div class="icon">

                <i class="fas fa-notes-medical"></i>

            </div>


        </div>


    </div>





    <div class="col-md-3">


        <div class="small-box bg-success">


            <div class="inner">


                <h3>
                    {{ $dados['verniz'] }}
                </h3>


                <p>
                    Alunos com verniz fluoretado
                </p>


            </div>


            <div class="icon">

                <i class="fas fa-flask"></i>

            </div>


        </div>


    </div>





    <div class="col-md-3">


        <div class="small-box bg-warning">


            <div class="inner">


                <h3>
                    {{ $dados['art'] }}
                </h3>


                <p>
                    Dentes que receberam ART
                </p>


            </div>


            <div class="icon">

                <i class="fas fa-tooth"></i>

            </div>


        </div>


    </div>





    <div class="col-md-3">


        <div class="small-box bg-danger">


            <div class="inner">


                <h3>
                    {{ $dados['cariostatico'] }}
                </h3>


                <p>
                    Alunos com cariostático
                </p>


            </div>


            <div class="icon">

                <i class="fas fa-user-graduate"></i>

            </div>


        </div>


    </div>



</div>
<div class="card card-primary card-outline">


    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtro do Período

        </h3>


    </div>




    <div class="card-body">


        <form method="GET"
              action="{{ route('pse.mutirao_apoio.index') }}">


            <div class="row">



                <div class="col-md-3">


                    <label>
                        Ano
                    </label>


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


                    <label>
                        Mês
                    </label>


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


                    <label>
                        UBS
                    </label>


                    <input type="text"
                           class="form-control"
                           value="{{ Auth::user()->unidade->unidade ?? '' }}"
                           readonly>


                </div>





                <div class="col-md-3">


                    <label>
                        &nbsp;
                    </label>


                    <button type="submit"
                            class="btn btn-primary btn-block">


                        <i class="fas fa-search"></i>

                        Consultar


                    </button>


                </div>


            </div>


        </form>


    </div>


</div>







{{-- RESUMO DO PREENCHIMENTO --}}


<div class="card card-success">


    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-clipboard-check"></i>

            Informações do Mutirão Apoio

        </h3>


        <div class="card-tools">


            <button
                type="button"
                class="btn btn-sm btn-success btn-expandir"
                data-id="mutirao">


                <i class="fas fa-plus"></i>


            </button>


        </div>


    </div>



    <div class="card-body">


        @if(isset($dados['registros']) && count($dados['registros']) > 0)


            <div class="table-responsive">


                <table class="table table-bordered table-striped">


                    <thead>

                        <tr>

                            <th>Dentista</th>
                            <th>Horas em mutirão</th>
                            <th>Escovação supervisionada</th>
                            <th>Fluorterapia Gel</th>
                            <th>Ação</th>

                        </tr>

                    </thead>


                    <tbody>


                    @foreach($dados['registros'] as $registro)


                        <tr>

                            <td>
                                {{ $registro->dentista }}
                            </td>


                            <td class="text-center">
                                {{ $registro->quantidade_horas_mutirao }}
                            </td>


                            <td class="text-center">
                                {{ $registro->alunos_escovacao_supervisionada }}
                            </td>


                            <td class="text-center">
                                {{ $registro->alunos_fluorterapia_gel ?? 0 }}
                            </td>


                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary btn-editar-mutirao"
                                    data-id="{{ $registro->id }}">

                                    <i class="fas fa-edit"></i>
                                    Editar

                                </button>

                            </td>


                        </tr>


                    @endforeach


                    </tbody>


                </table>


            </div>


        @else


            <span class="badge badge-warning">
                Aguardando preenchimento
            </span>


        @endif


    </div>


</div>





{{-- ACORDEÃO DE PREENCHIMENTO --}}



<div id="detalhe-mutirao"
     class="linha-detalhe"
     style="display:none;">



<div class="card card-outline card-success">


    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-edit"></i>

            Preencher informações

        </h3>


    </div>





    <div class="card-body">



<form id="form-mutirao"
      method="POST"
      action="{{ route('pse.mutirao_apoio.salvar') }}">


@csrf



<input type="hidden"
       id="mutirao_id"
       name="id"
       value="">


<input type="hidden"
       name="ano"
       value="{{ $ano }}">



<input type="hidden"
       name="mes"
       value="{{ $mes }}">





<div class="row align-items-end">


    <div class="col-md-6 mb-3">

        <label>
            Profissional
        </label>


        <select name="idcolaborador"
                class="form-control"
                required>


            <option value="">
                Selecione o dentista
            </option>


            @foreach($dentistas as $dentista)

                <option value="{{ $dentista->id_colab }}">

                    {{ $dentista->nome }}

                    @if($dentista->nr_conselho)
                        - {{ $dentista->nr_conselho }}
                    @endif

                </option>

            @endforeach


        </select>


    </div>




    <div class="col-md-2 mb-3">

        <label>
            QUANTIDADE DE HORAS EM MUTIRÃO
        </label>


        <input type="number"
               min="0"
               class="form-control"
               name="quantidade_horas_mutirao"
               value="">


    </div>




    <div class="col-md-2 mb-3">

        <label>
            N° DE ALUNOS QUE RECEBERAM ESCOVAÇÃO SUPERVISIONADA
        </label>


        <input type="number"
               min="0"
               class="form-control"
               name="alunos_escovacao_supervisionada"
               value="">


    </div>




    <div class="col-md-2 mb-3">

        <label>
            N° DE ALUNOS QUE RECEBERAM FLUORTERAPIA GEL
        </label>


        <input type="number"
               min="0"
               class="form-control"
               name="alunos_fluorterapia_gel"
               value="">


    </div>


</div>



<div class="text-right">


    <button type="submit"
            class="btn btn-success">


        <i class="fas fa-save"></i>


        Salvar Registro


    </button>


</div>



</form>



    </div>


</div>


</div>









{{-- DADOS AUTOMÁTICOS DAS AVALIAÇÕES --}}



<div class="card">


    <div class="card-header bg-primary">


        <h3 class="card-title">


            <i class="fas fa-chart-bar"></i>


            Dados das Avaliações - Mutirão Apoio


        </h3>


    </div>





    <div class="card-body">


        <div class="row">





            <div class="col-md-3">


                <label>

                    Triagens realizadas (Dia B)

                </label>


                <input type="text"
                       class="form-control text-center"
                       readonly
                       value="{{ $dados['triagens'] }}">


            </div>






            <div class="col-md-3">


                <label>

                    Nº de alunos que receberam verniz fluoretado

                </label>


                <input type="text"
                       class="form-control text-center"
                       readonly
                       value="{{ $dados['verniz'] }}">


            </div>






            <div class="col-md-2">


                <label>

                    Nº de dentes com ART

                </label>


                <input type="text"
                       class="form-control text-center"
                       readonly
                       value="{{ $dados['art'] }}">


            </div>






            <div class="col-md-2">


                <label>

                    Nº de alunos com selante

                </label>


                <input type="text"
                       class="form-control text-center"
                       readonly
                       value="{{ $dados['selante'] }}">


            </div>






            <div class="col-md-2">


                <label>

                    Nº de alunos com cariostático

                </label>


                <input type="text"
                       class="form-control text-center"
                       readonly
                       value="{{ $dados['cariostatico'] }}">


            </div>



        </div>


    </div>


</div>





@stop






@section('js')


<script>


$(document).on('click','.btn-editar-mutirao',function(){


    let id = $(this).data('id');


    $.get(
        '/pse/mutirao-apoio/' + id + '/editar',
        function(dados){


            $('#detalhe-mutirao').show();


            $('#mutirao_id').val(dados.id);



            $('select[name="idcolaborador"]')
                .val(dados.idcolaborador)
                .trigger('change');



            $('input[name="quantidade_horas_mutirao"]')
                .val(dados.quantidade_horas_mutirao);



            $('input[name="alunos_escovacao_supervisionada"]')
                .val(dados.alunos_escovacao_supervisionada);



            $('input[name="alunos_fluorterapia_gel"]')
                .val(dados.alunos_fluorterapia_gel);



            $('#form-mutirao')
                .attr(
                    'action',
                    '/pse/mutirao-apoio/' + id
                );


            if($('#form-mutirao input[name="_method"]').length == 0){

                $('#form-mutirao')
                    .append(
                        '<input type="hidden" name="_method" value="PUT">'
                    );

            }


        }
    );


});



$(document).on('click','.btn-expandir',function(){

    let id = $(this).data('id');

    $('#detalhe-' + id).toggle();


    $(this)
        .find('i')
        .toggleClass(
            'fa-plus fa-minus'
        );

});



</script>

@endsection