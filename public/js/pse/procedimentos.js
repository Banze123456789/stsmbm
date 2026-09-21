$(function () {

    controlarArt();

    $('#recebeu_art').on('change', function () {

        controlarArt();

    });

    $('#qtd_art, #qtd_cariostatico, #qtd_selante').on('input', function () {

        let valor = parseInt($(this).val());

        if (isNaN(valor) || valor < 0) {

            $(this).val(0);

        }

    });

});

function controlarArt()
{
    if ($('#recebeu_art').val() == '1') {

        $('#qtd_art')
            .prop('readonly', false);

    } else {

        $('#qtd_art')
            .val(0)
            .prop('readonly', true);

    }
}