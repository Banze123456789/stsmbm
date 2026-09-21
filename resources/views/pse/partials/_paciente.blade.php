<div class="card card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user-graduate"></i>

            Identificação do Aluno

        </h3>

    </div>


    <div class="card-body">

        <div class="row align-items-end">

            {{-- =====================================================
                 PESQUISAR PACIENTE
                 ===================================================== --}}

            <div class="col-md-7">

                <div
                    class="form-group p-3 rounded"
                    style="
                        background-color: #f4f8fb;
                        border: 2px solid #17a2b8;
                        box-shadow: 0 2px 6px rgba(0,0,0,.08);
                    "
                >

                    <label
                        for="idpaciente"
                        style="
                            font-size: 1.05rem;
                            font-weight: 700;
                            color: #117a8b;
                        "
                    >

                        <i class="fas fa-search mr-1"></i>

                        Pesquisar Paciente

                        <span class="text-danger">*</span>

                    </label>


                    <select
                        id="idpaciente"
                        name="idpaciente"
                        class="form-control select2"
                        style="width: 100%;"
                        required>

                        @if(isset($paciente) && $paciente)

                            <option
                                value="{{ $paciente->idpaciente }}"
                                selected>

                                {{ $paciente->paciente }}

                                @if($paciente->cartaosus)
                                    | SUS: {{ $paciente->cartaosus }}
                                @endif

                                @if($paciente->cpf)
                                    | CPF: {{ $paciente->cpf }}
                                @endif

                            </option>

                        @elseif(old('idpaciente'))

                            <option
                                value="{{ old('idpaciente') }}"
                                selected>

                                {{ old('paciente_nome') }}

                            </option>

                        @endif

                    </select>


                    <small class="form-text text-muted mt-2">

                        <i class="fas fa-info-circle mr-1"></i>

                        Digite o nome, CPF ou Cartão SUS para localizar o paciente.

                    </small>

                </div>

            </div>


            {{-- =====================================================
                 BOTÕES
                 ===================================================== --}}

            <div class="col-md-5">

                <div class="form-group">

                    <label>&nbsp;</label>


                    <div class="btn-group w-100">


                        {{-- =================================================
                             NOVO PACIENTE
                             ================================================= --}}

                        <button
                            type="button"
                            id="btnNovoPaciente"
                            class="btn btn-success">

                            <i class="fas fa-user-plus"></i>

                            Novo Paciente

                        </button>


                        {{-- =================================================
                             EDITAR PACIENTE PELO PSE
                             ================================================= --}}

                        @if(isset($paciente) && $paciente)

                            <button
                                type="button"
                                id="btnEditarPaciente"
                                class="btn btn-warning">

                                <i class="fas fa-user-edit"></i>

                                Editar Cadastro

                            </button>

                        @else

                            <button
                                type="button"
                                id="btnEditarPaciente"
                                class="btn btn-warning"
                                disabled>

                                <i class="fas fa-user-edit"></i>

                                Editar Cadastro

                            </button>

                        @endif

                    </div>

                </div>

            </div>

        </div>


        <hr>


        {{-- =====================================================
             DADOS DO PACIENTE
             ===================================================== --}}

        <div class="row">

            <div class="col-md-6">

                <div class="form-group">

                    <label>

                        Nome

                    </label>

                    <input
                        type="text"
                        id="paciente_nome"
                        class="form-control"
                        value="{{ $paciente->paciente ?? '' }}"
                        readonly>

                </div>

            </div>


            <div class="col-md-3">

                <div class="form-group">

                    <label>

                        Cartão SUS

                    </label>

                    <input
                        type="text"
                        id="paciente_sus"
                        class="form-control"
                        value="{{ $paciente->cartaosus ?? '' }}"
                        readonly>

                </div>

            </div>


            <div class="col-md-3">

                <div class="form-group">

                    <label>

                        CPF

                    </label>

                    <input
                        type="text"
                        id="paciente_cpf"
                        class="form-control"
                        value="{{ $paciente->cpf ?? '' }}"
                        readonly>

                </div>

            </div>

        </div>


        {{-- =====================================================
             DADOS COMPLEMENTARES
             ===================================================== --}}

        <div class="row">

            <div class="col-md-3">

                <div class="form-group">

                    <label>

                        Data de Nascimento

                    </label>

                    <input
                        type="text"
                        id="paciente_nascimento"
                        class="form-control"
                        value="{{
                            isset($paciente) &&
                            $paciente->datanascimento
                                ? \Carbon\Carbon::parse(
                                    $paciente->datanascimento
                                )->format('d/m/Y')
                                : ''
                        }}"
                        readonly>

                </div>

            </div>


            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        Idade

                    </label>

                    <input
                        type="text"
                        id="paciente_idade"
                        class="form-control"
                        value="{{
                            isset($paciente) &&
                            $paciente->datanascimento
                                ? \Carbon\Carbon::parse(
                                    $paciente->datanascimento
                                )->age
                                : ''
                        }}"
                        readonly>

                </div>

            </div>


            <div class="col-md-2">

                <div class="form-group">

                    <label>

                        Sexo

                    </label>

                    <input
                        type="text"
                        id="paciente_sexo"
                        class="form-control"
                        value="{{ $paciente->sexo ?? '' }}"
                        readonly>

                </div>

            </div>

        </div>

    </div>

</div>