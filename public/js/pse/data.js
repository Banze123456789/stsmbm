$(function () {

    $('#data_avaliacao').on('change', function () {

        let valor = $(this).val();

        if (!valor) {
            return;
        }


        let hoje = new Date();

        hoje.setHours(0, 0, 0, 0);


        let dataSelecionada = new Date(valor + 'T00:00:00');


        // Não permite data futura
        if (dataSelecionada > hoje) {

            Swal.fire({

                icon: 'warning',

                title: 'Data inválida',

                text: 'Não é permitido lançar avaliação com data futura.'

            });


            $(this).val('');

            return;

        }


        // Não permite mais de um mês anterior
        let limite = new Date(
            hoje.getFullYear(),
            hoje.getMonth() - 1,
            1
        );


        if (dataSelecionada < limite) {

            Swal.fire({

                icon: 'warning',

                title: 'Data inválida',

                text: 'Não é permitido lançar avaliações com mais de um mês de atraso.'

            });


            $(this).val('');

            return;

        }



        // Verifica prazo do mês anterior (5º dia útil)
        let inicioMesAnterior = new Date(

            hoje.getFullYear(),

            hoje.getMonth() - 1,

            1

        );


        let fimMesAnterior = new Date(

            hoje.getFullYear(),

            hoje.getMonth(),

            0

        );


        if (

            dataSelecionada >= inicioMesAnterior &&

            dataSelecionada <= fimMesAnterior

        ) {


            let quintoDiaUtil = calcularQuintoDiaUtil(

                hoje.getFullYear(),

                hoje.getMonth()

            );


            if (hoje > quintoDiaUtil) {


                Swal.fire({

                    icon: 'warning',

                    title: 'Prazo encerrado',

                    text: 'O lançamento de avaliações do mês anterior foi encerrado após o 5º dia útil.'

                });


                $(this).val('');

                return;

            }

        }


    });


});



function calcularQuintoDiaUtil(ano, mes) {


    let data = new Date(

        ano,

        mes,

        1

    );


    let contador = 0;


    while (contador < 5) {


        let diaSemana = data.getDay();


        // Segunda a sexta-feira

        if (diaSemana !== 0 && diaSemana !== 6) {

            contador++;

        }


        if (contador < 5) {

            data.setDate(data.getDate() + 1);

        }


    }


    data.setHours(0, 0, 0, 0);


    return data;

}