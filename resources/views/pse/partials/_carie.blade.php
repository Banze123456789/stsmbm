<div class="card card-danger">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-tooth"></i>

            Avaliação de Cárie

        </h3>

    </div>


    <div class="card-body">

        

        <div class="alert alert-info mt-3 mb-0">


            <strong>Regra:</strong>


            O <strong>RISCO</strong> corresponde à última coluna preenchida
            (valor maior que zero), seguindo a sequência:


            <br><br>


            <strong>

                A → BD → BP → CD → CP → DD → DP → ED → EP → FD → FP → GD → GP

            </strong>


        </div>
        <div class="table-responsive">


            <table class="table table-bordered table-sm text-center align-middle">


                <thead class="bg-light">

                    <tr>

                        <th>A</th>
                        <th>BD</th>
                        <th>BP</th>
                        <th>CD</th>
                        <th>CP</th>
                        <th>DD</th>
                        <th>DP</th>
                        <th>ED</th>
                        <th>EP</th>
                        <th>FD</th>
                        <th>FP</th>
                        <th>GD</th>
                        <th>GP</th>

                        <th style="width:120px">
                            RISCO
                        </th>

                    </tr>

                </thead>



                <tbody>

                    <tr>


                        @php

                            $campos = [
                                'a',
                                'bd',
                                'bp',
                                'cd',
                                'cp',
                                'dd',
                                'dp',
                                'ed',
                                'ep',
                                'fd',
                                'fp',
                                'gd',
                                'gp'
                            ];

                        @endphp



                        @foreach($campos as $campo)


                            <td>


                                <input
                                    type="number"
                                    min="0"
                                    step="1"
                                    class="form-control form-control-sm text-center campo-risco"
                                    name="{{ $campo }}"
                                    id="{{ $campo }}"
                                    value="{{ old($campo, $avaliacao->carie->$campo ?? 0) }}">


                            </td>


                        @endforeach



                        <td>


                            <input
                                type="text"
                                id="risco"
                                name="risco"
                                class="form-control text-center font-weight-bold"
                                value="{{ old('risco', $avaliacao->carie->risco ?? '') }}"
                                readonly>


                        </td>


                    </tr>


                </tbody>


            </table>


        </div>



        <hr>




        <div class="row">



            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Sangramento Gengival

                    </label>



                    <select
                        name="sangramento"
                        id="sangramento"
                        class="form-control">



                        <option
                            value="0"
                            {{ old('sangramento', $avaliacao->sangramento ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option
                            value="1"
                            {{ old('sangramento', $avaliacao->sangramento ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>


                    </select>


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Nº de Dentes Decíduos Perdidos por Cárie (PD)

                    </label>



                    <input
                        type="number"
                        min="0"
                        class="form-control text-center"
                        name="pd"
                        id="pd"
                        value="{{ old('pd', $avaliacao->pd ?? 0) }}">


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Nº de Dentes Permanentes Perdidos por Cárie (PP)

                    </label>



                    <input
                        type="number"
                        min="0"
                        class="form-control text-center"
                        name="pp"
                        id="pp"
                        value="{{ old('pp', $avaliacao->pp ?? 0) }}">


                </div>


            </div>





            <div class="col-md-3">


                <div class="form-group">


                    <label>

                        Todos os Dentes Permanentes Perdidos?

                    </label>



                    <select
                        name="todos_permanentes_perdidos"
                        id="todos_permanentes_perdidos"
                        class="form-control">



                        <option
                            value="0"
                            {{ old('todos_permanentes_perdidos', $avaliacao->todos_permanentes_perdidos ?? 0) == 0 ? 'selected' : '' }}>

                            Não

                        </option>



                        <option
                            value="1"
                            {{ old('todos_permanentes_perdidos', $avaliacao->todos_permanentes_perdidos ?? 0) == 1 ? 'selected' : '' }}>

                            Sim

                        </option>


                    </select>


                </div>


            </div>


        </div>






    </div>


</div>