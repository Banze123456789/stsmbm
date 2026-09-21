@extends('adminlte::page')

@section('title', 'Novo Passa Plantão')


@section('css')
<style>
    /* =========================================================
       NOVO PASSA PLANTÃO — VISUAL MODERNO E COMPACTO
       Somente CSS. Estrutura e lógica do formulário preservadas.
       ========================================================= */

    .card {
        border: 1px solid #dfe6ee !important;
        border-top: 3px solid #007bff !important;
        border-radius: 8px !important;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .065);
        overflow: hidden;
    }

    .card .card-header {
        padding: 13px 17px;
        background: #fff;
        border-bottom: 1px solid #e8edf3;
    }

    .card .card-header h4 {
        margin: 0;
        color: #172033;
        font-size: 18px;
        font-weight: 600;
    }

    .card .card-header h4::before {
        content: "\f15c";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        margin-right: 9px;
        border-radius: 8px;
        background: #e8f2ff;
        color: #007bff;
        font-size: 15px;
        vertical-align: middle;
    }

    .card .card-body {
        padding: 16px 18px;
    }

    .card .form-group {
        margin-bottom: 13px;
    }

    .card label {
        display: block;
        margin-bottom: 5px;
        color: #263449;
        font-size: 11.5px;
        font-weight: 700;
    }

    .card .form-control {
        height: 37px;
        border: 1px solid #cfd8e3;
        border-radius: 6px;
        color: #344054;
        font-size: 11.5px;
        box-shadow: none;
    }

    .card select.form-control {
        padding-top: 6px;
        padding-bottom: 6px;
    }

    .card textarea.form-control {
        height: 145px;
        min-height: 145px;
        resize: vertical;
        padding: 9px 11px;
        line-height: 1.45;
    }

    .card .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10);
    }

    .card input[type="file"].form-control {
        height: 38px;
        padding: 5px 8px;
        background: #fff;
    }

    .card .text-muted {
        color: #718096 !important;
        font-size: 9.5px;
    }

    .card hr {
        margin: 15px 0 12px;
        border-top: 1px solid #e5eaf0;
    }

    .card .btn {
        height: 34px;
        padding: 6px 12px;
        border: 0;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        box-shadow: none;
    }

    .card .btn-success {
        box-shadow: 0 2px 6px rgba(40, 167, 69, .14);
    }

    .card .btn-secondary {
        margin-left: 4px;
    }

    .card .text-danger {
        font-size: 10px;
    }

    /* Unidade e Prioridade lado a lado */
    .card form > .form-group:nth-of-type(1),
    .card form > .form-group:nth-of-type(2) {
        width: calc(50% - 6px);
        display: inline-block;
        vertical-align: top;
    }

    .card form > .form-group:nth-of-type(1) {
        margin-right: 8px;
    }

    /* Evidência com aparência de área de upload */
    .card form > .form-group:nth-of-type(4) {
        padding: 10px 11px 9px;
        border: 1px dashed #c8d8e8;
        border-radius: 7px;
        background: #f8fbfe;
    }

    .card form > .form-group:nth-of-type(4) label {
        margin-bottom: 6px;
    }

    @media (max-width: 767.98px) {

        .card .card-header {
            padding: 11px 13px;
        }

        .card .card-header h4 {
            font-size: 16px;
        }

        .card .card-body {
            padding: 12px;
        }

        .card form > .form-group:nth-of-type(1),
        .card form > .form-group:nth-of-type(2) {
            width: 100%;
            display: block;
            margin-right: 0;
        }

        .card textarea.form-control {
            height: 130px;
            min-height: 130px;
        }

    }
</style>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Novo Registro</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('passaplantao.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Unidade</label>

                <select name="idunidade" class="form-control" required>
                    <option value="">Selecione...</option>

                    @foreach($unidades as $unidade)
                        <option value="{{ $unidade->idunidade }}">
                            {{ $unidade->unidade }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Prioridade</label>

                <select name="passaplantao_prioridade_id"
                        class="form-control"
                        required>

                    <option value="">Selecione...</option>

                    @foreach($prioridades as $prioridade)
                        <option value="{{ $prioridade->id }}">
                            {{ $prioridade->prioridade }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Descrição</label>

                <textarea
                    name="descricao"
                    rows="10"
                    class="form-control"
                    placeholder="Descreva detalhadamente a ocorrência..."
                    required>{{ old('descricao') }}</textarea>
            </div>

            <div class="form-group">

                <label>
                    Evidência do Problema
                    <small class="text-muted">(Opcional)</small>
                </label>

                <input
                    type="file"
                    name="foto"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Envie uma imagem da ocorrência (JPG, JPEG, PNG ou WEBP). Tamanho máximo recomendado: 5 MB.
                </small>

                @error('foto')
                    <div class="text-danger mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <hr>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i>
                Salvar
            </button>

            <a href="{{ route('passaplantao.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>
                Voltar

            </a>

        </form>

    </div>

</div>

@endsection