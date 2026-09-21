@csrf

<div class="row">

    <div class="col-12 col-lg-8">

        <div class="form-group">

            <label>
                Nome <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nome"
                class="form-control @error('nome') is-invalid @enderror"
                value="{{ old('nome', $tipo->nome ?? '') }}"
                maxlength="150"
                style="text-transform:uppercase"
                required>

            @error('nome')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <div class="col-12 col-lg-4">

        <div class="form-group">

            <label>Situação</label>

            <select
                name="ativo"
                class="form-control">

                <option value="1"
                    {{ old('ativo', $tipo->ativo ?? 1) == 1 ? 'selected' : '' }}>
                    Ativo
                </option>

                <option value="0"
                    {{ old('ativo', $tipo->ativo ?? 1) == 0 ? 'selected' : '' }}>
                    Inativo
                </option>

            </select>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-12">

        <div class="form-group">

            <label>Descrição</label>

            <textarea
                name="descricao"
                rows="4"
                class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $tipo->descricao ?? '') }}</textarea>

            @error('descricao')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

</div>

<hr>

<div class="row">

    <div class="col-12">

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">

            <a
                href="{{ route('almoxarifado.tipos.index') }}"
                class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>

            <button
                type="reset"
                class="btn btn-warning">

                <i class="fas fa-eraser"></i>

                Limpar

            </button>

            <button
                type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i>

                Salvar

            </button>

        </div>

    </div>

</div>

@push('js')

<script>

$(function(){

    $('input[name="nome"]').on('keyup', function(){

        $(this).val($(this).val().toUpperCase());

    });

});

</script>

@endpush