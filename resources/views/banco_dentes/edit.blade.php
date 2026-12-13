@extends('adminlte::page')

@section('title', 'Editar Registro - Banco de Dentes')

@section('content_header')

    <div class="d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <h1 class="mb-1" style="font-size: 24px; font-weight: 700; color: #1e293b;">

                <i class="fas fa-tooth mr-2"></i>

                Banco de Dentes

            </h1>  

            <p class="mb-0" style="font-size: 12px; color: #64748b;">

                Editar registro de dentes extraídos

            </p>

        </div>

        <div class="mt-2 mt-md-0">

            <a href="{{ route('banco-dentes.index') }}"

               class="btn btn-secondary btn-sm" style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">

                <i class="fas fa-arrow-left mr-1"></i>

                Voltar

            </a>

        </div>

    </div>

@stop

@section('content')

    @if($errors->any())

        <div class="alert alert-danger" style="font-size: 12.5px; border-radius: 8px;">

            <i class="fas fa-exclamation-triangle mr-1"></i>

            <strong>Verifique os dados informados.</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"

          action="{{ route('banco-dentes.update', $bancoDente) }}"

          id="formBancoDente">

        @csrf
        @method('PUT')

        <div class="card" style="border: 1px solid #dbe4ee; border-radius: 9px; box-shadow: 0 1px 3px rgba(0,0,0,.05);">

            <div class="card-header bg-white" style="border-bottom: 1px solid #dbe4ee; padding: 12px 16px;">

                <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 0;">

                    <i class="fas fa-edit mr-1 text-primary"></i>

                    Dados da extração

                </h3>

            </div>

            <div class="card-body" style="background-color: #f8fafc; padding: 16px;">

                {{-- PACIENTE --}}

                <div class="card mb-3" style="border: 1px solid #dbe4ee; border-radius: 8px; box-shadow: none;">

                    <div class="card-header bg-white" style="border-bottom: 1px solid #dbe4ee; padding: 10px 14px;">

                        <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 0;">

                            <i class="fas fa-user-injured mr-1 text-primary"></i>

                            Paciente

                        </h3>

                    </div>

                    <div class="card-body bg-white" style="padding: 14px;">

                        <div class="row">

                            <div class="col-12 col-md-8">

                                <div class="form-group" style="position: relative;">

                                    <label for="buscar_paciente" style="font-size: 12px; font-weight: 600; color: #334155;">

                                        Buscar paciente

                                        <span class="text-danger">*</span>

                                    </label>

                                    <div class="input-group">

                                        <input type="text"

                                               id="buscar_paciente"

                                               class="form-control"

                                               placeholder="Digite nome, CPF ou CNS"

                                               autocomplete="off"

                                               style="font-size: 12px; height: 38px; border-radius: 6px 0 0 6px; border-color: #dbe4ee;">

                                        <div class="input-group-append">

                                            <span class="input-group-text" style="font-size: 12px; height: 38px; border-radius: 0 6px 6px 0; background-color: #f8fafc; border-color: #dbe4ee; color: #64748b;">

                                                <i class="fas fa-search"></i>

                                            </span>

                                        </div>

                                    </div>

                                    <small class="form-text text-muted" style="font-size: 11.5px; color: #64748b;">

                                        Digite pelo menos parte do nome, CPF ou CNS.

                                    </small>

                                </div>

                                <input type="hidden"

                                       name="idpaciente"

                                       id="idpaciente"

                                       value="{{ old('idpaciente', $bancoDente->idpaciente) }}">

                            </div>

                        </div>

                        {{-- DADOS DO PACIENTE SELECIONADO --}}

                        <div id="dadosPaciente"

                             class="patient-info-card"

                             style="display: none; background: #f8fafc; border: 1px solid #dbe4ee; border-radius: 8px; padding: 12px; margin-top: 10px;">

                            <div class="row">

                                <div class="col-12 col-md-6">

                                    <div class="info-item" style="padding: 4px 5px;">

                                        <span class="info-label" style="display: block; color: #64748b; font-size: 11.5px; font-weight: 600; margin-bottom: 2px;">

                                            Nome completo

                                        </span>

                                        <strong id="paciente_nome" style="font-size: 12.5px; color: #1e293b;">

                                            {{ $bancoDente->paciente->paciente ?? '-' }}

                                        </strong>

                                    </div>

                                </div>

                                <div class="col-12 col-md-3">

                                    <div class="info-item" style="padding: 4px 5px;">

                                        <span class="info-label" style="display: block; color: #64748b; font-size: 11.5px; font-weight: 600; margin-bottom: 2px;">

                                            Data de nascimento

                                        </span>

                                        <strong id="paciente_nascimento" style="font-size: 12.5px; color: #1e293b;">

                                            -

                                        </strong>

                                    </div>

                                </div>

                                <div class="col-12 col-md-3">

                                    <div class="info-item" style="padding: 4px 5px;">

                                        <span class="info-label" style="display: block; color: #64748b; font-size: 11.5px; font-weight: 600; margin-bottom: 2px;">

                                            CPF

                                        </span>

                                        <strong id="paciente_cpf" style="font-size: 12.5px; color: #1e293b;">

                                            {{ $bancoDente->paciente->cpf ?? '-' }}

                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- PACIENTE NÃO ENCONTRADO --}}

                        <div id="pacienteNaoEncontrado"

                             class="alert alert-warning mt-3"

                             style="display: none; font-size: 12.5px; border-radius: 8px;">

                            <div class="d-flex align-items-start">

                                <i class="fas fa-user-times mr-2 mt-1"></i>

                                <div>

                                    <strong>

                                        Paciente não localizado.

                                    </strong>

                                    <p class="mb-2">

                                        Não encontramos um paciente com os

                                        dados informados.

                                    </p>

                                    <a href="{{ route('pacientes.create') }}"

                                       target="_blank"

                                       class="btn btn-sm btn-warning" style="font-size: 12px; height: 32px; border-radius: 6px;">

                                        <i class="fas fa-user-plus mr-1"></i>

                                        Cadastrar novo paciente

                                    </a>

                                </div>

                            </div>

                        </div>

                        <div id="erroPaciente"

                             class="alert alert-danger mt-3"

                             style="display: none; font-size: 12.5px; border-radius: 8px;">

                        </div>

                    </div>

                </div>

                {{-- DADOS DA EXTRAÇÃO --}}

                <div class="row">

                    {{-- DATA --}}

                    <div class="col-12 col-md-4">

                        <div class="form-group">

                            <label for="data_extracao" style="font-size: 12px; font-weight: 600; color: #334155;">

                                Data da extração

                                <span class="text-danger">*</span>

                            </label>

                            <input type="date"

                                   name="data_extracao"

                                   id="data_extracao"

                                   max="{{ date('Y-m-d') }}"

                                   class="form-control @error('data_extracao') is-invalid @enderror"

                                   value="{{ old('data_extracao', optional($bancoDente->data_extracao)->format('Y-m-d')) }}"

                                   required

                                   style="font-size: 12px; height: 38px; border-radius: 6px; border-color: #dbe4ee;">

                            @error('data_extracao')

                                <div class="invalid-feedback" style="font-size: 11px;">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                    {{-- TCLE registrado --}}
                    <div class="col-12 col-md-4">
                        <div class="form-group mb-2">
                            <label class="d-block" for="tcle_pep" style="font-size: 12px; font-weight: 600; color: #334155;">
                                Confirmação do TCLE <span class="text-danger">*</span>
                            </label>
                            <div class="custom-control custom-checkbox mt-2">
                                <input type="checkbox"
                                       class="custom-control-input @error('tcle_pep') is-invalid @enderror"
                                       name="tcle_pep"
                                       id="tcle_pep"
                                       value="1"
                                       {{ (string) old('tcle_pep', (int) $bancoDente->tcle_pep) === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="tcle_pep" style="font-size: 12px; color: #334155;">
                                    TCLE registrado
                                </label>
                            </div>
                            <small class="form-text text-muted">Marque para confirmar que o TCLE foi registrado no PEP.</small>
                            @error('tcle_pep')
                                <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- ODONTOGRAMA --}}
                <div class="form-group">
                    <div class="odontograma-cabecalho">
                        <div class="odontograma-titulo"><i class="fas fa-tooth"></i><div><strong>Odontograma</strong><small>Clique nos dentes extraídos para selecioná-los. Os dentes selecionados ficarão em destaque.</small></div></div>
                        <div class="odontograma-legenda">
                            <span><i class="legenda-quadrado dente-azul"></i>Dente selecionado</span>
                            <span><i class="legenda-quadrado"></i>Dente não selecionado</span>
                            <span><i class="legenda-quadrado supra-vermelho"></i>Supranumerário (informar quantidade abaixo)</span>
                        </div>
                    </div>
                    <div class="odontograma-wrap">
                        <section class="odontograma-tipo permanente">
                            <h6>PERMANENTES</h6>
                            <div class="odontograma-quadrantes" id="permanentes"></div>
                        </section>
                        <section class="odontograma-tipo deciduo">
                            <h6>DECÍDUOS</h6>
                            <div class="odontograma-quadrantes" id="deciduos"></div>
                        </section>
                        <section class="odontograma-tipo supranumerario-tipo">
                            <h6>SUPRANUMERÁRIO</h6>
                            <div class="supranumerarios-grade">
                                <div class="sup-campo"><label for="sup_q1">SUPERIOR DIREITO</label><input type="number" min="0" max="99" class="form-control supranumerario" id="sup_q1" data-quadrante="1" value="0" aria-label="Quantidade superior direito"></div>
                                <div class="sup-campo"><label for="sup_q2">SUPERIOR ESQUERDO</label><input type="number" min="0" max="99" class="form-control supranumerario" id="sup_q2" data-quadrante="2" value="0" aria-label="Quantidade superior esquerdo"></div>
                                <div class="sup-campo"><label for="sup_q4">INFERIOR DIREITO</label><input type="number" min="0" max="99" class="form-control supranumerario" id="sup_q4" data-quadrante="4" value="0" aria-label="Quantidade inferior direito"></div>
                                <div class="sup-campo"><label for="sup_q3">INFERIOR ESQUERDO</label><input type="number" min="0" max="99" class="form-control supranumerario" id="sup_q3" data-quadrante="3" value="0" aria-label="Quantidade inferior esquerdo"></div>
                            </div>
                        </section>
                        <div class="odontograma-resumo"><strong>Dentes selecionados:</strong> <span id="resumoDentes">Nenhum dente selecionado</span></div>
                    </div>
                    <input type="hidden" name="dentes_extraidos" id="dentes_extraidos" value="{{ old('dentes_extraidos', $bancoDente->dentes_extraidos) }}" required>
                    @error('dentes_extraidos')
                        <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>
                {{-- OBSERVAÇÕES --}}

                <div class="form-group">

                    <label for="observacoes" style="font-size: 12px; font-weight: 600; color: #334155;">

                        Observação

                    </label>

                    <textarea name="observacoes"

                              id="observacoes"

                              rows="3"

                              class="form-control @error('observacoes') is-invalid @enderror"

                              placeholder="Informe alguma observação, se necessário."

                              style="font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">{{ old('observacoes', $bancoDente->observacoes) }}</textarea>

                    @error('observacoes')

                        <div class="invalid-feedback" style="font-size: 11px;">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

            </div>

            <div class="card-footer d-flex justify-content-end flex-wrap bg-white" style="border-top: 1px solid #dbe4ee; padding: 12px 16px;">

                <a href="{{ route('banco-dentes.index') }}"

                   class="btn btn-secondary mr-2 mb-2" style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">

                    <i class="fas fa-times mr-1"></i>

                    Cancelar

                </a>

                <button type="submit"

                        class="btn btn-primary mb-2"

                        id="btnSalvar"

                        style="font-size: 12px; height: 36px; border-radius: 6px; background-color: #0d6efd; border-color: #0d6efd; display: inline-flex; align-items: center;">

                    <i class="fas fa-save mr-1"></i>

                    Salvar Alterações

                </button>

            </div>

        </div>

    </form>

@stop

@section('css')

<style>

    .lista-pacientes-banco-dentes {

        position: absolute;

        z-index: 99999;

        left: 0;

        right: 0;

        background: #fff;

        border: 1px solid #dbe4ee;

        border-radius: 0 0 6px 6px;

        max-height: 300px;

        overflow-y: auto;

        box-shadow: 0 4px 12px rgba(0,0,0,.1);

    }

    .item-paciente-banco-dentes {

        padding: 8px 12px;

        cursor: pointer;

        border-bottom: 1px solid #f1f5f9;

        background: #fff;

        font-size: 12px;

    }

    .item-paciente-banco-dentes:hover {

        background: #f8fafc;

    }

    .item-paciente-banco-dentes:last-child {

        border-bottom: none;

    }

    .ui-autocomplete {

        z-index: 99999 !important;

        max-height: 300px;

        overflow-y: auto;

        overflow-x: hidden;

    }

    @media (max-width: 767.98px) {

        .card-body {

            padding: 0.85rem;

        }

    }


    .odontograma-cabecalho{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;background:#fff;border:1px solid #dbe4ee;border-radius:8px 8px 0 0;padding:10px 14px}
    .odontograma-titulo{display:flex;align-items:center;gap:12px;color:#0f172a}
    .odontograma-titulo>i{font-size:25px;color:#087bfa}
    .odontograma-titulo strong{display:block;font-size:16px;font-weight:700}
    .odontograma-titulo small{display:block;color:#64748b;font-size:11.5px;margin-top:2px}
    .odontograma-legenda{display:flex;align-items:center;gap:14px;flex-wrap:wrap;font-size:10.5px;color:#334155}
    .legenda-quadrado{display:inline-block;width:15px;height:18px;border:1px solid #94a3b8;border-radius:3px;background:#fff;vertical-align:middle;margin-right:5px}
    .legenda-quadrado.dente-azul{background:#087bfa;border-color:#087bfa}
    .legenda-quadrado.supra-vermelho{background:#fff5f5;border-color:#ef4444}
    .odontograma-wrap{background:#fff;border:1px solid #dbe4ee;border-top:0;border-radius:0 0 8px 8px;padding:10px 12px}
    .odontograma-tipo{margin-bottom:8px;border:1px solid #dbe4ee;border-radius:7px;overflow:hidden}
    .odontograma-tipo h6{font-size:12px;font-weight:800;margin:0;padding:7px 10px;text-align:center;color:#0f172a}
    .odontograma-tipo.permanente h6{background:#e0f2fe;color:#123c91;border-bottom:1px solid #bae6fd}
    .odontograma-tipo.deciduo h6{background:#dcfce7;color:#14532d;border-bottom:1px solid #bbf7d0}
    .odontograma-tipo.supranumerario-tipo h6{background:#fef3c7;color:#713f12;border-bottom:1px solid #fde68a}
    .odontograma-quadrantes{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);column-gap:28px;row-gap:8px;padding:10px 12px}
    .odontograma-quadrante{min-width:0;padding:0;position:relative}
    .odontograma-quadrante:nth-child(2),.odontograma-quadrante:nth-child(4){border-left:1px solid #cbd5e1;padding-left:28px}
    .odontograma-dentes{display:flex;justify-content:stretch;gap:0;width:100%}
    .dente-btn{position:relative;display:flex;flex:1 1 0;align-items:center;justify-content:center;min-width:0;height:35px;padding:0 1px;border:1px solid #94a3b8;border-right:0;border-radius:0;background:#fff;color:#0f172a;cursor:pointer;font-size:11px;font-weight:600;line-height:1}
    .dente-btn:last-child{border-right:1px solid #94a3b8}
    .dente-btn:hover{background:#eff6ff;color:#1d4ed8}
    .dente-btn.selecionado{background:#087bfa;color:#fff;border-color:#087bfa;font-weight:800;box-shadow:inset 0 0 0 1px #087bfa;z-index:1}
    #deciduos .dente-btn.selecionado{background:#16a34a;border-color:#16a34a;box-shadow:inset 0 0 0 1px #16a34a}
    .supranumerarios-grade{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));padding:10px 12px;gap:14px}
    .sup-campo{min-width:0;padding-right:12px;border-right:1px solid #dbe4ee}
    .sup-campo:last-child{border-right:0;padding-right:0}
    .sup-campo label{display:block;font-size:10.5px;font-weight:700;color:#334155;margin-bottom:5px}
    .supranumerario{height:34px;font-size:12px;border-color:#cbd5e1;border-radius:5px;min-width:0}
    .odontograma-resumo{margin-top:10px;padding:10px 12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:6px;color:#1e3a8a;font-size:12px;overflow-wrap:anywhere}
    @media(max-width:767.98px){.odontograma-cabecalho{align-items:flex-start}.odontograma-quadrantes{column-gap:10px;padding:8px 6px}.odontograma-quadrante:nth-child(2),.odontograma-quadrante:nth-child(4){padding-left:10px}.dente-btn{height:32px;font-size:9px}.supranumerarios-grade{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.sup-campo:nth-child(2){border-right:0}.sup-campo:nth-child(3){border-right:1px solid #dbe4ee}.odontograma-legenda{gap:8px}}

</style>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).ready(function () {

    var dentesPermanentes = {
        1: [18,17,16,15,14,13,12,11],
        2: [21,22,23,24,25,26,27,28],
        3: [38,37,36,35,34,33,32,31],
        4: [48,47,46,45,44,43,42,41]
    };
    var dentesDeciduos = {
        1: [55,54,53,52,51],
        2: [61,62,63,64,65],
        3: [75,74,73,72,71],
        4: [81,82,83,84,85]
    };
    var selecionados = { permanentes: [], deciduos: [] };

    function renderizarGrupo(seletor, dados, tipo) {
        var destino = $(seletor).empty();
        var ordemQuadrantes = [1, 2, 4, 3];
        $.each(ordemQuadrantes, function (_, quadrante) {
            var dentes = dados[quadrante];
            if (!dentes) return;
            var caixa = $('<div class="odontograma-quadrante"></div>');
            caixa.attr('data-quadrante', quadrante);
            var linha = $('<div class="odontograma-dentes"></div>');
            $.each(dentes, function (_, numero) {
                var botao = $('<button type="button" class="dente-btn" aria-pressed="false"></button>')
                    .attr('data-tipo', tipo).attr('data-dente', numero).attr('title', 'Dente ' + numero).text(numero);
                linha.append(botao);
            });
            caixa.append(linha);
            destino.append(caixa);
        });
    }

    function atualizarResumo() {
        var valores = [];
        if (selecionados.permanentes.length) valores.push('Permanentes: ' + selecionados.permanentes.slice().sort(function(a,b){return a-b;}).join(', '));
        if (selecionados.deciduos.length) valores.push('Decíduos: ' + selecionados.deciduos.slice().sort(function(a,b){return a-b;}).join(', '));
        var supras = [];
        $('.supranumerario').each(function () {
            var n = parseInt($(this).val(), 10) || 0;
            if (n > 0) supras.push('Q' + $(this).data('quadrante') + '=' + n);
        });
        if (supras.length) valores.push('Supranumerários: ' + supras.join(', '));
        $('#dentes_extraidos').val(valores.join(' | '));
        $('#resumoDentes').text(valores.length ? valores.join(' | ') : 'Nenhum dente selecionado');
    }

    function carregarValor(valor) {
        valor = (valor || '').toString();
        var permanenteMatch = valor.match(/Permanentes:\s*([^|]*)/i);
        var deciduoMatch = valor.match(/Decíduos:\s*([^|]*)/i);
        if (permanenteMatch || deciduoMatch || /Supranumerários:/i.test(valor)) {
            if (permanenteMatch) selecionados.permanentes = permanenteMatch[1].split(',').map(function(v){return parseInt($.trim(v),10);}).filter(Boolean);
            if (deciduoMatch) selecionados.deciduos = deciduoMatch[1].split(',').map(function(v){return parseInt($.trim(v),10);}).filter(Boolean);
            var supMatch = valor.match(/Supranumerários:\s*([^|]*)/i);
            if (supMatch) supMatch[1].split(',').forEach(function(item) {
                var m = item.match(/Q([1-4])\s*=\s*(\d+)/i);
                if (m) $('#sup_q' + m[1]).val(m[2]);
            });
        } else {
            // Compatibilidade com registros antigos que continham apenas números de dentes.
            var numeros = valor.match(/\b[1-8][1-8]\b/g) || [];
            numeros.forEach(function(n) {
                n = parseInt(n, 10);
                if (n >= 11 && n <= 48) selecionados.permanentes.push(n);
                if (n >= 51 && n <= 85) selecionados.deciduos.push(n);
            });
        }
        $('.dente-btn').each(function() {
            var $btn = $(this), n = parseInt($btn.data('dente'), 10), tipo = $btn.data('tipo');
            if (selecionados[tipo].indexOf(n) !== -1) $btn.addClass('selecionado').attr('aria-pressed', 'true');
        });
        atualizarResumo();
    }

    renderizarGrupo('#permanentes', dentesPermanentes, 'permanentes');
    renderizarGrupo('#deciduos', dentesDeciduos, 'deciduos');
    carregarValor($('#dentes_extraidos').val());

    $(document).on('click', '.dente-btn', function() {
        var $btn = $(this), tipo = $btn.data('tipo'), n = parseInt($btn.data('dente'), 10), lista = selecionados[tipo], pos = lista.indexOf(n);
        if (pos === -1) { lista.push(n); $btn.addClass('selecionado').attr('aria-pressed', 'true'); }
        else { lista.splice(pos, 1); $btn.removeClass('selecionado').attr('aria-pressed', 'false'); }
        atualizarResumo();
    });
    $(document).on('input change', '.supranumerario', atualizarResumo);
    $('#formBancoDente').on('submit', function(e) {
        atualizarResumo();

        if (!$.trim($('#dentes_extraidos').val())) {
            e.preventDefault();

            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Selecione os dentes',
                    text: 'Marque ao menos um dente ou informe a quantidade de supranumerários.'
                });
            } else {
                alert('Marque ao menos um dente ou informe a quantidade de supranumerários.');
            }
        }
    });


    var timerBuscaPaciente = null;

    $('#buscar_paciente').on('keyup', function () {

        var campo = $(this);

        var termo = $.trim(campo.val());

        $('#idpaciente').val('');

        $('#dadosPaciente').hide();

        $('#pacienteNaoEncontrado').hide();

        $('#erroPaciente').hide();

        $('.lista-pacientes-banco-dentes').remove();

        clearTimeout(timerBuscaPaciente);

        if (termo.length < 2) {

            return;

        }

        timerBuscaPaciente = setTimeout(function () {

            $.ajax({

                url: "{{ route('banco-dentes.buscar-paciente') }}",

                method: "GET",

                dataType: "json",

                data: {

                    term: termo

                },

                success: function (data) {

                    $('.lista-pacientes-banco-dentes').remove();

                    if (!Array.isArray(data) || data.length === 0) {

                        $('#pacienteNaoEncontrado').show();

                        return;

                    }

                    var lista = $(

                        '<div class="lista-pacientes-banco-dentes"></div>'

                    );

                    $.each(data, function (index, item) {

                        var nome = item.paciente || '';

                        var cpf = item.cpf || '';

                        var sus = item.cartaosus || '';

                        var itemLista = $(

                            '<div class="item-paciente-banco-dentes">' +

                                '<div class="font-weight-bold nome-paciente" style="color: #1e293b;"></div>' +

                                '<small class="text-muted dados-paciente" style="font-size: 11px; color: #64748b;"></small>' +

                            '</div>'

                        );

                        itemLista

                            .find('.nome-paciente')

                            .text(nome);

                        itemLista

                            .find('.dados-paciente')

                            .text(

                                'CPF: ' + (cpf || '-') +

                                ' | Cartão SUS: ' + (sus || '-')

                            );

                        itemLista.on('click', function () {

                            $('#buscar_paciente').val(nome);

                            $('#idpaciente')

                                .val(item.idpaciente);

                            $('#paciente_nome')

                                .text(nome || '-');

                            $('#paciente_nascimento')

                                .text(

                                    formatarData(

                                        item.datanascimento

                                    )

                                );

                            $('#paciente_cpf')

                                .text(cpf || '-');

                            $('#dadosPaciente').show();

                            $('#pacienteNaoEncontrado').hide();

                            $('#erroPaciente').hide();

                            lista.remove();

                        });

                        lista.append(itemLista);

                    });

                    $('#buscar_paciente')

                        .closest('.form-group')

                        .append(lista);

                },

                error: function (xhr) {

                    console.error(

                        'Erro na consulta de pacientes:',

                        xhr.status,

                        xhr.responseText

                    );

                    $('.lista-pacientes-banco-dentes').remove();

                    $('#idpaciente').val('');

                    $('#dadosPaciente').hide();

                    $('#pacienteNaoEncontrado').hide();

                    $('#erroPaciente')

                        .html(

                            '<i class="fas fa-exclamation-triangle mr-1"></i>' +

                            'Não foi possível realizar a consulta do paciente.'

                        )

                        .show();

                }

            });

        }, 300);

    });

    $(document).on('mousedown', function (event) {

        if (

            !$(event.target).closest(

                '#buscar_paciente, .lista-pacientes-banco-dentes'

            ).length

        ) {

            $('.lista-pacientes-banco-dentes').remove();

        }

    });

    $('#buscar_paciente').on('input', function () {

        $('#idpaciente').val('');

        $('#dadosPaciente').hide();

        $('#pacienteNaoEncontrado').hide();

        $('#erroPaciente').hide();

    });

    function formatarData(data) {

        if (!data) {

            return '-';

        }

        var partes = String(data).substring(0, 10).split('-');

        if (partes.length !== 3) {

            return data;

        }

        return partes[2] + '/' +

               partes[1] + '/' +

               partes[0];

    }

    $('#formBancoDente').on('submit', function (event) {

        if (!$('#idpaciente').val()) {

            event.preventDefault();

            $('#erroPaciente')

                .html(

                    '<i class="fas fa-exclamation-triangle mr-1"></i>' +

                    'Selecione um paciente antes de salvar o registro.'

                )

                .show();

            $('#buscar_paciente').focus();

            return false;

        }

        if (!$('#tcle_pep').is(':checked')) {

            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'TCLE obrigatório',
                text: 'Marque “TCLE registrado” para salvar o registro.',
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Entendi'
            });

            $('#tcle_pep').focus();

            return false;

        }

        event.preventDefault();

        Swal.fire({

            title: 'Confirmar Registro',

            text: 'Deseja salvar o registro do dente extraído?',

            icon: 'question',

            showCancelButton: true,

            confirmButtonColor: '#0d6efd',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Sim, salvar!',

            cancelButtonText: 'Cancelar',

            allowOutsideClick: false,

            allowEscapeKey: false

        }).then((result) => {

            if (result.isConfirmed) {

                Swal.fire({

                    title: 'Salvando...',

                    text: 'Por favor, aguarde enquanto o registro é salvo.',

                    icon: 'info',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });

                $('#btnSalvar').prop('disabled', true);

                document.getElementById('formBancoDente').submit();

            }

        });

        return false;

    });

});

</script>

@stop
