@extends('adminlte::page')

@section('title', 'Lacrar e Enviar Malote')

@section('plugins.Sweetalert2', true)

@section('content_header')
    <div class="d-flex flex-wrap align-items-center justify-content-between">
        <div>
            <h1 class="mb-1"><i class="fas fa-lock text-primary mr-2"></i>Lacrar e Enviar Malote</h1>
            @if ($unidadeOrigem->is_cta)
                <p class="text-muted mb-0">Selecione protocolos próprios de uma ou mais unidades de destino. Eles ficarão disponíveis na Fila de Destinos, onde o lacre será informado no agrupamento final.</p>
            @else
                <p class="text-muted mb-0">Selecione os protocolos que farão parte do malote, informe o número do lacre e confirme o envio físico ao CTA.</p>
            @endif
        </div>
        <a href="{{ route('malote.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Não foi possível lacrar e enviar o malote.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <form method="POST" action="{{ route('malotes-envio.store') }}" id="formLacrarMalote" data-cta="{{ $unidadeOrigem->is_cta ? '1' : '0' }}">
        @csrf
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Dados do malote</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Unidade de origem</label>
                        <input type="text" class="form-control" value="{{ $unidadeOrigem->unidade }}" readonly>
                        <small class="text-muted">Definida automaticamente pelo usuário logado.</small>
                    </div>
                    <div class="col-md-4 form-group">
                        @if ($unidadeOrigem->is_cta)
                            <label>Destino dos protocolos</label>
                            <input type="text" class="form-control" value="Definido pelos protocolos selecionados" readonly>
                            <small class="text-muted">Os destinos podem ser diferentes. O envio às unidades ocorrerá posteriormente pela Fila de Destinos.</small>
                        @else
                            <label>Destino físico do malote</label>
                            <input type="text" class="form-control" value="{{ $unidadeCta->unidade }}" readonly>
                            <small class="text-muted">Todo malote da unidade passa primeiro pelo CTA.</small>
                        @endif
                    </div>
                    @unless ($unidadeOrigem->is_cta)
                        <div class="col-md-4 form-group">
                            <label for="numero_lacre">Número do lacre <span class="text-danger">*</span></label>
                            <input type="text" name="numero_lacre" id="numero_lacre" class="form-control" value="{{ old('numero_lacre') }}" maxlength="60" inputmode="numeric" pattern="[0-9]+" placeholder="Somente números" required>
                            <small class="text-muted">Aceita números e preserva zeros à esquerda.</small>
                        </div>
                    @endunless
                    @unless ($unidadeOrigem->is_cta)
                        <div class="col-12 form-group mb-0">
                            <label for="observacao">Observação</label>
                            <textarea name="observacao" id="observacao" rows="2" maxlength="5000" class="form-control" placeholder="Observações sobre o envio (opcional)">{{ old('observacao') }}</textarea>
                        </div>
                    @endunless
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                <h3 class="card-title"><i class="fas fa-file-alt mr-1"></i> Protocolos disponíveis</h3>
                <span class="badge badge-primary" id="contadorSelecionados">0 selecionado(s)</span>
            </div>
            <div class="card-body p-0">
                @if ($protocolos->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p class="mb-0">Não existem protocolos disponíveis para montar um malote nesta unidade.</p>
                    </div>
                @else
                    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between">
                        @if (!$unidadeOrigem->is_cta)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="selecionarTodos">
                                <label class="custom-control-label" for="selecionarTodos">Selecionar todos</label>
                            </div>
                            <small class="text-muted">Um único malote poderá conter protocolos destinados a várias unidades. Cada protocolo manterá seu destino final.</small>
                        @else
                            <small class="text-muted">Selecione os protocolos de um ou mais destinos. Todos ficarão disponíveis na Fila de Destinos e serão organizados por unidade.</small>
                        @endif
                    </div>

                    @foreach ($protocolosPorDestino as $destinoId => $protocolosDestino)
                        @php
                            $nomeDestino = optional($protocolosDestino->first()->unidadeDestino)->unidade ?? 'Destino não informado';
                        @endphp
                        <div class="border-bottom">
                            <div class="px-3 py-2 bg-light d-flex flex-wrap align-items-center justify-content-between">
                                <strong class="text-primary"><i class="fas fa-map-marker-alt mr-1"></i> {{ $nomeDestino }}</strong>
                                <div class="d-flex align-items-center">
                                    <span class="badge badge-info mr-2">{{ $protocolosDestino->count() }} protocolo(s)</span>
                                    @if ($unidadeOrigem->is_cta)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input selecionar-destino" id="selecionarDestino_{{ $destinoId }}" data-destino-id="{{ $destinoId }}">
                                            <label class="custom-control-label" for="selecionarDestino_{{ $destinoId }}">Selecionar destino</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:48px"></th>
                                            <th>Protocolo</th>
                                            <th>Itens</th>
                                            <th>Data de cadastro</th>
                                            @if ($unidadeOrigem->is_cta)
                                                <th class="text-center" style="width: 110px">Ações</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($protocolosDestino as $protocolo)
                                            <tr>
                                                <td class="align-middle">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input protocolo-checkbox" id="protocolo_{{ $protocolo->id }}" name="protocolos[]" value="{{ $protocolo->id }}" data-destino-id="{{ $destinoId }}" {{ in_array($protocolo->id, old('protocolos', [])) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="protocolo_{{ $protocolo->id }}"></label>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <strong>{{ $protocolo->numero_protocolo }}</strong>
                                                    @if ($protocolo->aos_cuidados_de)
                                                        <br><small class="text-muted">Aos cuidados de: {{ $protocolo->aos_cuidados_de }}</small>
                                                    @endif
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge badge-light">{{ $protocolo->itens->count() }} item(ns)</span>
                                                    <button type="button" class="btn btn-xs btn-link p-0 ml-1" data-toggle="collapse" data-target="#itens-{{ $protocolo->id }}">Ver itens</button>
                                                </td>
                                                <td class="align-middle">{{ optional($protocolo->created_at)->format('d/m/Y H:i') }}</td>
                                                @if ($unidadeOrigem->is_cta)
                                                    <td class="align-middle text-center">
                                                        <button type="button"
                                                            class="btn btn-xs btn-outline-danger btn-excluir-protocolo"
                                                            data-url="{{ route('malotes-envio.excluir', $protocolo->id) }}"
                                                            data-protocolo="{{ $protocolo->numero_protocolo }}">
                                                            <i class="fas fa-trash-alt mr-1"></i> Excluir
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr class="collapse bg-light" id="itens-{{ $protocolo->id }}">
                                                <td></td>
                                                <td colspan="{{ $unidadeOrigem->is_cta ? 4 : 3 }}">
                                                    @if ($protocolo->itens->isEmpty())
                                                        <small class="text-muted">Nenhum item cadastrado.</small>
                                                    @else
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-bordered bg-white mb-2">
                                                                <thead class="thead-light">
                                                                    <tr>
                                                                        <th style="width: 22%">Categoria</th>
                                                                        <th style="width: 28%">Tipo / Item</th>
                                                                        <th>Descrição do item</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($protocolo->itens as $item)
                                                                        <tr>
                                                                            <td>{{ optional($item->categoria)->nome ?? 'Não informado' }}</td>
                                                                            <td>{{ optional($item->tipoItem)->descricao ?? 'Não informado' }}</td>
                                                                            <td>{{ $item->descricao ?: 'Não informado' }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            @if ($protocolos->isNotEmpty())
                <div class="card-footer d-flex flex-wrap align-items-center justify-content-between">
                    @if ($unidadeOrigem->is_cta)
                        <span class="text-muted"><i class="fas fa-info-circle mr-1"></i> Após lacrar, os protocolos ficarão na Fila de Destinos. O envio à unidade será feito no agrupamento final.</span>
                        <button type="submit" class="btn btn-success"><i class="fas fa-share-square mr-1"></i> Disponibilizar na Fila de Destinos</button>
                    @else
                        <span class="text-muted"><i class="fas fa-info-circle mr-1"></i> O recebimento físico e a conferência serão realizados no CTA.</span>
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane mr-1"></i> Lacrar e enviar malote ao CTA</button>
                    @endif
                </div>
            @endif
        </div>
    </form>

    @if ($unidadeOrigem->is_cta)
        <form id="formExcluirProtocolo" method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    @endif
@stop

@section('js')
<script>
(function () {
    function mostrarAlerta(opcoes, fallbackMensagem, fallbackTitulo) {
        var mensagemFallback = (fallbackTitulo ? fallbackTitulo + '\n\n' : '') + (fallbackMensagem || '');

        if (window.Swal && typeof window.Swal.fire === 'function') {
            // AdminLTE pode carregar SweetAlert2 v8 (type/value) ou versão nova (icon/isConfirmed).
            var opcoesCompativeis = Object.assign({}, opcoes || {});
            if (opcoesCompativeis.icon && !opcoesCompativeis.type) {
                opcoesCompativeis.type = opcoesCompativeis.icon;
            }
            // Remove `icon`: SweetAlert2 v8 emite "Unknown parameter icon" se ela permanecer.
            delete opcoesCompativeis.icon;

            try {
                return window.Swal.fire(opcoesCompativeis).then(function (resultado) {
                    var confirmado = !!(
                        resultado &&
                        (resultado.isConfirmed === true || resultado.value === true)
                    );
                    return { isConfirmed: confirmado };
                }).catch(function () {
                    return { isConfirmed: window.confirm(mensagemFallback) };
                });
            } catch (erro) {
                console.error('Falha ao abrir SweetAlert2:', erro);
            }
        }

        return Promise.resolve({
            isConfirmed: window.confirm(mensagemFallback)
        });
    }

    function inicializarTelaLacrar() {
        const formulario = document.getElementById('formLacrarMalote');
        if (!formulario || formulario.dataset.eventosRegistrados === '1') return;
        formulario.dataset.eventosRegistrados = '1';

        const ehCta = formulario.dataset.cta === '1';
        const selecionarTodos = document.getElementById('selecionarTodos');
        const selecionarDestinos = Array.from(document.querySelectorAll('.selecionar-destino'));
        const checkboxes = Array.from(document.querySelectorAll('.protocolo-checkbox'));
        const contador = document.getElementById('contadorSelecionados');
        const lacre = document.getElementById('numero_lacre');

        function atualizarContador() {
            const quantidade = checkboxes.filter((checkbox) => checkbox.checked).length;
            if (contador) contador.textContent = quantidade + ' selecionado(s)';
            if (selecionarTodos) {
                selecionarTodos.checked = checkboxes.length > 0 && quantidade === checkboxes.length;
                selecionarTodos.indeterminate = quantidade > 0 && quantidade < checkboxes.length;
            }
            selecionarDestinos.forEach((controle) => {
                const doDestino = checkboxes.filter((checkbox) => checkbox.dataset.destinoId === controle.dataset.destinoId);
                const marcados = doDestino.filter((checkbox) => checkbox.checked).length;
                controle.checked = doDestino.length > 0 && marcados === doDestino.length;
                controle.indeterminate = marcados > 0 && marcados < doDestino.length;
            });
        }

        if (selecionarTodos) selecionarTodos.addEventListener('change', function () {
            checkboxes.forEach((checkbox) => checkbox.checked = selecionarTodos.checked);
            atualizarContador();
        });
        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', atualizarContador));
        selecionarDestinos.forEach((controle) => controle.addEventListener('change', function () {
            checkboxes.forEach((checkbox) => {
                if (checkbox.dataset.destinoId === controle.dataset.destinoId) checkbox.checked = controle.checked;
            });
            atualizarContador();
        }));
        if (lacre) lacre.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        formulario.addEventListener('submit', function (evento) {
            const selecionados = checkboxes.filter((checkbox) => checkbox.checked);
            if (!selecionados.length) {
                evento.preventDefault();
                mostrarAlerta({ icon: 'warning', title: 'Selecione os protocolos', text: 'Inclua ao menos um protocolo no malote.' }, 'Inclua ao menos um protocolo no malote.', 'Selecione os protocolos');
                return;
            }
            if (!ehCta && (!lacre || !lacre.value.trim() || !/^[0-9]+$/.test(lacre.value))) {
                evento.preventDefault();
                if (lacre) lacre.focus();
                return;
            }

            evento.preventDefault();
            const texto = ehCta
                ? 'Os protocolos ficarão disponíveis na Fila de Destinos, onde receberão o lacre do malote consolidado antes do encaminhamento.'
                : 'Os protocolos selecionados serão enviados juntos em um único malote físico para o CTA.';
            mostrarAlerta({
                title: 'Confirmar operação?', text: texto, icon: 'question', showCancelButton: true,
                confirmButtonText: ehCta ? 'Sim, disponibilizar na fila' : 'Sim, enviar malote',
                cancelButtonText: 'Cancelar', confirmButtonColor: '#28a745'
            }, texto, 'Confirmar operação?').then((resultado) => {
                if (resultado.isConfirmed) HTMLFormElement.prototype.submit.call(formulario);
            });
        });

        // Delegação de evento: continua funcionando mesmo se as linhas forem atualizadas na página.
        document.addEventListener('click', function (evento) {
            const botao = evento.target.closest('.btn-excluir-protocolo');
            if (!botao) return;
            evento.preventDefault();
            const url = botao.dataset.url;
            const numero = botao.dataset.protocolo || 'este protocolo';
            const formularioExclusao = document.getElementById('formExcluirProtocolo');
            if (!formularioExclusao || !url) {
                window.alert('Não foi possível localizar o formulário ou a rota de exclusão.');
                return;
            }
            const mensagem = 'O protocolo ' + numero + ' será retirado da lista de disponíveis. O registro e o histórico serão mantidos no sistema.';
            mostrarAlerta({
                icon: 'warning', title: 'Excluir protocolo?', text: mensagem, showCancelButton: true,
                confirmButtonText: 'Sim, excluir', cancelButtonText: 'Cancelar', confirmButtonColor: '#dc3545'
            }, mensagem, 'Excluir protocolo?').then((resultado) => {
                if (resultado.isConfirmed) {
                    formularioExclusao.action = url;
                    HTMLFormElement.prototype.submit.call(formularioExclusao);
                }
            });
        });

        atualizarContador();
    }

    // SweetAlert de sucesso nunca deve impedir a instalação dos eventos da tela.
    @if (session('success'))
        mostrarAlerta({
            icon: 'success',
            title: 'Operação realizada com sucesso!',
            text: @json(session('success')),
            confirmButtonText: 'OK',
            confirmButtonColor: '#28a745'
        }, @json(session('success')), 'Operação realizada com sucesso!');
    @endif

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializarTelaLacrar);
    } else {
        inicializarTelaLacrar();
    }
})();
</script>
@stop
