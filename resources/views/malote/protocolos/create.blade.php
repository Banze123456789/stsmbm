
@extends('adminlte::page')

@section('title', 'Novo Protocolo de Envio')

@section('content_header')
    <h1 class="m-0" style="font-size:24px;">Novo Protocolo de Envio</h1>
    <small style="color:#64748b;">Informe origem, destino e os itens que serão encaminhados</small>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os campos:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('malote-protocolos.store') }}" id="form-protocolo">
        @csrf
        <input type="hidden" name="acao" id="acao-protocolo" value="salvar_enviar">

        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title" style="font-size:15px;">Dados do protocolo</h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="unidade_origem_id">Unidade de origem *</label>

                        @if(isset($unidadeOrigem) && $unidadeOrigem)
                            <input type="hidden" name="unidade_origem_id" value="{{ $unidadeOrigem->idunidade }}">
                            <input type="text" id="unidade_origem_id" class="form-control form-control-sm" value="{{ $unidadeOrigem->unidade }}" readonly>
                        @else
                            <input type="text" id="unidade_origem_id" class="form-control form-control-sm" value="Unidade não vinculada ao usuário" readonly>
                            <small class="text-danger">Solicite o vínculo do usuário a uma unidade no cadastro do SIS20.</small>
                        @endif
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="unidade_destino_id">Unidade de destino *</label>
                        <select name="unidade_destino_id" id="unidade_destino_id" class="form-control form-control-sm" required>
                            <option value="">Selecione...</option>
                            @foreach($unidades as $unidade)
                                <option value="{{ $unidade->idunidade }}" @selected(old('unidade_destino_id') == $unidade->idunidade)>
                                    {{ $unidade->unidade }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">São exibidas somente unidades da OS CEJAM.</small>
                    </div>

                    <div class="col-md-6 form-group" id="campo-setor-cta" style="display:none;">
                        <label for="setor_cta_id">Setor de recebimento CTA *</label>
                        <select name="setor_cta_id" id="setor_cta_id" class="form-control form-control-sm select2-cta" style="width:100%;" required>
                            <option value="">Digite o nome do setor de recebimento...</option>
                            @foreach($setores as $setor)
                                <option value="{{ $setor->id }}" @selected(old('setor_cta_id') == $setor->id)>{{ $setor->nome }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Obrigatório quando o destino do protocolo for o CTA.</small>
                    </div>

                    <div class="col-md-6 form-group" id="campo-profissional-cta" style="display:none;">
                        <label for="profissional_cta_id">Usuário responsável</label>
                        <select name="profissional_cta_id" id="profissional_cta_id" class="form-control form-control-sm select2-cta" style="width:100%;">
                            <option value="">Digite o nome do usuário responsável...</option>
                        </select>
                        <small class="form-text text-muted">Opcional. Selecione um usuário vinculado ao setor escolhido.</small>
                    </div>

                    <div class="col-md-6 form-group" id="campo-aos-cuidados" style="display:none;">
                        <label for="aos_cuidados_de">Aos cuidados de</label>
                        <input type="text" name="aos_cuidados_de" id="aos_cuidados_de" class="form-control form-control-sm" maxlength="255" required value="{{ old('aos_cuidados_de') }}" placeholder="Informe o nome do responsável ou setor destinatário">
                        <small class="form-text text-muted">Campo livre para identificar a pessoa ou área a quem o protocolo é destinado.</small>
                    </div>

                    <div class="col-md-12 form-group mb-0">
                        <label for="observacao">Observação</label>
                        <textarea name="observacao" id="observacao" rows="2" class="form-control form-control-sm" maxlength="5000">{{ old('observacao') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title" style="font-size:15px;">Itens do protocolo</h3>
                <button type="button" class="btn btn-outline-primary btn-xs" id="adicionar-item">
                    <i class="fas fa-plus mr-1"></i>Adicionar item
                </button>
            </div>

            <div class="card-body" id="lista-itens">
                @php
                    $itensAntigos = old('itens', [[
                        'categoria_id' => '',
                        'categoria_outros' => '',
                        'tipo_item_id' => '',
                        'item_outros' => '',
                        'descricao' => '',
                        'observacao_catalogo' => '',
                    ]]);
                @endphp

                @foreach($itensAntigos as $indice => $itemAntigo)
                    <div class="linha-item border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="titulo-item">Item {{ $indice + 1 }}</strong>
                            <button type="button" class="btn btn-outline-danger btn-xs remover-item" title="Remover item">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Categoria *</label>
                                <select name="itens[{{ $indice }}][categoria_id]" class="form-control form-control-sm categoria-item" required>
                                    <option value="">Pesquise e selecione a categoria...</option>
                                    @foreach($categoriasItens as $categoria)
                                        <option value="{{ $categoria['id'] }}" @selected(($itemAntigo['categoria_id'] ?? '') == $categoria['id'])>{{ $categoria['nome'] }}</option>
                                    @endforeach
                                    <option value="outros" @selected(($itemAntigo['categoria_id'] ?? '') === 'outros')>Outros</option>
                                </select>
                                <input type="text" name="itens[{{ $indice }}][categoria_outros]" class="form-control form-control-sm mt-2 categoria-outros" placeholder="Digite a categoria" value="{{ $itemAntigo['categoria_outros'] ?? '' }}" style="{{ ($itemAntigo['categoria_id'] ?? '') === 'outros' ? '' : 'display:none;' }}">
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Item cadastrado *</label>
                                <select name="itens[{{ $indice }}][tipo_item_id]" class="form-control form-control-sm catalogo-item" required>
                                    <option value="">Pesquise o item diretamente ou selecione uma categoria...</option>
                                    <option value="outros" @selected(($itemAntigo['tipo_item_id'] ?? '') === 'outros')>Outros</option>
                                </select>
                                <input type="text" name="itens[{{ $indice }}][item_outros]" class="form-control form-control-sm mt-2 item-outros" placeholder="Digite o nome do item" value="{{ $itemAntigo['item_outros'] ?? '' }}" style="{{ ($itemAntigo['tipo_item_id'] ?? '') === 'outros' ? '' : 'display:none;' }}">
                            </div>

                            <div class="col-12 orientacao-catalogo mb-3" style="display:none;">
                                <div class="alert alert-info py-2 mb-0">
                                    <strong><i class="fas fa-info-circle mr-1"></i>Orientação do cadastro</strong>
                                    <div class="texto-orientacao mt-1 small"></div>
                                </div>
                            </div>

                            <div class="col-12 form-group mb-0">
                                <label>Descrição / identificação do item *</label>
                                <textarea name="itens[{{ $indice }}][descricao]" class="form-control form-control-sm descricao-item" rows="2" maxlength="2000" required placeholder="Descreva detalhadamente o documento, material ou conteúdo">{{ $itemAntigo['descricao'] ?? '' }}</textarea>
                                <input type="hidden" name="itens[{{ $indice }}][observacao_catalogo]" class="observacao-catalogo" value="{{ $itemAntigo['observacao_catalogo'] ?? '' }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('malote.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i>Voltar
                </a>

                <button type="submit"
                        class="btn btn-primary btn-sm"
                        data-acao="salvar_enviar"
                        data-swal-title="Deseja enviar o protocolo?"
                        data-swal-text="Confirma o envio deste protocolo para a unidade de destino?"
                        data-swal-icon="question">
                    <i class="fas fa-paper-plane mr-1"></i>Enviar protocolo
                </button>
            </div>
        </div>
    </form>
@stop

@section('css')
<style>
    #lista-itens .select2-container,
    #campo-setor-cta .select2-container,
    #campo-profissional-cta .select2-container { width: 100% !important; }
    #lista-itens .select2-container .select2-selection--single,
    #campo-setor-cta .select2-selection--single,
    #campo-profissional-cta .select2-selection--single { height: 31px; border: 1px solid #ced4da; border-radius: 4px; }
    #lista-itens .select2-container .select2-selection__rendered,
    #campo-setor-cta .select2-selection__rendered,
    #campo-profissional-cta .select2-selection__rendered { line-height: 29px; font-size: 12.5px; padding-left: 8px; }
    #lista-itens .select2-container .select2-selection__arrow,
    #campo-setor-cta .select2-selection__arrow,
    #campo-profissional-cta .select2-selection__arrow { height: 29px; }

    /* Pesquisa de itens: lista compacta com rolagem interna */
    .select2-container--default .select2-results > .select2-results__options {
        max-height: 180px !important;
        overflow-y: auto !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        min-height: 34px;
        padding: 6px 9px;
        border-radius: 4px;
    }
</style>
@stop

@section('js')
<script>
/*
 * Confirma o envio antes de qualquer processamento do formulário.
 * O segundo submit, após clicar em "Sim", segue normalmente para as
 * validações já existentes e para a rota malote-protocolos.store.
 */
(function () {
    function carregarSweetAlert(callback) {
        if (typeof window.Swal !== 'undefined') {
            callback();
            return;
        }

        var existente = document.querySelector('script[data-sweetalert2-protocolo]');
        if (existente) {
            existente.addEventListener('load', callback, { once: true });
            return;
        }

        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js';
        script.dataset.sweetalert2Protocolo = '1';
        script.onload = callback;
        script.onerror = function () {
            window.alert('Não foi possível carregar a confirmação. Verifique sua conexão e tente novamente.');
        };
        document.head.appendChild(script);
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!form || form.id !== 'form-protocolo') {
            return;
        }

        // Libera somente o segundo envio, autorizado pelo botão "Sim".
        if (form.dataset.sweetalertConfirmado === '1') {
            form.dataset.sweetalertConfirmado = '0';
            return;
        }

        event.preventDefault();

        var botao = event.submitter;
        var titulo = botao && botao.dataset.swalTitle
            ? botao.dataset.swalTitle
            : 'Deseja enviar o protocolo?';
        var mensagem = botao && botao.dataset.swalText
            ? botao.dataset.swalText
            : 'Confirma o envio deste protocolo para a unidade de destino?';

        carregarSweetAlert(function () {
            window.Swal.fire({
                title: titulo,
                text: mensagem,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, enviar',
                cancelButtonText: 'Não',
                reverseButtons: true,
                focusCancel: true
            }).then(function (resultado) {
                if (!resultado.isConfirmed) {
                    return;
                }

                form.dataset.sweetalertConfirmado = '1';

                if (typeof form.requestSubmit === 'function') {
                    if (botao) {
                        form.requestSubmit(botao);
                    } else {
                        form.requestSubmit();
                    }
                } else {
                    form.submit();
                }
            });
        });
    }, true);
})();

$(function () {
    function destinoEhCta() {
        var destino = $('#unidade_destino_id option:selected').text().trim().toUpperCase();
        return destino.indexOf('CTA') !== -1 || destino.indexOf('NÚCLEO') !== -1 || destino.indexOf('NUCLEO') !== -1;
    }

    var setoresCta = @json($setoresParaPesquisa);
    var profissionalAntigo = @json(old('profissional_cta_id', ''));

    function inicializarSelect2Cta($elemento, placeholder) {
        if (!$.fn.select2) return;
        if ($elemento.hasClass('select2-hidden-accessible')) {
            $elemento.select2('destroy');
        }
        $elemento.select2({
            width: '100%',
            placeholder: placeholder,
            allowClear: true,
            minimumResultsForSearch: 0
        });
    }

    function carregarProfissionaisCta(setorId, profissionalSelecionado) {
        var $profissional = $('#profissional_cta_id');
        var usuariosEncontrados = [];

        // Sem setor selecionado, disponibiliza profissionais de todos os setores CTA.
        // Com setor selecionado, restringe a pesquisa aos usuários daquele setor.
        setoresCta.forEach(function (setor) {
            if (setorId && String(setor.id) !== String(setorId)) {
                return;
            }

            (setor.usuarios || []).forEach(function (usuario) {
                var jaExiste = usuariosEncontrados.some(function (existente) {
                    return String(existente.id) === String(usuario.id);
                });

                if (!jaExiste) {
                    usuariosEncontrados.push({
                        id: usuario.id,
                        nome: usuario.nome,
                        setor_id: setor.id
                    });
                }
            });
        });

        usuariosEncontrados.sort(function (a, b) {
            return String(a.nome).localeCompare(String(b.nome), 'pt-BR', {
                sensitivity: 'base'
            });
        });

        $profissional.empty().append($('<option>', {
            value: '',
            text: 'Digite o nome do usuário responsável...'
        }));

        usuariosEncontrados.forEach(function (usuario) {
            $profissional.append($('<option>', {
                value: usuario.id,
                text: usuario.nome,
                'data-setor-id': usuario.setor_id
            }));
        });

        $profissional.val(profissionalSelecionado ? String(profissionalSelecionado) : '');
        $profissional.trigger('change.select2');
    }

    inicializarSelect2Cta($('#setor_cta_id'), 'Digite o nome do setor de recebimento...');
    inicializarSelect2Cta($('#profissional_cta_id'), 'Digite o nome do usuário responsável...');

    $('#setor_cta_id').on('change', function () {
        profissionalAntigo = '';
        carregarProfissionaisCta($(this).val(), '');
    });

    // Ao pesquisar/selecionar um profissional sem setor previamente escolhido,
    // identifica automaticamente o setor ao qual ele está vinculado.
    $('#profissional_cta_id').on('change', function () {
        var setorId = $(this).find('option:selected').data('setor-id');

        if (setorId) {
            $('#setor_cta_id').val(String(setorId)).trigger('change.select2');
        }
    });

    function atualizarCamposCta() {
        var ehCta = destinoEhCta();

        $('#campo-setor-cta, #campo-profissional-cta').toggle(ehCta);
        $('#campo-aos-cuidados').toggle(!ehCta);

        $('#setor_cta_id').prop('disabled', !ehCta).prop('required', ehCta);
        $('#profissional_cta_id').prop('disabled', !ehCta);
        $('#aos_cuidados_de').prop('disabled', ehCta).prop('required', !ehCta);

        if (ehCta) {
            $('#aos_cuidados_de').val('');
            carregarProfissionaisCta($('#setor_cta_id').val(), profissionalAntigo);
        } else {
            $('#setor_cta_id').val('').trigger('change.select2');
            carregarProfissionaisCta('', '');
        }
    }

    $('#unidade_destino_id').on('change', function () {
        profissionalAntigo = '';
        atualizarCamposCta();
    });

    var catalogoCategorias = @json($categoriasItens);

    function textoSeguro(valor) {
        return $('<div>').text(valor || '').html();
    }

    function iniciarSelect2($el, placeholder, minimoCaracteres) {
        if ($.fn.select2) {
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2({
                width: '100%',
                placeholder: placeholder,
                allowClear: true,
                minimumResultsForSearch: 0,
                minimumInputLength: minimoCaracteres || 0,
                language: {
                    inputTooShort: function () {
                        return 'Digite pelo menos 1 caractere para pesquisar.';
                    },
                    noResults: function () {
                        return 'Nenhum item encontrado.';
                    },
                    searching: function () {
                        return 'Pesquisando...';
                    }
                }
            });
        }
    }

    function localizarItem(itemId) {
        for (var i = 0; i < catalogoCategorias.length; i++) {
            var categoria = catalogoCategorias[i];
            var item = (categoria.itens || []).find(function (registro) {
                return String(registro.id) === String(itemId);
            });
            if (item) {
                return { categoria: categoria, item: item };
            }
        }
        return null;
    }

    function atualizarOrientacao($linha) {
        var itemId = $linha.find('.catalogo-item').val();
        var encontrado = itemId && itemId !== 'outros' ? localizarItem(itemId) : null;

        $linha.find('.orientacao-catalogo').hide();
        $linha.find('.texto-orientacao').text('');
        $linha.find('.observacao-catalogo').val('');

        if (encontrado && encontrado.item.observacao) {
            $linha.find('.texto-orientacao').text(encontrado.item.observacao);
            $linha.find('.observacao-catalogo').val(encontrado.item.observacao);
            $linha.find('.orientacao-catalogo').show();
        }

        var itemOutros = itemId === 'outros';
        $linha.find('.item-outros').toggle(itemOutros).prop('required', itemOutros);
    }

    function carregarItens($linha, itemSelecionado) {
        var categoriaId = $linha.find('.categoria-item').val();
        var $select = $linha.find('.catalogo-item');
        var html = '<option value="">Pesquise o item diretamente ou selecione uma categoria...</option>';

        if (categoriaId === 'outros') {
            html += '<option value="outros">Outros</option>';
            $select.html(html).val('outros');
            $linha.find('.categoria-outros').show().prop('required', true);
            $linha.find('.item-outros').show().prop('required', true);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.trigger('change.select2');
            }
            atualizarOrientacao($linha);
            return;
        }

        $linha.find('.categoria-outros').hide().prop('required', false);

        var categoriasFiltradas = categoriaId
            ? catalogoCategorias.filter(function (c) { return String(c.id) === String(categoriaId); })
            : catalogoCategorias;

        categoriasFiltradas.forEach(function (categoria) {
            (categoria.itens || []).forEach(function (item) {
                var rotulo = categoriaId
                    ? item.descricao
                    : item.descricao + ' — ' + categoria.nome;
                html += '<option value="' + item.id + '">' + textoSeguro(rotulo) + '</option>';
            });
        });

        html += '<option value="outros">Outros</option>';
        $select.html(html);

        if (itemSelecionado) {
            $select.val(String(itemSelecionado));
        }

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.trigger('change.select2');
        }
        atualizarOrientacao($linha);
    }

    function prepararLinha($linha) {
        iniciarSelect2($linha.find('.categoria-item'), 'Pesquise a categoria...', 0);
        iniciarSelect2($linha.find('.catalogo-item'), 'Pesquise o item...', 1);
        var categoria = $linha.find('.categoria-item').val();
        var item = $linha.find('.catalogo-item').val();

        carregarItens($linha, item || null);

        if (item && item !== 'outros') {
            var encontrado = localizarItem(item);
            if (encontrado) {
                $linha.find('.categoria-item').val(String(encontrado.categoria.id));
                $linha.find('.categoria-item').trigger('change.select2');
                carregarItens($linha, item);
            }
        }

        $linha.find('.categoria-outros')
            .toggle(categoria === 'outros')
            .prop('required', categoria === 'outros');
        atualizarOrientacao($linha);
    }

    $('#lista-itens .linha-item').each(function () { prepararLinha($(this)); });

    $('#lista-itens').on('change', '.categoria-item', function () {
        var $linha = $(this).closest('.linha-item');
        carregarItens($linha, null);
    });

    $('#lista-itens').on('change', '.catalogo-item', function () {
        var $linha = $(this).closest('.linha-item');
        var itemId = $(this).val();

        if (itemId && itemId !== 'outros') {
            var encontrado = localizarItem(itemId);
            if (encontrado) {
                $linha.find('.categoria-item')
                    .val(String(encontrado.categoria.id))
                    .trigger('change.select2');
                $linha.find('.categoria-outros').hide().prop('required', false);
            }
        }

        atualizarOrientacao($linha);
    });

    function renumerarItens() {
        $('#lista-itens .linha-item').each(function (i) {
            $(this).find('.titulo-item').text('Item ' + (i + 1));
            $(this).find('.remover-item').prop('disabled', $('#lista-itens .linha-item').length <= 1);
        });
    }

    $('#adicionar-item').on('click', function () {
        var i = $('#lista-itens .linha-item').length;
        var opcoes = catalogoCategorias.map(function (c) {
            return '<option value="' + c.id + '">' + textoSeguro(c.nome) + '</option>';
        }).join('');

        var html = `
        <div class="linha-item border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="titulo-item">Item ${i + 1}</strong>
                <button type="button" class="btn btn-outline-danger btn-xs remover-item"><i class="fas fa-times"></i></button>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Categoria *</label>
                    <select name="itens[${i}][categoria_id]" class="form-control form-control-sm categoria-item" required>
                        <option value="">Pesquise e selecione a categoria...</option>${opcoes}<option value="outros">Outros</option>
                    </select>
                    <input name="itens[${i}][categoria_outros]" class="form-control form-control-sm mt-2 categoria-outros" placeholder="Digite a categoria" style="display:none;">
                </div>
                <div class="col-md-6 form-group">
                    <label>Item cadastrado *</label>
                    <select name="itens[${i}][tipo_item_id]" class="form-control form-control-sm catalogo-item" required>
                        <option value="">Pesquise o item diretamente ou selecione uma categoria...</option><option value="outros">Outros</option>
                    </select>
                    <input name="itens[${i}][item_outros]" class="form-control form-control-sm mt-2 item-outros" placeholder="Digite o nome do item" style="display:none;">
                </div>
                <div class="col-12 orientacao-catalogo mb-3" style="display:none;">
                    <div class="alert alert-info py-2 mb-0"><strong><i class="fas fa-info-circle mr-1"></i>Orientação do cadastro</strong><div class="texto-orientacao mt-1 small"></div></div>
                </div>
                <div class="col-12 form-group mb-0">
                    <label>Descrição / identificação do item *</label>
                    <textarea name="itens[${i}][descricao]" class="form-control form-control-sm descricao-item" rows="2" maxlength="2000" required placeholder="Descreva detalhadamente o documento, material ou conteúdo"></textarea>
                    <input type="hidden" name="itens[${i}][observacao_catalogo]" class="observacao-catalogo">
                </div>
            </div>
        </div>`;
        $('#lista-itens').append(html);
        prepararLinha($('#lista-itens .linha-item:last'));
        renumerarItens();
    });

    $('#lista-itens').on('click', '.remover-item', function () {
        if ($('#lista-itens .linha-item').length > 1) {
            $(this).closest('.linha-item').remove();
            renumerarItens();
        }
    });

    $('#form-protocolo button[type="submit"]').on('click', function () {
        $('#acao-protocolo').val('salvar_enviar');
    });

    $('#form-protocolo').on('submit', function (event) {
        if (!destinoEhCta()) {
            return;
        }

        if (!$('#setor_cta_id').val()) {
            event.preventDefault();
            if ($.fn.select2) {
                $('#setor_cta_id').select2('open');
            } else {
                $('#setor_cta_id').trigger('focus');
            }
            alert('Para enviar ao CTA, selecione o setor de recebimento.');
        }
    });

    atualizarRotulos();
    atualizarCamposCta();
});
</script>
@stop
