@extends('adminlte::page')

@section('title', 'Equipamentos')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">
        <i class="fas fa-laptop"></i>
        Equipamentos
    </h1>

    <a href="{{ route('equipamentos.create') }}"
       class="btn btn-primary btn-mobile">

        <i class="fas fa-plus"></i>
        Novo Equipamento

    </a>

</div>

@stop

@section('content')

<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Relação de Equipamentos

        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <script>

                Swal.fire({

                    icon:'success',

                    title:'Sucesso',

                    text:"{{ session('success') }}"

                });

            </script>

        @endif

        <table id="tabelaEquipamentos"
               class="table table-striped table-bordered table-hover"
               style="width:100%">

            <thead>

                <tr>

                    <th>Foto</th>

                    <th>Categoria</th>

                    <th>Descrição</th>

                    <th>Marca</th>

                    <th>Modelo</th>

                    <th>Status</th>

                    <th class="text-center">Ações</th>

                </tr>

            </thead>

            <tbody>

            @foreach($equipamentos as $equipamento)

                <tr>

                    <td class="text-center">

                        @if($equipamento->foto)

                            <img src="{{ asset('storage/'.$equipamento->foto) }}"
                                 class="img-thumbnail foto-equipamento"
                                 onclick="visualizarFoto('{{ asset('storage/'.$equipamento->foto) }}')">

                        @else

                            <i class="fas fa-image fa-2x text-muted"></i>

                        @endif

                    </td>

                    <td>

                        {{ $equipamento->categoria->descricao ?? 'Sem categoria' }}

                    </td>

                    <td>

                        <strong>

                            {{ $equipamento->descricao }}

                        </strong>

                    </td>

                    <td>

                        {{ $equipamento->marca ?? '-' }}

                    </td>

                    <td>

                        {{ $equipamento->modelo ?? '-' }}

                    </td>

                    <td>

                        @if($equipamento->ativo)

                            <span class="badge badge-success">

                                Ativo

                            </span>

                        @else

                            <span class="badge badge-danger">

                                Inativo

                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        <a href="{{ route('equipamentos.edit',$equipamento->id) }}"
                           class="btn btn-warning btn-sm"
                           title="Editar">

                            <i class="fas fa-edit"></i>

                            <span class="d-none d-md-inline">

                                Editar

                            </span>

                        </a>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop

@section('css')

<link rel="stylesheet"
      href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

<style>

.table td,
.table th{
    vertical-align: middle;
}

.foto-equipamento{

    width:70px;
    height:70px;
    object-fit:cover;
    cursor:pointer;

}

.dataTables_wrapper .dataTables_filter{

    margin-bottom:10px;

}

@media (max-width:768px){

    h1{

        font-size:22px;

    }

    .btn-mobile{

        width:100%;
        margin-top:10px;

    }

    .card-header{

        text-align:center;

    }

    .foto-equipamento{

        width:50px;
        height:50px;

    }

    table.dataTable td{

        white-space:normal;

    }

}

</style>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>

$(function(){

    $('#tabelaEquipamentos').DataTable({

        responsive:{

            details:{
                type:'column',
                target:'tr'
            }

        },

        autoWidth:false,

        pageLength:25,

        order:[[2,'asc']],

        language:{
            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        columnDefs:[

            {
                responsivePriority:1,
                targets:2
            },

            {
                responsivePriority:2,
                targets:6
            },

            {
                responsivePriority:3,
                targets:5
            },

            {
                responsivePriority:100,
                targets:[3,4]
            }

        ]

    });

});

function visualizarFoto(url){

    Swal.fire({

        imageUrl:url,

        imageAlt:'Foto do equipamento',

        showCloseButton:true,

        showConfirmButton:false,

        width:'600px'

    });

}

</script>

@stop