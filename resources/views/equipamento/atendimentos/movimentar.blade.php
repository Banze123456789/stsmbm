@extends('adminlte::page')

@section('title', 'Movimentar Atendimento')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-exchange-alt"></i>
        Movimentar Atendimento
    </h1>


    <a href="{{ route('atendimentos.show',$atendimento->id) }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>
        Voltar

    </a>

</div>

@stop





@section('content')


<div class="row">


    {{-- DADOS EQUIPAMENTO --}}
    <div class="col-md-4">


        <div class="card">


            <div class="card-header">
                Equipamento
            </div>



            <div class="card-body text-center">



                @if($atendimento->equipamento?->foto)


                    <img src="{{ asset('storage/'.$atendimento->equipamento->foto) }}"
                         class="img-thumbnail mb-3"
                         style="max-height:200px;">


                @endif





                <h5>

                    {{ $atendimento->equipamento->descricao ?? '-' }}

                </h5>






                <p>

                    <strong>
                        Patrimônio:
                    </strong>

                    {{ $atendimento->patrimonio ?? '-' }}

                </p>






                <p>

                    <strong>
                        Série:
                    </strong>

                    {{ $atendimento->numero_serie ?? '-' }}

                </p>






                <p>

                    <strong>
                        Unidade:
                    </strong>

                    <br>

                    {{ $atendimento->unidadeOrigem->unidade ?? '-' }}

                </p>



            </div>


        </div>


    </div>









    {{-- FORMULARIO --}}
    <div class="col-md-8">


        <div class="card card-warning">


            <div class="card-header">

                Registrar Nova Movimentação

            </div>





            <div class="card-body">



                <form method="POST"
                      action="{{ route('atendimentos.salvarMovimentacao',$atendimento->id) }}"
                      enctype="multipart/form-data">


                    @csrf







                    <div class="form-group">


                        <label>

                            Novo Status

                            <span class="text-danger">*</span>

                        </label>





                        <select name="equipamento_status_id"
                                id="status"
                                class="form-control"
                                required>



                            <option value="">

                                Selecione

                            </option>






                            @foreach($status as $item)



                                <option value="{{ $item->id }}">


                                    {{ $item->descricao }}


                                </option>



                            @endforeach




                        </select>


                    </div>












                    {{-- EMPRESA --}}


                    <div class="form-group"
                         id="empresaDiv"
                         style="display:none;">



                        <label>

                            Empresa (quando aplicável)

                        </label>





                        <select name="equipamento_empresa_id"
                                class="form-control">



                            <option value="">

                                Selecione

                            </option>





                            @foreach($empresas as $empresa)



                                <option value="{{ $empresa->id }}">


                                    {{ $empresa->nome_fantasia ?? $empresa->razao_social }}


                                </option>



                            @endforeach




                        </select>



                    </div>












                    {{-- UNIDADE DESTINO --}}


                    <div class="form-group"
                         id="unidadeDestinoDiv"
                         style="display:none;">





                        <label>

                            Unidade Destino

                        </label>






                        <select name="unidade_destino_id"
                                class="form-control">



                            <option value="">

                                Selecione

                            </option>





                            @foreach($unidades as $uni)



                                <option value="{{ $uni->idunidade }}">


                                    {{ $uni->unidade }}


                                </option>



                            @endforeach





                        </select>



                    </div>








                    <div class="form-group">


                        <label>

                            Observação

                        </label>




                        <textarea name="observacao"
                                  class="form-control"
                                  rows="3"></textarea>



                    </div>









                    <div class="form-group">


                        <label>

                            Foto

                        </label>





                        <input type="file"
                               name="foto"
                               class="form-control-file"
                               accept="image/jpeg,image/png,image/webp">



                    </div>






                    <button type="submit"
                            class="btn btn-success">



                        <i class="fas fa-save"></i>


                        Salvar Movimentação



                    </button>




                 </form>



            </div> {{-- card-body --}}


        </div> {{-- card-warning --}}


    </div> {{-- col-md-8 --}}


</div> {{-- row principal --}}





{{-- HISTÓRICO DE MOVIMENTAÇÕES --}}

<div class="card mt-3">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-history"></i>

            Histórico de Movimentações

        </h3>

    </div>




    <div class="card-body">


        <div class="timeline">



            @forelse($atendimento->movimentacoes as $mov)


                <div>


                    <i class="fas fa-circle"
                       style="
                       background-color: {{ $mov->status->cor ?? '#6c757d' }};
                       color: {{ $mov->status->cor ?? '#6c757d' }};
                       ">
                    </i>




                    <div class="timeline-item">



                        <span class="time">

                            <i class="fas fa-clock"></i>

                            {{ $mov->data_movimentacao->format('d/m/Y H:i') }}

                        </span>




                        <h3 class="timeline-header">


                            <span class="badge"
                            style="
                            background-color: {{ $mov->status->cor ?? '#6c757d' }};
                            color:white;
                            ">


                                {{ $mov->status->descricao ?? '-' }}


                            </span>


                        </h3>





                        <div class="timeline-body">


                            <div class="row">


                                <div class="col-md-6">

                                    <strong>
                                        Responsável:
                                    </strong>

                                    <br>

                                    {{ $mov->usuario->nome ?? '-' }}

                                </div>



                                <div class="col-md-6">


                                    <strong>
                                        Empresa:
                                    </strong>

                                    <br>


                                    {{ $mov->empresa->nome_fantasia ?? $mov->empresa->razao_social ?? '-' }}


                                </div>


                            </div>




                            @if($mov->observacao)

                            <hr>


                            <strong>
                                Observação:
                            </strong>


                            <p>
                                {{ $mov->observacao }}
                            </p>


                            @endif





                            @if($mov->foto)

                            <hr>


                            <strong>
                                Foto da movimentação:
                            </strong>


                            <br>


                            <img src="{{ asset('storage/'.$mov->foto) }}"
                                 class="img-thumbnail mt-2"
                                 style="
                                 max-width:220px;
                                 max-height:220px;
                                 object-fit:cover;
                                 ">


                            @endif



                        </div>



                    </div>


                </div>



            @empty


                <p class="text-muted">

                    Nenhuma movimentação registrada.

                </p>


            @endforelse



        </div>


    </div>


</div>


@stop







@section('js')



<script>


$(function(){





$('#status').change(function(){



let status = $(this).val();





/*
|--------------------------------------------------------------------------
| Empresa
|--------------------------------------------------------------------------
|
| 3  - Enviado para Concerto
| 4  - Aguardando peça
| 5  - Enviado para Troca
| 10 - Enviado para o CTA
|
*/


if(
    status == 3 ||
    status == 4 ||
    status == 5 ||
    status == 6 ||
    status == 10
){


    $('#empresaDiv').slideDown();


}
else{


    $('#empresaDiv').slideUp();


    $('select[name="equipamento_empresa_id"]').val('');



}








/*
|--------------------------------------------------------------------------
| Unidade destino
|--------------------------------------------------------------------------
|
| 8 - Entregue para Unidade
|
*/


if(status == 8){


    $('#unidadeDestinoDiv').slideDown();



}
else{


    $('#unidadeDestinoDiv').slideUp();


    $('select[name="unidade_destino_id"]').val('');



}





});





});



</script>



@stop
