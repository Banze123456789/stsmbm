@csrf

<div class="card card-primary card-outline shadow-sm">

    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-4 mb-3">

                <label>
                    Tipo <span class="text-danger">*</span>
                </label>

                <select
                    name="tipo_id"
                    id="tipo_id"
                    class="form-control @error('tipo_id') is-invalid @enderror"
                    required>

                    <option value="">Selecione...</option>

                    @foreach($tipos as $tipo)

                        <option
                            value="{{ $tipo->id }}"
                            {{ old('tipo_id', $material->tipo_id ?? '') == $tipo->id ? 'selected' : '' }}>

                            {{ $tipo->nome }}

                        </option>

                    @endforeach

                </select>

                @error('tipo_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="col-12 col-md-2 mb-3">

                <label>

                    Código

                </label>

                <input
                    type="text"
                    name="codigo"
                    class="form-control"
                    value="{{ old('codigo', $material->codigo ?? '') }}">

            </div>

            <div class="col-12 col-md-6 mb-3">

                <label>

                    Nome <span class="text-danger">*</span>

                </label>

                <input
                    type="text"
                    name="nome"
                    class="form-control @error('nome') is-invalid @enderror"
                    value="{{ old('nome', $material->nome ?? '') }}"
                    required>

                @error('nome')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-4 mb-3">

                <label>

                    Marca

                </label>

                <input
                    type="text"
                    name="marca"
                    class="form-control"
                    value="{{ old('marca', $material->marca ?? '') }}">

            </div>

            <div class="col-12 col-md-4 mb-3">

                <label>

                    Modelo

                </label>

                <input
                    type="text"
                    name="modelo"
                    class="form-control"
                    value="{{ old('modelo', $material->modelo ?? '') }}">

            </div>

            <div class="col-12 col-md-4 mb-3">

                <label>

                    Part Number

                </label>

                <input
                    type="text"
                    name="part_number"
                    class="form-control"
                    value="{{ old('part_number', $material->part_number ?? '') }}">

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-3 mb-3">

                <label>

                    Unidade

                </label>

                <select
                    name="unidade_medida"
                    class="form-control">

                    @php

                        $unidade = old('unidade_medida', $material->unidade_medida ?? 'UN');

                    @endphp

                    <option value="UN" {{ $unidade=='UN'?'selected':'' }}>UN</option>
                    <option value="CX" {{ $unidade=='CX'?'selected':'' }}>CX</option>
                    <option value="KIT" {{ $unidade=='KIT'?'selected':'' }}>KIT</option>
                    <option value="RL" {{ $unidade=='RL'?'selected':'' }}>RL</option>
                    <option value="MT" {{ $unidade=='MT'?'selected':'' }}>MT</option>

                </select>

            </div>

            <div class="col-12 col-md-3 mb-3">

                <label>

                    Estoque Mínimo

                </label>

                <input
                    type="number"
                    min="0"
                    name="estoque_minimo"
                    class="form-control"
                    value="{{ old('estoque_minimo', $material->estoque_minimo ?? 0) }}">

            </div>

            <div class="col-12 col-md-3 mb-3">

                <label>

                    Estoque Máximo

                </label>

                <input
                    type="number"
                    min="0"
                    name="estoque_maximo"
                    class="form-control"
                    value="{{ old('estoque_maximo', $material->estoque_maximo ?? '') }}">

            </div>

        </div>

        <div class="row">

            <div class="col-12 mb-3">

                <label>

                    Observação

                </label>

                <textarea
                    name="descricao"
                    rows="4"
                    class="form-control">{{ old('descricao', $material->descricao ?? '') }}</textarea>

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-3 mb-3">

                <div class="custom-control custom-switch">

                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="controla_estoque"
                        name="controla_estoque"
                        value="1"
                        {{ old('controla_estoque', $material->controla_estoque ?? true) ? 'checked' : '' }}>

                    <label
                        class="custom-control-label"
                        for="controla_estoque">

                        Controla Estoque

                    </label>

                </div>

            </div>

            <div class="col-12 col-md-3 mb-3">

                <div class="custom-control custom-switch">

                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="ativo"
                        name="ativo"
                        value="1"
                        {{ old('ativo', $material->ativo ?? true) ? 'checked' : '' }}>

                    <label
                        class="custom-control-label"
                        for="ativo">

                        Ativo

                    </label>

                </div>

            </div>

        </div>

    </div>

    <div class="card-footer text-right">

        <a
            href="{{ route('almoxarifado.materiais.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

        <button
            type="submit"
            class="btn btn-success">

            <i class="fas fa-save"></i>

            Salvar

        </button>

    </div>

</div>