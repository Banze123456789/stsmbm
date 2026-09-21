<div class="card card-success">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-notes-medical"></i>

            Condições Bucais

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-2">


                <div class="form-group">


                    <label>CA-BOCA</label>


                    <select
                        name="ca_boca"
                        id="ca_boca"
                        class="form-control">


                        <option value="0"
                        {{ old('ca_boca', $avaliacao->ca_boca ?? '') == '0' ? 'selected' : '' }}>
                            0
                        </option>


                        <option value="1"
                        {{ old('ca_boca', $avaliacao->ca_boca ?? '') == '1' ? 'selected' : '' }}>
                            1
                        </option>


                        <option value="2"
                        {{ old('ca_boca', $avaliacao->ca_boca ?? '') == '2' ? 'selected' : '' }}>
                            2
                        </option>


                    </select>


                </div>


            </div>





            <div class="col-md-4" id="grupo_oclusal_4_11">


                <div class="form-group">


                    <label>

                        Condição Oclusal
                        <small>(4 a 11 anos)</small>

                    </label>



                    <select
                        name="condicao_oclusal"
                        id="condicao_oclusal_4_11"
                        class="form-control">



                        <option value="">
                            Selecione...
                        </option>



                        <option value="N"
                        {{ old('condicao_oclusal', $avaliacao->condicao_oclusal ?? '') == 'N' ? 'selected' : '' }}>
                            N
                        </option>



                        <option value="L"
                        {{ old('condicao_oclusal', $avaliacao->condicao_oclusal ?? '') == 'L' ? 'selected' : '' }}>
                            L
                        </option>



                        <option value="M"
                        {{ old('condicao_oclusal', $avaliacao->condicao_oclusal ?? '') == 'M' ? 'selected' : '' }}>
                            M
                        </option>



                        <option value="S"
                        {{ old('condicao_oclusal', $avaliacao->condicao_oclusal ?? '') == 'S' ? 'selected' : '' }}>
                            S
                        </option>



                    </select>


                </div>


            </div>





            <div class="col-md-4" id="grupo_oclusal_12" style="display:none;">


                <div class="form-group">


                    <label>

                        Condição Oclusal
                        <small>(12 anos ou mais)</small>

                    </label>



                    <select
                        name="condicao_oclusal"
                        id="condicao_oclusal_12"
                        class="form-control">



                        <option value="">
                            Selecione...
                        </option>



                        <option value="N">
                            N
                        </option>


                        <option value="L">
                            L
                        </option>


                        <option value="M">
                            M
                        </option>


                        <option value="S">
                            S
                        </option>


                    </select>


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Necessidade de Prótese

                    </label>



                    <select
                        name="necessidade_protese"
                        id="necessidade_protese"
                        class="form-control">



                        @for($i = 0; $i <= 5; $i++)

                            <option value="{{ $i }}"
                            {{ old('necessidade_protese', $avaliacao->necessidade_protese ?? '') == $i ? 'selected' : '' }}>

                                {{ $i }}

                            </option>


                        @endfor



                    </select>


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Risco

                    </label>



                    <input
                        type="text"
                        id="risco_condicao"
                        class="form-control text-center font-weight-bold"
                        value="{{ old('risco_condicao', $avaliacao->risco ?? '') }}"
                        readonly>


                </div>


            </div>





            <div class="col-md-2">


                <div class="form-group">


                    <label>

                        Tecido Mole

                    </label>



                    <select
                        name="tecido_mole"
                        id="tecido_mole"
                        class="form-control">



                        <option value="0"
                        {{ old('tecido_mole', $avaliacao->tecido_mole ?? '') == '0' ? 'selected' : '' }}>
                            0
                        </option>



                        <option value="1"
                        {{ old('tecido_mole', $avaliacao->tecido_mole ?? '') == '1' ? 'selected' : '' }}>
                            1
                        </option>



                        <option value="2"
                        {{ old('tecido_mole', $avaliacao->tecido_mole ?? '') == '2' ? 'selected' : '' }}>
                            2
                        </option>



                    </select>


                </div>


            </div>



        </div>


    </div>


</div>