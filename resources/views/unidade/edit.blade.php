
@extends('adminlte::page')

@section('title', 'Detalhar Unidade')

@section('content_header')
<h1>UNIDADES</h1>
@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-hospital"></i>
                Dados da Unidade
            </h3>
        </div>

        <form method="POST"
              id="form_gravar"
              action="{{ route('unidades.update',['unidade'=>$unidades->idunidade]) }}">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="row">

                    {{-- CNES --}}
                    <div class="col-lg-3 col-md-4 col-sm-6">

                        <div class="form-group">

                            <label for="cnes">

                                CNES

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="cnes"
                                   name="cnes"
                                   maxlength="7"
                                   value="{{ old('cnes',$unidades->cnes) }}"
                                   placeholder="CNES">

                            <span id="erro-cnes"
                                  style="display:none;color:red">

                                CNES deve conter exatamente 7 dígitos.

                            </span>

                            <input type="hidden"
                                   name="os"
                                   value="{{ $unidades->os }}">

                        </div>

                    </div>



                    {{-- CENTRO DE CUSTO --}}
                    <div class="col-lg-3 col-md-4 col-sm-6">

                        <div class="form-group">

                            <label for="centro_custo">

                                Centro de Custo

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="centro_custo"
                                   name="centro_custo"
                                   maxlength="10"
                                   value="{{ old('centro_custo',$unidades->centro_custo) }}"
                                   placeholder="000123">

                            <small class="text-muted">

                                Apenas números

                            </small>

                        </div>

                    </div>



                    {{-- UNIDADE --}}
                    <div class="col-lg-6 col-md-12">

                        <div class="form-group">

                            <label for="unidade">

                                Unidade

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="unidade"
                                   name="unidade"
                                   value="{{ old('unidade',$unidades->unidade) }}"
                                   placeholder="Nome da Unidade">

                        </div>

                    </div>

                </div>



                <div class="row">

                    {{-- ENDEREÇO --}}
                    <div class="col-md-8">

                        <div class="form-group">

                            <label>

                                Endereço

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="endereco"
                                   name="endereco"
                                   value="{{ old('endereco',$unidades->endereco) }}"
                                   placeholder="Endereço">

                        </div>

                    </div>



                    {{-- CEP --}}
                    <div class="col-md-4">

                        <div class="form-group">

                            <label>

                                CEP

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="cep"
                                   name="cep"
                                   value="{{ old('cep',$unidades->cep) }}"
                                   placeholder="CEP">

                        </div>

                    </div>

                </div>



                <div class="row">

                    {{-- TELEFONE --}}
                    <div class="col-md-4">

                        <div class="form-group">

                            <label>

                                Telefone

                            </label>
                            <input type="text"
                                class="form-control"
                                id="telefone"
                                name="telefone"
                                maxlength="9"
                                placeholder="Telefone fixo com DDD"
                                value="{{ old('telefone',$unidades->telefone) }}">
                        </div>

                    </div>



                    {{-- EMAIL --}}
                    <div class="col-md-8">

                        <div class="form-group">

                            <label>

                                E-mail

                            </label>

                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   value="{{ old('email',$unidades->email) }}"
                                   placeholder="E-mail">

                            <span id="erro-email"
                                  style="display:none;color:red">

                                E-mail inválido.

                            </span>

                        </div>

                    </div>

                </div>



                <div class="row">

                    {{-- RESPONSÁVEL --}}
                    <div class="col-md-12">

                        <div class="form-group">

                            <label>

                                Responsável

                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="responsavel"
                                   name="responsavel"
                                   value="{{ old('responsavel',$unidades->responsavel) }}"
                                   placeholder="Responsável">

                            <small class="text-danger">

                                Para o sistema de notificação, o responsável deve pertencer ao grupo Gerente no módulo Usuários.

                            </small>

                        </div>

                    </div>

                </div>
               <div class="row">

                    {{-- SUPERVISÃO --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label for="id_sts">

                                Supervisão

                            </label>

                            <select name="id_sts"
                                    id="id_sts"
                                    class="form-control">

                                <option value="0">
                                    Selecione
                                </option>

                                @foreach($result_supervisao as $item)

                                    <option value="{{ trim($item->id_sts) }}"
                                        {{ (string) old('id_sts', trim($unidades->id_sts ?? '')) === (string) trim($item->id_sts) ? 'selected' : '' }}>

                                        {{ $item->descricao }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>



                    {{-- COORDENADORIA --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label for="coordenadoria">

                                Coordenadoria

                            </label>

                            <select name="coordenadoria"
                                    id="coordenadoria"
                                    class="form-control">

                                <option value="0">
                                    Selecione
                                </option>

                                @foreach($result_coordenadoria as $item)

                                    <option value="{{ trim($item->coordenadoria) }}"
                                        {{ (string) old('coordenadoria', trim($unidades->coordenadoria ?? '')) === (string) trim($item->coordenadoria) ? 'selected' : '' }}>

                                        {{ $item->coordenadoria }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>



                    {{-- SERVIÇO --}}
                    <div class="col-lg-4 col-md-12">

                        <div class="form-group">

                            <label for="idservico">

                                Serviço

                            </label>

                            <select name="idservico"
                                    id="idservico"
                                    class="form-control">

                                <option value="0">
                                    Selecione
                                </option>

                                @foreach($servicos as $servico)

                                    <option value="{{ trim($servico->idservico) }}"
                                        {{ (int) old('idservico', trim($unidades->idservico ?? '')) === (int) trim($servico->idservico) ? 'selected' : '' }}>

                                        {{ $servico->descricao }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

            </div>



            <div class="card-footer">

                <div class="row">

                    <div class="col-md-6 text-left mb-2">

                        <a href="{{ route('unidades.index') }}"
                           class="btn btn-secondary">

                            <i class="fas fa-times"></i>

                            Cancelar

                        </a>

                    </div>



                    <div class="col-md-6 text-md-right text-left">

                        <button type="button"
                                id="atualizar"
                                class="btn btn-warning">

                            <i class="fas fa-save"></i>

                            Atualizar Unidade

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@stop



@section('css')

@stop



@section('js')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).ready(function(){

    $('#email').on('input', function () {

        let email = $(this).val();

        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (regex.test(email)) {

            $('#erro-email').hide();

        } else {

            $('#erro-email').show();

        }

    });

    $('#telefone').on('input', function(){

        let valor = $(this).val();

        valor = valor.replace(/\D/g,'');

        $(this).val(valor);

    });





    /*
    |--------------------------------------------------------------------------
    | CNES
    |--------------------------------------------------------------------------
    */

    $('#cnes').on('input', function () {

        this.value = this.value.replace(/\D/g, '');

        let valor = $(this).val();

        if (valor.length == 7) {

            $('#erro-cnes').hide();

        } else {

            $('#erro-cnes').show();

        }

    });





    /*
    |--------------------------------------------------------------------------
    | Centro de Custo
    |--------------------------------------------------------------------------
    */

    $('#centro_custo').on('input', function () {

        this.value = this.value.replace(/\D/g, '');

    });






    /*
    |--------------------------------------------------------------------------
    | Atualizar
    |--------------------------------------------------------------------------
    */

    $('#atualizar').click(function(){

        let erro = '';

        let cnes = $('#cnes').val();

        let email = $('#email').val();

        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;




        if(cnes == '' || cnes.length != 7){

            erro += '- CNES inválido.<br>';

        }




        if($('#centro_custo').val() == ''){

            erro += '- Campo CENTRO DE CUSTO não pode ser vazio.<br>';

        }




        if($('#unidade').val() == ''){

            erro += '- Campo UNIDADE não pode ser vazio.<br>';

        }




        // if($('#endereco').val() == ''){

        //     erro += '- Campo ENDEREÇO não pode ser vazio.<br>';

        // }




        // if($('#cep').val() == ''){

        //     erro += '- Campo CEP não pode ser vazio.<br>';

        // }




        // if($('#telefone').val() == ''){

        //     erro += '- Campo TELEFONE não pode ser vazio.<br>';

        // }




        if($('#email').val() == ''){

            erro += '- Campo E-MAIL não pode ser vazio.<br>';

        }




        if(!regex.test(email)){

            erro += '- E-MAIL inválido.<br>';

        }




        if($('#responsavel').val() == ''){

            erro += '- Campo RESPONSÁVEL não pode ser vazio.<br>';

        }




        if($('#id_sts').val() == 0){

            erro += '- Campo SUPERVISÃO não pode ser vazio.<br>';

        }




        if($('#coordenadoria').val() == 0){

            erro += '- Campo COORDENADORIA não pode ser vazio.<br>';

        }




        if($('#idservico').val() == 0){

            erro += '- Campo SERVIÇO não pode ser vazio.<br>';

        }







        if(erro != ''){

            Swal.fire({

                icon: 'error',

                title: 'Foram encontrados erros',

                html: erro

            });

            return;

        }







        Swal.fire({

            title: 'Confirmar atualização?',

            text: 'Deseja realmente atualizar os dados desta unidade?',

            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Sim',

            cancelButtonText: 'Cancelar',

            confirmButtonColor: '#28a745',

            cancelButtonColor: '#dc3545'

        }).then((result)=>{

            if(result.isConfirmed){

                $('#form_gravar').submit();

            }

        });

    });

});

</script>

@stop





