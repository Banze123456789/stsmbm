<div class="card card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-clipboard-check"></i>

            TCLE e Triagem

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-6">


                <div class="form-group">


                    <label>

                        TCLE Autorizado

                        <span class="text-danger">*</span>

                    </label>



                    <select
                        name="tcle"
                        class="form-control"
                        required>



                        <option value="">

                            Selecione...

                        </option>



                        <option
                            value="1"

                            {{ old(
                                'tcle',
                                $avaliacao->tcle ?? ''
                            ) == '1' ? 'selected' : '' }}>


                            Sim


                        </option>




                        <option
                            value="0"

                            {{ old(
                                'tcle',
                                $avaliacao->tcle ?? ''
                            ) == '0' ? 'selected' : '' }}>


                            Não


                        </option>



                    </select>


                </div>


            </div>





            <div class="col-md-6">


                <div class="form-group">


                    <label>

                        Realizou Triagem

                        <span class="text-danger">*</span>

                    </label>



                    <select
                        name="realizou_triagem"
                        class="form-control"
                        required>



                        <option value="">

                            Selecione...

                        </option>



                        <option
                            value="1"

                            {{ old(
                                'realizou_triagem',
                                $avaliacao->realizou_triagem ?? ''
                            ) == '1' ? 'selected' : '' }}>


                            Sim


                        </option>




                        <option
                            value="0"

                            {{ old(
                                'realizou_triagem',
                                $avaliacao->realizou_triagem ?? ''
                            ) == '0' ? 'selected' : '' }}>


                            Não


                        </option>



                    </select>


                </div>


            </div>



        </div>


    </div>


</div>