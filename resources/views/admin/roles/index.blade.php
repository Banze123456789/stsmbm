@extends('adminlte::page')

@section('title', 'Gerenciar Cargos')

@section('content_header')
    <h1>Lista de Cargos (Roles)</h1>
@stop

@section('content')
    <div class="card">
             <div class="card-header"> 
                <a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nova Cargo</a>
            </div>
       
         
        <div class="card-body">
            <table id="table-roles" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                          
                             
                             <td><a href="{{ route('roles.edit', $role->id)}}" class="btn btn-warning">  <i class="fas fa-edit"></i>Editar</a></td>

                          
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
 <script>
        $(document).ready(function() {
            $('#table-roles').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
                },
                "responsive": true,
                "autoWidth": false,
            });
        });
    </script>
    <!-- <script> console.log('Hi!'); </script> -->
@stop