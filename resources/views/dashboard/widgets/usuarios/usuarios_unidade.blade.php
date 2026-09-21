{{-- 
|--------------------------------------------------------------------------
| WIDGET USUÁRIOS ATIVOS - VISÃO UNIDADE
|--------------------------------------------------------------------------
| Mostra somente os usuários ativos da unidade do usuário logado.
|--------------------------------------------------------------------------
--}}

<div
    class="card card-outline card-primary shadow-sm"
    id="widget-usuarios-ativos-unidade"
    data-idunidade="{{ auth()->user()->idunidade }}"
>

    <div class="card-header py-2">

        <h6 class="mb-0">

            <i class="fas fa-users"></i>

            Usuários Ativos - Visão Unidade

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

        <div class="text-center py-3">

            <small class="d-block text-muted mb-1">

                {{ $dados['unidade'] ?? 'Unidade não definida' }}

            </small>


            <h1
                class="text-primary mb-1"
                id="usuarios-ativos-total-unidade"
            >

                {{ $dados['total'] ?? 0 }}

            </h1>


            <span class="text-muted">

                Usuários ativos

            </span>

        </div>

    </div>

</div>


@once

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Usuários Ativos - Visão Unidade
    |--------------------------------------------------------------------------
    |
    | O Dashboard não fica consultando o banco.
    |
    | O valor inicial vem do Controller/Service.
    | Depois disso, somente eventos do Reverb atualizam o número.
    |
    */

    if (
        typeof window.Echo === 'undefined' ||
        typeof window.Echo.private !== 'function'
    ) {
        console.warn(
            'Laravel Echo não está disponível para o widget de usuários ativos.'
        );

        return;
    }


    const widget = document.getElementById(
        'widget-usuarios-ativos-unidade'
    );


    const totalElement = document.getElementById(
        'usuarios-ativos-total-unidade'
    );


    if (!widget || !totalElement) {
        return;
    }


    const idunidade = widget.dataset.idunidade;


    if (!idunidade) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Canal privado da unidade
    |--------------------------------------------------------------------------
    */

    window.Echo
        .private('usuarios.ativos.unidade.' + idunidade)
        .listen(
            '.usuarios.ativos.atualizados',
            function (event) {

                /*
                |--------------------------------------------------------------------------
                | Segurança adicional
                |--------------------------------------------------------------------------
                |
                | Mesmo estando em um canal específico da unidade,
                | conferimos o ID recebido pelo evento.
                |
                */

                if (
                    parseInt(event.idunidade) !==
                    parseInt(idunidade)
                ) {
                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | Atualiza somente o número
                |--------------------------------------------------------------------------
                */

                if (
                    typeof event.total_unidade !== 'undefined'
                ) {

                    totalElement.textContent =
                        event.total_unidade;
                }

            }
        );

});
</script>

@endonce