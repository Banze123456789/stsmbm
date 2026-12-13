<div class="row paciente-form-fields">

    {{-- CARTÃO SUS --}}
    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="cartaosus">Cartão SUS</label>
            <input type="text"
                   class="form-control"
                   name="cartaosus"
                   id="cartaosus"
                   value="{{ $paciente->cartaosus ?? '' }}">
        </div>
    </div>

    {{-- CPF --}}
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="cpf">
                CPF <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control"
                   name="cpf"
                   id="cpf"
                   value="{{ $paciente->cpf ?? '' }}"
                   inputmode="numeric"
                   autocomplete="off"
                   maxlength="11"
                   required
                   @if(isset($paciente) && $paciente->exists && !empty($paciente->cpf)) readonly @endif>
        </div>
    </div>

    {{-- PACIENTE --}}
    <div class="col-xl-5 col-lg-6 col-md-8 col-sm-12 col-12">
        <div class="form-group">
            <label for="paciente">
                Paciente <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control"
                   name="paciente"
                   id="paciente"
                   value="{{ $paciente->paciente ?? '' }}"
                   required>
        </div>
    </div>

    {{-- NOME SOCIAL --}}
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="form-group">
            <label for="nomesocial">Nome Social</label>

            <input type="text"
                   class="form-control"
                   name="nomesocial"
                   id="nomesocial"
                   value="{{ $paciente->nomesocial ?? '' }}">
        </div>
    </div>

    {{-- MÃE --}}
    <div class="col-xl-5 col-lg-5 col-md-6 col-sm-6 col-12">
        <div class="form-group">
            <label for="mae">
                Mãe <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control"
                   name="mae"
                   id="mae"
                   value="{{ $paciente->mae ?? '' }}"
                   required>
        </div>
    </div>

    {{-- DATA DE NASCIMENTO --}}
    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="form-group">
            <label for="datanascimento">
                Data de Nascimento <span class="text-danger">*</span>
            </label>

            <input type="date"
                   class="form-control"
                   name="datanascimento"
                   id="datanascimento"
                   value="{{ !empty($paciente->datanascimento) ? \Carbon\Carbon::parse($paciente->datanascimento)->format('Y-m-d') : '' }}"
                   required>
        </div>
    </div>

    {{-- SEXO --}}
    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-12">
        <div class="form-group">
            <label for="sexo">
                Sexo <span class="text-danger">*</span>
            </label>

            <select class="form-control"
                    name="sexo"
                    id="sexo"
                    required>

                <option value="">Selecione</option>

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
    </div>

    {{-- ENDEREÇO --}}
    <div class="col-xl-5 col-lg-5 col-md-8 col-sm-12 col-12">
        <div class="form-group">
            <label for="endereco">Endereço</label>

            <input type="text"
                   class="form-control"
                   name="endereco"
                   id="endereco"
                   value="{{ $paciente->endereco ?? '' }}">
        </div>
    </div>

    {{-- NÚMERO --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="numero">Número</label>

            <input type="text"
                   class="form-control"
                   name="numero"
                   id="numero"
                   value="{{ $paciente->numero ?? '' }}">
        </div>
    </div>

    {{-- COMPLEMENTO --}}
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="complemento">Complemento</label>

            <input type="text"
                   class="form-control"
                   name="complemento"
                   id="complemento"
                   value="{{ $paciente->complemento ?? '' }}">
        </div>
    </div>

    {{-- BAIRRO --}}
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="form-group">
            <label for="bairro">Bairro</label>

            <input type="text"
                   class="form-control"
                   name="bairro"
                   id="bairro"
                   value="{{ $paciente->bairro ?? '' }}">
        </div>
    </div>

    {{-- CEP --}}
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="cep">CEP</label>

            <input type="text"
                   class="form-control"
                   name="cep"
                   id="cep"
                   value="{{ $paciente->cep ?? '' }}">
        </div>
    </div>

    {{-- DOCUMENTO --}}
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="documento">Documento</label>

            <input type="text"
                   class="form-control"
                   name="documento"
                   id="documento"
                   value="{{ $paciente->documento ?? '' }}">
        </div>
    </div>

    {{-- TELEFONE --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="telefone">Telefone</label>

            <input type="text"
                   class="form-control"
                   name="telefone"
                   id="telefone"
                   value="{{ $paciente->telefone ?? '' }}">
        </div>
    </div>

    {{-- CELULAR --}}
    <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 col-12">
        <div class="form-group">
            <label for="celular">Celular</label>

            <input type="text"
                   class="form-control"
                   name="celular"
                   id="celular"
                   value="{{ $paciente->celular ?? '' }}">
        </div>
    </div>

    {{-- GESTANTE --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="gestante">Gestante</label>

            <select class="form-control"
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
    </div>

    {{-- EQUIPE --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="equipe">Equipe</label>

            <input type="text"
                   class="form-control"
                   name="equipe"
                   id="equipe"
                   value="{{ $paciente->equipe ?? '' }}">
        </div>
    </div>

    {{-- MICRO --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="micro">Micro</label>

            <input type="text"
                   class="form-control"
                   name="micro"
                   id="micro"
                   value="{{ $paciente->micro ?? '' }}">
        </div>
    </div>

    {{-- FAMÍLIA --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="familia">Família</label>

            <input type="text"
                   class="form-control"
                   name="familia"
                   id="familia"
                   value="{{ $paciente->familia ?? '' }}">
        </div>
    </div>

    {{-- RAÇA / COR --}}
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="siaracacorid">
                Raça / Cor <span class="text-danger">*</span>
            </label>

            <select class="form-control"
                    name="siaracacorid"
                    id="siaracacorid"
                    required>

                <option value="">Selecione</option>

                @foreach(($siaracacors ?? []) as $siaracacor)

                    <option value="{{ $siaracacor->siaracacorid }}"
                        {{ (isset($paciente->siaracacorid) && $paciente->siaracacorid == $siaracacor->siaracacorid) ? 'selected' : '' }}>

                        {{ $siaracacor->siaracacordc }}

                    </option>

                @endforeach

            </select>
        </div>
    </div>

    <input type="hidden"
           name="idunidade"
           id="idunidade"
           value="{{ $paciente->idunidade ?? '' }}">

    {{-- UNIDADE DE REFERÊNCIA --}}
    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
        <div class="form-group">
            <label for="unidade">
                Unidade de Referencia <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control"
                   name="unidade"
                   id="unidade"
                   value="{{ $paciente->unidade ?? '' }}"
                   autocomplete="off"
                   required>
        </div>
    </div>

    {{-- OPERADORA --}}
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-12">
        <div class="form-group">
            <label for="idoperadora">Operadora</label>

            <select class="form-control"
                    name="idoperadora"
                    id="idoperadora">

                <option value="">Selecione</option>

                @foreach(($operadoras ?? []) as $operadora)

                    <option value="{{ $operadora->idoperadora }}"
                        {{ (isset($paciente->idoperadora) && $operadora->idoperadora == $paciente->idoperadora) ? 'selected' : '' }}>

                        {{ $operadora->operadora }}

                    </option>

                @endforeach

            </select>
        </div>
    </div>

</div>

{{-- ================================================================
     VALIDAÇÃO DE CPF EM TEMPO REAL
     ================================================================ --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    const campoCpf = $('#cpf');

    if (!campoCpf.length) {
        return;
    }

    let ultimoCpfConsultado = '';
    let timerCpf = null;
    let consultaCpf = null;
    const idPaciente = @json($paciente->idpaciente ?? null);

    function somenteNumeros(valor) {
        return String(valor || '').replace(/\D/g, '');
    }

    function consultarCpf() {
        const cpf = somenteNumeros(campoCpf.val());

        if (cpf.length !== 11) {
            return;
        }

        if (cpf === ultimoCpfConsultado) {
            return;
        }

        ultimoCpfConsultado = cpf;

        if (consultaCpf) {
            consultaCpf.abort();
        }

        consultaCpf = $.ajax({
            url: '{{ route('pacientes.verificarCpf') }}',
            type: 'GET',
            dataType: 'json',
            data: {
                cpf: cpf,
                idpaciente: idPaciente
            }
        })
        .done(function (resposta) {
            if (resposta.existe) {
                campoCpf.addClass('is-invalid');

                Swal.fire({
                    icon: 'warning',
                    title: 'CPF já cadastrado',
                    html: resposta.nome
                        ? 'Este CPF já está cadastrado para:<br><strong>' + resposta.nome + '</strong>.'
                        : 'Este CPF já está cadastrado no sistema.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            } else {
                campoCpf.removeClass('is-invalid').addClass('is-valid');

                Swal.fire({
                    icon: 'success',
                    title: 'CPF disponível',
                    text: 'Este CPF não está cadastrado no sistema.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                });
            }
        })
        .fail(function (xhr, status) {
            if (status !== 'abort') {
                ultimoCpfConsultado = '';
            }
        });
    }

    campoCpf.on('input', function () {
        const cpf = somenteNumeros($(this).val());

        clearTimeout(timerCpf);
        $(this).removeClass('is-valid is-invalid');

        if (cpf.length < 11) {
            ultimoCpfConsultado = '';
            return;
        }

        timerCpf = setTimeout(function () {
            consultarCpf();
        }, 300);
    });
});
</script>
