@extends('adminlte::page')

@section('title', 'Listar Pacientes')

@section('content_header')
    <h1>LISTAR PACIENTES</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pesquisar Paciente</h3>
    </div>

    <div class="card-body">
        <form method="POST" id="form" action="{{ route('retornobuscapaciente') }}">
            @csrf
         
            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nome do Paciente/CNS/CPF</label>
                        <input type="text" 
                               name="valor" 
                               id="valor"
                               class="form-control" 
                               placeholder="Digite o nome / CNS / CPF"
                               value="">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-group w-100">
                        <button type="button " class="btn btn-primary"  id="consultar" name="consultar">
                            <i class="fas fa-search"></i> Pesquisar
                        </button>

                       
                           
                        </a>
                    </div>
                </div>

            </div>
        </form>
        @isset($pacientes)

        <table id="table-roles"  class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>CNS</th> 
                    <th>CPF</th>
                    <th>PACIENTE</th>
                    <th>NASCIMENTO</th>
                    <th>MAE</th>
                    <th>EDITAR</th>
                        
                </tr>
                </thead>
                <tbody>
                            @foreach($pacientes as $paciente)
                            <tr data-widget="expandable-table" aria-expanded="false">
                                <td>{{$paciente->cartaosus}}</td> 
                                <td>{{$paciente->cpf}}</td> 
                                <td>{{$paciente->paciente}}</td> 
                                <td>{{ \Carbon\Carbon::parse($paciente->datanascimento)->format('d/m/Y') }}</td>
                                <td>{{$paciente->mae}}</td> 
                                {{-- <td><button type="button" class="btn btn-primary float-right">Editar</button></td> - --}}
                                <td><a href="{{ route('pacientes.edit', $paciente->idpaciente)}}" class="btn btn-warning">  <i class="fas fa-edit"></i>Editar</a></td>
                            </tr>
                        @endforeach
                    
                
            
                </tbody>
            </table>

        @endisset




    </div>
</div>

@stop
@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
 $(document).ready(function() {

        $('#consultar').click(function(e){
            e.preventDefault(); //

          //  alert('fdsfdasfsa');
        var erro = '';
            if($("#valor").val() == ''  ){
                erro += '-  Preencha o campo para pesquisa <br>';

            }
            



            if (erro) {
                Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Preencha os campo de pesquisa.',
                        html: erro
                });
              
            }
            if (erro == '') {   

                //  alert('ffsdfas');
                 $('#form').submit();
                  


                  

            }    


    });

 });

</script>
@stop