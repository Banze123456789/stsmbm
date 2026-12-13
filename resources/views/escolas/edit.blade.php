@extends('adminlte::page')

@section('title', 'Editar Escola')

@section('content_header')
    <div class="sis20-page-header">
    <h1><i class="fas fa-school text-primary mr-2"></i>Editar Escola</h1>
    <div class="sis20-page-subtitle">Atualize os dados cadastrais e as informações do PSE.</div>
</div>
@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary sis20-card">

        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-edit text-primary mr-2"></i>Editar Escola</h3>
        </div>

        <form action="{{ route('escolas.update', $escola->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Descrição --}}
                <div class="form-group">
                    <label>Descrição</label>
                    <input type="text"
                           name="descricao"
                           class="form-control @error('descricao') is-invalid @enderror"
                           value="{{ old('descricao', $escola->descricao) }}"
                           required>

                    @error('descricao')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- INEP --}}
                <div class="form-group">
                    <label>INEP</label>
                    <input type="text"
                           name="inep"
                           class="form-control @error('inep') is-invalid @enderror"
                           value="{{ old('inep', $escola->inep) }}">

                    @error('inep')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Tipo --}}
                <div class="form-group">
                    <label>Tipo</label>
                    <input type="text"
                           name="tipo"
                           class="form-control @error('tipo') is-invalid @enderror"
                           value="{{ old('tipo', $escola->tipo) }}">

                    @error('tipo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status</label>

                    <select name="ativo" class="form-control" required>

                        <option value="1"
                            {{ old('ativo', $escola->ativo) == 1 ? 'selected' : '' }}>
                            Ativo
                        </option>

                        <option value="0"
                            {{ old('ativo', $escola->ativo) == 0 ? 'selected' : '' }}>
                            Inativo
                        </option>

                    </select>

                </div>

                <hr>

                <h5 class="mb-3">
                    <i class="fas fa-users text-primary"></i>
                    Dados PSE
                </h5>

                <div class="row">

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Alunos Ensino Infantil</label>

                            <input type="number"
                                   min="0"
                                   step="1"
                                   id="alunos_infantil"
                                   name="alunos_infantil"
                                   class="form-control"
                                   value="{{ old('alunos_infantil', $escola->alunos_infantil) }}">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Alunos Ensino Fundamental</label>

                            <input type="number"
                                   min="0"
                                   step="1"
                                   id="alunos_fundamental"
                                   name="alunos_fundamental"
                                   class="form-control"
                                   value="{{ old('alunos_fundamental', $escola->alunos_fundamental) }}">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Alunos Ensino Médio</label>

                            <input type="number"
                                   min="0"
                                   step="1"
                                   id="alunos_medio"
                                   name="alunos_medio"
                                   class="form-control"
                                   value="{{ old('alunos_medio', $escola->alunos_medio) }}">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Alunos EJA</label>

                            <input type="number"
                                   min="0"
                                   step="1"
                                   id="alunos_eja"
                                   name="alunos_eja"
                                   class="form-control"
                                   value="{{ old('alunos_eja', $escola->alunos_eja) }}">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Total de Alunos</label>

                            <input type="number"
                                   id="alunos_total"
                                   name="alunos_total"
                                   class="form-control bg-light"
                                   value="{{ old('alunos_total', $escola->alunos_total) }}"
                                   readonly>

                        </div>

                    </div>

                </div>

            </div>

            <div class="card-footer">

                <button type="submit" class="btn btn-primary sis20-btn">
                    <i class="fas fa-save"></i>
                    Atualizar
                </button>

                <a href="{{ route('escolas.index') }}" class="btn btn-secondary sis20-btn">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

@stop

@section('css')

<style>
.sis20-page-header{margin-bottom:16px}
.sis20-page-header h1{font-size:24px;font-weight:700;margin:0;letter-spacing:-.2px}
.sis20-page-subtitle{font-size:12px;color:#6c757d;margin-top:3px}
.sis20-card{border:0!important;border-radius:12px!important;box-shadow:0 3px 14px rgba(0,0,0,.07)!important;overflow:hidden}
.sis20-card .card-header{background:#fff;border-bottom:1px solid #edf0f3;padding:14px 18px}
.sis20-card .card-title{font-size:15px;font-weight:700;margin:0}
.sis20-card .card-body{padding:18px}
.sis20-card .card-footer{background:#fff;border-top:1px solid #edf0f3;padding:12px 18px}
.sis20-card label{font-size:12px;font-weight:600;color:#495057;margin-bottom:5px}
.sis20-card .form-control{font-size:12px;min-height:38px;border-radius:7px;border-color:#dfe3e8;box-shadow:none}
.sis20-card .form-control:focus{border-color:#80bdff;box-shadow:0 0 0 .12rem rgba(0,123,255,.12)}
.sis20-card .form-group{margin-bottom:14px}
.sis20-section{font-size:13px;font-weight:700;color:#343a40;margin:4px 0 14px;padding-bottom:8px;border-bottom:1px solid #edf0f3}
.sis20-section i{margin-right:6px}
.sis20-btn{font-size:12px!important;font-weight:600;padding:7px 13px!important;border-radius:7px!important}
.sis20-hint{font-size:11px;color:#6c757d}
.sis20-total .form-control{font-weight:700;background:#f4f6f9!important}
@media(max-width:767.98px){
 .sis20-page-header h1{font-size:22px}
 .sis20-card .card-body{padding:14px}
 .sis20-card .card-footer{padding:12px 14px}
 .sis20-footer-actions{display:flex;gap:8px}
 .sis20-footer-actions .btn{flex:1}
}
</style>

@stop

@section('js')

<script>

function calcularTotalAlunos(){

    let infantil = parseInt($('#alunos_infantil').val()) || 0;
    let fundamental = parseInt($('#alunos_fundamental').val()) || 0;
    let medio = parseInt($('#alunos_medio').val()) || 0;
    let eja = parseInt($('#alunos_eja').val()) || 0;

    let total = infantil + fundamental + medio + eja;

    if(
        $('#alunos_infantil').val()==='' &&
        $('#alunos_fundamental').val()==='' &&
        $('#alunos_medio').val()==='' &&
        $('#alunos_eja').val()===''
    ){
        $('#alunos_total').val('');
        return;
    }

    $('#alunos_total').val(total);

}

$(function(){

    calcularTotalAlunos();

    $('#alunos_infantil,#alunos_fundamental,#alunos_medio,#alunos_eja').on('keyup change',function(){

        calcularTotalAlunos();

    });

});

</script>

@stop