<div class="row">

    <div class="col-md-2">

        <label>Cartão SUS</label>

        <input 
            type="text"
            class="form-control"
            name="cartaosus"
            id="cartaosus"
            value="{{ $paciente->cartaosus ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>CPF</label>

        <input 
            type="text"
            class="form-control"
            name="cpf"
            id="cpf"
            value="{{ $paciente->cpf ?? '' }}">

    </div>


    <div class="col-md-5">

        <label>Paciente</label>

        <input 
            type="text"
            class="form-control"
            name="paciente"
            id="paciente"
            value="{{ $paciente->paciente ?? '' }}">

    </div>


    <div class="col-md-4">

        <label>Nome Social</label>

        <input 
            type="text"
            class="form-control"
            name="nomesocial"
            id="nomesocial"
            value="{{ $paciente->nomesocial ?? '' }}">

    </div>


    <div class="col-md-5">

        <label>Mãe</label>

        <input 
            type="text"
            class="form-control"
            name="mae"
            id="mae"
            value="{{ $paciente->mae ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>Data de Nascimento</label>

        <input 
            type="date"
            class="form-control"
            name="datanascimento"
            id="datanascimento"
            value="{{ !empty($paciente->datanascimento) ? \Carbon\Carbon::parse($paciente->datanascimento)->format('Y-m-d') : '' }}">

    </div>


    <div class="col-md-2">

        <label>Sexo</label>

        <select 
            class="form-control"
            name="sexo"
            id="sexo">

            <option value="0">Selecione</option>

            <option value="M"
                {{ (isset($paciente->sexo) && $paciente->sexo == 'M') ? 'selected' : '' }}>
                Masculino
            </option>

            <option value="F"
                {{ (isset($paciente->sexo) && $paciente->sexo == 'F') ? 'selected' : '' }}>
                Feminino
            </option>

        </select>

    </div>


    <div class="col-md-5">

        <label>Endereço</label>

        <input 
            type="text"
            class="form-control"
            name="endereco"
            id="endereco"
            value="{{ $paciente->endereco ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Número</label>

        <input 
            type="text"
            class="form-control"
            name="numero"
            id="numero"
            value="{{ $paciente->numero ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>Complemento</label>

        <input 
            type="text"
            class="form-control"
            name="complemento"
            id="complemento"
            value="{{ $paciente->complemento ?? '' }}">

    </div>


    <div class="col-md-4">

        <label>Bairro</label>

        <input 
            type="text"
            class="form-control"
            name="bairro"
            id="bairro"
            value="{{ $paciente->bairro ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>CEP</label>

        <input 
            type="text"
            class="form-control"
            name="cep"
            id="cep"
            value="{{ $paciente->cep ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>Documento</label>

        <input 
            type="text"
            class="form-control"
            name="documento"
            id="documento"
            value="{{ $paciente->documento ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Telefone</label>

        <input 
            type="text"
            class="form-control"
            name="telefone"
            id="telefone"
            value="{{ $paciente->telefone ?? '' }}">

    </div>


    <div class="col-md-3">

        <label>Celular</label>

        <input 
            type="text"
            class="form-control"
            name="celular"
            id="celular"
            value="{{ $paciente->celular ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Gestante</label>

        <select 
            class="form-control"
            name="gestante"
            id="gestante">

            <option value="0"
                {{ (isset($paciente->gestante) && $paciente->gestante == 0) ? 'selected' : '' }}>
                Não
            </option>

            <option value="1"
                {{ (isset($paciente->gestante) && $paciente->gestante == 1) ? 'selected' : '' }}>
                Sim
            </option>

        </select>

    </div>


    <div class="col-md-2">

        <label>Equipe</label>

        <input 
            type="text"
            class="form-control"
            name="equipe"
            id="equipe"
            value="{{ $paciente->equipe ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Micro</label>

        <input 
            type="text"
            class="form-control"
            name="micro"
            id="micro"
            value="{{ $paciente->micro ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Família</label>

        <input 
            type="text"
            class="form-control"
            name="familia"
            id="familia"
            value="{{ $paciente->familia ?? '' }}">

    </div>



    <input 
        type="hidden"
        name="idunidade"
        id="idunidade"
        value="{{ $paciente->idunidade ?? '' }}">



    <div class="col-md-2">

        <label>Unidade de Referencia</label>

        <input 
            type="text"
            class="form-control"
            name="unidade"
            id="unidade"
            value="{{ $paciente->unidade ?? '' }}">

    </div>


    <div class="col-md-2">

        <label>Operadora</label>

        <select 
            class="form-control"
            name="idoperadora"
            id="idoperadora">

            <option value="">
                Selecione
            </option>


            @foreach(($operadoras ?? []) as $operadora)

                <option 
                    value="{{ $operadora->idoperadora }}"
                    {{ (isset($paciente->idoperadora) && $operadora->idoperadora == $paciente->idoperadora) ? 'selected' : '' }}>

                    {{ $operadora->operadora }}

                </option>

            @endforeach


        </select>

    </div>



    <div class="col-md-2">

        <label>SIARACACOR</label>

        <select 
            class="form-control"
            name="siaracacorid"
            id="siaracacorid">


            <option value="0">
                Selecione
            </option>


            @foreach(($siaracacors ?? []) as $siaracacor)

                <option 
                    value="{{ $siaracacor->siaracacorid }}"
                    {{ (isset($paciente->siaracacorid) && $paciente->siaracacorid == $siaracacor->siaracacorid) ? 'selected' : '' }}>

                    {{ $siaracacor->siaracacordc }}

                </option>

            @endforeach


        </select>

    </div>


</div>