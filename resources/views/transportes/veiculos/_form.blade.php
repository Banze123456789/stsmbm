<div class="row">

    <div class="col-md-4">
        <div class="form-group">
            <label>
                Descrição
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="descricao"
                   class="form-control @error('descricao') is-invalid @enderror"
                   value="{{ old('descricao', $veiculo->descricao ?? '') }}"
                   maxlength="100"
                   required>

            @error('descricao')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label>
                Modelo
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="modelo"
                   class="form-control @error('modelo') is-invalid @enderror"
                   value="{{ old('modelo', $veiculo->modelo ?? '') }}"
                   maxlength="100"
                   required>

            @error('modelo')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-group">
            <label>
                Placa
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="placa"
                   id="placa"
                   class="form-control @error('placa') is-invalid @enderror"
                   value="{{ old('placa', $veiculo->placa ?? '') }}"
                   maxlength="10"
                   required>

            @error('placa')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-group">
            <label>
                Capacidade
                <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="capacidade"
                   class="form-control @error('capacidade') is-invalid @enderror"
                   value="{{ old('capacidade', $veiculo->capacidade ?? '') }}"
                   min="1"
                   max="100"
                   required>

            @error('capacidade')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-10">

        <div class="form-group">

            <label>Observação</label>

            <textarea
                name="observacao"
                rows="3"
                class="form-control">{{ old('observacao', $veiculo->observacao ?? '') }}</textarea>

        </div>

    </div>

    <div class="col-md-2">

        <div class="form-group mt-md-4 pt-md-2">

            <div class="custom-control custom-switch">

                <input type="checkbox"
                       class="custom-control-input"
                       id="ativo"
                       name="ativo"
                       value="1"
                       {{ old('ativo', $veiculo->ativo ?? true) ? 'checked' : '' }}>

                <label class="custom-control-label" for="ativo">

                    Ativo

                </label>

            </div>

        </div>

    </div>

</div>

<div class="card-footer bg-white">

    <button type="submit" class="btn btn-success">

        <i class="fas fa-save"></i>

        Salvar

    </button>

    <a href="{{ route('transportes.veiculos.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>

</div>

@push('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const placa = document.getElementById('placa');

    placa.addEventListener('keyup', function () {

        this.value = this.value.toUpperCase();

    });

});

</script>

@endpush