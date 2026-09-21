@extends('adminlte::page')

@section('title', 'Novo Inventário')


@section('content_header')

<div>

    <h1 class="mb-0">

        <i class="fas fa-clipboard-check text-primary"></i>

        Abrir Inventário

    </h1>


    <small class="text-muted">

        Criação de novo inventário físico do estoque

    </small>

</div>

@stop



@section('content')


<div class="row">


    <div class="col-md-6">



        <div class="card card-outline card-primary shadow-sm">


            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fas fa-plus"></i>

                    Dados do Inventário

                </h5>

            </div>



            <form method="POST"
                  action="{{ route('almoxarifado.inventarios.store') }}">


                @csrf



                <div class="card-body">



                    <div class="form-group">


                        <label>

                            Descrição

                        </label>


                        <input
                            type="text"
                            name="descricao"
                            class="form-control @error('descricao') is-invalid @enderror"
                            placeholder="Ex: Inventário Julho/2026">


                        @error('descricao')

                            <span class="invalid-feedback">

                                {{ $message }}

                            </span>

                        @enderror


                    </div>



                    <div class="alert alert-info">


                        <i class="fas fa-info-circle"></i>


                        Ao abrir o inventário, o sistema irá gerar automaticamente os itens com estoque disponível para contagem.


                    </div>



                </div>




                <div class="card-footer">



                    <button
                        class="btn btn-primary">


                        <i class="fas fa-save"></i>

                        Abrir Inventário


                    </button>



                    <a href="{{ route('almoxarifado.inventarios.index') }}"
                       class="btn btn-secondary">


                        <i class="fas fa-arrow-left"></i>

                        Voltar


                    </a>



                </div>



            </form>


        </div>



    </div>


</div>


@stop



@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



@if(session('success'))

<script>

Swal.fire({

    toast:true,

    position:'top-end',

    icon:'success',

    title:"{{ session('success') }}",

    showConfirmButton:false,

    timer:3000

});

</script>

@endif


@stop