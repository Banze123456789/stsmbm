@extends('adminlte::page')

@section('title', 'Novo Guichê')

@section('content_header')
<div class="sis20-page-head">
    <div class="sis20-head-main">
        <div class="sis20-head-icon"><i class="fas fa-desktop"></i></div>
        <div>
            <div class="sis20-kicker">PAINEL DE ATENDIMENTO</div>
            <h1>Novo Guichê</h1>
            <p>Cadastre um guichê vinculado a uma unidade e setor.</p>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid px-0">
    <div class="row align-items-stretch">
        <div class="col-xl-4 mb-3 mb-xl-0">
            <div class="sis20-side-card h-100">
                <div class="sis20-side-top">
                    <span class="sis20-side-icon"><i class="fas fa-broadcast-tower"></i></span>
                    <div>
                        <div class="sis20-side-label">CONFIGURAÇÃO</div>
                        <h3>Identificação do guichê</h3>
                    </div>
                </div>

                <div class="sis20-step">
                    <span>01</span>
                    <div>
                        <strong>Unidade e setor</strong>
                        <small>Escolha onde o guichê ficará disponível.</small>
                    </div>
                </div>

                <div class="sis20-step">
                    <span>02</span>
                    <div>
                        <strong>Nome do guichê</strong>
                        <small>Informe a identificação que será exibida no painel.</small>
                    </div>
                </div>

                <div class="sis20-side-note">
                    <i class="fas fa-info-circle"></i>
                    <span>O cadastro é vinculado diretamente ao setor selecionado.</span>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="sis20-form-card">
                <div class="sis20-form-head">
                    <div>
                        <span class="sis20-section-label">DADOS DO GUICHÊ</span>
                        <h2>Novo cadastro</h2>
                    </div>
                    <span class="sis20-required"><i class="fas fa-asterisk"></i> Campos obrigatórios</span>
                </div>

                <form action="{{ route('painelguiche.store') }}" method="POST" id="form_gravar" name="form_gravar">
                    @csrf

                    <div class="sis20-form-body">
                        <div class="sis20-field-block sis20-field-highlight">
                            <label for="painel_setoresespecialidades_id">
                                <i class="fas fa-hospital"></i> Unidade e setor
                            </label>
                            <select name="painel_setoresespecialidades_id" id="painel_setorespecialidades_id" class="form-control" required>
                                <option value="0">Selecione a unidade e o setor...</option>
                                @foreach($painel_setoresespecialidades as $setor)
                                    <option value="{{ $setor->painel_setoresespecialidades_id }}">
                                        {{ $setor->unidade }} - {{ $setor->setor }}
                                    </option>
                                @endforeach
                            </select>
                            <small>Defina a unidade e o setor aos quais este guichê pertence.</small>
                        </div>

                        <div class="sis20-field-block">
                            <label for="nome">
                                <i class="fas fa-tag"></i> Nome do Guichê
                            </label>
                            <input type="text" name="nome" id="nome"
                                   class="form-control"
                                   placeholder="Ex.: Guichê 01"
                                   value="{{ old('nome') }}"
                                   style="text-transform: uppercase;"
                                   oninput="this.value = this.value.toUpperCase()"
                                   required>
                            <small>Use uma identificação curta e fácil de reconhecer.</small>
                        </div>
                    </div>

                    <div class="sis20-form-footer">
                        <a href="{{ route('painelsetor.index') }}" class="btn btn-light sis20-btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="button" id="salvar" name="salvar" class="btn btn-success sis20-btn-primary">
                            <i class="fas fa-save"></i> Salvar Guichê
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.sis20-page-head{display:flex;align-items:center;margin-bottom:18px}.sis20-head-main{display:flex;align-items:center;gap:13px}.sis20-head-icon{width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;background:rgba(0,123,255,.1);color:#007bff;font-size:20px}.sis20-page-head h1{margin:0;font-size:24px;font-weight:700;letter-spacing:-.2px}.sis20-page-head p{margin:3px 0 0;font-size:12px;color:#6c757d}.sis20-kicker,.sis20-side-label,.sis20-section-label{font-size:10px;font-weight:700;letter-spacing:.9px;color:#7c8793}.sis20-side-card,.sis20-form-card{background:#fff;border:1px solid #e7ebf0;border-radius:16px;box-shadow:0 5px 20px rgba(33,37,41,.055);overflow:hidden}.sis20-side-card{padding:22px}.sis20-side-top{display:flex;align-items:center;gap:12px;padding-bottom:19px;border-bottom:1px solid #edf0f3}.sis20-side-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#f0f5ff;color:#2563eb;font-size:18px}.sis20-side-top h3{margin:3px 0 0;font-size:17px;font-weight:700;color:#26323f}.sis20-step{display:flex;gap:12px;padding:17px 0;border-bottom:1px solid #edf0f3}.sis20-step>span{width:30px;height:30px;border-radius:10px;background:#f6f8fa;color:#6c757d;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex:0 0 30px}.sis20-step strong{display:block;font-size:12px;color:#2f3b47;margin-bottom:2px}.sis20-step small{display:block;font-size:11px;line-height:1.45;color:#7b8794}.sis20-side-note{display:flex;gap:9px;align-items:flex-start;margin-top:17px;padding:12px 13px;border-radius:11px;background:#f8fbff;color:#66727f;font-size:11px;line-height:1.45}.sis20-side-note i{color:#007bff;margin-top:1px}.sis20-form-head{display:flex;justify-content:space-between;align-items:center;padding:18px 21px;border-bottom:1px solid #edf0f3}.sis20-form-head h2{margin:3px 0 0;font-size:15px;font-weight:700;color:#2d3946}.sis20-required{font-size:10px;color:#8b96a2}.sis20-required i{font-size:7px;color:#dc3545;margin-right:4px}.sis20-form-body{padding:22px}.sis20-field-block{margin-bottom:21px}.sis20-field-block:last-child{margin-bottom:0}.sis20-field-block label{display:block;margin-bottom:7px;font-size:12px;font-weight:600;color:#34404c}.sis20-field-block label i{width:16px;text-align:center;margin-right:5px;color:#6c7a89}.sis20-field-block .form-control{height:42px;border:1px solid #dfe5eb;border-radius:10px;font-size:12px;box-shadow:none;transition:.18s ease}.sis20-field-block .form-control:focus{border-color:#80bdff;box-shadow:0 0 0 3px rgba(0,123,255,.08)}.sis20-field-block small{display:block;margin-top:6px;font-size:10.5px;color:#8a95a1}.sis20-field-highlight{padding:15px;background:#fafcff;border:1px solid #edf2f7;border-radius:12px}.sis20-form-footer{display:flex;justify-content:flex-end;gap:8px;padding:15px 21px;background:#fafbfc;border-top:1px solid #edf0f3}.sis20-form-footer .btn{height:36px;border-radius:9px;padding:0 14px;font-size:12px;font-weight:600;display:inline-flex;align-items:center;gap:6px}.sis20-btn-secondary{border:1px solid #dde3e8;color:#5f6b77;background:#fff}.sis20-btn-primary{box-shadow:0 4px 12px rgba(40,167,69,.18)}@media(max-width:1199px){.sis20-side-card{height:auto!important}}@media(max-width:767px){.sis20-page-head{margin-bottom:13px}.sis20-head-icon{width:40px;height:40px;border-radius:11px;font-size:17px}.sis20-page-head h1{font-size:21px}.sis20-side-card{padding:17px}.sis20-form-head{align-items:flex-start;gap:10px;flex-direction:column}.sis20-form-body{padding:17px}.sis20-form-footer{padding:13px 17px;flex-direction:column-reverse}.sis20-form-footer .btn{width:100%;justify-content:center}.sis20-field-highlight{padding:12px}}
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
