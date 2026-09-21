@extends('votacao.voto.layout')

@section('title', 'Votação')


@section('content')


@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif



@if(session('error'))

<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif



@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif






<div class="card">


    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-vote-yea"></i>

            {{ $evento->titulo }}

        </h3>



        <div class="mt-2">

            <small class="text-muted">

                Período:

                {{ $evento->inicio->format('d/m/Y H:i') }}

                até

                {{ $evento->fim->format('d/m/Y H:i') }}

            </small>

        </div>


    </div>





    <div class="card-body">



        <a href="{{ route('votacao.index') }}"
           class="btn btn-secondary mb-3">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>





        @if($evento->descricao)

        <div class="alert alert-info">

            {{ $evento->descricao }}

        </div>

        @endif








        <form action="{{ route('votacao.store') }}"
              method="POST"
              id="form-voto">


            @csrf



            <input type="hidden"
                   name="evento_id"
                   value="{{ $evento->id }}">



            {{-- usado somente quando for candidato --}}

            <input type="hidden"
                   name="candidato_id"
                   id="candidato_id"
                   value="">








            {{-- IDENTIFICAÇÃO --}}


            <div class="card card-primary card-outline mb-4">


                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="fas fa-user-check"></i>

                        Confirmação de identidade

                    </h5>

                </div>




                <div class="card-body">


                    <div class="row">



                        <div class="col-md-6">


                            <div class="form-group">


                                <label>

                                    CPF

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>



                                <input type="text"

                                       name="cpf"

                                       id="cpf"

                                       class="form-control"

                                       maxlength="11"

                                       placeholder="00000000000"

                                       autocomplete="off"

                                       required>


                                <small class="text-muted">

                                    Informe somente números.

                                </small>


                            </div>


                        </div>






                        <div class="col-md-6">


                            <div class="form-group">


                                <label>

                                    E-mail

                                    <small>
                                        (Opcional)
                                    </small>

                                </label>



                                <input type="email"

                                       name="email"

                                       class="form-control"

                                       placeholder="exemplo@dominio.com">



                                <small class="text-muted">

                                    Será utilizado para envio do comprovante.

                                </small>


                            </div>


                        </div>



                    </div>


                </div>


            </div>









            {{-- ESCOLHA DO VOTO --}}



            <h5 class="mb-3">

                <i class="fas fa-users"></i>

                Escolha sua opção de voto

            </h5>








            <div class="row">



            @foreach($candidatos as $candidato)



                <div class="col-md-4 mb-3">



                    <div class="card card-outline card-primary h-100 candidato-card"
                         style="cursor:pointer;">



                        <div class="card-body text-center">



                            <label style="width:100%;cursor:pointer;">



                             <input type="radio"
                                    class="candidato-radio"
                                    name="tipo_voto"
                                    value="CANDIDATO"
                                    data-candidato="{{ $candidato->id }}">





                                <br><br>




                                @if(!empty($candidato->foto))


                                    <img src="{{ asset('storage/'.$candidato->foto) }}"

                                         class="img-circle elevation-2"

                                         width="120"

                                         height="120"

                                         style="object-fit:cover;">


                                @else


                                    <img src="{{ asset('img/avatar.png') }}"

                                         class="img-circle elevation-2"

                                         width="120"

                                         height="120">


                                @endif





                                <br><br>




                                <h5>

                                    {{ $candidato->nome_exibicao }}

                                </h5>




                            </label>


                        </div>


                    </div>


                </div>



            @endforeach



            </div>









            {{-- VOTO NULO E BRANCO --}}



            <div class="card card-warning card-outline mt-4">


                <div class="card-header">


                    <h5 class="mb-0">

                        <i class="fas fa-exclamation-circle"></i>

                        Outras opções

                    </h5>


                </div>





                <div class="card-body">


                    <div class="row">






                        <div class="col-md-6 mb-3">


                            <div class="card card-outline card-danger candidato-card"
                                 style="cursor:pointer;">



                                <div class="card-body text-center">


                                    <label style="width:100%;cursor:pointer;">



                                        <input type="radio"

                                               class="tipo-voto candidato-radio"

                                               name="tipo_voto"

                                               value="NULO">





                                        <i class="fas fa-ban fa-3x text-danger mt-3"></i>



                                        <h5 class="mt-3">

                                            Voto Nulo

                                        </h5>



                                    </label>


                                </div>


                            </div>


                        </div>









                        <div class="col-md-6 mb-3">


                            <div class="card card-outline card-secondary candidato-card"
                                 style="cursor:pointer;">



                                <div class="card-body text-center">


                                    <label style="width:100%;cursor:pointer;">



                                        <input type="radio"

                                               class="tipo-voto candidato-radio"

                                               name="tipo_voto"

                                               value="BRANCO">





                                        <i class="fas fa-square fa-3x text-secondary mt-3"></i>



                                        <h5 class="mt-3">

                                            Voto em Branco

                                        </h5>



                                    </label>


                                </div>


                            </div>


                        </div>







                    </div>


                </div>


            </div>








            <div class="text-center mt-4">


                <button type="submit"

                        class="btn btn-success btn-lg">


                    <i class="fas fa-vote-yea"></i>

                    Confirmar meu voto


                </button>


            </div>





        </form>





    </div>


</div>



@stop
@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener('DOMContentLoaded', function(){


    const formulario = document.getElementById('form-voto');

    const cpf = document.getElementById('cpf');

    const campoCandidato = document.getElementById('candidato_id');

    let enviandoVoto = false;



    // =====================================
    // ALERTAS
    // =====================================


    @if(session('success'))

        Swal.fire({

            icon:'success',

            title:'Sucesso',

            text:"{{ session('success') }}"

        });

    @endif



    @if(session('error'))

        Swal.fire({

            icon:'error',

            title:'Atenção',

            text:"{{ session('error') }}"

        });

    @endif





    // =====================================
    // CPF SOMENTE NÚMEROS
    // =====================================


    if(cpf){

        cpf.addEventListener('input', function(){

            this.value = this.value
                .replace(/\D/g,'')
                .substring(0,11);

        });

    }





    // =====================================
    // CONTROLE DO TIPO DE VOTO
    // =====================================


    document
    .querySelectorAll('input[name="tipo_voto"]')
    .forEach(function(radio){


        radio.addEventListener('change', function(){



            // candidato selecionado

            if(this.value === 'CANDIDATO'){


                if(campoCandidato){


                    campoCandidato.value =
                        this.dataset.candidato;


                }


            }



            // nulo ou branco

            else {


                if(campoCandidato){


                    campoCandidato.value = '';

                }


            }



        });


    });







    // =====================================
    // CLIQUE NOS CARDS
    // =====================================


    document
    .querySelectorAll('.candidato-card')
    .forEach(function(card){



        card.addEventListener('click', function(){



            let radio =
                this.querySelector(
                    'input[type="radio"]'
                );



            if(radio){



                radio.checked = true;



                radio.dispatchEvent(
                    new Event('change')
                );


            }





            document
            .querySelectorAll('.candidato-card')
            .forEach(function(item){


                item.classList.remove(
                    'border-success'
                );


            });





            this.classList.add(
                'border-success'
            );



        });


    });









    // =====================================
    // ENVIO DO VOTO
    // =====================================


    if(formulario){



        formulario.addEventListener(
        'submit',
        function(e){



            e.preventDefault();





            if(enviandoVoto){

                return false;

            }







            // ===============================
            // VALIDA TIPO DE VOTO
            // ===============================


            let votoSelecionado =
                document.querySelector(
                    'input[name="tipo_voto"]:checked'
                );





            if(!votoSelecionado){



                Swal.fire({

                    icon:'warning',

                    title:'Selecione seu voto',

                    text:
                    'Escolha um candidato, voto nulo ou voto em branco.'

                });


                return false;


            }








            // ===============================
            // VALIDA CANDIDATO
            // ===============================


            if(
                votoSelecionado.value === 'CANDIDATO'
            ){



                if(
                    !campoCandidato ||
                    campoCandidato.value === ''
                ){


                    Swal.fire({

                        icon:'warning',

                        title:'Selecione o candidato',

                        text:
                        'Escolha um candidato antes de confirmar o voto.'

                    });


                    return false;


                }


            }








            // ===============================
            // CPF
            // ===============================


            if(cpf){



                cpf.value =
                    cpf.value.replace(/\D/g,'');




                if(cpf.value.length !== 11){



                    Swal.fire({

                        icon:'warning',

                        title:'CPF inválido',

                        text:
                        'Informe um CPF válido com 11 números.'

                    });



                    return false;


                }


            }








            // ===============================
            // CONFIRMAÇÃO
            // ===============================


            Swal.fire({


                title:'Confirmar voto?',


                text:
                'Após confirmar não será possível alterar seu voto.',


                icon:'warning',


                showCancelButton:true,


                confirmButtonText:
                'Sim, confirmar',


                cancelButtonText:
                'Cancelar',


                reverseButtons:true



            })


            .then(function(resultado){



                if(resultado.isConfirmed){



                    enviandoVoto = true;





                    const botao =
                    formulario.querySelector(
                        'button[type="submit"]'
                    );





                    if(botao){


                        botao.disabled = true;


                        botao.innerHTML =

                        '<i class="fas fa-spinner fa-spin"></i> Registrando voto...';


                    }






                    formulario.submit();



                }



            });




        });


    }



});


</script>

@stop 