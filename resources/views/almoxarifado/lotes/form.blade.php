@csrf

<div class="card card-outline card-primary shadow-sm">

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>

                    Material <span class="text-danger">*</span>

                </label>

                <select
                    name="material_id"
                    id="material_id"
                    class="form-control select2 @error('material_id') is-invalid @enderror"
                    required>

                    <option value="">Selecione...</option>

                @foreach($materiais as $material)

                    <option
                        value="{{ $material->id }}"
                        {{ old('material_id', $lote->material_id ?? '') == $material->id ? 'selected' : '' }}>

                        {{ $material->nome }}
                        @if(!empty($material->marca))
                            - {{ $material->marca }}
                        @endif
                        @if(!empty($material->modelo))
                            - {{ $material->modelo }}
                        @endif

                    </option>

                @endforeach

                </select>

                @error('material_id')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <div class="col-md-6 mb-3">

                <label>

                    Fornecedor

                </label>

                <select
                    name="fornecedor_id"
                    id="fornecedor_id"
                    class="form-control select2">

                    <option value="">

                        Não informado

                    </option>

                    @foreach($fornecedores as $fornecedor)

                        <option
                            value="{{ $fornecedor->id }}"
                            {{ old('fornecedor_id', $lote->fornecedor_id ?? '') == $fornecedor->id ? 'selected' : '' }}>

                            {{ $fornecedor->razao_social }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="row">

            <div class="col-md-3 mb-3">

                <label>

                    Nota Fiscal

                </label>

                <input
                    type="text"
                    name="nota_fiscal"
                    class="form-control"
                    value="{{ old('nota_fiscal', $lote->nota_fiscal ?? '') }}">

            </div>

            <div class="col-md-3 mb-3">

                <label>

                    Pedido de Compra

                </label>

                <input
                    type="text"
                    name="pedido_compra"
                    class="form-control"
                    value="{{ old('pedido_compra', $lote->pedido_compra ?? '') }}">

            </div>

            <div class="col-md-3 mb-3">

                <label>

                    Data Entrada

                </label>

                <input
                    type="date"
                    name="data_entrada"
                    class="form-control"
                    value="{{ old('data_entrada', isset($lote) ? $lote->data_entrada->format('Y-m-d') : date('Y-m-d')) }}">

            </div>

            <div class="col-md-3 mb-3">

                <label>

                    Quantidade <span class="text-danger">*</span>

                </label>

                <input
                    type="number"
                    min="1"
                    name="quantidade"
                    class="form-control"
                    value="{{ old('quantidade', $lote->quantidade ?? '') }}"
                    required>

            </div>

        </div>

        <div class="row">

            <div class="col-md-3 mb-3">

                <label>

                    Valor Unitário

                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="valor_unitario"
                    class="form-control"
                    value="{{ old('valor_unitario', $lote->valor_unitario ?? '') }}">

            </div>

            <div class="col-md-9 mb-3">

                <label>

                    Observações

                </label>

                <textarea
                    name="observacao"
                    rows="3"
                    class="form-control">{{ old('observacao', $lote->observacao ?? '') }}</textarea>

            </div>

        </div>

    </div>

    <div class="card-footer text-right">

        <a
            href="{{ route('almoxarifado.lotes.index') }}"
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