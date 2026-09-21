let pacienteSelecionado = null;

$(function () {

    //=========================================
    // SELECT2 PACIENTES
    //=========================================

    $('#idpaciente').select2({
        theme: 'bootstrap4',
        width: '100%',
        placeholder:
            'Digite o nome, CPF ou Cartão SUS...',
        minimumInputLength: 3,

        language: {
            inputTooShort: function () {
                return 'Digite pelo menos 3 caracteres';
            },

            searching: function () {
                return 'Pesquisando...';
            },

            noResults: function () {
                return 'Nenhum paciente encontrado';
            }
        },

        ajax: {
            url:
                window.PSE.pesquisarPaciente,

            dataType:
                'json',

            delay: 300,

            data: function (params) {

                return {
                    q:
                        params.term
                };
            },

            processResults: function (data) {

                return {
                    results:
                        $.map(
                            data,
                            function (item) {

                                return {
                                    id:
                                        item.id,

                                    text:
                                        item.text +
                                        ' | SUS: ' +
                                        (item.sus ?? '') +
                                        ' | CPF: ' +
                                        (item.cpf ?? ''),

                                    paciente:
                                        item
                                };
                            }
                        )
                };
            },

            cache: true
        }
    });


    //=========================================
    // PACIENTE JÁ SELECIONADO NA EDIÇÃO
    //=========================================

    const optionInicial =
        $('#idpaciente option:selected');

    if (
        optionInicial.length &&
        optionInicial.val()
    ) {

        pacienteSelecionado =
            optionInicial.val();

        const texto =
            optionInicial.text().trim();

        $('#paciente_nome').val(
            texto
                .split(' | SUS:')[0]
                .trim()
        );

        const susMatch =
            texto.match(
                /\| SUS:\s*([^|]*)/
            );

        const cpfMatch =
            texto.match(
                /\| CPF:\s*([^|]*)/
            );

        $('#paciente_sus').val(
            susMatch
                ? susMatch[1].trim()
                : ''
        );

        $('#paciente_cpf').val(
            cpfMatch
                ? cpfMatch[1].trim()
                : ''
        );

        $('#btnEditarPaciente')
            .prop(
                'disabled',
                false
            )
            .removeAttr(
                'disabled'
            );
    }


    //=========================================
    // PACIENTE SELECIONADO
    //=========================================

    $('#idpaciente').on(
        'select2:select',
        function (e) {

            console.log(
                'Paciente selecionado:',
                e.params.data
            );

            preencherPaciente(
                e.params.data.paciente
            );
        }
    );


    //=========================================
    // LIMPAR PACIENTE
    //=========================================

    $('#idpaciente').on(
        'select2:clear',
        function () {

            limparPaciente();
        }
    );


    //=========================================
    // VALIDAÇÃO DE CPF
    //=========================================

    function validarCPF(cpf)
    {
        cpf =
            String(cpf || '')
                .replace(/\D/g, '');

        if (cpf.length !== 11) {
            return false;
        }

        if (/^(\d)\1{10}$/.test(cpf)) {
            return false;
        }

        let soma = 0;

        for (let i = 0; i < 9; i++) {

            soma +=
                parseInt(
                    cpf.charAt(i),
                    10
                ) *
                (10 - i);
        }

        let resto =
            soma % 11;

        let digito1 =
            resto < 2
                ? 0
                : 11 - resto;

        if (
            parseInt(
                cpf.charAt(9),
                10
            ) !== digito1
        ) {

            return false;
        }

        soma = 0;

        for (let i = 0; i < 10; i++) {

            soma +=
                parseInt(
                    cpf.charAt(i),
                    10
                ) *
                (11 - i);
        }

        resto =
            soma % 11;

        let digito2 =
            resto < 2
                ? 0
                : 11 - resto;

        return (
            parseInt(
                cpf.charAt(10),
                10
            ) === digito2
        );
    }


    //=========================================
    // ERRO CPF
    //=========================================

    function exibirErroCPF(mensagem)
    {
        let campo =
            $('#cpf');

        let erro =
            $('#erro-cpf-pse');

        if (!erro.length) {

            campo.after(
                '<div id="erro-cpf-pse" class="text-danger mt-1"></div>'
            );

            erro =
                $('#erro-cpf-pse');
        }

        erro
            .text(mensagem)
            .show();

        campo.addClass(
            'is-invalid'
        );
    }


    //=========================================
    // LIMPAR ERRO CPF
    //=========================================

    function limparErroCPF()
    {
        $('#erro-cpf-pse')
            .remove();

        $('#cpf')
            .removeClass(
                'is-invalid'
            );
    }


    //=========================================
    // MÁSCARA CPF
    //=========================================

    $('#cpf').on(
        'input',
        function () {

            let valor =
                $(this)
                    .val()
                    .replace(
                        /\D/g,
                        ''
                    )
                    .substring(
                        0,
                        11
                    );

            valor =
                valor.replace(
                    /(\d{3})(\d)/,
                    '$1.$2'
                );

            valor =
                valor.replace(
                    /(\d{3})(\d)/,
                    '$1.$2'
                );

            valor =
                valor.replace(
                    /(\d{3})(\d{1,2})$/,
                    '$1-$2'
                );

            $(this).val(
                valor
            );

        }
    );


    //=========================================
    // VALIDA CPF ANTES DO ENVIO
    //=========================================

    $('form').on(
        'submit',
        function (e) {

            let campo =
                $('#cpf');

            if (!campo.length) {
                return;
            }

            let cpf =
                campo.val();

            limparErroCPF();

            if (
                !cpf ||
                !cpf.trim()
            ) {

                e.preventDefault();

                exibirErroCPF(
                    'Informe o CPF.'
                );

                campo.focus();

                return;
            }

            if (
                !validarCPF(cpf)
            ) {

                e.preventDefault();

                exibirErroCPF(
                    'Informe um CPF válido.'
                );

                campo.focus();

                return;
            }

        }
    );


    //=========================================
    // NOVO PACIENTE
    //=========================================

    $('#btnNovoPaciente').click(
        function () {

            window.location.href =
                window.PSE.novoPaciente +
                '?return=pse.create';

        }
    );


    //=========================================
    // EDITAR PACIENTE
    //=========================================

    $('#btnEditarPaciente').click(
        function () {

            if (!pacienteSelecionado) {

                Swal.fire({

                    icon:
                        'warning',

                    title:
                        'Selecione um paciente.'
                });

                return;
            }

            window.location.href =
                window.PSE.editarPaciente +
                '/' +
                pacienteSelecionado +
                '/edit?return=pse.create';

        }
    );


    //=========================================
    // PACIENTE RETORNOU DO CADASTRO
    //=========================================

    if (
        window.PSE.pacienteInicial
    ) {

        let p = {

            id:
                window.PSE.pacienteInicial.idpaciente,

            paciente:
                window.PSE.pacienteInicial.paciente,

            sus:
                window.PSE.pacienteInicial.cartaosus,

            cpf:
                window.PSE.pacienteInicial.cpf,

            sexo:
                window.PSE.pacienteInicial.sexo,

            datanascimento:
                window.PSE.pacienteInicial.datanascimento
        };

        preencherPaciente(p);

        let texto =
            p.paciente;

        if (p.sus)
            texto +=
                ' | SUS: ' +
                p.sus;

        if (p.cpf)
            texto +=
                ' | CPF: ' +
                p.cpf;

        let option =
            new Option(
                texto,
                p.id,
                true,
                true
            );

        $('#idpaciente')
            .append(option)
            .trigger('change');
    }

});


//=========================================
// PREENCHER PACIENTE
//=========================================

function preencherPaciente(p)
{
    console.log(
        'Preenchendo paciente:',
        p
    );

    pacienteSelecionado =
        p.id;

    $('#paciente_nome').val(
        p.paciente
    );

    $('#paciente_sus').val(
        p.sus
    );

    $('#paciente_cpf').val(
        p.cpf
    );

    $('#paciente_nascimento').val(
        formataData(
            p.datanascimento
        )
    );

    $('#paciente_sexo').val(
        p.sexo
    );

    $('#paciente_idade').val(
        calcularIdade(
            p.datanascimento
        )
    );

    $('#btnEditarPaciente')
        .prop(
            'disabled',
            false
        )
        .removeAttr(
            'disabled'
        );

    if (
        typeof atualizarCondicoes ===
        'function'
    ) {

        atualizarCondicoes();
    }
}


//=========================================
// LIMPAR PACIENTE
//=========================================

function limparPaciente()
{
    pacienteSelecionado =
        null;

    $('#paciente_nome').val('');

    $('#paciente_sus').val('');

    $('#paciente_cpf').val('');

    $('#paciente_nascimento').val('');

    $('#paciente_sexo').val('');

    $('#paciente_idade').val('');

    $('#btnEditarPaciente')
        .prop(
            'disabled',
            true
        );

    $('#idpaciente')
        .val(null)
        .trigger('change');
}


//=========================================
// FORMATA DATA
//=========================================

function formataData(data)
{
    if (!data)
        return '';

    let partes =
        data.split('-');

    if (
        partes.length !== 3
    ) {
        return data;
    }

    return (
        partes[2] +
        '/' +
        partes[1] +
        '/' +
        partes[0]
    );
}


//=========================================
// CALCULAR IDADE
//=========================================

function calcularIdade(dataNascimento)
{
    if (!dataNascimento)
        return '';

    let nascimento =
        new Date(
            dataNascimento +
            'T00:00:00'
        );

    if (
        isNaN(
            nascimento.getTime()
        )
    ) {
        return '';
    }

    let hoje =
        new Date();

    let idade =
        hoje.getFullYear() -
        nascimento.getFullYear();

    let mes =
        hoje.getMonth() -
        nascimento.getMonth();

    if (
        mes < 0 ||
        (
            mes === 0 &&
            hoje.getDate() <
            nascimento.getDate()
        )
    ) {
        idade--;
    }

    return idade;
}