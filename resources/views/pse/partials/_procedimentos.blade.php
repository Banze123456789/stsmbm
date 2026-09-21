<div class="card card-warning">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas-syringe fas"></i>

            Procedimentos Realizados

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-3">

                <div class="form-group">


                    <label>

                        REALIZOU APLICAÇÃO  DE VERNIZ DE FLÚOR?

                    </label>



                    <select
                        name="verniz_fluor"
                        id="verniz_fluor"
                        class="form-control">



                        <option value="0"
                        {{ old('verniz_fluor', $avaliacao->verniz_fluor ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option value="1"
                        {{ old('verniz_fluor', $avaliacao->verniz_fluor ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>



                    </select>


                </div>

            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Recebeu ART

                    </label>



                    <select
                        name="recebeu_art"
                        id="recebeu_art"
                        class="form-control">



                        <option value="0"
                        {{ old('recebeu_art', $avaliacao->recebeu_art ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option value="1"
                        {{ old('recebeu_art', $avaliacao->recebeu_art ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>



                    </select>


                </div>


            </div>





            <div class="col-md-2">


                <div class="form-group">


                    <label>

                        Qtd. ART

                    </label>



                    <input
                        type="number"
                        min="0"
                        step="1"
                        id="qtd_art"
                        name="qtd_art"
                        value="{{ old('qtd_art', $avaliacao->qtd_art ?? 0) }}"
                        class="form-control text-center">


                </div>


            </div>





            <div class="col-md-2">


                <div class="form-group">


                    <label>

                        Cariostático

                    </label>



                    <input
                        type="number"
                        min="0"
                        step="1"
                        id="qtd_cariostatico"
                        name="qtd_cariostatico"
                        value="{{ old('qtd_cariostatico', $avaliacao->qtd_cariostatico ?? 0) }}"
                        class="form-control text-center">


                </div>


            </div>





            <div class="col-md-2">


                <div class="form-group">


                    <label>

                        Selante

                    </label>



                    <input
                        type="number"
                        min="0"
                        step="1"
                        id="qtd_selante"
                        name="qtd_selante"
                        value="{{ old('qtd_selante', $avaliacao->qtd_selante ?? 0) }}"
                        class="form-control text-center">


                </div>


            </div>


        </div>





        <div class="row mt-2">



            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Encaminhado UBS

                    </label>



                    <select
                        name="encaminhado_ubs"
                        id="encaminhado_ubs"
                        class="form-control">



                        <option value="0"
                        {{ old('encaminhado_ubs', $avaliacao->encaminhado_ubs ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option value="1"
                        {{ old('encaminhado_ubs', $avaliacao->encaminhado_ubs ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>



                    </select>


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        TI/TC Escolar

                    </label>



                    <select
                        name="ti_tc_escolar"
                        id="ti_tc_escolar"
                        class="form-control">



                        <option value="0"
                        {{ old('ti_tc_escolar', $avaliacao->ti_tc_escolar ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option value="1"
                        {{ old('ti_tc_escolar', $avaliacao->ti_tc_escolar ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>



                    </select>


                </div>


            </div>





            <div class="col-md-6">


                <div class="form-group">


                    <label>

                        Observações

                    </label>



                    <textarea
                        name="observacao"
                        id="observacao"
                        rows="3"
                        maxlength="1000"
                        class="form-control">{{ old('observacao', $avaliacao->observacao ?? '') }}</textarea>



                </div>


            </div>



        </div>


    </div>


</div>