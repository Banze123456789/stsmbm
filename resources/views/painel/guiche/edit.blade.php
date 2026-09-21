@extends('adminlte::page')

@section('title', 'Cadastro de Guiche')

@section('content_header')
    <h1>Cadastro de Guiche</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        {{-- <h3 class="card-title">Novo Guiche</h3> --}}
    </div>

    <form action="{{ route('painelguiche.update', $guiches->guiche_id) }}" method="POST" id="form_gravar" name="form_gravar">
        @csrf
        @method('PUT')
        <div class="card-body">

            {{-- Unidade --}}
            <div class="form-group">
                <label for="painel_setorespecialidades_id">Unidade e setor</label>
                <select name="painel_setoresespecialidades_id" id="painel_setoresespecialidades_id" class="form-control" required>
                    <option value="0">Selecione...</option>
                        @foreach($setores as $setor)
                            <option value="{{ $setor->painel_setoresespecialidades_id }}"
                                {{ $setor->painel_setoresespecialidades_id == old('painel_setoresespecialidades_id', $guiches->painel_setoresespecialidades_id ?? null) ? 'selected' : '' }}>

                                {{ $setor->unidade ?? '' }} - {{ $setor->setor ?? '' }}
                            </option>
                        @endforeach
                </select>
            </div>

            {{-- Nome do Setor --}}
            <div class="form-group">
                <label for="nome">Nome do Guiche</label>
                <input type="text" name="nome" id="nome"
                       class="form-control"
                       placeholder="Digite o nome do guiche"
                       value="{{ old('nome', $guiches->guiche) }}"
                         style="text-transform: uppercase;"
                        oninput="this.value = this.value.toUpperCase()"
                        required
                        >
            </div>

        </div>

        <div class="card-footer">

           <a href="{{ route('painelsetor.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a> 
            <button type="button" id="salvar" name="salvar" class="btn btn-primary">
                <i class="fas fa-save"></i> Salvar
            </button>

         
        </div>
    </form>
</div>

@stop


@section('js')
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
            $(document).ready(function(){
                 {{-- Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: "{{ session('success') }}"
                 });  --}}
                 $('#salvar').click(function(){
                     var erro ='';
                    
                        if($('#nome').val() == ''){
                            erro+='- Campo NOME não pode ser vazio<br>';

                       }
                        if($('#idunidade').val() == '0'){
                            erro+='- Campo UNIDADE não pode ser vazio<br>';

                       }
                   
                       	if (erro)
                        {
                            
                         
                            Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Preencha todos os campos obrigatórios.',
                                    html: erro
                            });
                                                            
                            
                         } 
                         if(erro ==''){
                          Swal.fire({
                                icon: 'success',
                                title: 'Sucesso',
                                text: "{{ session('success') }}"
                            }).then(() => {
                               $('#form_gravar').submit();
                            });
                           
                         }  
                 });             
            });
    </script>
  
@stop