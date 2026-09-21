@extends('adminlte::page')

@section('title', 'Listar Profissionais Odontologia')


@section('title')
   PROFISSIONAIS
@stop

@section('content_header')
    <h1>LISTAR PROFISSIONAIS</h1>
@stop

@section('content')
   

<div class="card">
             
          
        
              <!-- ./card-header -->
              <div class="card-body">
                <table id="table-roles"  class="table table-bordered table-hover">
                  <thead>
                    <tr>
                        <th>CNES</th> 
                        <th>UNIDADE</th>
                        <th>EDITAR</th>
                           
                    </tr>
                  </thead>
                  <tbody>
                     
                         
                             @foreach($unidades as $unidade)
                                <tr data-widget="expandable-table" aria-expanded="false">
                                    <td>{{$unidade->cnes}}</td> 
                                    <td>{{$unidade->unidade}}</td>
                                 
                                   {{-- <td><button type="button" class="btn btn-primary float-right">Editar</button></td> --}}
                                    <td><a href="{{ route('odontologia.edit', $unidade->idunidade)}}" class="btn btn-warning">  <i class="fas fa-edit"></i>Visualizar</a></td>
                                </tr>
                            @endforeach
                     
                  
                
                  </tbody>
                </table>
              
              </div>
         
              <!-- /.card-body -->
            </div>



@stop

@section('css')
   <!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet"/> -->
 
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