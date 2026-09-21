$(function () {

    //=========================================
    // AUTOCOMPLETE UNIDADE
    //=========================================

    $("#unidade").autocomplete({

        source: "/buscarunidade",

        minLength: 2,

        select: function (event, ui) {

            $("#unidade").val(ui.item.label);

            $("#idunidade").val(ui.item.id);

            return false;

        },

        change: function (event, ui) {

            if (!ui.item) {

                $("#idunidade").val('');

                $("#unidade").val('');

            }

        }

    });


    //=========================================
    // BOTÃO SALVAR / ATUALIZAR
    //=========================================

    $('#salvar, #atualizar').click(function () {

        let erro = '';

        if ($("#idunidade").val() == '' || $("#idunidade").val() == '0') {

            erro += '- Preencha a Unidade de Referência.<br>';

        }

        if ($("#paciente").val() == '') {

            erro += '- Preencha o Nome do Paciente.<br>';

        }

        if ($("#sexo").val() == '0') {

            erro += '- Informe o Sexo.<br>';

        }

        if ($("#datanascimento").val() == '') {

            erro += '- Informe a Data de Nascimento.<br>';

        }

        if ($("#siaracacorid").val() == '0') {

            erro += '- Informe Raça/Cor.<br>';

        }

        if (erro != '') {

            Swal.fire({

                icon: 'error',

                title: 'Atenção',

                html: erro

            });

            return;

        }

        $('form').submit();

    });

});