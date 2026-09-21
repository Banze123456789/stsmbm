@extends('adminlte::page')

@section('title', 'Nova Escola')

@section('content_header')
    <h1>Cadastro de Escola</h1>
@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Nova Escola</h3>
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
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Salvar
                </button>

                <a href="{{ route('escolas.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>
    </div>

</div>

@stop

@section('css')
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