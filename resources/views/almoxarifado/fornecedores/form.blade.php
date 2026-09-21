@csrf

<div class="card card-primary card-outline shadow-sm">

    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-8 mb-3">

                <label>

                    Razão Social <span class="text-danger">*</span>

                </label>

                <input
                    type="text"
                    name="razao_social"
                    class="form-control @error('razao_social') is-invalid @enderror"
                    value="{{ old('razao_social', $fornecedor->razao_social ?? '') }}"
                    required>

                @error('razao_social')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="col-12 col-md-4 mb-3">

                <label>

                    CNPJ

                </label>

                <input
                    type="text"
                    name="cnpj"
                    id="cnpj"
                    class="form-control"
                    value="{{ old('cnpj', $fornecedor->cnpj ?? '') }}">

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-6 mb-3">

                <label>

                    Nome Fantasia

                </label>

                <input
                    type="text"
                    name="nome_fantasia"
                    class="form-control"
                    value="{{ old('nome_fantasia', $fornecedor->nome_fantasia ?? '') }}">

            </div>

            <div class="col-12 col-md-6 mb-3">

                <label>

                    Contato

                </label>

                <input
                    type="text"
                    name="contato"
                    class="form-control"
                    value="{{ old('contato', $fornecedor->contato ?? '') }}">

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-4 mb-3">

                <label>

                    Telefone

                </label>

                <input
                    type="text"
                    name="telefone"
                    id="telefone"
                    class="form-control"
                    value="{{ old('telefone', $fornecedor->telefone ?? '') }}">

            </div>

            <div class="col-12 col-md-8 mb-3">

                <label>

                    E-mail

                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $fornecedor->email ?? '') }}">

            </div>

        </div>

        <div class="row">

            <div class="col-12 mb-3">

                <label>

                    Observações

                </label>

                <textarea
                    name="observacao"
                    rows="4"
                    class="form-control">{{ old('observacao', $fornecedor->observacao ?? '') }}</textarea>

            </div>

        </div>

        <div class="row">

            <div class="col-12 col-md-3 mb-3">

                <div class="custom-control custom-switch">

                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="ativo"
                        name="ativo"
                        value="1"
                        {{ old('ativo', $fornecedor->ativo ?? true) ? 'checked' : '' }}>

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
            href="{{ route('almoxarifado.fornecedores.index') }}"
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