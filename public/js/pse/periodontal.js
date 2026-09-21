$(function () {

    calcularPPerio();

    $('.periodontal').on('change', function () {

        calcularPPerio();

    });

});

function calcularPPerio()
{
    const prioridade = {
        '0': 0,
        '1': 1,
        '2': 2,
        'B': 3,
        '6': 4,
        '8': 5
    };

    const campos = [
        'dp16',
        'dp11',
        'dp24',
        'dp44',
        'dp31',
        'dp36'
    ];

    let resultado = '0';

    campos.forEach(function (campo) {

        let valor = $('#' + campo).val();

        if (valor === 'X') {
            return;
        }

        if (prioridade[valor] > prioridade[resultado]) {
            resultado = valor;
        }

    });

    $('#p_perio').val(resultado);

    $('#p_perio')
        .removeClass(
            'bg-success bg-info bg-warning bg-orange bg-danger bg-dark text-white'
        );

    switch (resultado) {

        case '0':

            $('#p_perio').addClass('bg-success text-white');

            break;

        case '1':

            $('#p_perio').addClass('bg-info text-white');

            break;

        case '2':

            $('#p_perio').addClass('bg-warning');

            break;

        case 'B':

            $('#p_perio').addClass('bg-orange text-white');

            break;

        case '6':

            $('#p_perio').addClass('bg-danger text-white');

            break;

        case '8':

            $('#p_perio').addClass('bg-dark text-white');

            break;

    }

}