@extends('adminlte::page')

@section('title', 'Cadastro de Fila')

@section('content_header')
    <h1>Cadastro de Fila</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
    </div>

    <form action="{{ route('painelfilas.update', $filas->id) }}" method="POST" id="form_gravar" name="form_gravar">
        @csrf
        @method('PUT')
        <div class="card-body">

            {{-- Unidade --}}
            <div class="form-group">
                <label for="painel_setoresespecialidades_id">Unidade e setor</label>
                 <select name="painel_setoresespecialidades_id" id="painel_setoresespecialidades_id" class="form-control" required>
                    <option value="0">Selecione...</option>
                        @foreach($painel_setoresespecialidades as $setor)
                            <option value="{{ $setor->painel_setoresespecialidades_id }}"
                                {{ $setor->painel_setoresespecialidades_id == old('painel_setoresespecialidades_id', $filas->painel_setoresespecialidades_id ?? null) ? 'selected' : '' }}>

                                {{ $setor->unidade ?? '' }} - {{ $setor->setor ?? '' }}
                            </option>
                        @endforeach
                </select>
            </div>

            {{-- Nome do Guichê --}}
            <div class="form-group">
                <label for="nome">Nome da Fila</label>
                <input type="text" name="nome" id="nome"
                       class="form-control"
                       placeholder="Digite o nome do fila"
                       value="{{ old('nome', $filas->nome) }}"
                       style="text-transform: uppercase;"
                       oninput="this.value = this.value.toUpperCase()"
                       required>
            </div>

            {{-- Prioridade (0 a 10) quanto maior mais é a prioridade --}}   
            <div class="form-group">
                <label for="prioridade">Prioridade</label>
               <select name="prioridade" id="prioridade" class="form-control" required>
                    <option value="">Selecione...</option>
                    @for ($i = 0; $i <= 10; $i++)
                        <option value="{{ $i }}"
                            {{ (isset($filas) && $filas->prioridade == $i) ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

        </div>

        <div class="card-footer">
 
          <a href="{{ route('painelfilas.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a> 

            <button type="button" id="salvar" name="salvar" class="btn btn-success">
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

    $('#salvar').click(function(){
        var erro ='';
        
        if($('#nome').val() == ''){
            erro+='- Campo NOME não pode ser vazio<br>';
        }

        // CORRIGIDO AQUI
        if($('#painel_setoresespecialidades_id').val() == '0'){
            erro+='- Campo UNIDADE não pode ser vazio<br>';
        }

        if($('#prioridade').val() == ''){
            erro+='- Campo PRIORIDADE não pode ser vazio<br>';
        }

        if (erro){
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