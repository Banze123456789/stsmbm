{{-- 

|--------------------------------------------------------------------------

| WIDGET USUÁRIOS ATIVOS - VISÃO CONSOLIDADO

|--------------------------------------------------------------------------

| Mostra os usuários ativos de todas as unidades agrupados por STS.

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

            <button

                type="button"

                class="btn btn-tool"

                data-card-widget="collapse"

                title="Recolher"

            >

                <i class="fas fa-minus"></i>

            </button>

            <button

                type="button"

                class="btn btn-tool"

                data-card-widget="maximize"

                title="Maximizar"

            >

                <i class="fas fa-expand"></i>

            </button>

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

        <div

            id="usuarios-ativos-tabela-consolidado"

            class="usuarios-ativos-sts-container"

        >

            @php

                $unidadesAtivas = collect($dados['porUnidade'] ?? []);

                $gruposSts = $unidadesAtivas->groupBy(function ($unidade) {

                    return $unidade->sts_descricao
                        ?? 'Sem STS';

                });

            @endphp

            <div id="usuarios-ativos-tbody-consolidado">

                @forelse($gruposSts as $sts => $unidades)

                    <div

                        class="usuarios-ativos-sts"

                        data-sts="{{ $sts }}"

                    >

                        <button

                            type="button"

                            class="usuarios-ativos-sts-header"

                            aria-expanded="false"

                        >

                            <span class="usuarios-ativos-sts-info">

                                <span class="usuarios-ativos-sts-icon">

                                    <i class="fas fa-building"></i>

                                </span>

                                <span class="usuarios-ativos-sts-nome">

                                    {{ $sts }}

                                </span>

                                <span class="usuarios-ativos-sts-total">

                                    {{ $unidades->sum('total') }}

                                </span>

                            </span>

                            <span class="usuarios-ativos-sts-chevron">

                                <i class="fas fa-chevron-down"></i>

                            </span>

                        </button>

                        <div class="usuarios-ativos-sts-content">

                            <div class="usuarios-ativos-unidades">

                                @foreach($unidades as $unidade)

                                    <div

                                        class="usuarios-ativos-unidade"

                                        data-idunidade="{{ $unidade->idunidade }}"

                                    >

                                        <div class="usuarios-ativos-unidade-nome">

                                            <i class="fas fa-clinic-medical"></i>

                                            <span>{{ $unidade->unidade }}</span>

                                        </div>

                                        <span

                                            class="usuarios-ativos-total-linha"

                                            data-idunidade="{{ $unidade->idunidade }}"

                                        >

                                            {{ $unidade->total }}

                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="usuarios-ativos-vazio">

                        <i class="fas fa-info-circle"></i>

                        Nenhuma unidade encontrada.

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

<style>

#widget-usuarios-ativos-consolidado {

    border: 1px solid #dbe4ee;

    border-radius: 9px;

    overflow: hidden;

    box-shadow: 0 2px 8px rgba(15, 23, 42, .06);

}

#widget-usuarios-ativos-consolidado .card-header {

    position: relative;

    min-height: 42px;

    padding: 8px 11px;

    display: flex;

    align-items: center;

    background: linear-gradient(135deg, #f8fbff 0%, #eef5fc 100%);

    border-bottom: 1px solid #dbe4ee;

    overflow: hidden;

}

#widget-usuarios-ativos-consolidado .card-header h6 {

    margin: 0;

    color: #172554;

    font-size: 14px;

    font-weight: 700;

    line-height: 1.2;

}

#widget-usuarios-ativos-consolidado .card-header h6 i {

    margin-right: 6px;

    color: #0d6efd;

}

#widget-usuarios-ativos-consolidado .card-tools {

    margin-left: auto;

}

#widget-usuarios-ativos-consolidado .card-tools .btn-tool {

    width: 27px;

    height: 27px;

    padding: 0;

    border-radius: 5px;

    color: #64748b;

    transition: all .16s ease;

}

#widget-usuarios-ativos-consolidado .card-tools .btn-tool:hover {

    color: #0d6efd;

    background: #e8f1ff;

    transform: translateY(-1px);

}

#widget-usuarios-ativos-consolidado .card-body {

    padding: 8px !important;

    background: #fff;

}

/* Total geral */

#widget-usuarios-ativos-consolidado .alert-primary {

    display: flex;

    align-items: center;

    min-height: 36px;

    margin: 0 0 7px !important;

    padding: 5px 9px !important;

    border: 1px solid #bfdbfe;

    border-left: 3px solid #0d6efd;

    border-radius: 6px;

    background: linear-gradient(90deg, #eff6ff, #f8fbff);

    color: #173b68;

    font-size: 11.5px;

    line-height: 1.2;

}

#widget-usuarios-ativos-consolidado .alert-primary > i {

    margin-right: 6px;

    color: #0d6efd;

}

#usuarios-ativos-total-consolidado {

    margin-left: auto;

    min-width: 34px;

    padding: 4px 9px;

    border-radius: 6px;

    background: #0d6efd;

    color: #fff;

    text-align: center;

    font-size: 11px;

    font-weight: 700;

}

/* STS accordion */

#usuarios-ativos-tbody-consolidado {

    display: flex;

    flex-direction: column;

    gap: 6px;

}

.usuarios-ativos-sts {

    overflow: hidden;

    border: 1px solid #dbe4ee;

    border-radius: 7px;

    background: #fff;

    transition: border-color .18s ease, box-shadow .18s ease;

}

.usuarios-ativos-sts:hover {

    border-color: #bfdbfe;

    box-shadow: 0 3px 9px rgba(13, 110, 253, .07);

}

.usuarios-ativos-sts-header {

    width: 100%;

    min-height: 43px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 7px 10px;

    border: 0;

    background: linear-gradient(90deg, #f1f7ff, #f8fbff);

    color: #173b68;

    text-align: left;

    cursor: pointer;

    transition: *background* .18s ease;

}

.usuarios-ativos-sts-header:hover {

    background: linear-gradient(90deg, #e7f1ff, #f5f9ff);

}

.usuarios-ativos-sts-info {

    min-width: 0;

    display: flex;

    align-items: center;

    gap: 8px;

}

.usuarios-ativos-sts-icon {

    width: 29px;

    height: 29px;

    flex: 0 0 29px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 6px;

    background: #dbeafe;

    color: #0d6efd;

    font-size: 13px;

}

.usuarios-ativos-sts-nome {

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

    font-size: 12.5px;

    font-weight: 700;

    color: #173b68;

}

.usuarios-ativos-sts-total {

    min-width: 34px;

    padding: 4px 8px;

    border-radius: 14px;

    background: #0d6efd;

    color: #fff;

    text-align: center;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.1;

    box-shadow: 0 1px 4px rgba(13,110,253,.15);

}

.usuarios-ativos-sts-chevron {

    width: 26px;

    flex: 0 0 26px;

    text-align: center;

    color: #2563a8;

    transition: transform .2s ease;

}

.usuarios-ativos-sts.is-open .usuarios-ativos-sts-chevron {

    transform: rotate(180deg);

}

.usuarios-ativos-sts-content {

    display: none;

    padding: 7px;

    background: #fbfdff;

    border-top: 1px solid #e2eaf2;

}

.usuarios-ativos-sts.is-open .usuarios-ativos-sts-content {

    display: block;

    animation: usuariosStsOpen .18s ease both;

}

.usuarios-ativos-unidades {

    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 6px;

}

.usuarios-ativos-unidade {

    min-width: 0;

    min-height: 43px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 6px;

    padding: 6px 8px;

    border: 1px solid #dbe4ee;

    border-radius: 6px;

    background: #fff;

    transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease, *background* .16s ease;

}

.usuarios-ativos-unidade:hover {

    transform: translateY(-1px);

    border-color: #93c5fd;

    background: #f8fbff;

    box-shadow: 0 3px 8px rgba(13,110,253,.09);

}

.usuarios-ativos-unidade-nome {

    min-width: 0;

    display: flex;

    align-items: center;

    gap: 6px;

    color: #334155;

    font-size: 11.5px;

    font-weight: 600;

    line-height: 1.2;

}

.usuarios-ativos-unidade-nome i {

    flex: 0 0 auto;

    color: #0d6efd;

    font-size: 10px;

}

.usuarios-ativos-unidade-nome span {

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}

.usuarios-ativos-total-linha {

    flex: 0 0 auto;

    min-width: 27px;

    height: 23px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 2px 6px;

    border-radius: 5px;

    background: #dcfce7;

    color: #15803d;

    font-size: 10.5px;

    font-weight: 700;

    line-height: 1;

}

.usuarios-ativos-vazio {

    min-height: 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border: 1px dashed #cbd5e1;

    border-radius: 7px;

    color: #64748b;

    font-size: 11.5px;

}

@keyframes usuariosStsOpen {

    from { opacity: 0; transform: translateY(-3px); }

    to { opacity: 1; transform: translateY(0); }

}

@media (max-width: 991.98px) {

    .usuarios-ativos-unidades {

        grid-template-columns: repeat(2, minmax(0, 1fr));

    }

}

@media (max-width: 575.98px) {

    #widget-usuarios-ativos-consolidado .card-header {

        min-height: 40px;

        padding: 7px 9px;

    }

    #widget-usuarios-ativos-consolidado .card-header h6 {

        font-size: 13px;

    }

    .usuarios-ativos-sts-header {

        min-height: 41px;

        padding: 6px 8px;

    }

    .usuarios-ativos-sts-nome {

        font-size: 11.5px;

    }

    .usuarios-ativos-unidades {

        grid-template-columns: 1fr;

    }

}

@media (prefers-reduced-motion: reduce) {

    #widget-usuarios-ativos-consolidado *,

    #widget-usuarios-ativos-consolidado *::before,

    #widget-usuarios-ativos-consolidado *::after {

        animation-duration: .01ms !important;

        animation-iteration-count: 1 !important;

        transition-duration: .01ms !important;

    }

}

</style>

@once

<script>

document.addEventListener('DOMContentLoaded', function () {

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

    const container = document.getElementById(

        'usuarios-ativos-tbody-consolidado'

    );

    if (!totalElement || !container) {

        return;

    }

    function obterSts(unidade) {

        return unidade.sts_descricao
            ?? 'Sem STS';

    }

    function agruparPorSts(unidades) {

        const grupos = {};

        unidades.forEach(function (unidade) {

            const sts = obterSts(unidade);

            if (!grupos[sts]) {

                grupos[sts] = [];

            }

            grupos[sts].push(unidade);

        });

        return grupos;

    }

    function escaparHtml(valor) {

        const div = document.createElement('div');

        div.textContent = valor ?? '-';

        return div.innerHTML;

    }

    function renderizarAccordion(unidades) {

        if (!Array.isArray(unidades)) {

            return;

        }

        const grupos = agruparPorSts(unidades);

        const gruposOrdenados = Object.keys(grupos).sort(function (a, b) {

            return a.localeCompare(b, 'pt-BR');

        });

        if (!gruposOrdenados.length) {

            container.innerHTML = `

                <div class="usuarios-ativos-vazio">

                    <i class="fas fa-info-circle"></i>

                    Nenhuma unidade encontrada.

                </div>

            `;

            return;

        }

        const abertoAtual = container.querySelector(

            '.usuarios-ativos-sts.is-open'

        );

        const stsAberto = abertoAtual

            ? abertoAtual.dataset.sts

            : null;

        container.innerHTML = '';

        gruposOrdenados.forEach(function (sts) {

            const lista = grupos[sts];

            const totalSts = lista.reduce(function (total, unidade) {

                return total + (parseInt(unidade.total) || 0);

            }, 0);

            const bloco = document.createElement('div');

            bloco.className = 'usuarios-ativos-sts';

            bloco.dataset.sts = sts;

            if (stsAberto && stsAberto === sts) {

                bloco.classList.add('is-open');

            }

            bloco.innerHTML = `

                <button

                    type="button"

                    class="usuarios-ativos-sts-header"

                    aria-expanded="${stsAberto === sts ? 'true' : 'false'}"

                >

                    <span class="usuarios-ativos-sts-info">

                        <span class="usuarios-ativos-sts-icon">

                            <i class="fas fa-building"></i>

                        </span>

                        <span class="usuarios-ativos-sts-nome">

                            ${escaparHtml(sts)}

                        </span>

                        <span class="usuarios-ativos-sts-total">

                            ${totalSts}

                        </span>

                    </span>

                    <span class="usuarios-ativos-sts-chevron">

                        <i class="fas fa-chevron-down"></i>

                    </span>

                </button>

                <div class="usuarios-ativos-sts-content">

                    <div class="usuarios-ativos-unidades"></div>

                </div>

            `;

            const unidadesContainer = bloco.querySelector(

                '.usuarios-ativos-unidades'

            );

            lista.forEach(function (unidade) {

                const idunidade = parseInt(unidade.idunidade);

                if (!idunidade) {

                    return;

                }

                const item = document.createElement('div');

                item.className = 'usuarios-ativos-unidade';

                item.dataset.idunidade = idunidade;
                if (unidade.id_sts !== null && typeof unidade.id_sts !== 'undefined') {
                    item.dataset.idSts = unidade.id_sts;
                }

                item.innerHTML = `

                    <div class="usuarios-ativos-unidade-nome">

                        <i class="fas fa-clinic-medical"></i>

                        <span>${escaparHtml(unidade.nome ?? unidade.unidade ?? '-')}</span>

                    </div>

                    <span

                        class="usuarios-ativos-total-linha"

                        data-idunidade="${idunidade}"

                    >

                        ${unidade.total ?? 0}

                    </span>

                `;

                unidadesContainer.appendChild(item);

            });

            container.appendChild(bloco);

        });

    }

    container.addEventListener('click', function (event) {

        const header = event.target.closest(

            '.usuarios-ativos-sts-header'

        );

        if (!header) {

            return;

        }

        const bloco = header.closest('.usuarios-ativos-sts');

        const aberto = bloco.classList.toggle('is-open');

        header.setAttribute(

            'aria-expanded',

            aberto ? 'true' : 'false'

        );

    });

    window.Echo

        .private('usuarios.ativos.consolidado')

        .listen(

            '.usuarios.ativos.atualizados',

            function (event) {

                if (

                    typeof event.total_consolidado !== 'undefined'

                ) {

                    totalElement.textContent =

                        event.total_consolidado;

                }

                if (Array.isArray(event.unidades)) {

                    renderizarAccordion(event.unidades);

                }

            }

        );

});

</script>

@endonce