{{-- 
|--------------------------------------------------------------------------
| WIDGET USUÁRIOS ATIVOS - VISÃO UNIDADE
|--------------------------------------------------------------------------
| Mostra somente os usuários ativos da unidade do usuário logado.
|--------------------------------------------------------------------------
--}}

<style>
    /* ============================================================
       WIDGET - USUÁRIOS ATIVOS / VISÃO UNIDADE
       ============================================================ */

    #widget-usuarios-ativos-unidade {
        border: 1px solid #dbe4ee;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
        position: relative;
    }

    /*
    |--------------------------------------------------------------------------
    | Efeito ao passar o mouse
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade:hover {
        transform: translateY(-4px);
        border-color: #b9cde2;
        box-shadow:
            0 10px 24px rgba(15, 23, 42, 0.12),
            0 2px 6px rgba(13, 110, 253, 0.08);
    }

    /*
    |--------------------------------------------------------------------------
    | Linha de destaque superior
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(
            90deg,
            #0d6efd,
            #3b82f6,
            #60a5fa
        );
        opacity: 0.95;
        z-index: 2;
    }

    /*
    |--------------------------------------------------------------------------
    | Cabeçalho
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade .card-header {
        min-height: 50px;
        padding: 10px 12px;
        border-bottom: 1px solid #e5edf5;
        background: linear-gradient(
            135deg,
            #f8fbff 0%,
            #eef5fc 100%
        );

        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    /*
    |--------------------------------------------------------------------------
    | Título sempre à esquerda
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade .card-header h6 {
        margin: 0;
        margin-right: auto;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;

        display: flex;
        align-items: center;
        gap: 8px;
    }

    #widget-usuarios-ativos-unidade .card-header h6 i {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #e4efff;
        color: #0d6efd;
        font-size: 13px;

        transition:
            transform 0.25s ease,
            background 0.25s ease;
    }

    #widget-usuarios-ativos-unidade:hover .card-header h6 i {
        transform: scale(1.08) rotate(-3deg);
        background: #d8e9ff;
    }

    /*
    |--------------------------------------------------------------------------
    | Botões do card - SEMPRE À DIREITA
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade .card-tools {
        margin-left: auto;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 2px;
        flex-shrink: 0;
    }

    #widget-usuarios-ativos-unidade .card-tools .btn-tool {
        width: 28px;
        height: 28px;
        padding: 0;
        border-radius: 6px;
        color: #64748b;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        transition:
            background 0.2s ease,
            color 0.2s ease,
            transform 0.2s ease;
    }

    #widget-usuarios-ativos-unidade .card-tools .btn-tool:hover {
        background: #e2e8f0;
        color: #1e293b;
        transform: translateY(-1px);
    }

    /*
    |--------------------------------------------------------------------------
    | Corpo
    |--------------------------------------------------------------------------
    */

    #widget-usuarios-ativos-unidade .card-body {
        padding: 14px !important;
    }

    /*
    |--------------------------------------------------------------------------
    | Área principal do indicador
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-conteudo {
        min-height: 105px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        position: relative;
        overflow: hidden;
    }

    /*
    |--------------------------------------------------------------------------
    | Brilho decorativo
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-conteudo::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        right: -45px;
        top: -45px;
        border-radius: 50%;
        background: rgba(13, 110, 253, 0.045);
        pointer-events: none;

        transition:
            transform 0.35s ease,
            background 0.35s ease;
    }

    #widget-usuarios-ativos-unidade:hover
        .usuarios-ativos-unidade-conteudo::after {
        transform: scale(1.7);
        background: rgba(13, 110, 253, 0.07);
    }

    /*
    |--------------------------------------------------------------------------
    | Ícone do indicador
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-icon {
        width: 50px;
        height: 50px;
        min-width: 50px;
        border-radius: 11px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(
            135deg,
            #e8f1ff,
            #dceaff
        );

        color: #0d6efd;
        font-size: 20px;

        box-shadow:
            0 3px 8px rgba(13, 110, 253, 0.10);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease;

        position: relative;
        z-index: 1;
    }

    #widget-usuarios-ativos-unidade:hover
        .usuarios-ativos-unidade-icon {
        transform: translateY(-2px) scale(1.06);
        box-shadow:
            0 7px 14px rgba(13, 110, 253, 0.17);
    }

    /*
    |--------------------------------------------------------------------------
    | Informações
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-info {
        text-align: left;
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .usuarios-ativos-unidade-info .unidade-nome {
        display: block;
        color: #173b68;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 4px;
    }

    /*
    |--------------------------------------------------------------------------
    | Total
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-total {
        display: block;
        color: #0d6efd;
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.3px;

        transition:
            transform 0.25s ease,
            color 0.25s ease;
    }

    /*
    |--------------------------------------------------------------------------
    | Texto inferior
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-label {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;
    }

    /*
    |--------------------------------------------------------------------------
    | Animação quando o número é atualizado pelo Reverb
    |--------------------------------------------------------------------------
    */

    .usuarios-ativos-unidade-total.is-updated {
        animation:
            usuariosAtivosUnidadeAtualizado 0.5s ease;
    }

    @keyframes usuariosAtivosUnidadeAtualizado {

        0% {
            transform: scale(1);
        }

        45% {
            transform: scale(1.18);
        }

        100% {
            transform: scale(1);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Responsividade
    |--------------------------------------------------------------------------
    */

    @media (max-width: 576px) {

        #widget-usuarios-ativos-unidade .card-header {
            padding: 9px 10px;
        }

        #widget-usuarios-ativos-unidade .card-header h6 {
            font-size: 14px;
        }

        #widget-usuarios-ativos-unidade .card-body {
            padding: 12px !important;
        }

        .usuarios-ativos-unidade-conteudo {
            min-height: 95px;
            gap: 12px;
        }

        .usuarios-ativos-unidade-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            font-size: 18px;
        }

        .usuarios-ativos-unidade-total {
            font-size: 24px;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Respeita usuários que preferem menos animação
    |--------------------------------------------------------------------------
    */

    @media (prefers-reduced-motion: reduce) {

        #widget-usuarios-ativos-unidade,
        #widget-usuarios-ativos-unidade *,
        #widget-usuarios-ativos-unidade::before {
            transition: none !important;
            animation: none !important;
        }
    }
</style>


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

        <div class="usuarios-ativos-unidade-conteudo">

            <div class="usuarios-ativos-unidade-icon">

                <i class="fas fa-user-check"></i>

            </div>


            <div class="usuarios-ativos-unidade-info">

                <span class="unidade-nome">

                    {{ $dados['unidade'] ?? 'Unidade não definida' }}

                </span>


                <span
                    class="usuarios-ativos-unidade-total"
                    id="usuarios-ativos-total-unidade"
                >

                    {{ $dados['total'] ?? 0 }}

                </span>


                <span class="usuarios-ativos-unidade-label">

                    Usuários ativos

                </span>

            </div>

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
        .private(
            'usuarios.ativos.unidade.' + idunidade
        )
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

                    const novoTotal =
                        event.total_unidade;


                    const totalAtual =
                        totalElement.textContent.trim();


                    if (
                        String(totalAtual) !==
                        String(novoTotal)
                    ) {

                        totalElement.textContent =
                            novoTotal;


                        /*
                        |--------------------------------------------------------------------------
                        | Pequena animação visual na atualização
                        |--------------------------------------------------------------------------
                        */

                        totalElement.classList.remove(
                            'is-updated'
                        );


                        void totalElement.offsetWidth;


                        totalElement.classList.add(
                            'is-updated'
                        );


                        setTimeout(function () {

                            totalElement.classList.remove(
                                'is-updated'
                            );

                        }, 500);

                    }

                }

            }
        );

});
</script>

@endonce