@extends('adminlte::page')

@section('title', 'Editar de Setor')

@section('content_header')
    <div class="sis20-page-header"><h1><i class="fas fa-layer-group mr-2"></i>Editar Setor</h1><div class="sis20-subtitle">Atualize a unidade e o nome do setor.</div></div>
@stop

@section('content')

<div class="card sis20-form-card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit text-primary"></i>Editar Setor</h3>
    </div>

    <form action="{{ route('painelsetor.update', $setor->painel_setoresespecialidades_id) }}" method="POST" id="form_gravar" name="form_gravar">
        @csrf
        @method('PUT')
      

        <div class="card-body">

            {{-- Unidade --}}
            <div class="form-group">
                <label for="idunidade"><i class="fas fa-building mr-1 text-muted"></i>Unidade</label>
                <select name="idunidade" id="idunidade" class="form-control" required>
                    <option value="0">Selecione...</option>
                    @foreach($unidades as $unidade)
                        <option value="{{ $unidade->idunidade }}"
                            {{ $unidade->idunidade == old('idunidade', $setor->idunidade) ? 'selected' : '' }}>
                            {{ $unidade->unidade }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Nome do Setor --}}
            <div class="form-group">
                <label for="nome"><i class="fas fa-layer-group mr-1 text-muted"></i>Nome do Setor</label>
                <input type="text" name="nome" id="nome"
                        class="form-control"
                        placeholder="Digite o nome do setor"
                        value="{{ old('nome', $setor->setor) }}"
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
                <i class="fas fa-save"></i> Atualizar
            </button>

         
        </div>
    </form>
</div>

@stop


@section('css')
<style>

.sis20-page-header{margin-bottom:14px;}
.sis20-page-header h1{font-size:24px;font-weight:700;margin:0;color:#343a40;line-height:1.2;}
.sis20-page-header .sis20-subtitle{font-size:12px;color:#6c757d;margin-top:3px;}
.sis20-form-card{border:0;border-radius:10px;box-shadow:0 3px 14px rgba(0,0,0,.07);overflow:hidden;}
.sis20-form-card .card-header{background:#fff;border-bottom:1px solid #edf0f2;padding:13px 16px;}
.sis20-form-card .card-title{font-size:15px;font-weight:600;color:#343a40;margin:0;}
.sis20-form-card .card-title i{margin-right:7px;}
.sis20-form-card .card-body{padding:18px;}
.sis20-form-card label{font-size:12px;font-weight:600;color:#495057;margin-bottom:5px;}
.sis20-form-card .form-control{font-size:12px;height:36px;border-radius:6px;border-color:#dfe3e7;box-shadow:none;}
.sis20-form-card .form-control:focus{border-color:#80bdff;box-shadow:0 0 0 .12rem rgba(0,123,255,.10);}
.sis20-form-card .card-footer{background:#fff;border-top:1px solid #edf0f2;padding:12px 16px;display:flex;justify-content:flex-end;gap:7px;}
.sis20-form-card .btn{font-size:12px;font-weight:600;border-radius:6px;padding:7px 13px;}
@media(max-width:576px){
 .sis20-page-header h1{font-size:21px;}
 .sis20-form-card .card-body{padding:14px;}
 .sis20-form-card .card-footer{justify-content:stretch;flex-direction:column-reverse;}
 .sis20-form-card .card-footer .btn{width:100%;}
}

</style>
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