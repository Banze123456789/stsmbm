@csrf

<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="fas fa-clipboard-list"></i>

            Dados da Solicitação

        </h5>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-6">


                <div class="form-group">


                    <label>

                        Unidade Solicitante

                        <span class="text-danger">*</span>

                    </label>


                    <select
                        name="idunidade"
                        id="idunidade"
                        class="form-control select2 @error('idunidade') is-invalid @enderror"
                        required>


                        <option value="">

                            Selecione...

                        </option>



                        @foreach($unidades as $unidade)


                            <option
                                value="{{ $unidade->idunidade }}"
                                {{ old('idunidade', isset($solicitacao) ? $solicitacao->idunidade : '') == $unidade->idunidade ? 'selected' : '' }}>


                                {{ $unidade->unidade }}


                            </option>


                        @endforeach


                    </select>


                    @error('idunidade')

                        <span class="text-danger">

                            {{ $message }}

                        </span>

                    @enderror


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Número

                    </label>


                    <input
                        type="text"
                        class="form-control"
                        value="{{ isset($solicitacao) ? $solicitacao->numero : 'Gerado automaticamente' }}"
                        readonly>


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Status

                    </label>


                    <input
                        type="text"
                        class="form-control"
                        value="{{ isset($solicitacao) ? $solicitacao->status : 'PENDENTE' }}"
                        readonly>


                </div>


            </div>


        </div>





        <div class="row">


            <div class="col-md-12">


                <div class="form-group">


                    <label>

                        Observação

                    </label>


                    <textarea
                        name="observacao"
                        rows="3"
                        class="form-control">{{ old('observacao', isset($solicitacao) ? $solicitacao->observacao : '') }}</textarea>


                </div>


            </div>


        </div>





        <hr>




        <h5>

            <i class="fas fa-boxes"></i>

            Itens da Solicitação


        </h5>





        <div class="row">



            <div class="col-md-7">


                <div class="form-group">


                    <label>

                        Material

                    </label>


                    <select
                        id="material_id"
                        class="form-control select2">


                        <option value="">

                            Selecione...

                        </option>



                        @foreach($materiais as $material)


                            <option value="{{ $material->id }}">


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


                </div>


            </div>





            <div class="col-md-2">


                <div class="form-group">


                    <label>

                        Quantidade

                    </label>


                    <input
                        type="number"
                        id="quantidade"
                        class="form-control"
                        min="1"
                        value="1">


                </div>


            </div>





            <div class="col-md-3 d-flex align-items-end">


                <button
                    type="button"
                    id="btnAdicionar"
                    class="btn btn-success btn-block">


                    <i class="fas fa-plus-circle"></i>

                    Adicionar


                </button>


            </div>


        </div>





        <div class="table-responsive mt-3">


            <table
                class="table table-bordered table-hover"
                id="tabelaItens">


                <thead class="bg-primary">


                    <tr>


                        <th width="60%">

                            Material

                        </th>


                        <th width="20%" class="text-center">

                            Quantidade

                        </th>


                        <th width="20%" class="text-center">

                            Ações

                        </th>


                    </tr>


                </thead>



                <tbody>


                    <tr>


                        <td colspan="3" class="text-center text-muted py-4">

                            Nenhum item adicionado.

                        </td>


                    </tr>


                </tbody>


            </table>


        </div>





        <div id="inputsHidden"></div>





        <hr>





        <div class="row">


            <div class="col-md-6">


                <small class="text-muted">


                    <i class="fas fa-info-circle"></i>

                    Os itens somente serão gravados quando a solicitação for salva.


                </small>


            </div>





            <div class="col-md-6 text-right">


                <strong>

                    Total de Itens:

                </strong>


                <span id="totalItens">

                    0

                </span>


            </div>


        </div>


    </div>





    <div class="card-footer">


        <div class="row">


            <div class="col-md-6">


                <a
                    href="{{ route('almoxarifado.solicitacoes.index') }}"
                    class="btn btn-secondary">


                    <i class="fas fa-arrow-left"></i>

                    Voltar


                </a>


            </div>





            <div class="col-md-6 text-right">


                @if(isset($solicitacao))


                    @if($solicitacao->status == 'PENDENTE')


                        <button
                            type="submit"
                            class="btn btn-warning">


                            <i class="fas fa-save"></i>

                            Atualizar Solicitação


                        </button>


                    @else


                        <button
                            type="button"
                            class="btn btn-secondary"
                            disabled>


                            <i class="fas fa-lock"></i>

                            Solicitação {{ ucfirst(strtolower($solicitacao->status)) }}


                        </button>


                    @endif


                @else


                    <button
                        type="submit"
                        class="btn btn-success">


                        <i class="fas fa-save"></i>

                        Salvar Solicitação


                    </button>


                @endif


            </div>


        </div>


    </div>


</div>