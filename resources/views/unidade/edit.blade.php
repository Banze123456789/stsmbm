@extends('adminlte::page')



@section('title', 'Detalhar Unidade')



@section('content_header')

<h1 class="sis20-page-main-title"><i class="fas fa-hospital mr-2"></i>UNIDADES</h1>

@stop



@section('content')



<div class="container-fluid">  
  


    <div class="card card-primary sis20-unit-card">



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

                                   placeholder="0000-0000"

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





            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label for="os">OS</label>
                        <input type="text"
                               class="form-control"
                               id="os"
                               name="os"
                               value="{{ old('os', $unidades->os) }}">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label for="cod_servico">Código do Serviço</label>
                        <input type="text"
                               class="form-control @error('cod_servico') is-invalid @enderror"
                               id="cod_servico"
                               name="cod_servico"
                               value="{{ old('cod_servico', $unidades->cod_servico) }}"
                               placeholder="Código do serviço">
                        @error('cod_servico')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label for="is_cta">CTA</label>
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="is_cta"
                                   name="is_cta"
                                   value="1"
                                   {{ old('is_cta', $unidades->is_cta) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_cta">É CTA</label>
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



<style>

.sis20-page-header{

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:12px;

    margin-bottom:14px

}



.sis20-page-title{

    display:flex;

    align-items:center;

    gap:10px

}



.sis20-page-title h1{

    margin:0;

    font-size:24px;

    line-height:1.15;

    font-weight:600;

    color:#172033

}



.sis20-page-title i{

    font-size:19px

}



.sis20-page-subtitle{

    margin:3px 0 0 29px;

    font-size:12px;

    color:#6c757d

}



.sis20-unit-card{

    border:1px solid #e1e7ee;

    border-top:2px solid #007bff;

    border-radius:9px;

    box-shadow:0 2px 9px rgba(15,45,80,.06);

    overflow:hidden

}



.sis20-unit-card .card-header{

    min-height:48px;

    padding:10px 14px;

    display:flex;

    align-items:center;

    background:#fff;

    border-bottom:1px solid #edf0f3

}



.sis20-unit-card .card-title{

    margin:0;

    font-size:15px;

    font-weight:600;

    color:#172033

}



.sis20-unit-card .card-body{

    padding:16px

}



.sis20-unit-card .card-footer{

    padding:11px 14px;

    background:#f8fafc;

    border-top:1px solid #e5eaf0

}



.sis20-unit-card label{

    margin-bottom:5px;

    font-size:12px;

    font-weight:600;

    color:#24324a

}



.sis20-unit-card .form-group{

    margin-bottom:13px

}



.sis20-unit-card .form-control,

.sis20-unit-card select.form-control{

    height:36px;

    min-height:36px;

    font-size:12px;

    border-radius:6px

}



.sis20-unit-card textarea.form-control{

    height:auto

}



.sis20-unit-card small{

    font-size:11px

}



.sis20-unit-card .btn{

    height:36px;

    padding:0 13px;

    font-size:12px;

    border-radius:6px;

    display:inline-flex;

    align-items:center;

    justify-content:center

}



.sis20-unit-card .btn i{

    font-size:12px;

    margin-right:5px

}



.sis20-unit-card .card-footer .btn-block{

    width:100%

}



.sis20-unit-card .text-danger{

    font-size:11px

}



@media(max-width:768px){



    .sis20-page-title h1{

        font-size:20px

    }



    .sis20-page-subtitle{

        margin-left:0;

        font-size:11px

    }



    .sis20-page-header{

        align-items:flex-start

    }



    .sis20-unit-card .card-body{

        padding:12px

    }



    .sis20-unit-card .card-footer{

        padding:10px 12px

    }



}



.sis20-page-header h1,

.sis20-page-main-title{

    margin:0;

    font-size:24px;

    line-height:1.15;

    font-weight:600;

    color:#172033

}



.sis20-page-header h1 i,

.sis20-page-main-title i{

    font-size:18px

}



@media(max-width:768px){



    .sis20-page-header h1,

    .sis20-page-main-title{

        font-size:20px

    }



}

</style>



@stop





@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>



$(document).ready(function(){

    $('#cep').on('input', function () {
        let v = $(this).val().replace(/\D/g, '').substring(0, 8);
        if (v.length > 5) v = v.substring(0, 5) + '-' + v.substring(5);
        $(this).val(v);
    });



    $('#cep').trigger('input');
    $('#telefone').trigger('input');


    /*

    |--------------------------------------------------------------------------

    | E-MAIL

    |--------------------------------------------------------------------------

    */



    $('#email').on('input', function(){



        let email = $(this).val();



        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;



        if(regex.test(email)){



            $('#erro-email').hide();



        }else{



            $('#erro-email').show();



        }



    });





    /*

    |--------------------------------------------------------------------------

    | TELEFONE

    |--------------------------------------------------------------------------

    */



    $('#telefone').on('input', function () {
        let v = $(this).val().replace(/\D/g, '').substring(0, 8);

        if (v.length > 4) {
            v = v.substring(0, 4) + '-' + v.substring(4);
        }

        $(this).val(v);
    });





    /*

    |--------------------------------------------------------------------------

    | CNES

    |--------------------------------------------------------------------------

    */



    $('#cnes').on('input', function(){



        this.value = this.value.replace(/\D/g,'');



        let valor = $(this).val();



        if(valor.length == 7){



            $('#erro-cnes').hide();



        }else{



            $('#erro-cnes').show();



        }



    });





    /*

    |--------------------------------------------------------------------------

    | CENTRO DE CUSTO

    |--------------------------------------------------------------------------

    */



    $('#centro_custo').on('input', function(){



        this.value = this.value.replace(/\D/g,'');



    });





    /*

    |--------------------------------------------------------------------------

    | ATUALIZAR

    |--------------------------------------------------------------------------

    */



    $('#atualizar').on('click', function(){



        let erro = '';



        let cnes = $('#cnes').val();



        let email = $('#email').val();



        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;





        if(cnes == '' || cnes.length != 7){



            erro += '- CNES inválido.<br>';



        }





        if($('#centro_custo').val().trim() !== '' && $('#centro_custo').val().length < 6){
            erro += '- Centro de Custo inválido.<br>';
        }





        if($('#unidade').val().trim() == ''){



            erro += '- Campo UNIDADE não pode ser vazio.<br>';



        }





        /*

        |--------------------------------------------------------------------------

        | Endereço, CEP e telefone

        |--------------------------------------------------------------------------

        |

        | Mantidos opcionais conforme a versão anterior.

        |

        */





        if($('#email').val().trim() == ''){



            erro += '- Campo E-MAIL não pode ser vazio.<br>';



        }





        if(!regex.test(email)){



            erro += '- E-MAIL inválido.<br>';



        }





        if($('#responsavel').val().trim() == ''){



            erro += '- Campo RESPONSÁVEL não pode ser vazio.<br>';



        }











        if($('#coordenadoria').val() == 0){



            erro += '- Selecione a COORDENADORIA.<br>';



        }





        if($('#idservico').val() == 0){



            erro += '- Selecione o SERVIÇO.<br>';



        }





        /*

        |--------------------------------------------------------------------------

        | ERROS

        |--------------------------------------------------------------------------

        */



        if($('#cep').val().replace(/\D/g, '').length !== 8){
            erro += '- CEP inválido. Informe 8 dígitos.<br>';
        }

        if($('#telefone').val().replace(/\D/g, '').length !== 8){
            erro += '- Telefone inválido. Informe 8 dígitos.<br>';
        }

        if(erro != ''){



            Swal.fire({



                icon:'error',



                title:'Foram encontrados erros',



                html:erro,



                confirmButtonText:'Fechar'



            });



            return;



        }





        /*

        |--------------------------------------------------------------------------

        | CONFIRMAÇÃO

        |--------------------------------------------------------------------------

        */



        Swal.fire({



            title:'Confirmar atualização?',



            text:'Deseja realmente atualizar os dados desta unidade?',



            icon:'question',



            showCancelButton:true,



            confirmButtonText:'Sim',



            cancelButtonText:'Cancelar',



            confirmButtonColor:'#28a745',



            cancelButtonColor:'#dc3545'



        }).then((result)=>{



            if(result.isConfirmed){



                $('#cep').val($('#cep').val().replace(/\D/g, ''));
                $('#telefone').val($('#telefone').val().replace(/\D/g, ''));
                $('#form_gravar').submit();



            }



        });



    });



});



</script>



@stop