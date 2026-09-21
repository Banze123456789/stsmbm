$(function () {

    atualizarCondicaoOclusal();

    copiarRisco();

});


//=====================================================
// COPIA O RISCO DA AVALIAÇÃO DE CÁRIE
//=====================================================

function copiarRisco()
{
    $('#risco_condicao').val($('#risco').val());
}


//=====================================================
// DEFINE QUAL CONDIÇÃO OCLUSAL EXIBIR
//=====================================================

function atualizarCondicaoOclusal()
{
    let idade = parseInt($('#paciente_idade').val());

    // Remove o name dos dois campos
    $('#condicao_oclusal_4_11')
        .removeAttr('name');

    $('#condicao_oclusal_12')
        .removeAttr('name');

    // Esconde ambos
    $('#grupo_oclusal_4_11').hide();

    $('#grupo_oclusal_12').hide();

    if (isNaN(idade)) {

        return;

    }

    //=================================================
    // 4 anos até 11 anos
    //=================================================

    if (idade >= 4 && idade < 12) {

        $('#grupo_oclusal_4_11').show();

        $('#condicao_oclusal_4_11')
            .attr('name', 'condicao_oclusal');

    }

    //=================================================
    // 12 anos ou mais
    //=================================================

    if (idade >= 12) {

        $('#grupo_oclusal_12').show();

        $('#condicao_oclusal_12')
            .attr('name', 'condicao_oclusal');

    }

}


//=====================================================
// CHAMADO PELO paciente.js
//=====================================================

window.atualizarCondicoes = function ()
{
    atualizarCondicaoOclusal();

    copiarRisco();
};


//=====================================================
// SEMPRE QUE O RISCO MUDAR
//=====================================================

$(document).on('change keyup', '#risco', function () {

    copiarRisco();

});