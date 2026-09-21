@extends('adminlte::page')

@section('title', 'Criar Votação')

@section('content_header')

    <h1>Criar Novo Evento</h1>

@stop


@section('content')


@if ($errors->any())

<div class="alert alert-danger">

    <ul>

        @foreach ($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif



@if (session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif



@if (session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif



<div class="card">


<div class="card-body">


<form action="{{ route('votacao-eventos.store') }}"
      method="POST"
      enctype="multipart/form-data">


@csrf



{{-- FOTO DO EVENTO --}}

<div class="row">


<div class="col-md-12 text-center">


<img id="previewFoto"
     src="{{ asset('assets/img/photo1.png') }}"
     class="img-thumbnail mb-3"
     style="width:260px;height:170px;object-fit:cover;">


</div>



<div class="col-md-12">


<div class="custom-file">


<input type="file"
       name="foto"
       id="foto"
       class="custom-file-input"
       accept="image/*">


<label class="custom-file-label">

Escolher imagem...

</label>


</div>


<small class="text-muted">

Formatos permitidos: JPG, JPEG e PNG.

</small>


</div>


</div>



<hr>



<h4 class="mb-3">

<i class="fas fa-info-circle"></i>

Dados do Evento

</h4>




<div class="form-group">


<label>Nome do Evento</label>


<input type="text"
       name="titulo"
       class="form-control"
       placeholder="Ex.: Eleição CIPA 2026"
       required>


</div>




<div class="form-group">


<label>Descrição</label>


<textarea name="descricao"
          rows="4"
          class="form-control"></textarea>


</div>




<div class="row">


<div class="col-md-6">


<label>Data/Hora Início</label>


<input type="datetime-local"
       name="inicio"
       class="form-control"
       required>


</div>



<div class="col-md-6">


<label>Data/Hora Fim</label>


<input type="datetime-local"
       name="fim"
       class="form-control"
       required>


</div>


</div>



<hr>


<h4 class="mb-3">

<i class="fas fa-poll"></i>

Divulgação do Resultado

</h4>



<div class="row">


<div class="col-md-6">


<label>
Data/Hora da Divulgação 
<span class="text-danger">*</span>
</label>


<input type="datetime-local"
       name="resultado_em"
       class="form-control"
       required>


<small class="text-muted">

O resultado ficará disponível nesta data e hora para os participantes aptos que registraram voto neste evento.

A divulgação deve ocorrer no mesmo horário ou após o encerramento da votação.

</small>


</div>


</div>



<br>



{{-- INFORMATIVO DE AGRUPAMENTO --}}

<div class="alert alert-info">


<i class="fas fa-info-circle"></i>


<strong>
Regra de apresentação dos resultados:
</strong>


<br>


Eventos da mesma unidade que possuem a mesma data e horário de divulgação do resultado serão apresentados como uma única apuração.


<br>


Os cargos serão exibidos separados dentro do resultado da eleição.


</div>



                {{-- STATUS --}}

                <div class="form-group">

                    <label>Status</label>


                    <select name="ativo"
                            class="form-control">


                        <option value="1">

                            Ativo

                        </option>


                        <option value="0">

                            Inativo

                        </option>


                    </select>


                </div>



                <hr>



                <h4>

                    <i class="fas fa-user-check"></i>

                    Regras da Eleição

                </h4>




                <div class="row">


                    <div class="col-md-6">


                        <div class="custom-control custom-switch">


                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="validar_unidade"
                                   name="validar_unidade"
                                   value="1">


                            <label class="custom-control-label"
                                   for="validar_unidade">

                                Validar Unidade

                            </label>


                        </div>


                    </div>





                    <div class="col-md-6">


                        <div class="custom-control custom-switch">


                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="validar_cbo"
                                   name="validar_cbo"
                                   value="1">


                            <label class="custom-control-label"
                                   for="validar_cbo">

                                Validar CBO

                            </label>


                        </div>


                    </div>


                </div>




                <br>





                {{-- UNIDADES PERMITIDAS --}}


                <div id="divUnidades" style="display:none;">


                    <div class="form-group">


                        <label>

                            <i class="fas fa-hospital"></i>

                            Unidades Permitidas

                        </label>




                        <select name="unidades[]"
                                class="form-control select2"
                                multiple
                                style="width:100%;">



                            @foreach ($unidades as $unidade)


                                <option value="{{ $unidade->idunidade }}">


                                    {{ $unidade->unidade }}


                                </option>


                            @endforeach



                        </select>



                        <small class="text-muted">

                            Se habilitado, somente usuários destas unidades poderão participar.

                        </small>



                    </div>


                </div>






                {{-- CBOS PERMITIDOS --}}


                <div id="divCbos" style="display:none;">


                    <div class="form-group">


                        <label>


                            <i class="fas fa-user-md"></i>

                            CBOs Permitidos


                        </label>




                        <select name="cbos[]"
                                class="form-control select2"
                                multiple
                                style="width:100%;">



                            @foreach ($cbos as $cbo)


                                <option value="{{ $cbo->codigo }}">


                                    {{ $cbo->codigo }} - {{ $cbo->descricao }}


                                </option>


                            @endforeach



                        </select>



                        <small class="text-muted">

                            Se habilitado, somente usuários com estes CBOs poderão participar.

                        </small>



                    </div>


                </div>






                <hr>





                <div class="d-flex justify-content-between">



                    <a href="{{ route('votacao-eventos.index') }}"
                       class="btn btn-secondary">


                        <i class="fas fa-arrow-left"></i>

                        Cancelar


                    </a>





                    <button type="submit"
                            class="btn btn-success">



                        <i class="fas fa-save"></i>

                        Salvar Evento



                    </button>



                </div>



            </form>



        </div>



    </div>

    @stop
@section('css')


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet" />


<style>


.select2-container--default 
.select2-selection--multiple {


    min-height:38px;


}


.select2-selection__choice {


    font-size:13px;


}



.img-thumbnail{


    border-radius:10px;


}



/* Correção visual Select2 no AdminLTE */

.select2-container--default 
.select2-selection--multiple {


    background-color:#fff !important;

    border:1px solid #ced4da !important;

}



.select2-container--default 
.select2-selection--multiple 
.select2-selection__choice {


    background-color:#007bff !important;

    border-color:#007bff !important;

    color:#fff !important;


}



.select2-container--default 
.select2-results__option {


    color:#212529 !important;

    background:#fff !important;


}



.select2-container--default 
.select2-results__option--highlighted {


    background-color:#007bff !important;

    color:#fff !important;


}


</style>


@stop





@section('js')


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>


$(function () {



    /*
    |--------------------------------------------------------------------------
    | SELECT2
    |--------------------------------------------------------------------------
    */


    $('.select2').select2({

        placeholder:'Selecione...',

        width:'100%',

        allowClear:true

    });





    /*
    |--------------------------------------------------------------------------
    | PREVIEW FOTO
    |--------------------------------------------------------------------------
    */


    $('#foto').change(function () {


        let arquivo = this.files[0];


        if (!arquivo) {

            return;

        }



        $('.custom-file-label').text(arquivo.name);



        let reader = new FileReader();



        reader.onload = function(e){


            $('#previewFoto')
                .attr('src', e.target.result);


        };



        reader.readAsDataURL(arquivo);



    });






    /*
    |--------------------------------------------------------------------------
    | VALIDAR UNIDADE
    |--------------------------------------------------------------------------
    */


    $('#validar_unidade').change(function () {



        if ($(this).is(':checked')) {



            $('#divUnidades')
                .slideDown();



        } else {



            $('#divUnidades')
                .slideUp();



            $('select[name="unidades[]"]')
                .val(null)
                .trigger('change');



        }


    });







    /*
    |--------------------------------------------------------------------------
    | VALIDAR CBO
    |--------------------------------------------------------------------------
    */


    $('#validar_cbo').change(function () {



        if ($(this).is(':checked')) {



            $('#divCbos')
                .slideDown();



        } else {



            $('#divCbos')
                .slideUp();



            $('select[name="cbos[]"]')
                .val(null)
                .trigger('change');



        }


    });







    /*
    |--------------------------------------------------------------------------
    | RESTAURA ESTADO INICIAL
    |--------------------------------------------------------------------------
    */


    if ($('#validar_unidade').is(':checked')) {


        $('#divUnidades').show();


    }



    if ($('#validar_cbo').is(':checked')) {


        $('#divCbos').show();


    }



});



</script>


@stop
