@extends('adminlte::page')

@section('title', 'Solicitação')


@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1>

                <i class="fas fa-clipboard-check text-primary"></i>

                Solicitação Nº {{ $solicitacao->numero }}

            </h1>

            <small class="text-muted">

                Almoxarifado

            </small>

        </div>



        <div class="mt-3 mt-md-0">


            <a href="{{ route('almoxarifado.solicitacoes.index') }}" class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>



            @if ($solicitacao->status == 'PENDENTE')
                <a href="{{ route('almoxarifado.solicitacoes.edit', $solicitacao->id) }}"
                    class="btn btn-warning">


                    <i class="fas fa-edit"></i>

                    Editar


                </a>
            @endif


        </div>


    </div>

@stop




@section('content')



    <div class="card card-outline card-primary shadow-sm">


        <div class="card-header">


            <h5 class="mb-0">


                <i class="fas fa-info-circle"></i>


                Dados da Solicitação


            </h5>


        </div>




        <div class="card-body">



            <div class="row">



                <div class="col-md-3">


                    <strong>

                        Número

                    </strong>


                    <div>

                        {{ $solicitacao->numero }}

                    </div>


                </div>




                <div class="col-md-3">


                    <strong>

                        Data

                    </strong>


                    <div>


                        {{ optional($solicitacao->created_at)->format('d/m/Y H:i') }}


                    </div>


                </div>





                <div class="col-md-3">


                    <strong>

                        Status

                    </strong>


                    <div>


                        @switch($solicitacao->status)
                            @case('PENDENTE')
                                <span class="badge badge-warning">

                                    PENDENTE

                                </span>
                            @break

                            @case('APROVADA')
                                <span class="badge badge-primary">

                                    APROVADA

                                </span>
                            @break

                            @case('PARCIAL')
                                <span class="badge badge-info">

                                    PARCIAL

                                </span>
                            @break

                            @case('REPROVADA')
                                <span class="badge badge-danger">

                                    REPROVADA

                                </span>
                            @break

                            @case('EXPEDIDA')
                                <span class="badge badge-success">

                                    EXPEDIDA

                                </span>
                            @break

                            @case('CANCELADA')
                                <span class="badge badge-secondary">

                                    CANCELADA

                                </span>
                            @break
                        @endswitch


                    </div>


                </div>





                <div class="col-md-3">


                    <strong>

                        Solicitante

                    </strong>


                    <div>


                        {{ optional($solicitacao->solicitante)->name ?? '-' }}


                    </div>


                </div>



            </div>





            <hr>





            <div class="row">



                <div class="col-md-6">


                    <strong>

                        Unidade

                    </strong>


                    <div>


                        {{ optional($solicitacao->unidade)->unidade ?? '-' }}


                    </div>


                </div>





                <div class="col-md-6">


                    <strong>

                        Total de Itens

                    </strong>


                    <div>


                        {{ $solicitacao->total_itens }}


                    </div>


                </div>



            </div>





            @if ($solicitacao->observacao)
                <hr>



                <div class="row">


                    <div class="col-md-12">


                        <strong>

                            Observação

                        </strong>


                        <div>


                            {{ $solicitacao->observacao }}


                        </div>


                    </div>


                </div>
            @endif

            {{-- ORIGEM DA SOLICITAÇÃO --}}


            @if (isset($solicitacao->necessidadesCompra) && $solicitacao->necessidadesCompra->isNotEmpty())


                <hr>



                <div class="row">


                    <div class="col-md-12">



                        <div class="card card-outline card-warning">



                            <div class="card-header">



                                <h5 class="mb-0">


                                    <i class="fas fa-link"></i>


                                    Origem da Solicitação



                                </h5>



                            </div>





                            <div class="card-body">



                                @foreach ($solicitacao->necessidadesCompra as $necessidade)
                                    <div class="row mb-3">



                                        <div class="col-md-3">


                                            <strong>


                                                Necessidade de Compra


                                            </strong>



                                            <div>


                                                #{{ $necessidade->id }}


                                            </div>


                                        </div>





                                        <div class="col-md-5">


                                            <strong>


                                                Material


                                            </strong>



                                            <div>


                                                {{ optional($necessidade->material)->codigo }}

                                                -

                                                {{ optional($necessidade->material)->nome }}


                                            </div>


                                        </div>





                                        <div class="col-md-2">


                                            <strong>


                                                Quantidade


                                            </strong>



                                            <div>


                                                {{ number_format(
                                                    $necessidade->quantidade_sugerida,
                                                
                                                    0,
                                                
                                                    ',',
                                                
                                                    '.',
                                                ) }}


                                            </div>


                                        </div>





                                        <div class="col-md-2">


                                            <strong>


                                                Status


                                            </strong>



                                            <div>



                                                <span class="badge badge-success">


                                                    {{ $necessidade->status }}


                                                </span>


                                            </div>


                                        </div>



                                    </div>
                                @endforeach



                            </div>



                        </div>



                    </div>


                </div>



            @endif






        </div>


    </div>





    <div class="card card-outline card-success shadow-sm">



        <div class="card-header">



            <h5 class="mb-0">


                <i class="fas fa-boxes"></i>


                Itens da Solicitação



            </h5>



        </div>




        <div class="card-body p-0">



            <div class="table-responsive">



                <table class="table table-bordered table-hover mb-0">



                    <thead class="bg-primary">


                        <tr>


                            <th>

                                Material

                            </th>


                            <th width="120" class="text-center">

                                Solicitado

                            </th>


                            <th width="120" class="text-center">

                                Aprovado

                            </th>


                            <th width="120" class="text-center">

                                Expedido

                            </th>


                            <th width="120" class="text-center">

                                Pendente

                            </th>


                        </tr>


                    </thead>




                    <tbody>



                        @forelse($solicitacao->itens
                        as $item)
                            <tr>



                                <td>



                                    <strong>


                                        {{ optional($item->material)->codigo }}


                                    </strong>



                                    -



                                    {{ optional($item->material)->nome }}



                                </td>





                                <td class="text-center">


                                    {{ number_format(
                                        $item->quantidade_solicitada,
                                    
                                        0,
                                    
                                        ',',
                                    
                                        '.',
                                    ) }}


                                </td>





                                <td class="text-center">


                                    {{ number_format(
                                        $item->quantidade_aprovada,
                                    
                                        0,
                                    
                                        ',',
                                    
                                        '.',
                                    ) }}


                                </td>





                                <td class="text-center">


                                    {{ number_format(
                                        $item->quantidade_expedida,
                                    
                                        0,
                                    
                                        ',',
                                    
                                        '.',
                                    ) }}


                                </td>





                                <td class="text-center">


                                    @if ($item->quantidade_pendente > 0)
                                        <span class="badge badge-warning">


                                            {{ number_format(
                                                $item->quantidade_pendente,
                                            
                                                0,
                                            
                                                ',',
                                            
                                                '.',
                                            ) }}


                                        </span>
                                    @else
                                        <span class="badge badge-success">


                                            0


                                        </span>
                                    @endif



                                </td>



                            </tr>



                        @empty



                            <tr>


                                <td colspan="5" class="text-center text-muted py-4">


                                    <i class="fas fa-box-open fa-2x mb-2"></i>


                                    <br>


                                    Nenhum item encontrado nesta solicitação.



                                </td>


                            </tr>
                        @endforelse



                    </tbody>

                    </tbody>



                    <tfoot class="bg-light">


                        <tr>


                            <th class="text-right">


                                Total:


                            </th>



                            <th class="text-center">


                                {{ number_format(
                                    $solicitacao->itens->sum('quantidade_solicitada'),
                                
                                    0,
                                
                                    ',',
                                
                                    '.',
                                ) }}


                            </th>



                            <th class="text-center">


                                {{ number_format(
                                    $solicitacao->itens->sum('quantidade_aprovada'),
                                
                                    0,
                                
                                    ',',
                                
                                    '.',
                                ) }}


                            </th>



                            <th class="text-center">


                                {{ number_format(
                                    $solicitacao->itens->sum('quantidade_expedida'),
                                
                                    0,
                                
                                    ',',
                                
                                    '.',
                                ) }}


                            </th>



                            <th class="text-center">


                                {{ number_format(
                                    $solicitacao->itens->sum('quantidade_pendente'),
                                
                                    0,
                                
                                    ',',
                                
                                    '.',
                                ) }}


                            </th>



                        </tr>



                    </tfoot>



                </table>



            </div>



        </div>



    </div>






    <div class="card-footer">



        <div class="row">



            <div class="col-md-6">



                <a href="{{ route('almoxarifado.solicitacoes.index') }}"
                    class="btn btn-secondary">


                    <i class="fas fa-arrow-left"></i>


                    Voltar



                </a>



            </div>





            <div class="col-md-6 text-right">



                @if ($solicitacao->status == 'PENDENTE')
                    <a href="{{ route('almoxarifado.solicitacoes.edit', $solicitacao->id) }}"
                        class="btn btn-warning">



                        <i class="fas fa-edit"></i>



                        Editar



                    </a>
                @endif



            </div>



        </div>



    </div>



@stop





@section('js')



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>





    @if (session('success'))
        <script>
            Swal.fire({


                toast: true,


                position: 'top-end',


                icon: 'success',


                title: "{{ session('success') }}",


                showConfirmButton: false,


                timer: 3000,


                timerProgressBar: true



            });
        </script>
    @endif






    @if (session('error'))
        <script>
            Swal.fire({


                icon: 'error',


                title: 'Erro',


                text: "{{ session('error') }}"


            });
        </script>
    @endif



@stop
