@extends('adminlte::page')

@section('title', 'Nova Escola')

@section('content_header')
    <div class="sis20-page-header">
    <h1><i class="fas fa-school text-primary mr-2"></i>Cadastro de Escola</h1>
    <div class="sis20-page-subtitle">Cadastre uma nova escola e informe os dados do PSE.</div>
</div>
@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary sis20-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle text-primary mr-2"></i>Nova Escola</h3>
        </div>

        <form action="{{ route('escolas.store') }}" method="POST">
            @csrf

            <div class="card-body">

                {{-- Descrição --}}
                <div class="form-group">
                    <label>Descrição</label>
                    <input type="text"
                           name="descricao"
                           class="form-control @error('descricao') is-invalid @enderror"
                           value="{{ old('descricao') }}"
                           placeholder="Nome da escola"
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
                           value="{{ old('inep') }}"
                           placeholder="Código INEP">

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
                           value="{{ old('tipo') }}"
                           placeholder="Municipal / Estadual / Federal">

                    @error('tipo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Ativo --}}
                <div class="form-group">
                    <label>Status</label>
                    <select name="ativo" class="form-control" required>
                        <option value="1" {{ old('ativo', '1') === '1' ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ old('ativo', '1') === '0' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>

                <hr>

                <h5 class="mb-3">
                    <i class="fas fa-users"></i>
                    Dados PSE
                </h5>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Alunos Ensino Infantil</label>
                            <input type="number"
                                   min="0"
                                   step="1"
                                   name="alunos_infantil"
                                   id="alunos_infantil"
                                   class="form-control @error('alunos_infantil') is-invalid @enderror"
                                   value="{{ old('alunos_infantil') }}"
                                   placeholder="0">
                            @error('alunos_infantil')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Alunos Ensino Fundamental</label>
                            <input type="number"
                                   min="0"
                                   step="1"
                                   name="alunos_fundamental"
                                   id="alunos_fundamental"
                                   class="form-control @error('alunos_fundamental') is-invalid @enderror"
                                   value="{{ old('alunos_fundamental') }}"
                                   placeholder="0">
                            @error('alunos_fundamental')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Alunos Ensino Médio</label>
                            <input type="number"
                                   min="0"
                                   step="1"
                                   name="alunos_medio"
                                   id="alunos_medio"
                                   class="form-control @error('alunos_medio') is-invalid @enderror"
                                   value="{{ old('alunos_medio') }}"
                                   placeholder="0">
                            @error('alunos_medio')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Alunos EJA</label>
                            <input type="number"
                                   min="0"
                                   step="1"
                                   name="alunos_eja"
                                   id="alunos_eja"
                                   class="form-control @error('alunos_eja') is-invalid @enderror"
                                   value="{{ old('alunos_eja') }}"
                                   placeholder="0">
                            @error('alunos_eja')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Alunos Total</label>
                            <input type="number"
                                   name="alunos_total"
                                   id="alunos_total"
                                   class="form-control"
                                   value="{{ old('alunos_total') }}"
                                   readonly>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success sis20-btn">
                    <i class="fas fa-save"></i> Salvar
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
    function parseValor(selector) {
        const valor = parseInt($(selector).val(), 10);
        return isNaN(valor) ? 0 : valor;
    }

    function calcularTotalAlunos() {
        const infantil = parseValor('#alunos_infantil');
        const fundamental = parseValor('#alunos_fundamental');
        const medio = parseValor('#alunos_medio');
        const eja = parseValor('#alunos_eja');

        const total = infantil + fundamental + medio + eja;

        if (infantil === 0 && fundamental === 0 && medio === 0 && eja === 0 &&
            $('#alunos_infantil').val() === '' &&
            $('#alunos_fundamental').val() === '' &&
            $('#alunos_medio').val() === '' &&
            $('#alunos_eja').val() === '') {
            $('#alunos_total').val('');
            return;
        }

        $('#alunos_total').val(total);
    }

    $(document).ready(function () {
        calcularTotalAlunos();

        $('#alunos_infantil, #alunos_fundamental, #alunos_medio, #alunos_eja').on('input', function () {
            calcularTotalAlunos();
        });
    });
</script>
@stop