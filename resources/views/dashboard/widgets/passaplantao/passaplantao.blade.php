@if(
    isset($dados['mostrar']) &&
    $dados['mostrar']
)


<div class="col-12" id="passaplantao-widget">


    <div class="card card-outline card-primary shadow-sm">



        <div class="card-header py-2">


            <h6 class="mb-0">

                <i class="fas fa-clipboard-check"></i>

                TI Passa Plantão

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


            <div class="table-responsive">


                <table class="table table-sm table-hover mb-0">


                    <thead class="bg-light">


                        <tr>


                            <th>

                                Unidade

                            </th>



                            <th>

                                Usuário

                            </th>



                            <th class="text-center">

                                Prioridade

                            </th>



                            <th class="text-center">

                                Data/Hora

                            </th>


                        </tr>


                    </thead>




                    <tbody>


                    @forelse($dados['registros'] ?? [] as $registro)



                        <tr>



                            <td>


                                <i class="fas fa-hospital text-primary"></i>


                                {{ $registro->unidade ?? '-' }}


                            </td>





                            <td>


                                <i class="fas fa-user text-secondary"></i>


                                {{ $registro->nome ?? '-' }}


                            </td>





                            <td class="text-center">


                                @if(
                                    ($registro->prioridade ?? '') == 'Crítica'
                                )


                                    <span class="badge badge-danger">

                                        <i class="fas fa-exclamation-triangle"></i>

                                        Crítica

                                    </span>



                                @elseif(
                                    ($registro->prioridade ?? '') == 'Alta'
                                )


                                    <span class="badge badge-warning">

                                        <i class="fas fa-arrow-up"></i>

                                        Alta

                                    </span>



                                @elseif(
                                    ($registro->prioridade ?? '') == 'Média'
                                )


                                    <span class="badge badge-info">

                                        <i class="fas fa-minus"></i>

                                        Média

                                    </span>



                                @else


                                    <span class="badge badge-success">

                                        <i class="fas fa-arrow-down"></i>

                                        {{ $registro->prioridade ?? 'Baixa' }}

                                    </span>


                                @endif


                            </td>





                            <td class="text-center">


                                <i class="far fa-clock"></i>


                                {{ 
                                    \Carbon\Carbon::parse(
                                        $registro->created_at
                                    )->format('d/m/Y H:i') 
                                }}


                            </td>



                        </tr>




                    @empty



                        <tr>


                            <td 
                                colspan="4"
                                class="text-center text-muted py-3"
                            >


                                <i class="fas fa-info-circle"></i>


                                Nenhum passa plantão registrado.


                            </td>


                        </tr>



                    @endforelse


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</div>



<script>
(function () {

    const idWidget = 'passaplantao-widget';

    function atualizarWidgetPassaPlantao() {

        const widgetAtual = document.getElementById(idWidget);

        if (!widgetAtual) {
            console.warn('Widget de Passa Plantão não encontrado.');
            return;
        }

        const url = new URL(window.location.href);

        url.searchParams.set(
            '_passaplantao',
            Date.now().toString()
        );

        fetch(
            url.toString(),
            {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            }
        )
        .then(function (response) {

            if (!response.ok) {
                throw new Error(
                    'HTTP ' +
                    response.status +
                    ' ao atualizar Passa Plantão.'
                );
            }

            return response.text();
        })
        .then(function (html) {

            const documento = new DOMParser()
                .parseFromString(html, 'text/html');

            const novoWidget = documento.getElementById(
                idWidget
            );

            const widgetAtualizado = document.getElementById(
                idWidget
            );

            if (!novoWidget || !widgetAtualizado) {
                console.warn(
                    'Widget atualizado de Passa Plantão não encontrado.'
                );
                return;
            }

            widgetAtualizado.innerHTML = novoWidget.innerHTML;
        })
        .catch(function (error) {

            console.error(
                'Erro ao atualizar o widget de Passa Plantão:',
                error
            );
        });
    }

    function iniciarCanalPassaPlantao() {

        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {
            return false;
        }

        if (
            window.__passaPlantaoCanal ===
            'passaplantao.consolidado'
        ) {
            return true;
        }

        window.Echo
            .private('passaplantao.consolidado')
            .listen(
                '.passaplantao.atualizados',
                function (event) {

                    console.log(
                        'EVENTO PASSA PLANTÃO RECEBIDO:',
                        event
                    );

                    atualizarWidgetPassaPlantao();
                }
            );

        window.__passaPlantaoCanal =
            'passaplantao.consolidado';

        console.log(
            'CANAL PASSA PLANTÃO ASSINADO: passaplantao.consolidado'
        );

        return true;
    }

    if (window.__passaPlantaoListenerInicializado) {
        return;
    }

    window.__passaPlantaoListenerInicializado = true;

    if (iniciarCanalPassaPlantao()) {
        return;
    }

    let tentativas = 0;

    const intervalo = setInterval(function () {

        tentativas++;

        if (iniciarCanalPassaPlantao()) {
            clearInterval(intervalo);
            return;
        }

        if (tentativas >= 300) {
            clearInterval(intervalo);

            console.warn(
                'Laravel Echo não ficou disponível para o widget de Passa Plantão.'
            );
        }

    }, 100);

})();
</script>

@endif