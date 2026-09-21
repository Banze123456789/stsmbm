@extends('adminlte::page')

@section('title', 'Nova Unidade')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1>

        <i class="fas fa-hospital"></i>

        Cadastro de Nova Unidade

    </h1>

</div>

@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary">

        <div class="card-header">

            <h3 class="card-title">

                Dados da Unidade

            </h3>

        </div>

        <form method="POST"
              id="form_gravar"
              action="{{ route('unidades.store') }}">

            @csrf

            <div class="card-body">

                {{-- PRIMEIRA LINHA --}}
                <div class="row">

                    <div class="col-lg-3 col-md-6">

                        <div class="form-group">

                            <label>

                                CNES <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="cnes"
                                name="cnes"
                                maxlength="7"
                                value="{{ old('cnes') }}"
                                placeholder="0000000">

                            <small id="erro-cnes"
                                   class="text-danger"
                                   style="display:none;">

                                CNES deve conter exatamente 7 dígitos.

                            </small>

                        </div>

                    </div>




                    <div class="col-lg-3 col-md-6">

                        <div class="form-group">

                            <label>

                                Centro de Custo
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="centro_custo"
                                name="centro_custo"
                                maxlength="10"
                                value="{{ old('centro_custo') }}"
                                placeholder="Ex.: 012345">

                            <small id="erro-centro_custo"
                                   class="text-danger"
                                   style="display:none;">

                                Informe no mínimo 6 dígitos.

                            </small>

                        </div>

                    </div>




                    <div class="col-lg-6 col-md-12">

                        <div class="form-group">

                            <label>

                                Unidade
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="unidade"
                                name="unidade"
                                value="{{ old('unidade') }}"
                                placeholder="Nome da Unidade">

                        </div>

                    </div>

                </div>




                {{-- SEGUNDA LINHA --}}
                <div class="row">

                    <div class="col-md-12">

                        <div class="form-group">

                            <label>

                                Endereço
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="endereco"
                                name="endereco"
                                value="{{ old('endereco') }}"
                                placeholder="Endereço completo">

                        </div>

                    </div>

                </div>




                {{-- TERCEIRA LINHA --}}
                <div class="row">

                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label>

                                CEP
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="cep"
                                name="cep"
                                maxlength="9"
                                value="{{ old('cep') }}"
                                placeholder="00000-000">

                        </div>

                    </div>




                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label>

                                Telefone
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="telefone"
                                name="telefone"
                                maxlength="9"
                                value="{{ old('telefone') }}"
                                placeholder="(11)99999-9999">

                        </div>

                    </div>




                    <div class="col-lg-4 col-md-12">

                        <div class="form-group">

                            <label>

                                E-mail
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="email@dominio.com.br">

                            <small id="erro-email"
                                   class="text-danger"
                                   style="display:none;">

                                E-mail inválido.

                            </small>

                        </div>

                    </div>

                </div>




                {{-- QUARTA LINHA --}}
                <div class="row">

                    <div class="col-md-12">

                        <div class="form-group">

                            <label>

                                Responsável
                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="responsavel"
                                name="responsavel"
                                value="{{ old('responsavel') }}"
                                placeholder="Nome do responsável">

                            <small class="text-danger">

                                Para o sistema de notificações o responsável deve
                                possuir perfil de gerente no módulo Usuários.

                            </small>

                        </div>

                    </div>

                </div>
                                {{-- QUINTA LINHA --}}
                <div class="row">

                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label>

                                Supervisão
                                <span class="text-danger">*</span>

                            </label>

                            <select name="id_sts"
                                    id="id_sts"
                                    class="form-control">

                                <option value="0">

                                    Selecione

                                </option>

                                @foreach($result_supervisao as $item)

                                    <option value="{{ trim($item->id_sts) }}"
                                        {{ (string) old('id_sts') === (string) trim($item->id_sts) ? 'selected' : '' }}>

                                        {{ $item->descricao }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>





                    <div class="col-lg-4 col-md-6">

                        <div class="form-group">

                            <label>

                                Coordenadoria
                                <span class="text-danger">*</span>

                            </label>

                            <select name="coordenadoria"
                                    id="coordenadoria"
                                    class="form-control">

                                <option value="0">

                                    Selecione

                                </option>

                                @foreach($result_coordenadoria as $item)

                                    <option value="{{ trim($item->coordenadoria) }}"
                                        {{ (string) old('coordenadoria') === (string) trim($item->coordenadoria) ? 'selected' : '' }}>

                                        {{ $item->coordenadoria }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>





                    <div class="col-lg-4 col-md-12">

                        <div class="form-group">

                            <label>

                                Serviço
                                <span class="text-danger">*</span>

                            </label>

                            <select name="idservico"
                                    id="idservico"
                                    class="form-control">

                                <option value="0">

                                    Selecione

                                </option>

                                @foreach($servicos as $servico)

                                    <option value="{{ $servico->idservico }}"
                                        {{ (string) old('idservico') === (string) $servico->idservico ? 'selected' : '' }}>

                                        {{ $servico->descricao }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>




                <input type="hidden"
                       name="os"
                       id="os"
                       value="{{ old('os') }}">





            </div>
            <!-- /.card-body -->





            <div class="card-footer">

                <div class="row">

                    <div class="col-md-6 col-12 mb-2 mb-md-0">

                        <a href="{{ route('unidades.index') }}"
                           class="btn btn-secondary btn-block">

                            <i class="fas fa-arrow-left"></i>

                            Cancelar

                        </a>

                    </div>





                    <div class="col-md-6 col-12">

                        <button type="button"
                                id="atualizar"
                                class="btn btn-primary btn-block">

                            <i class="fas fa-save"></i>

                            Salvar Unidade

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@stop

@section('css')

<style>

.card-title{

    font-weight:600;

}

.text-danger{

    font-size:.85rem;

}

</style>

@stop

@section('js')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function(){
        //==========================
    // CNES
    //==========================

    $('#cnes').on('input', function () {

        this.value = this.value.replace(/\D/g,'');

        if(this.value.length == 7){

            $('#erro-cnes').hide();

        }else{

            $('#erro-cnes').show();

        }

    });
    $('#telefone').on('input', function(){

        let valor = $(this).val();

        valor = valor.replace(/\D/g,'');

        $(this).val(valor);

    });



    //==========================
    // CENTRO DE CUSTO
    //==========================

    $('#centro_custo').on('input', function () {

        this.value = this.value.replace(/\D/g,'');

        if(this.value.length >= 6){

            $('#erro-centro_custo').hide();

        }else{

            $('#erro-centro_custo').show();

        }

    });




    //==========================
    // CEP
    //==========================

    $('#cep').on('input', function(){

        let v = $(this).val().replace(/\D/g,'');

        if(v.length > 5){

            v = v.substring(0,5) + '-' + v.substring(5,8);

        }

        $(this).val(v);

    });




    //==========================
    // TELEFONE
    //==========================

    $('#telefone').on('input', function(){

        let v = $(this).val().replace(/\D/g,'');

        if(v.length <= 10){

            v = v.replace(/^(\d{2})(\d)/,"($1) $2");
            v = v.replace(/(\d{4})(\d)/,"$1-$2");

        }else{

            v = v.replace(/^(\d{2})(\d)/,"($1) $2");
            v = v.replace(/(\d{5})(\d)/,"$1-$2");

        }

        $(this).val(v);

    });




    //==========================
    // EMAIL
    //==========================

    $('#email').on('keyup blur', function(){

        let email = $(this).val();

        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(regex.test(email)){

            $('#erro-email').hide();

        }else{

            $('#erro-email').show();

        }

    });




    //==========================
    // SALVAR
    //==========================

    $('#atualizar').click(function(){

        let erro = '';



        if($('#cnes').val().length != 7){

            erro += '- CNES inválido.<br>';

        }



        if($('#centro_custo').val().length < 6){

            erro += '- Centro de Custo inválido.<br>';

        }



        if($('#unidade').val().trim() == ''){

            erro += '- Informe a Unidade.<br>';

        }



        // if($('#endereco').val().trim() == ''){

        //     erro += '- Informe o Endereço.<br>';

        // }



        // if($('#cep').val().trim() == ''){

        //     erro += '- Informe o CEP.<br>';

        // }



        // if($('#telefone').val().trim() == ''){

        //     erro += '- Informe o Telefone.<br>';

        // }



        if($('#email').val().trim() == ''){

            erro += '- Informe o E-mail.<br>';

        }



        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(!regex.test($('#email').val())){

            erro += '- E-mail inválido.<br>';

        }



        if($('#responsavel').val().trim() == ''){

            erro += '- Informe o Responsável.<br>';

        }



        if($('#id_sts').val() == 0){

            erro += '- Selecione a Supervisão.<br>';

        }



        if($('#coordenadoria').val() == 0){

            erro += '- Selecione a Coordenadoria.<br>';

        }



        if($('#idservico').val() == 0){

            erro += '- Selecione o Serviço.<br>';

        }



        if(erro != ''){

            Swal.fire({

                icon:'error',

                title:'Campos obrigatórios',

                html:erro

            });

            return;

        }



        Swal.fire({

            icon:'question',

            title:'Confirmar cadastro?',

            text:'Deseja salvar esta unidade?',

            showCancelButton:true,

            confirmButtonText:'Salvar',

            cancelButtonText:'Cancelar'

        }).then((result)=>{

            if(result.isConfirmed){

                $('#form_gravar').submit();

            }

        });

    });

});

</script>

@stop


          