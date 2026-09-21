$(function () {

    calcularRisco();

    $('.campo-risco').on('keyup change', function () {

        calcularRisco();

    });

});

function calcularRisco()
{
    const campos = [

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

    let risco = '';

    campos.forEach(function (campo) {

        let valor = parseInt($('#' + campo).val()) || 0;

        if (valor > 0) {

            risco = campo.toUpperCase();

        }

    });

    $('#risco').val(risco);
    if (typeof atualizarCondicoes === 'function') {

        atualizarCondicoes();

    }

    $('#risco')
        .removeClass(
            'bg-success bg-info bg-warning bg-orange bg-danger bg-maroon bg-dark text-white'
        );

    switch (risco) {

        case 'A':

            $('#risco').addClass('bg-success text-white');

            break;

        case 'BD':
        case 'BP':

            $('#risco').addClass('bg-info text-white');

            break;

        case 'CD':
        case 'CP':

            $('#risco').addClass('bg-warning');

            break;

        case 'DD':
        case 'DP':

            $('#risco').addClass('bg-orange text-white');

            break;

        case 'ED':
        case 'EP':

            $('#risco').addClass('bg-danger text-white');

            break;

        case 'FD':
        case 'FP':

            $('#risco').addClass('bg-maroon text-white');

            break;

        case 'GD':

            $('#risco').addClass('bg-secondary text-white');

            break;

        case 'GP':

            $('#risco').addClass('bg-dark text-white');

            break;

    }

}