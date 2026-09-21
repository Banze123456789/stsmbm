@extends('adminlte::page')

@section('title', 'Detalhar Colaboradores')


@section('title')
   Colaboradores
@stop

@section('content_header')
    
@stop

@section('content')

              <!-- ./card-header -->
    <div class="card">  
        {{-- <div class="card-header"  align="left"> 
            <a href="{{ route('odontologia.create') }} " class="btn btn-primary"><i class="fas fa-plus"></i>Novo Dentista</a>
        </div> --}}

        <div class="card-body">
            <h2>Lista de Profissionais Ativo</h2>
            <table id="table-roles"  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>PROFISSIONAL</th> 
                    <th>CNS</th>
                    <th>ESPECIALIDADE</th>
                    <th>EDITAR</th>
                    <th>APAGAR</th>
                        
                </tr>
                </thead>
                <tbody>
                    
                        
                            @foreach($colaboradores_ativo as $colaborador_ativo)
                            <tr data-widget="expandable-table" aria-expanded="false">
                                <td>{{$colaborador_ativo->nome}}</td> 
                                <td>{{$colaborador_ativo->cartao_sus}}</td>
                                <td>{{$colaborador_ativo->titulo}}</td>
                                
                                <td><button type="button" class="btn btn-primary float-right">Editar</button></td>
                                <!-- <td><button type="button" class="btn btn-danger float-right">Apagar</button></td> -->
                                <td>
                                     <a href="{{ route('apagardentista', [
                                        'id_colab' => $colaborador_ativo->id_colab,
                                        'id_unidade' => $colaborador_ativo->id_unidade_exercicio
                                    ]) }}"
                                    class="btn btn-danger">
                                        Apagar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    
                
            
                </tbody>
            </table>
            
           
         
              <!-- /.card-body -->
        </div>
    <br><br>
        <div class="card-body">
        <h2>Lista de Profissionais Inativo</h2>
            <table id="table-roles"  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>PROFISSIONAL</th> 
                    <th>CNS</th>
                    <th>ESPECIALIDADE</th>
                    <th>REATIVAR</th>
                    <th>TRANSFERENCIA</th>
                   
                        
                </tr>
                </thead>
                <tbody>
                    
                        
                            @foreach($colaboradores_inativo as $colaborador_inativo)
                            <tr data-widget="expandable-table" aria-expanded="false">
                                <td>{{$colaborador_inativo->nome}}</td> 
                                <td>{{$colaborador_inativo->cartao_sus}}</td>
                                <td>{{$colaborador_inativo->titulo}}</td>
                                
                              
                            

                                <td>
                                     <a href="{{ route('reativardentista', [
                                        'id_colab' => $colaborador_inativo->id_colab,
                                        'id_unidade' => $colaborador_inativo->id_unidade_exercicio
                                    ]) }}"
                                   class="btn btn-success float-right">
                                        Reativar
                                    </a>
                                </td>

                               

                                    <td>
                                     <a href="{{ route('formulariotransferencia', [
                                        'id_colab' => $colaborador_inativo->id_colab,
                                        'id_unidade' => $colaborador_inativo->id_unidade_exercicio
                                    ]) }}"
                                   class="btn btn-primary float-right">
                                        Transferencia
                                    </a>
                                </td>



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
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

    </script>
  
@stop