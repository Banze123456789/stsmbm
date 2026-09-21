@extends('adminlte::page')

@section('title', 'Editar Escola')

@section('content_header')
    <h1>Editar Escola</h1>
@stop

@section('content')

<div class="container-fluid">

    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">Editar Escola</h3>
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

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Atualizar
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