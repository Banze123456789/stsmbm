@extends('adminlte::page')

@section('title', 'Cadastrar Protocolo para Malote')

@section('content_header')
    <div class="sis20-malote-header">
        <h1><i class="fas fa-file-medical-alt text-primary mr-2"></i>Cadastrar Protocolo para Malote</h1>
        <p>Cadastre os documentos que serão incluídos em um malote posteriormente.</p>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os campos informados.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('malotes.cadastro.store') }}" id="formCadastroMalote">
        @csrf

        <div class="card sis20-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Dados do protocolo</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Unidade de origem</label>
                        <input type="text" class="form-control" value="{{ $unidadeOrigem->unidade }}" readonly>
                        <small class="form-text text-muted">Unidade vinculada ao seu usuário.</small>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="unidade_destino_id">Unidade de destino <span class="text-danger">*</span></label>
                        <select name="unidade_destino_id" id="unidade_destino_id" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach ($unidadesDestino as $unidade)
                                <option value="{{ $unidade->idunidade }}"
                                    data-cta="{{ $unidade->is_cta ? 1 : 0 }}"
                                    {{ old('unidade_destino_id') == $unidade->idunidade ? 'selected' : '' }}>
                                    {{ $unidade->unidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group" id="campo-setor-cta" style="display:none;">
                        <label for="setor_cta_id">Setor de recebimento CTA <span class="text-danger">*</span></label>
                        <select name="setor_cta_id" id="setor_cta_id" class="form-control select2-cta" style="width:100%;" disabled>
                            <option value="">Digite o nome do setor de recebimento...</option>
                            @foreach ($setores as $setor)
                                <option value="{{ $setor->id }}" {{ old('setor_cta_id') == $setor->id ? 'selected' : '' }}>
                                    {{ $setor->nome }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Obrigatório quando o destino for a CTA.</small>
                    </div>
                    <div class="col-md-6 form-group" id="campo-profissional-cta" style="display:none;">
                        <label for="profissional_cta_id">Usuário responsável</label>
                        <select name="profissional_cta_id" id="profissional_cta_id" class="form-control select2-cta" style="width:100%;" disabled>
                            <option value="">Digite o nome do usuário responsável...</option>
                        </select>
                        <small class="form-text text-muted">Opcional. Selecione um usuário vinculado ao setor escolhido.</small>
                    </div>
                    <div class="col-md-6 form-group" id="campo-aos-cuidados">
                        <label for="aos_cuidados_de">Aos cuidados de</label>
                        <input type="text" name="aos_cuidados_de" id="aos_cuidados_de" class="form-control"
                               value="{{ old('aos_cuidados_de') }}" maxlength="255">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="observacao">Observação geral</label>
                        <input type="text" name="observacao" id="observacao" class="form-control"
                               value="{{ old('observacao') }}" maxlength="5000">
                    </div>
                </div>
            </div>
        </div>

        <div class="card sis20-card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                <h3 class="card-title mb-0"><i class="fas fa-file-alt mr-1"></i> Itens do protocolo</h3>
                <button type="button" class="btn btn-sm btn-primary" id="adicionarItem">
                    <i class="fas fa-plus mr-1"></i> Adicionar item
                </button>
            </div>
            <div class="card-body">
                @php
                    $itensAntigos = old('itens', [[
                        'descricao' => '',
                        'categoria_id' => '',
                        'categoria_outro' => '',
                        'tipo_item_id' => '',
                        'tipo_item_outro' => '',
                    ]]);
                @endphp

                <div id="listaItens">
                    @foreach ($itensAntigos as $indice => $item)
                        <div class="item-protocolo border rounded p-3 mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <strong class="titulo-item">Item {{ $loop->iteration }}</strong>
                                <button type="button" class="btn btn-sm btn-outline-danger remover-item">
                                    <i class="fas fa-trash-alt mr-1"></i> Remover
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Categoria</label>
                                    <select name="itens[{{ $indice }}][categoria_id]" class="form-control categoria-item">
                                        <option value="">Selecione...</option>
                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" {{ ($item['categoria_id'] ?? '') == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nome }}
                                            </option>
                                        @endforeach
                                        <option value="__outro__" {{ ($item['categoria_id'] ?? '') === '__outro__' ? 'selected' : '' }}>Outros</option>
                                    </select>
                                    <input type="text" name="itens[{{ $indice }}][categoria_outro]"
                                           class="form-control mt-2 categoria-outro" placeholder="Digite a categoria"
                                           maxlength="150" value="{{ $item['categoria_outro'] ?? '' }}"
                                           style="display: {{ ($item['categoria_id'] ?? '') === '__outro__' ? 'block' : 'none' }};">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Tipo / Item</label>
                                    <select name="itens[{{ $indice }}][tipo_item_id]" class="form-control tipo-item">
                                        <option value="">Selecione...</option>
                                        @foreach ($categorias as $categoria)
                                            @foreach ($categoria->itens as $tipo)
                                                <option value="{{ $tipo->id }}" data-categoria="{{ $categoria->id }}"
                                                    data-observacao="{{ $tipo->observacao ?? '' }}"
                                                    {{ ($item['tipo_item_id'] ?? '') == $tipo->id ? 'selected' : '' }}>
                                                    {{ $tipo->descricao }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                        <option value="__outro__" {{ ($item['tipo_item_id'] ?? '') === '__outro__' ? 'selected' : '' }}>Outros</option>
                                    </select>
                                    <input type="text" name="itens[{{ $indice }}][tipo_item_outro]"
                                           class="form-control mt-2 tipo-outro" placeholder="Digite o tipo / item"
                                           maxlength="255" value="{{ $item['tipo_item_outro'] ?? '' }}"
                                           style="display: {{ ($item['tipo_item_id'] ?? '') === '__outro__' ? 'block' : 'none' }};">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Observação do catálogo</label>
                                    <textarea class="form-control observacao-catalogo" rows="2"
                                              placeholder="Selecione um tipo para consultar a informação"
                                              readonly tabindex="-1"></textarea>
                                    <small class="form-text text-muted">Informação cadastrada no catálogo. Não editável.</small>
                                </div>
                                <div class="col-12 form-group mb-0">
                                    <label>Descrição do item <span class="text-danger">*</span></label>
                                    <textarea name="itens[{{ $indice }}][descricao]" class="form-control"
                                              rows="2" required placeholder="Descreva o documento ou material">{{ $item['descricao'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between flex-wrap">
                <a href="{{ route('malote.central.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                </a>
                <button type="submit" class="btn btn-success" id="btnCadastrar">
                    <i class="fas fa-save mr-1"></i> Cadastrar protocolo
                </button>
            </div>
        </div>
    </form>

    <template id="modeloItem">
        <div class="item-protocolo border rounded p-3 mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <strong class="titulo-item">Item</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remover-item">
                    <i class="fas fa-trash-alt mr-1"></i> Remover
                </button>
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Categoria</label>
                    <select data-name="categoria_id" class="form-control categoria-item">
                        <option value="">Selecione...</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
                        @endforeach
                        <option value="__outro__">Outros</option>
                    </select>
                    <input type="text" data-name="categoria_outro" class="form-control mt-2 categoria-outro"
                           placeholder="Digite a categoria" maxlength="150" style="display:none;">
                </div>
                <div class="col-md-4 form-group">
                    <label>Tipo / Item</label>
                    <select data-name="tipo_item_id" class="form-control tipo-item">
                        <option value="">Selecione...</option>
                        @foreach ($categorias as $categoria)
                            @foreach ($categoria->itens as $tipo)
                                <option value="{{ $tipo->id }}" data-categoria="{{ $categoria->id }}"
                                        data-observacao="{{ $tipo->observacao ?? '' }}">{{ $tipo->descricao }}</option>
                            @endforeach
                        @endforeach
                        <option value="__outro__">Outros</option>
                    </select>
                    <input type="text" data-name="tipo_item_outro" class="form-control mt-2 tipo-outro"
                           placeholder="Digite o tipo / item" maxlength="255" style="display:none;">
                </div>
                <div class="col-md-4 form-group">
                    <label>Observação do catálogo</label>
                    <textarea class="form-control observacao-catalogo" rows="2" readonly tabindex="-1"
                              placeholder="Selecione um tipo para consultar a informação"></textarea>
                    <small class="form-text text-muted">Informação cadastrada no catálogo. Não editável.</small>
                </div>
                <div class="col-12 form-group mb-0">
                    <label>Descrição do item <span class="text-danger">*</span></label>
                    <textarea data-name="descricao" class="form-control" rows="2" required
                              placeholder="Descreva o documento ou material"></textarea>
                </div>
            </div>
        </div>
    </template>
@stop

@section('css')
<style>
.sis20-malote-header{margin-bottom:14px}.sis20-malote-header h1{margin:0;color:#172554;font-size:24px;font-weight:700;line-height:1.2}.sis20-malote-header p{margin-top:4px;color:#64748b;font-size:12px;line-height:1.4}
.sis20-card{border:1px solid #dbe4ee!important;border-radius:9px!important;box-shadow:0 2px 7px rgba(15,23,42,.05);margin-bottom:14px}.sis20-card>.card-header{background:#f8fafc;border-bottom:1px solid #e5edf5;padding:12px 15px}.sis20-card .card-title{font-size:14px;font-weight:700;color:#172554}.sis20-card .card-body{padding:16px}.sis20-card label{font-size:12px;font-weight:600;color:#334155}.sis20-card .form-control{font-size:13px;border-color:#cbd5e1}.observacao-catalogo{min-height:58px;height:auto;resize:none;overflow:hidden;white-space:pre-wrap;overflow-wrap:anywhere;background:#f1f5f9!important;color:#475569!important;line-height:1.45}.item-protocolo{background:#fbfdff;border-color:#dbe4ee!important}.item-protocolo .titulo-item{font-size:13px;color:#1e3a8a}.sis20-card .card-footer{background:#fff;border-top:1px solid #e5edf5;padding:12px 15px}
#campo-setor-cta .select2-container,#campo-profissional-cta .select2-container{width:100%!important}
#campo-setor-cta .select2-selection--single,#campo-profissional-cta .select2-selection--single{height:38px;border:1px solid #cbd5e1;border-radius:4px}
#campo-setor-cta .select2-selection__rendered,#campo-profissional-cta .select2-selection__rendered{line-height:36px;font-size:13px;padding-left:10px}
#campo-setor-cta .select2-selection__arrow,#campo-profissional-cta .select2-selection__arrow{height:36px}
</style>
@stop

@section('js')
{{-- SweetAlert2: carregado somente nesta tela --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
(function () {
    const lista = document.getElementById('listaItens');
    const form = document.getElementById('formCadastroMalote');
    let proximoIndice = {{ count($itensAntigos) }};

    function filtrarTipos(bloco) {
        const categoria = bloco.querySelector('.categoria-item');
        const tipo = bloco.querySelector('.tipo-item');
        if (!categoria || !tipo) return;

        Array.from(tipo.options).forEach(function (opcao) {
            if (!opcao.value || opcao.value === '__outro__') {
                opcao.hidden = false;
                return;
            }
            const corresponde = categoria.value !== '__outro__' &&
                (!categoria.value || opcao.dataset.categoria === categoria.value);
            opcao.hidden = !corresponde;
            if (!corresponde && opcao.selected) tipo.value = '';
        });

        if (categoria.value === '__outro__') {
            tipo.value = '__outro__';
            tipo.disabled = true;
            bloco.querySelector('.tipo-outro').style.display = 'block';
            bloco.querySelector('.tipo-outro').required = true;
        } else {
            tipo.disabled = false;
            if (tipo.value === '__outro__') tipo.value = '';
            bloco.querySelector('.tipo-outro').required = tipo.value === '__outro__';
        }
    }

    function atualizarObservacaoCatalogo(bloco) {
        const tipo = bloco.querySelector('.tipo-item');
        const observacao = bloco.querySelector('.observacao-catalogo');
        if (!tipo || !observacao) return;

        const opcao = tipo.options[tipo.selectedIndex];
        observacao.value = opcao && tipo.value !== '__outro__'
            ? (opcao.dataset.observacao || '')
            : '';
        observacao.placeholder = tipo.value === '__outro__'
            ? 'Não há observação cadastrada para este tipo'
            : 'Selecione um tipo para consultar a informação';

        // Ajusta a altura para exibir toda a observação do catálogo.
        observacao.style.height = 'auto';
        observacao.style.height = Math.max(observacao.scrollHeight, 58) + 'px';
    }

    function atualizarCampos(bloco) {
        const categoria = bloco.querySelector('.categoria-item');
        const categoriaOutro = bloco.querySelector('.categoria-outro');
        const tipo = bloco.querySelector('.tipo-item');
        const tipoOutro = bloco.querySelector('.tipo-outro');

        categoriaOutro.style.display = categoria.value === '__outro__' ? 'block' : 'none';
        categoriaOutro.required = categoria.value === '__outro__';

        if (categoria.value === '__outro__') {
            tipo.value = '__outro__';
            tipo.disabled = true;
            tipoOutro.style.display = 'block';
            tipoOutro.required = true;
        } else {
            tipo.disabled = false;
            tipoOutro.style.display = tipo.value === '__outro__' ? 'block' : 'none';
            tipoOutro.required = tipo.value === '__outro__';
        }
        filtrarTipos(bloco);
        atualizarObservacaoCatalogo(bloco);
    }

    function atualizarTitulos() {
        const blocos = lista.querySelectorAll('.item-protocolo');
        blocos.forEach(function (bloco, indice) {
            bloco.querySelector('.titulo-item').textContent = 'Item ' + (indice + 1);
            bloco.querySelector('.remover-item').disabled = blocos.length === 1;
        });
    }

    lista.querySelectorAll('.item-protocolo').forEach(function (bloco) {
        atualizarCampos(bloco);
    });
    atualizarTitulos();

    document.getElementById('adicionarItem').addEventListener('click', function () {
        const fragmento = document.getElementById('modeloItem').content.cloneNode(true);
        const bloco = fragmento.querySelector('.item-protocolo');
        bloco.querySelectorAll('[data-name]').forEach(function (campo) {
            campo.name = 'itens[' + proximoIndice + '][' + campo.dataset.name + ']';
        });
        lista.appendChild(fragmento);
        proximoIndice++;
        atualizarTitulos();
    });

    lista.addEventListener('change', function (evento) {
        const bloco = evento.target.closest('.item-protocolo');
        if (!bloco) return;
        if (evento.target.classList.contains('categoria-item') || evento.target.classList.contains('tipo-item')) {
            atualizarCampos(bloco);
        }
    });

    lista.addEventListener('click', function (evento) {
        const botao = evento.target.closest('.remover-item');
        if (!botao) return;
        if (lista.querySelectorAll('.item-protocolo').length > 1) {
            botao.closest('.item-protocolo').remove();
            atualizarTitulos();
        }
    });

    form.addEventListener('submit', function () {
        const botao = document.getElementById('btnCadastrar');
        botao.disabled = true;
        botao.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...';
    });


    const setoresCta = @json($setoresParaPesquisa);
    const profissionalAntigoCta = @json(old('profissional_cta_id', ''));

    function destinoSelecionadoEhCta() {
        return $('#unidade_destino_id option:selected').data('cta') == 1;
    }

    function inicializarSelect2Cta($campo, placeholder) {
        if (!$.fn.select2) return;
        if ($campo.hasClass('select2-hidden-accessible')) {
            $campo.select2('destroy');
        }
        $campo.select2({
            width: '100%',
            placeholder: placeholder,
            allowClear: true,
            minimumResultsForSearch: 0
        });
    }

    function carregarUsuariosSetorCta(setorId, usuarioId) {
        const $usuario = $('#profissional_cta_id');
        $usuario.empty().append(new Option('Digite o nome do usuário responsável...', ''));

        const setor = setoresCta.find(function (item) {
            return String(item.id) === String(setorId);
        });

        if (setor && Array.isArray(setor.usuarios)) {
            setor.usuarios.forEach(function (usuario) {
                $usuario.append(new Option(usuario.nome, usuario.id));
            });
        }

        $usuario.val(usuarioId ? String(usuarioId) : '');
        $usuario.trigger('change.select2');
    }

    inicializarSelect2Cta($('#setor_cta_id'), 'Digite o nome do setor de recebimento...');
    inicializarSelect2Cta($('#profissional_cta_id'), 'Digite o nome do usuário responsável...');

    function atualizarCamposDestinoCta() {
        const ehCta = destinoSelecionadoEhCta();
        const setorAtual = $('#setor_cta_id').val() || @json(old('setor_cta_id', ''));

        $('#campo-setor-cta, #campo-profissional-cta').toggle(ehCta);
        $('#campo-aos-cuidados').toggle(!ehCta);

        $('#setor_cta_id').prop('disabled', !ehCta).prop('required', ehCta);
        $('#profissional_cta_id').prop('disabled', !ehCta);
        $('#aos_cuidados_de').prop('disabled', ehCta);

        if (ehCta) {
            $('#aos_cuidados_de').val('');
            carregarUsuariosSetorCta(setorAtual, profissionalAntigoCta);
        } else {
            $('#setor_cta_id').val('').trigger('change.select2');
            carregarUsuariosSetorCta('', '');
        }
    }

    $('#setor_cta_id').on('change', function () {
        carregarUsuariosSetorCta($(this).val(), '');
    });

    $('#unidade_destino_id').on('change', atualizarCamposDestinoCta);
    atualizarCamposDestinoCta();

    @if (session('success'))
        const sucesso = @json(session('success'));
        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                icon: 'success',
                title: sucesso.titulo,
                text: sucesso.mensagem,
                confirmButtonText: 'Continuar cadastrando',
                confirmButtonColor: '#28a745'
            });
        } else {
            alert(sucesso.titulo + '\n' + sucesso.mensagem);
        }
    @endif
})();
</script>
@stop
