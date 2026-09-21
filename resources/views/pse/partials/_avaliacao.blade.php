<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-clipboard-check"></i>

            Dados da Avaliação

        </h3>

    </div>


    <div class="card-body">


        <div class="row">


            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        Data da Avaliação

                        <span class="text-danger">*</span>

                    </label>


                    <input
                        type="date"
                        id="data_avaliacao"
                        name="data_avaliacao"
                        class="form-control"
                        value="{{ old(
                            'data_avaliacao',
                            isset($avaliacao) && $avaliacao->data_avaliacao
                                ? \Carbon\Carbon::parse($avaliacao->data_avaliacao)->format('Y-m-d')
                                : date('Y-m-d')
                        ) }}"
                        required>

                </div>

            </div>




            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        Tipo

                        <span class="text-danger">*</span>

                    </label>


                    <select
                        name="tipo"
                        class="form-control"
                        required>


                        <option value="">
                            Selecione...
                        </option>


                        <option value="PSE"
                            {{ old('tipo', $avaliacao->tipo ?? '') == 'PSE' ? 'selected' : '' }}>

                            PSE

                        </option>


                        <option value="Mutirão"
                            {{ old('tipo', $avaliacao->tipo ?? '') == 'Mutirão' ? 'selected' : '' }}>

                            Mutirão

                        </option>


                        <option value="Mutirão Apoio"
                            {{ old('tipo', $avaliacao->tipo ?? '') == 'Mutirão Apoio' ? 'selected' : '' }}>

                            Mutirão Apoio

                        </option>


                    </select>


                </div>

            </div>





            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        Período

                        <span class="text-danger">*</span>

                    </label>


                    <select
                        name="periodo"
                        class="form-control"
                        required>


                        <option value="">
                            Selecione...
                        </option>


                        <option value="Manhã"
                            {{ old('periodo', $avaliacao->periodo ?? '') == 'Manhã' ? 'selected' : '' }}>

                            Manhã

                        </option>


                        <option value="Tarde"
                            {{ old('periodo', $avaliacao->periodo ?? '') == 'Tarde' ? 'selected' : '' }}>

                            Tarde

                        </option>


                    </select>


                </div>

            </div>





            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        ESB

                        <span class="text-danger">*</span>

                    </label>


                    <select
                        name="id_esb"
                        class="form-control"
                        required>


                        <option value="">
                            Selecione...
                        </option>


                        <option value="MOD I"
                            {{ old('id_esb', $avaliacao->id_esb ?? '') == 'MOD I' ? 'selected' : '' }}>

                            MOD I

                        </option>


                        <option value="MOD II"
                            {{ old('id_esb', $avaliacao->id_esb ?? '') == 'MOD II' ? 'selected' : '' }}>

                            MOD II

                        </option>


                    </select>


                </div>

            </div>





            <div class="col-md-4">

                <div class="form-group">

                    <label>

                        Turma

                        <span class="text-danger">*</span>

                    </label>


                    <input
                        type="text"
                        name="turma"
                        maxlength="20"
                        class="form-control"
                        style="text-transform:uppercase"
                        value="{{ old('turma', $avaliacao->turma ?? '') }}"
                        required>


                </div>

            </div>


        </div>





        <div class="row">



            <div class="col-md-6">


                <div class="form-group campo-destaque">


                    <label>

                        Escola

                        <span class="text-danger">*</span>

                    </label>



                    <select
                        id="idescola"
                        name="idescola"
                        class="form-control"
                        style="width:100%;"
                        required>


                        @if(isset($avaliacao) && $avaliacao->escola)


                            <option
                                value="{{ $avaliacao->escola->id }}"
                                selected>

                                {{ $avaliacao->escola->descricao }}

                            </option>


                        @elseif(old('idescola'))


                            <option
                                value="{{ old('idescola') }}"
                                selected>

                                {{ old('escola_descricao') }}

                            </option>


                        @endif


                    </select>


                </div>


            </div>





            <div class="col-md-6">


                <div class="form-group campo-destaque">


                    <label>

                        Dentista

                        <span class="text-danger">*</span>

                    </label>



                    <select
                        id="idcolaborador"
                        name="idcolaborador"
                        class="form-control"
                        style="width:100%;"
                        required>


                        <option value=""></option>



                        @php

                            $dentistaSelecionado = old(
                                'idcolaborador',
                                $avaliacao->idcolaborador ?? ''
                            );

                        @endphp




                        {{-- Lista normal de dentistas --}}

                        @foreach($dentistas as $dentista)


                            <option

                                value="{{ $dentista->id_colab }}"

                                data-conselho="{{ $dentista->nr_conselho }}"

                                {{ $dentistaSelecionado == $dentista->id_colab ? 'selected' : '' }}>


                                {{ $dentista->nome }}


                            </option>


                        @endforeach





                        {{-- Garante histórico mesmo se não estiver na lista --}}

                        @if(
                            isset($avaliacao->colaborador)
                            &&
                            $avaliacao->colaborador
                            &&
                            !$dentistas->contains('id_colab', $avaliacao->idcolaborador)
                        )


                            <option

                                value="{{ $avaliacao->colaborador->id_colab }}"

                                selected>


                                {{ $avaliacao->colaborador->nome }}


                            </option>


                        @endif



                    </select>


                </div>


            </div>



        </div>


    </div>


</div>