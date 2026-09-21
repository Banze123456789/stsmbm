@extends('adminlte::page')

@section('title', 'Editar Empresa')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-building"></i>
        Editar Empresa de Assistência Técnica
    </h1>

    <a href="{{ route('empresas.index') }}"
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
              action="{{ route('empresas.update',$empresa->id) }}">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>
                            Razão Social
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="razao_social"
                               class="form-control"
                               value="{{ old('razao_social',$empresa->razao_social) }}"
                               required
                               maxlength="255">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="form-group">

                        <label>Nome Fantasia</label>

                        <input type="text"
                               name="nome_fantasia"
                               class="form-control"
                               value="{{ old('nome_fantasia',$empresa->nome_fantasia) }}"
                               maxlength="255">

                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label>CNPJ</label>

                        <input type="text"
                               name="cnpj"
                               id="cnpj"
                               class="form-control"
                               value="{{ old('cnpj',$empresa->cnpj) }}"
                               maxlength="18">

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">

                        <label>Contato</label>

                        <input type="text"
                               name="contato"
                               class="form-control"
                               value="{{ old('contato',$empresa->contato) }}">

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="form-group">

                        <label>Telefone</label>

                        <input type="text"
                               name="telefone"
                               id="telefone"
                               class="form-control"
                               value="{{ old('telefone',$empresa->telefone) }}">

                    </div>

                </div>

            </div>

            <div class="form-group">

                <label>E-mail</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email',$empresa->email) }}">

            </div>

            <div class="form-group">

                <label>Observação</label>

                <textarea name="observacao"
                          class="form-control"
                          rows="4"
                          placeholder="Informações adicionais sobre a empresa">{{ old('observacao',$empresa->observacao) }}</textarea>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="ativo"
                        class="form-control">

                    <option value="1"
                        {{ old('ativo',$empresa->ativo)==1 ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo',$empresa->ativo)==0 ? 'selected' : '' }}>
                        Inativo
                    </option>

                </select>

            </div>

            <button type="submit"
                    class="btn btn-success">

                <i class="fas fa-save"></i>

                Salvar Alterações

            </button>

            <a href="{{ route('empresas.index') }}"
               class="btn btn-secondary">

                Cancelar

            </a>

        </form>

    </div>

</div>

@stop

@section('js')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>

$(function(){

    $('#cnpj').mask('00.000.000/0000-00');

    $('#telefone').mask('(00) 00000-0000');

});

</script>

@stop