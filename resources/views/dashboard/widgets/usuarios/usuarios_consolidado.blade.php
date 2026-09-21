{{-- 
|--------------------------------------------------------------------------
| WIDGET USUÁRIOS ATIVOS - VISÃO CONSOLIDADO
|--------------------------------------------------------------------------
| Mostra os usuários ativos de todas as unidades.
|--------------------------------------------------------------------------
--}}

<div
    class="card card-outline card-primary shadow-sm"
    id="widget-usuarios-ativos-consolidado"
>

    <div class="card-header py-2">

        <h6 class="mb-0">

            <i class="fas fa-users"></i>

            Usuários Ativos - Visão Geral

        </h6>


        <div class="card-tools">

            {{-- Recolher --}}
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse"
                title="Recolher"
            >

                <i class="fas fa-minus"></i>

            </button>


            {{-- Maximizar --}}
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="maximize"
                title="Maximizar"
            >

                <i class="fas fa-expand"></i>

            </button>


            {{-- Fechar --}}
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="remove"
                title="Fechar"
            >

                <i class="fas fa-times"></i>

            </button>

        </div>

    </div>


    <div class="card-body p-2">

        <div class="alert alert-primary py-2 mb-2">

            <i class="fas fa-user-check"></i>

            Total de usuários ativos:

            <strong id="usuarios-ativos-total-consolidado">

                {{ $dados['total'] ?? 0 }}

            </strong>

        </div>


        <div class="table-responsive">

            <table
                class="table table-sm table-hover mb-0"
                id="usuarios-ativos-tabela-consolidado"
            >

                <thead class="bg-light">

                    <tr>

                        <th>

                            Unidade

                        </th>


                        <th class="text-center">

                            Usuários Ativos

                        </th>

                    </tr>

                </thead>


                <tbody id="usuarios-ativos-tbody-consolidado">

                    @forelse(
                        $dados['porUnidade'] ?? [] as $unidade
                    )

                        <tr
                            data-idunidade="{{ $unidade->idunidade }}"
                        >

                            <td>

                                <i class="fas fa-hospital text-primary"></i>

                                {{ $unidade->unidade }}

                            </td>


                            <td class="text-center">

                                <span
                                    class="badge badge-success usuarios-ativos-total-linha"
                                    data-idunidade="{{ $unidade->idunidade }}"
                                >

                                    {{ $unidade->total }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="2"
                                class="text-center text-muted py-3"
                            >

                                <i class="fas fa-info-circle"></i>

                                Nenhuma unidade encontrada.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


@once

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Usuários Ativos - Visão Consolidado
    |--------------------------------------------------------------------------
    |
    | O valor inicial vem do banco através do Service.
    |
    | Depois disso, a atualização acontece somente através do Reverb.
    |
    */

    if (
        typeof window.Echo === 'undefined' ||
        typeof window.Echo.private !== 'function'
    ) {
        console.warn(
            'Laravel Echo não está disponível para o widget consolidado.'
        );

        return;
    }


    const totalElement = document.getElementById(
        'usuarios-ativos-total-consolidado'
    );


    const tbody = document.getElementById(
        'usuarios-ativos-tbody-consolidado'
    );


    if (!totalElement || !tbody) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Função para atualizar a tabela
    |--------------------------------------------------------------------------
    */

    function atualizarTabela(unidades) {

        if (!Array.isArray(unidades)) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Remove mensagem de "nenhuma unidade"
        |--------------------------------------------------------------------------
        */

        const mensagemVazia =
            tbody.querySelector(
                'tr td[colspan="2"]'
            );


        if (mensagemVazia) {
            tbody.innerHTML = '';
        }


        /*
        |--------------------------------------------------------------------------
        | Guarda as unidades que vieram no evento
        |--------------------------------------------------------------------------
        */

        const idsRecebidos = [];


        unidades.forEach(function (unidade) {

            const idunidade =
                parseInt(unidade.idunidade);


            if (!idunidade) {
                return;
            }


            idsRecebidos.push(idunidade);


            let linha = tbody.querySelector(
                'tr[data-idunidade="' +
                idunidade +
                '"]'
            );


            /*
            |--------------------------------------------------------------------------
            | Unidade já existe na tabela
            |--------------------------------------------------------------------------
            */

            if (linha) {

                const badge = linha.querySelector(
                    '.usuarios-ativos-total-linha'
                );


                if (badge) {

                    badge.textContent =
                        unidade.total;
                }


                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Unidade nova
            |--------------------------------------------------------------------------
            |
            | Caso uma unidade passe a ter usuários ativos e ainda não
            | estivesse representada na tabela, criamos a linha.
            |
            */

            linha = document.createElement('tr');

            linha.dataset.idunidade =
                idunidade;


            linha.innerHTML = `
                <td>
                    <i class="fas fa-hospital text-primary"></i>
                    ${unidade.nome ?? '-'}
                </td>

                <td class="text-center">

                    <span
                        class="badge badge-success usuarios-ativos-total-linha"
                        data-idunidade="${idunidade}"
                    >
                        ${unidade.total}
                    </span>

                </td>
            `;


            tbody.appendChild(linha);

        });


        /*
        |--------------------------------------------------------------------------
        | Remove unidades que não possuem mais usuários ativos
        |--------------------------------------------------------------------------
        */

        Array.from(
            tbody.querySelectorAll(
                'tr[data-idunidade]'
            )
        ).forEach(function (linha) {

            const idunidade =
                parseInt(
                    linha.dataset.idunidade
                );


            if (
                idunidade &&
                !idsRecebidos.includes(idunidade)
            ) {

                linha.remove();
            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Escuta o canal consolidado
    |--------------------------------------------------------------------------
    */

    window.Echo
        .private('usuarios.ativos.consolidado')
        .listen(
            '.usuarios.ativos.atualizados',
            function (event) {

                /*
                |--------------------------------------------------------------------------
                | Total geral
                |--------------------------------------------------------------------------
                */

                if (
                    typeof event.total_consolidado !==
                    'undefined'
                ) {

                    totalElement.textContent =
                        event.total_consolidado;
                }


                /*
                |--------------------------------------------------------------------------
                | Totais por unidade
                |--------------------------------------------------------------------------
                */

                if (
                    Array.isArray(event.unidades)
                ) {

                    atualizarTabela(
                        event.unidades
                    );
                }

            }
        );

});
</script>

@endonce