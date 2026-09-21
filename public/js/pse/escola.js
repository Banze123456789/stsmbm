$(function () {

    $('#idescola').select2({

        theme: 'bootstrap4',

        width: '100%',

        placeholder: 'Digite o nome ou o INEP da escola',

        allowClear: true,

        minimumInputLength: 2,

        language: {

            inputTooShort: function () {

                return 'Digite pelo menos 2 caracteres';

            },

            searching: function () {

                return 'Pesquisando...';

            },

            noResults: function () {

                return 'Nenhuma escola encontrada';

            }

        },

        ajax: {

            url: window.PSE.pesquisarEscolas,

            dataType: 'json',

            delay: 300,

            data: function (params) {

                return {

                    q: params.term

                };

            },

            processResults: function (data) {

                return {

                    results: $.map(data, function (item) {

                        return {

                            id: item.id,

                            text: item.text,

                            inep: item.inep

                        };

                    })

                };

            },

            cache: true

        },

        templateResult: formatarEscola,

        templateSelection: formatarSelecaoEscola,

        escapeMarkup: function (markup) {

            return markup;

        }

    });

});


function formatarEscola(escola) {

    if (!escola.id) {

        return escola.text;

    }

    return `
        <div>
            <div><strong>${escola.text}</strong></div>
            <small class="text-muted">
                INEP: ${escola.inep ?? ''}
            </small>
        </div>
    `;
}


function formatarSelecaoEscola(escola) {

    return escola.text || escola.id;

}