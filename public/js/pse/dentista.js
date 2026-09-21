$(function () {

    $('#idcolaborador').select2({

        theme: 'bootstrap4',

        width: '100%',

        placeholder: 'Selecione ou digite o nome do dentista',

        allowClear: true,

        templateResult: formatarDentista,

        templateSelection: formatarSelecaoDentista,

        escapeMarkup: function (markup) {

            return markup;

        },

        language: {

            noResults: function () {

                return 'Nenhum dentista encontrado';

            },

            searching: function () {

                return 'Pesquisando...';

            }

        }

    });

});


function formatarDentista(dentista) {

    if (!dentista.id) {

        return dentista.text;

    }

    let conselho = $(dentista.element).data('conselho');

    let html = `
        <div class="py-1">

            <div>
                <i class="fas fa-tooth text-primary mr-2"></i>
                <strong>${dentista.text}</strong>
            </div>
    `;

    if (conselho) {

        html += `
            <small class="text-muted ml-4">
                Conselho: ${conselho}
            </small>
        `;

    }

    html += '</div>';

    return html;

}


function formatarSelecaoDentista(dentista) {

    return dentista.text || '';

}