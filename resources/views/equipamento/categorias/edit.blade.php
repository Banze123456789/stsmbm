@extends('adminlte::page')

@section('title', 'Nova Categoria de Equipamento')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-tags"></i>
        Nova Categoria de Equipamento
    </h1>

    <a href="{{ route('categorias.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>

</div>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Verifique os campos abaixo:</strong>

                <ul class="mb-0">

                    @foreach($errors->all() as $erro)

                        <li>{{ $erro }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form method="POST"
              action="{{ route('categorias.store') }}">

            @csrf

            <div class="form-group">

                <label>
                    Descrição
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                        name="descricao"
                        class="form-control"
                        value="{{ old('descricao', $categoria->descricao) }}"
                        required
                        maxlength="100"
                      
                       placeholder="Ex: Notebook, Monitor, Impressora">

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="ativo" class="form-control">

                    <option value="1"
                        {{ old('ativo','1') == '1' ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo') == '0' ? 'selected' : '' }}>
                        Inativo
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-success">

                <i class="fas fa-save"></i>

                Salvar Categoria

            </button>

            <a href="{{ route('categorias.index') }}"
               class="btn btn-secondary">

                Cancelar

            </a>

        </form>

    </div>

</div>

@stop