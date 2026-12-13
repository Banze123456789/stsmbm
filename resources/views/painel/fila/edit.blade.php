@extends('adminlte::page')

@section('title', 'Editar Fila')

@section('content_header')
<div class="sis20-form-header">
    <div class="sis20-form-title">
        <div class="sis20-form-icon"><i class="fas fa-list-ol"></i></div>
        <div>
            <div class="sis20-kicker">PAINEL DE ATENDIMENTO</div>
            <h1>Editar Fila</h1>
            <p>Atualize os dados da fila de atendimento.</p>
        </div>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid px-0">
    <div class="sis20-form-layout">
        <div class="sis20-form-card">
            <div class="sis20-form-card-head">
                <div class="sis20-form-card-title">
                    <i class="fas fa-list-ol"></i>
                    <div>
                        <strong>Dados da fila</strong>
                        <span>Informe os dados obrigatórios abaixo</span>
                    </div>
                </div>
                <span class="badge badge-light" style="font-size:10px;padding:6px 8px;border:1px solid #e5e9ed;">Campos obrigatórios</span>
            </div>

            <form action="{{ route('painelfilas.update', $filas->id) }}" method="POST" id="form_gravar" name="form_gravar">
                @csrf
        @method('PUT')
                <div class="sis20-form-body">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="sis20-field">
                                <label for="painel_setoresespecialidades_id"><i class="fas fa-hospital"></i> Unidade e setor</label>
                                <select name="painel_setoresespecialidades_id" id="painel_setoresespecialidades_id" class="form-control" required>
                                    <option value="0">Selecione...</option>
                                    @foreach($painel_setoresespecialidades as $setor)
                        <option value="{{ $setor->painel_setoresespecialidades_id }}" {{ $setor->painel_setoresespecialidades_id == old('painel_setoresespecialidades_id', $filas->painel_setoresespecialidades_id ?? null) ? 'selected' : '' }}>
                            {{ $setor->unidade ?? '' }} - {{ $setor->setor ?? '' }}
                        </option>
                    @endforeach
                                </select>
                                <span class="field-help">Selecione onde esta fila ficará disponível.</span>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="sis20-field">
                                <label for="prioridade"><i class="fas fa-sort-amount-up"></i> Prioridade</label>
                                <select name="prioridade" id="prioridade" class="form-control" required>
                                    <option value="">Selecione...</option>
                                    @for ($i = 0; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ (isset($filas) && $filas->prioridade == $i) ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                                </select>
                                <span class="field-help">Quanto maior o número, maior a prioridade.</span>
                            </div>
                        </div>
                    </div>
                    <div class="sis20-field">
                        <label for="nome"><i class="fas fa-tag"></i> Nome da fila</label>
                        <input type="text" name="nome" id="nome" class="form-control" placeholder="Digite o nome da fila" value="{{ old('nome', $filas->nome) }}" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()" required>
                        <span class="field-help">O nome será gravado em letras maiúsculas.</span>
                    </div>
                </div>
                <div class="sis20-form-footer">
                    <a href="{{ route('painelfilas.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
                    <button type="button" id="salvar" name="salvar" class="btn btn-primary"><i class="fas fa-save"></i> Atualizar</button>
                </div>
            </form>
        </div>

        <aside class="sis20-help-card">
            <span class="sis20-help-badge"><i class="fas fa-info-circle"></i> Orientação</span>
            <h3>Configuração da fila</h3>
            <p>Organize a fila pela unidade, setor e prioridade de atendimento.</p>
            <div class="sis20-help-item"><i class="fas fa-hospital"></i><div><strong>Unidade e setor</strong><span>Define o local em que a fila estará vinculada.</span></div></div>
            <div class="sis20-help-item"><i class="fas fa-tag"></i><div><strong>Nome da fila</strong><span>Use um nome claro para identificação no painel.</span></div></div>
            <div class="sis20-help-item"><i class="fas fa-sort-amount-up"></i><div><strong>Prioridade</strong><span>Valores de 0 a 10 são permitidos.</span></div></div>
        </aside>
    </div>
</div>
@stop


@section('css')
<style>
.sis20-form-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px}
.sis20-form-title{display:flex;align-items:center;gap:13px}
.sis20-form-icon{width:48px;height:48px;border-radius:14px;background:rgba(0,123,255,.10);color:#007bff;display:flex;align-items:center;justify-content:center;font-size:20px}
.sis20-kicker{font-size:10px;font-weight:700;letter-spacing:.9px;color:#7d8791}
.sis20-form-header h1{margin:2px 0 0;font-size:24px;font-weight:700;color:#273442}
.sis20-form-header p{margin:3px 0 0;font-size:12px;color:#7b858f}
.sis20-form-layout{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:16px;align-items:start}
.sis20-form-card,.sis20-help-card{background:#fff;border:1px solid #e6eaee;border-radius:16px;box-shadow:0 5px 20px rgba(33,37,41,.05);overflow:hidden}
.sis20-form-card-head{padding:16px 20px;border-bottom:1px solid #edf0f3;display:flex;align-items:center;justify-content:space-between;gap:12px}
.sis20-form-card-title{display:flex;align-items:center;gap:10px}
.sis20-form-card-title i{width:34px;height:34px;border-radius:10px;background:#eef5ff;color:#007bff;display:flex;align-items:center;justify-content:center;font-size:13px}
.sis20-form-card-title strong{display:block;font-size:15px;color:#2f3b48}
.sis20-form-card-title span{display:block;font-size:10.5px;color:#8b96a1;margin-top:2px}
.sis20-form-body{padding:20px}
.sis20-field{margin-bottom:17px}
.sis20-field:last-child{margin-bottom:0}
.sis20-field label{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:#4b5662;margin-bottom:6px}
.sis20-field label i{font-size:11px;color:#7f8a95}
.sis20-field .form-control{height:38px;border:1px solid #dfe5eb;border-radius:9px;font-size:12px;box-shadow:none;padding:7px 11px}
.sis20-field select.form-control{cursor:pointer}
.sis20-field .form-control:focus{border-color:#80bdff;box-shadow:0 0 0 .15rem rgba(0,123,255,.08)}
.sis20-field .field-help{display:block;margin-top:4px;font-size:10.5px;color:#919ba5}
.sis20-form-footer{padding:14px 20px;border-top:1px solid #edf0f3;background:#fafbfc;display:flex;justify-content:flex-end;gap:8px}
.sis20-form-footer .btn{height:34px;border-radius:8px;font-size:12px;font-weight:600;padding:0 13px;display:inline-flex;align-items:center;gap:6px}
.sis20-help-card{padding:18px}
.sis20-help-badge{display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border-radius:20px;background:#eef5ff;color:#007bff;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.35px}
.sis20-help-card h3{font-size:15px;margin:13px 0 5px;color:#2f3b48}
.sis20-help-card p{font-size:11px;line-height:1.55;color:#78838e;margin-bottom:14px}
.sis20-help-item{display:flex;gap:9px;padding:10px 0;border-top:1px solid #eef1f4}
.sis20-help-item i{width:27px;height:27px;border-radius:8px;background:#f4f6f8;color:#66727e;display:flex;align-items:center;justify-content:center;font-size:11px;flex:none}
.sis20-help-item strong{display:block;font-size:11.5px;color:#4b5763}
.sis20-help-item span{display:block;font-size:10px;color:#9099a2;margin-top:2px;line-height:1.35}
@media(max-width:900px){.sis20-form-layout{grid-template-columns:1fr}.sis20-help-card{order:2}}
@media(max-width:767px){.sis20-form-header{align-items:flex-start;flex-direction:column}.sis20-form-icon{width:42px;height:42px;border-radius:12px;font-size:18px}.sis20-form-header h1{font-size:21px}.sis20-form-header p{font-size:11px}.sis20-form-body{padding:15px}.sis20-form-card-head{padding:14px 15px}.sis20-form-footer{padding:12px 15px;flex-wrap:wrap;justify-content:stretch}.sis20-form-footer .btn{flex:1;justify-content:center}.sis20-help-card{padding:15px}}
</style>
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