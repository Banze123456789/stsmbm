@extends('adminlte::page')

@section('title', 'Solicitações')


@section('content_header')


    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">


        <div>


            <h1>


                <i class="fas fa-clipboard-list text-primary"></i>


                Solicitações


            </h1>



            <small class="text-muted">


                Almoxarifado de Informática


            </small>



        </div>





        <div class="mt-3 mt-md-0">


            <a href="{{ route('almoxarifado.solicitacoes.create') }}" class="btn btn-success">


                <i class="fas fa-plus"></i>


                Nova Solicitação


            </a>


        </div>



    </div>


@stop







@section('content')



    <div class="card card-outline card-primary shadow-sm">



        <div class="card-header">



            <form method="GET" action="{{ route('almoxarifado.solicitacoes.index') }}">



                <div class="row">



                    <div class="col-md-10">



                        <input type="text" class="form-control" name="pesquisa" value="{{ request('pesquisa') }}"
                            placeholder="Pesquisar por número ou unidade">



                    </div>





                    <div class="col-md-2">



                        <button type="submit" class="btn btn-primary btn-block">



                            <i class="fas fa-search"></i>



                            Pesquisar



                        </button>



                    </div>



                </div>



            </form>



        </div>





        <div class="card-body">



            <div class="table-responsive">



                <table id="table-solicitacoes" class="table table-striped table-bordered table-hover" style="width:100%">



                    <thead class="bg-primary">



                        <tr>



                            <th>

                                Número

                            </th>



                            <th>

                                Data

                            </th>



                            <th>

                                Unidade

                            </th>



                            <th>

                                Solicitante

                            </th>



                            <th class="text-center">

                                Itens

                            </th>



                            <th class="text-center">

                                Status

                            </th>



                            <th width="170" class="text-center">

                                Ações

                            </th>



                        </tr>



                    </thead>
                    <tbody>


                        @forelse($solicitacoes as $solicitacao)
                            <tr>



                                <td>


                                    {{ $solicitacao->numero }}


                                </td>





                                <td>


                                    {{ optional($solicitacao->created_at)->format('d/m/Y H:i') }}


                                </td>





                                <td>


                                    {{ optional($solicitacao->unidade)->unidade }}


                                </td>





                                <td>


                                    {{ optional($solicitacao->solicitante)->nome }}


                                </td>





                                <td class="text-center">



                                    {{ $solicitacao->itens->sum('quantidade_solicitada') }}



                                </td>





                                <td class="text-center">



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

                                        @default
                                            <span class="badge badge-secondary">


                                                {{ $solicitacao->status }}


                                            </span>
                                    @endswitch



                                </td>







                                <td class="text-center">



                                    <a href="{{ route('almoxarifado.solicitacoes.show', $solicitacao->id) }}"
                                        class="btn btn-info btn-sm" title="Visualizar">



                                        <i class="fas fa-eye"></i>



                                    </a>








                                    @if ($solicitacao->status == 'PENDENTE')
                                        <a href="{{ route('almoxarifado.solicitacoes.edit', $solicitacao->id) }}"
                                            class="btn btn-warning btn-sm" title="Editar">



                                            <i class="fas fa-edit"></i>



                                        </a>
                                    @endif





                                </td>





                            </tr>





                            @empty





                                <tr>



                                    <td colspan="7">



                                        <div class="text-center py-5">



                                            <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>



                                            <h5>



                                                Nenhuma solicitação encontrada.



                                            </h5>



                                        </div>



                                    </td>



                                </tr>
                            @endforelse





                        </tbody>





                    </table>





                </div>





            </div>





        </div>





    @stop
    @section('css')

        <style>
            .table td,
            .table th {

                vertical-align: middle;

            }



            .dataTables_wrapper {

                width: 100%;

            }



            .dataTables_filter {

                margin-bottom: 10px;

            }



            .dataTables_length {

                margin-bottom: 10px;

            }



            .dataTables_paginate {

                margin-top: 10px;

            }



            table.dataTable tbody tr:hover {

                background-color: #f5f5f5;

            }



            .btn-sm {

                margin: 2px;

            }
        </style>


    @stop







    @section('js')


        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



        <script>
            $(document).ready(function() {



                $('#table-solicitacoes').DataTable({



                    autoWidth: false,



                    scrollX: true,



                    pageLength: 25,



                    lengthMenu: [


                        [10, 25, 50, 100, -1],


                        [10, 25, 50, 100, "Todos"]


                    ],




                    order: [

                        [1, 'desc']

                    ],





                    language: {



                        url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"



                    }



                });



            });







            @if (session('success'))



                Swal.fire({



                    toast: true,



                    position: 'top-end',



                    icon: 'success',



                    title: "{{ session('success') }}",



                    showConfirmButton: false,



                    timer: 3000,



                    timerProgressBar: true



                });
            @endif







            @if (session('error'))



                Swal.fire({



                    icon: 'error',



                    title: 'Erro',



                    text: "{{ session('error') }}"



                });
            @endif
        </script>


    @stop
