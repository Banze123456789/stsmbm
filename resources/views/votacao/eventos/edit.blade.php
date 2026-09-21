@extends('adminlte::page')

@section('title', 'Editar Evento')

@section('content_header')
    <h1>
        Editar Evento
    </h1>
@stop


@section('css')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">


    <style>
        .select2-container--default .select2-selection--multiple {

            min-height: 38px;

        }

        .select2-selection__choice {

            font-size: 13px;

        }
    </style>

@stop



@section('content')


    <div class="card">


        <div class="card-body">


            @if (session('success'))
                <div class="alert alert-success">

                    {{ session('success') }}

                </div>
            @endif



            @if (session('error'))
                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>
            @endif




            <form method="POST" action="{{ route('votacao-eventos.update', $evento->id) }}" enctype="multipart/form-data">


                @csrf

                @method('PUT')





                {{-- FOTO DO EVENTO --}}


                <div class="form-group text-center">


                    <label>

                        Foto do Evento

                    </label>


                    <br>


                    <img id="previewFoto"
                        src="{{ $evento->foto ? asset('storage/' . $evento->foto) : asset('assets/img/photo1.png') }}"
                        class="img-thumbnail mb-3" style="width:260px;height:170px;object-fit:cover;">



                    <div class="custom-file">


                        <input type="file" name="foto" id="foto" class="custom-file-input" accept="image/*">



                        <label class="custom-file-label">

                            Escolher nova imagem...

                        </label>


                    </div>



                    <small class="text-muted">


                        Caso não selecione uma nova imagem,
                        a foto atual será mantida.


                    </small>



                </div>





                <hr>






                {{-- TÍTULO --}}


                <div class="form-group">


                    <label>

                        Título

                    </label>



                    <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $evento->titulo) }}"
                        required @if (now()->gte($evento->inicio)) readonly @endif>
                    @if (now()->gte($evento->inicio))
                        <small class="text-danger">
                            O título do evento não pode ser alterado após o início da votação.
                        </small>
                    @endif


                </div>







                {{-- DESCRIÇÃO --}}


                <div class="form-group">


                    <label>

                        Descrição

                    </label>



                    <textarea name="descricao" class="form-control" rows="3">{{ old('descricao', $evento->descricao) }}</textarea>


                </div>







                {{-- INÍCIO --}}


                <div class="form-group">


                    <label>


                        Início



                        @if ($evento->votos()->exists())
                            <span class="badge badge-warning">

                                Bloqueado

                            </span>
                        @endif



                    </label>





                    <input type="datetime-local" name="inicio" class="form-control"
                        value="{{ old('inicio', \Carbon\Carbon::parse($evento->inicio)->format('Y-m-d\TH:i')) }}"
                        @if ($evento->votos()->exists()) readonly @endif>





                    @if ($evento->votos()->exists())
                        <small class="text-danger">


                            A data inicial não pode ser alterada
                            porque já existem votos registrados.


                        </small>
                    @endif



                </div>








                {{-- FIM --}}


                <div class="form-group">


                    <label>

                        Fim

                    </label>



                    <input type="datetime-local" name="fim" class="form-control"
                        value="{{ old('fim', \Carbon\Carbon::parse($evento->fim)->format('Y-m-d\TH:i')) }}">



                    <small class="text-muted">


                        A data final pode ser alterada mesmo
                        após existirem votos registrados.


                    </small>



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

        <input
            type="datetime-local"
            name="resultado_em"
            class="form-control"
            value="{{ old('resultado_em', optional($evento->resultado_em)->format('Y-m-d\TH:i')) }}"
            required>

        <small class="text-muted">
            O resultado ficará disponível nesta data e hora para os participantes
            aptos que registraram voto neste evento.
        </small>

    </div>

</div>

<hr>





                {{-- ALERTA VOTAÇÃO INICIADA --}}


                @if (now()->gte($evento->inicio))
                    <div class="alert alert-warning">


                        <i class="fas fa-lock"></i>


                        A votação já iniciou.


                        <br>


                        Unidades e CBOs já cadastrados não podem
                        ser removidos. Somente novos registros poderão
                        ser adicionados.


                    </div>
                @endif
                {{-- STATUS --}}


                <div class="form-group">


                    <label>

                        Status

                    </label>



                    <select name="ativo" class="form-control">


                        <option value="1" {{ $evento->ativo ? 'selected' : '' }}>

                            Ativo

                        </option>



                        <option value="0" {{ !$evento->ativo ? 'selected' : '' }}>

                            Inativo

                        </option>


                    </select>


                </div>







                <hr>





                <h4>

                    <i class="fas fa-user-check"></i>

                  Regras da Eleição

                </h4>


                {{-- VALIDAR UNIDADE --}}



                <div class="form-group">


                    <div class="custom-control custom-switch">


                        <input type="checkbox" class="custom-control-input" id="validar_unidade" name="validar_unidade"
                            value="1" {{ $evento->validar_unidade ? 'checked' : '' }}>



                        <label class="custom-control-label" for="validar_unidade">


                           Validar Unidade


                        </label>



                    </div>


                </div>


                {{-- UNIDADES PERMITIDAS --}}



                <div id="divUnidades" style="{{ $evento->validar_unidade ? '' : 'display:none;' }}">



                    <div class="form-group">



                        <label>


                            <i class="fas fa-hospital"></i>


                            Unidades Permitidas



                        </label>





                        @php

                            $unidadesSelecionadas = $evento->unidadesPermitidas

                                ->pluck('idunidade')

                                ->toArray();

                        @endphp






                        <select name="unidades[]" class="form-control select2" multiple style="width:100%">





                            @foreach ($unidades as $unidade)
                                <option value="{{ $unidade->idunidade }}"
                                    {{ in_array($unidade->idunidade, $unidadesSelecionadas) ? 'selected' : '' }}
                                    @if (now()->gte($evento->inicio) && in_array($unidade->idunidade, $unidadesSelecionadas)) disabled @endif>



                                    {{ $unidade->unidade }}




                                    @if (now()->gte($evento->inicio) && in_array($unidade->idunidade, $unidadesSelecionadas))
                                        - Bloqueada
                                    @endif



                                </option>
                            @endforeach



                        </select>






                        @if (now()->gte($evento->inicio))
                            <small class="text-danger">


                                As unidades já vinculadas não podem
                                ser removidas após o início da votação.


                            </small>
                        @endif



                    </div>



                </div>

                {{-- VALIDAR CBO --}}



                <div class="form-group">


                    <div class="custom-control custom-switch">


                        <input type="checkbox" class="custom-control-input" id="validar_cbo" name="validar_cbo"
                            value="1" {{ $evento->validar_cbo ? 'checked' : '' }}>



                        <label class="custom-control-label" for="validar_cbo">
                        Validar CBO


                        </label>



                    </div>


                </div>
                {{-- CBO PERMITIDOS --}}



                <div id="divCbos" style="{{ $evento->validar_cbo ? '' : 'display:none;' }}">



                    <div class="form-group">



                        <label>


                            <i class="fas fa-user-md"></i>


                            CBOs Permitidos



                        </label>





                        @php

                            $cbosSelecionados = $evento->cbosPermitidos

                                ->pluck('cbo')

                                ->toArray();

                        @endphp







                        <select name="cbos[]" class="form-control select2" multiple style="width:100%">






                            @foreach ($cbos as $cbo)
                                <option value="{{ $cbo->codigo }}"
                                    {{ in_array($cbo->codigo, $cbosSelecionados) ? 'selected' : '' }}
                                    @if (now()->gte($evento->inicio) && in_array($cbo->codigo, $cbosSelecionados)) disabled @endif>



                                    {{ $cbo->descricao }}





                                    @if (now()->gte($evento->inicio) && in_array($cbo->codigo, $cbosSelecionados))
                                        - Bloqueado
                                    @endif



                                </option>
                            @endforeach





                        </select>








                        @if (now()->gte($evento->inicio))
                            <small class="text-danger">


                                Os CBOs já vinculados não podem
                                ser removidos após o início da votação.


                            </small>
                        @endif



                    </div>



                </div>








                <hr>







                {{-- BOTÕES --}}


               

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('votacao-eventos.index') }}"
                        class="btn btn-secondary">

                            <i class="fas fa-arrow-left"></i>
                            Voltar

                        </a>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="fas fa-save"></i>
                            Salvar Alterações

                        </button>

                    </div>








            </form>



        </div>


    </div>



@stop







@section('js')



    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <script>
        $(function() {



            /*
            |--------------------------------------------------------------------------
            | SELECT2
            |--------------------------------------------------------------------------
            */


            $('.select2').select2({


                width: '100%',


                placeholder: 'Selecione...'


            });







            /*
            |--------------------------------------------------------------------------
            | PREVIEW FOTO
            |--------------------------------------------------------------------------
            */


            $('#foto').change(function() {



                let arquivo = this.files[0];



                if (!arquivo) {

                    return;

                }





                $('.custom-file-label')

                    .text(arquivo.name);







                let reader = new FileReader();




                reader.onload = function(e) {



                    $('#previewFoto')

                        .attr(

                            'src',

                            e.target.result

                        );



                }





                reader.readAsDataURL(arquivo);



            });










            /*
            |--------------------------------------------------------------------------
            | MOSTRAR / ESCONDER UNIDADES
            |--------------------------------------------------------------------------
            */


            $('#validar_unidade').change(function() {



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
            | MOSTRAR / ESCONDER CBO
            |--------------------------------------------------------------------------
            */


            $('#validar_cbo').change(function() {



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



        });
    </script>



@stop
