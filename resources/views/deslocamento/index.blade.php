@extends('adminlte::page')

@section('title', 'Deslocamentos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap deslocamento-heading">
        <div class="d-flex align-items-center">
            <div class="deslocamento-heading-icon"><i class="fas fa-route"></i></div>
            <div>
                <h1>Deslocamentos</h1>
                <p>Consulta e gerenciamento dos deslocamentos registrados no SIS20</p>
            </div>
        </div>
        <div class="deslocamento-heading-actions">
            <a href="{{ route('deslocamentos.relatorios') }}" class="btn btn-outline-success">
                <i class="fas fa-file-excel mr-1"></i> Relatórios
            </a>
            <button type="button" class="btn btn-primary" id="btnNovoDeslocamento">
                <i class="fas fa-plus mr-1"></i> Novo deslocamento
            </button>
        </div>
    </div>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show compact-alert">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show compact-alert">
        <strong>Verifique os dados informados:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<div class="card filter-panel">
    <div class="card-body">
        <form method="GET" action="{{ route('deslocamentos.index') }}" id="formFiltros">
            <input type="hidden" name="buscar" value="1">
            <div class="filter-grid">
                <div class="filter-search">
                    <label for="busca"><i class="fas fa-search mr-1"></i> PESQUISAR</label>
                    <input type="text" name="busca" id="busca" class="form-control"
                           value="{{ $busca ?? '' }}" placeholder="Colaborador, unidade ou nº chamado">
                </div>
                <div>
                    <label for="data_inicio">DATA INICIAL <span class="text-danger">*</span></label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control"
                           value="{{ $dataInicio ?? '' }}" required>
                </div>
                <div>
                    <label for="data_fim">DATA FINAL <span class="text-danger">*</span></label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control"
                           value="{{ $dataFim ?? '' }}" required>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i> Buscar</button>
                    <a href="{{ route('deslocamentos.index') }}" class="btn btn-light"><i class="fas fa-eraser mr-1"></i> Limpar</a>
                </div>
            </div>
            <div class="filter-footer">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="exibir_apagados"
                           name="exibir_apagados" value="1" {{ !empty($exibirApagados) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="exibir_apagados">Exibir registros apagados</label>
                </div>
                <span><i class="far fa-calendar-alt mr-1"></i> Período máximo: 3 meses</span>
            </div>
        </form>
    </div>
</div>

<div class="card results-panel">
    <div class="card-header">
        <div class="results-heading">
            <span class="results-icon"><i class="fas fa-list-ul"></i></span>
            <div><h3>Todos os deslocamentos</h3><small>Registros de todas as unidades</small></div>
        </div>
        <span class="results-count">{{ $registros->total() }} registro(s)</span>
    </div>
    <div class="card-body p-0">
        @if(!$buscou)
            <div class="empty-state">
                <span class="empty-icon"><i class="fas fa-calendar-alt"></i></span>
                <strong>Consulte os deslocamentos</strong>
                <p>Informe a data inicial e final para visualizar os registros.</p>
            </div>
        @elseif($registros->count())
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th>Data / Hora</th><th>Colaborador</th><th>Origem</th><th>Destino</th>
                        <th>Tipo</th><th>Nº Chamado</th><th class="text-center" style="width:110px">Ações</th>
                    </tr></thead>
                    <tbody>
                    @foreach($registros as $registro)
                        @php
                            $podeGerenciar = (int) $registro->usuario_id === (int) auth()->id()
                                && auth()->user()
                                && (int) $registro->id_colab === (int) auth()->user()->id_colab;
                        @endphp
                        <tr>
                            <td class="text-nowrap"><strong>{{ $registro->saida_em?->format('d/m/Y') ?? '—' }}</strong>
                                <small class="d-block">{{ $registro->saida_em?->format('H:i') ?? '' }}</small></td>
                            <td><strong>{{ $registro->colaborador?->nome ?? 'Colaborador não identificado' }}</strong>
                                @if(method_exists($registro, 'trashed') && $registro->trashed()) <span class="badge badge-danger ml-1">Apagado</span> @endif
                                @if($podeGerenciar && !$registro->trashed()) <span class="badge badge-primary ml-1">Meu registro</span> @endif
                            </td>
                            <td>{{ $registro->unidadeOrigem?->unidade ?? '—' }}</td>
                            <td>{{ $registro->unidadeDestino?->unidade ?? '—' }}</td>
                            <td>{{ $registro->tipo_deslocamento }}</td>
                            <td>{{ $registro->numero_chamado ?: '—' }}</td>
                            <td class="text-center">
                                <div class="dropdown dropup">
                                    <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h mr-1"></i> Ações
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <button type="button" class="dropdown-item btnVerDetalhes"
                                            data-id="{{ $registro->id }}"
                                            data-colaborador="{{ $registro->colaborador?->nome ?? 'Não identificado' }}"
                                            data-origem="{{ $registro->unidadeOrigem?->unidade ?? '—' }}"
                                            data-destino="{{ $registro->unidadeDestino?->unidade ?? '—' }}"
                                            data-tipo="{{ $registro->tipo_deslocamento }}"
                                            data-chamado="{{ $registro->numero_chamado ?? '—' }}"
                                            data-saida="{{ $registro->saida_em?->format('d/m/Y H:i') ?? '—' }}"
                                            data-motivo="{{ $registro->motivo }}">
                                            <i class="fas fa-eye mr-2 text-info"></i>Visualizar
                                        </button>
                                        <button type="button" class="dropdown-item" data-toggle="collapse" data-target="#historico{{ $registro->id }}">
                                            <i class="fas fa-history mr-2 text-secondary"></i>Histórico
                                        </button>
                                        @if($podeGerenciar && !$registro->trashed())
                                            <div class="dropdown-divider"></div>
                                            <button type="button" class="dropdown-item btnEditar" data-id="{{ $registro->id }}">
                                                <i class="fas fa-edit mr-2 text-primary"></i>Editar
                                            </button>
                                            <form method="POST" action="{{ route('deslocamentos.destroy', $registro->id) }}" class="formExcluir">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger"><i class="fas fa-trash mr-2"></i>Excluir</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="historico-row"><td colspan="7" class="p-0 border-0">
                            <div class="collapse" id="historico{{ $registro->id }}">
                                <div class="historico-box">
                                    <h6><i class="fas fa-history mr-1"></i> Histórico #{{ $registro->id }}</h6>
                                    @forelse($registro->historicos as $historico)
                                        <div class="historico-item">
                                            <div class="d-flex justify-content-between flex-wrap">
                                                <strong>{{ ucfirst($historico->acao) }}</strong>
                                                <small>{{ $historico->created_at?->format('d/m/Y H:i') }}</small>
                                            </div>
                                            <div class="mt-1">{{ $historico->descricao }}</div>
                                            <small>Por: {{ $historico->usuario?->name ?? 'Usuário não identificado' }}</small>
                                        </div>
                                    @empty
                                        <span class="text-muted small">Nenhum histórico registrado.</span>
                                    @endforelse
                                </div>
                            </div>
                        </td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <span class="empty-icon"><i class="fas fa-route"></i></span>
                <strong>Nenhum deslocamento encontrado</strong>
                <p>Não há registros para os filtros informados.</p>
            </div>
        @endif
    </div>
    @if($registros->hasPages())
        <div class="card-footer">{{ $registros->links() }}</div>
    @endif
</div>

<div class="card form-panel mt-3" id="cardFormulario" style="display:none;">
    <div class="card-header">
        <div class="results-heading">
            <span class="results-icon form-icon"><i class="fas fa-plus"></i></span>
            <div><h3 id="tituloFormulario">Novo deslocamento</h3><small>Preencha os dados para registrar a movimentação</small></div>
        </div>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" id="btnFecharFormulario" title="Fechar"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <form method="POST" action="{{ route('deslocamentos.store') }}" id="formDeslocamento">
        @csrf
        <div class="card-body">
            @if(!$colaborador)
                <div class="alert alert-warning mb-0">Seu usuário não possui colaborador vinculado. Não é possível cadastrar deslocamentos.</div>
            @else
                <div class="collaborator-strip"><i class="fas fa-user-circle"></i><span>Colaborador</span><strong>{{ $colaborador->nome }}</strong></div>
                <div class="form-section-title"><i class="fas fa-map-marker-alt mr-1"></i> Trajeto</div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group">
                        <label>Origem – Serviço/Unidade <span class="text-danger">*</span></label>
                        <div class="autocomplete-wrapper">
                            <input type="text" id="origemBusca" class="form-control" placeholder="Digite o nome da unidade..." autocomplete="off">
                            <input type="hidden" name="unidade_origem_id" id="origemId">
                            <div class="autocomplete-results" id="origemResultados"></div>
                        </div>
                    </div></div>
                    <div class="col-md-6"><div class="form-group">
                        <label>Destino – Serviço/Unidade <span class="text-danger">*</span></label>
                        <div class="autocomplete-wrapper">
                            <input type="text" id="destinoBusca" class="form-control" placeholder="Digite o nome da unidade..." autocomplete="off">
                            <input type="hidden" name="unidade_destino_id" id="destinoId">
                            <div class="autocomplete-results" id="destinoResultados"></div>
                        </div>
                    </div></div>
                </div>
                <div class="form-section-title mt-1"><i class="fas fa-clipboard-list mr-1"></i> Dados do deslocamento</div>
                <div class="row">
                    <div class="col-md-4"><div class="form-group">
                        <label>Tipo de deslocamento <span class="text-danger">*</span></label>
                        <select name="tipo_deslocamento" id="tipo_deslocamento" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach($tiposDeslocamento as $tipo)<option value="{{ $tipo }}">{{ $tipo }}</option>@endforeach
                        </select>
                    </div></div>
                    <div class="col-md-4"><div class="form-group">
                        <label>Número do Chamado</label>
                        <input type="text" name="numero_chamado" id="numero_chamado" class="form-control" maxlength="100">
                    </div></div>
                    <div class="col-md-4"><div class="form-group">
                        <label>Data e hora da saída <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="saida_em" id="saida_em" class="form-control" max="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div></div>
                    <div class="col-12"><div class="form-group mb-0">
                        <label>Motivo do deslocamento <span class="text-danger">*</span></label>
                        <textarea name="motivo" id="motivo" class="form-control" rows="3" maxlength="5000" required></textarea>
                    </div></div>
                </div>
            @endif
        </div>
        @if($colaborador)
            <div class="card-footer d-flex justify-content-end">
                <button type="button" class="btn btn-light mr-2" id="btnCancelarFormulario">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="btnSalvar"><i class="fas fa-save mr-1"></i> Registrar deslocamento</button>
            </div>
        @endif
    </form>
</div>

{{-- MODAL DE VISUALIZAÇÃO --}}
<div class="modal fade" id="modalDetalhes" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-route mr-2"></i>Detalhes do deslocamento</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Colaborador</dt><dd class="col-sm-9" id="detColaborador"></dd>
                    <dt class="col-sm-3">Saída</dt><dd class="col-sm-9" id="detSaida"></dd>
                    <dt class="col-sm-3">Origem</dt><dd class="col-sm-9" id="detOrigem"></dd>
                    <dt class="col-sm-3">Destino</dt><dd class="col-sm-9" id="detDestino"></dd>
                    <dt class="col-sm-3">Tipo</dt><dd class="col-sm-9" id="detTipo"></dd>
                    <dt class="col-sm-3">Chamado</dt><dd class="col-sm-9" id="detChamado"></dd>
                    <dt class="col-sm-3">Motivo</dt><dd class="col-sm-9" id="detMotivo" style="white-space:pre-wrap;"></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
.content-header{padding:10px 0 5px!important}.content{padding-top:4px!important}
.deslocamento-heading{gap:12px;margin-bottom:13px}.deslocamento-heading h1{margin:0;color:#26364a;font-size:21px;font-weight:700;letter-spacing:-.35px}
.deslocamento-heading p{margin:3px 0 0;color:#8290a1;font-size:11px}
.deslocamento-heading-icon{display:flex;align-items:center;justify-content:center;width:42px;height:42px;margin-right:12px;border-radius:10px;background:#f0eafb;color:#7045b8;font-size:19px}
.deslocamento-heading-actions{display:flex;align-items:center;gap:8px}.deslocamento-heading-actions .btn{padding:8px 13px;border-radius:6px;font-size:11px;font-weight:700}.deslocamento-heading-actions .btn-outline-success{border-color:#c9dfd2;color:#27834b;background:#fff}.deslocamento-heading-actions .btn-outline-success:hover{background:#edf8f0;border-color:#a8d0b6;color:#206c3d}
.filter-panel,.results-panel,.form-panel{border:1px solid #e4eaf1;border-radius:8px;box-shadow:0 2px 8px rgba(31,45,61,.045);background:#fff}
.filter-panel{border-top:3px solid #1680df}.filter-panel .card-body{padding:12px 14px 9px}
.filter-grid{display:grid;grid-template-columns:minmax(220px,2fr) minmax(145px,1fr) minmax(145px,1fr) minmax(190px,1.25fr);gap:10px;align-items:end}
.filter-grid label{display:block;margin-bottom:5px;color:#69788b;font-size:9px;font-weight:800;letter-spacing:.45px}
.filter-grid .form-control{height:34px;border:1px solid #dfe5ed;border-radius:5px;background:#fbfcfe;font-size:11px;box-shadow:none}
.filter-grid .form-control:focus{border-color:#80b9f1;background:#fff;box-shadow:0 0 0 2px rgba(0,123,255,.08)}
.filter-actions{display:flex;gap:7px}.filter-actions .btn{flex:1;height:34px;padding:6px 8px;border-radius:5px;font-size:10px;font-weight:700;white-space:nowrap}
.filter-footer{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:9px;padding-top:8px;border-top:1px solid #f0f2f5}
.filter-footer .custom-control-label{color:#627187;font-size:10px;font-weight:600}.filter-footer>span{color:#8995a4;font-size:10px}
.results-panel{margin-bottom:0}.results-panel>.card-header,.form-panel>.card-header{display:flex;align-items:center;justify-content:space-between;padding:9px 13px;border-bottom:1px solid #edf1f5;background:#fff;border-radius:8px 8px 0 0}
.results-heading{display:flex;align-items:center;gap:9px}.results-icon{display:flex;align-items:center;justify-content:center;width:31px;height:31px;border-radius:8px;background:#edf4fb;color:#347ab8;font-size:13px}
.results-heading h3{margin:0;color:#34445a;font-size:12px;font-weight:700}.results-heading small{display:block;margin-top:2px;color:#8b97a6;font-size:9px}
.results-count{padding:4px 8px;border-radius:20px;background:#f0f3f7;color:#65758a;font-size:9px;font-weight:700}
.table{margin:0}.table thead th{padding:9px 10px;border-top:0;border-bottom:1px solid #e8edf3;background:#f7f9fc;color:#758398;font-size:9px;font-weight:800;letter-spacing:.35px;text-transform:uppercase;white-space:nowrap}
.table tbody td{padding:9px 10px;border-top:1px solid #f0f3f6;color:#4b5a6e;font-size:10.5px;vertical-align:middle}.table tbody tr:hover{background:#f8fbff}
.table td strong{color:#34445a;font-weight:700}.table td small{color:#8995a4;font-size:9px}.table .badge{padding:4px 6px;border-radius:12px;font-size:8px}
.table .btn-sm{padding:4px 7px;border-radius:5px;font-size:9px}
.dropdown-menu{min-width:165px;padding:5px;border:1px solid #e4eaf1;border-radius:7px;box-shadow:0 7px 18px rgba(30,45,65,.13);font-size:11px;z-index:1055}
.dropdown-item{padding:7px 10px;border-radius:4px}.formExcluir{margin:0}.formExcluir button{width:100%;text-align:left;border:0;background:transparent}
.empty-state{display:flex;min-height:135px;flex-direction:column;align-items:center;justify-content:center;padding:20px 12px;text-align:center}
.empty-icon{display:flex;align-items:center;justify-content:center;width:38px;height:38px;margin-bottom:8px;border-radius:11px;background:#f1f5f9;color:#8797aa;font-size:15px}
.empty-state strong{color:#43546a;font-size:11px}.empty-state p{margin:4px 0 0;color:#8a96a5;font-size:10px}
.form-panel{border-top:3px solid #1680df}.form-panel .card-body{padding:13px 14px}
.form-icon{background:#eaf3ff;color:#1674cb}
.collaborator-strip{display:flex;align-items:center;gap:8px;margin-bottom:14px;padding:9px 11px;border:1px solid #e6edf5;border-radius:6px;background:#f8fafd;color:#64748b;font-size:10px}
.collaborator-strip i{color:#2582d5;font-size:15px}.collaborator-strip strong{color:#34445a;font-size:11px}
.form-section-title{margin:0 0 10px;padding-bottom:6px;border-bottom:1px solid #edf1f5;color:#52647b;font-size:10px;font-weight:800;letter-spacing:.35px;text-transform:uppercase}
.form-panel label{margin-bottom:4px;color:#64748b;font-size:10px;font-weight:700}
.form-panel .form-group{margin-bottom:10px}.form-panel .form-control{height:35px;border:1px solid #dfe5ed;border-radius:5px;background:#fbfcfe;color:#35445a;font-size:11px;box-shadow:none}
.form-panel textarea.form-control{height:auto;min-height:70px}.form-panel .form-control:focus{border-color:#80b9f1;background:#fff;box-shadow:0 0 0 2px rgba(0,123,255,.08)}
.form-panel .card-footer{padding:9px 14px;border-top:1px solid #edf1f5;background:#fafbfd}.form-panel .card-footer .btn{padding:7px 12px;border-radius:5px;font-size:10px;font-weight:700}
.historico-box{padding:12px 15px;background:#f8fafd;border-top:1px solid #e8edf2}.historico-box h6{margin-bottom:9px;color:#43546a;font-size:11px;font-weight:700}
.historico-item{padding:8px 10px;margin-bottom:6px;border:1px solid #e8edf2;border-left:3px solid #7652c8;border-radius:5px;background:#fff;color:#526176;font-size:10px}
.autocomplete-wrapper{position:relative}.autocomplete-results{display:none;position:absolute;top:100%;left:0;right:0;z-index:1100;max-height:230px;overflow-y:auto;border:1px solid #dfe5ed;border-radius:0 0 6px 6px;background:#fff;box-shadow:0 6px 14px rgba(0,0,0,.12)}
.autocomplete-item{display:block;width:100%;padding:8px 10px;border:0;border-bottom:1px solid #f1f3f6;background:#fff;color:#40516a;text-align:left;font-size:11px;cursor:pointer}.autocomplete-item:hover{background:#f1f6fc;color:#086dcc}.autocomplete-empty{padding:9px 10px;color:#7b8794;font-size:10px}
.compact-alert{padding:8px 12px;font-size:11px}.card-footer{padding:8px 12px}
@media(max-width:900px){.filter-grid{grid-template-columns:1fr 1fr}.filter-search{grid-column:1/-1}.filter-actions{grid-column:1/-1}}
@media(max-width:575px){.deslocamento-heading{align-items:flex-start!important}.deslocamento-heading-actions{width:100%;margin-left:54px;flex-wrap:wrap}.deslocamento-heading-actions .btn{flex:1}.filter-grid{grid-template-columns:1fr}.filter-search,.filter-actions{grid-column:auto}.filter-footer{align-items:flex-start;flex-direction:column}.table{min-width:900px}.table-responsive{overflow-x:auto}}
</style>
@stop

@section('js')
<script>
$(function () {
    $('#formFiltros').on('submit', function (event) {
        const inicio = $('#data_inicio').val();
        const fim = $('#data_fim').val();
        if (!inicio || !fim) return;
        const dataInicio = new Date(inicio + 'T00:00:00');
        const limite = new Date(dataInicio);
        limite.setMonth(limite.getMonth() + 3);
        const dataFim = new Date(fim + 'T00:00:00');
        if (dataFim < dataInicio) {
            event.preventDefault();
            alert('A data final deve ser igual ou posterior à data inicial.');
            return;
        }
        if (dataFim > limite) {
            event.preventDefault();
            alert('O período da consulta não pode ultrapassar 3 meses.');
        }
    });

    const form = $('#formDeslocamento');
    const urlBusca = @json(route('deslocamentos.buscar-unidades'));
    const urlEditar = @json(route('deslocamentos.edit', ['id' => '__ID__']));
    const urlAtualizar = @json(route('deslocamentos.update', ['id' => '__ID__']));
    let timers = {};

    $('#btnNovoDeslocamento').on('click', function () {
        limparFormulario();
        $('#cardFormulario').stop(true, true).slideDown(180);
        $('html, body').animate({scrollTop: $('#cardFormulario').offset().top - 70}, 250);
    });

    function limparFormulario() {
        if (!form.length) return;
        form[0].reset();
        form.attr('action', @json(route('deslocamentos.store')));
        $('#formMethod').remove();
        $('#origemId, #destinoId').val('');
        $('#origemBusca, #destinoBusca').val('');
        $('.autocomplete-results').hide().empty();
        $('#tituloFormulario').html('<i class="fas fa-plus-circle mr-1"></i>Novo deslocamento');
        $('#btnSalvar').html('<i class="fas fa-save mr-1"></i>Registrar deslocamento')
            .removeClass('btn-success').addClass('btn-primary').prop('disabled', false);
    }

    $('#btnFecharFormulario, #btnCancelarFormulario').on('click', function () {
        $('#cardFormulario').slideUp(150);
        limparFormulario();
    });

    function autocomplete(inputId, hiddenId, resultId) {
        const input = $('#' + inputId);
        const hidden = $('#' + hiddenId);
        const results = $('#' + resultId);

        input.on('input', function () {
            const term = input.val().trim();
            hidden.val('');
            clearTimeout(timers[inputId]);

            if (term.length < 2) {
                results.hide().empty();
                return;
            }

            timers[inputId] = setTimeout(function () {
                $.getJSON(urlBusca, {q: term})
                    .done(function (items) {
                        results.empty();
                        if (!items.length) {
                            results.html('<div class="autocomplete-empty">Nenhuma unidade encontrada.</div>').show();
                            return;
                        }

                        items.forEach(function (unit) {
                            $('<button>', {
                                type: 'button',
                                class: 'autocomplete-item',
                                text: unit.text
                            }).on('click', function () {
                                input.val(unit.text);
                                hidden.val(unit.id);
                                results.hide().empty();
                            }).appendTo(results);
                        });
                        results.show();
                    })
                    .fail(function () {
                        results.html('<div class="autocomplete-empty">Erro ao consultar unidades.</div>').show();
                    });
            }, 250);
        });

        input.on('blur', function () {
            setTimeout(function () { results.hide(); }, 180);
        });
    }

    autocomplete('origemBusca', 'origemId', 'origemResultados');
    autocomplete('destinoBusca', 'destinoId', 'destinoResultados');

    $('.btnEditar').on('click', function () {
        const id = $(this).data('id');

        $.getJSON(urlEditar.replace('__ID__', id))
            .done(function (item) {
                limparFormulario();
                form.attr('action', urlAtualizar.replace('__ID__', id));
                $('<input>', {type:'hidden', name:'_method', id:'formMethod', value:'PUT'}).appendTo(form);

                $('#origemId').val(item.unidade_origem_id);
                $('#origemBusca').val(item.unidade_origem || '');
                $('#destinoId').val(item.unidade_destino_id);
                $('#destinoBusca').val(item.unidade_destino || '');
                $('#tipo_deslocamento').val(item.tipo_deslocamento);
                $('#numero_chamado').val(item.numero_chamado || '');
                $('#motivo').val(item.motivo || '');
                $('#saida_em').val(item.saida_em || '');

                $('#tituloFormulario').html('<i class="fas fa-edit mr-1"></i>Editar deslocamento #' + item.id);
                $('#btnSalvar').html('<i class="fas fa-save mr-1"></i>Salvar alterações')
                    .removeClass('btn-primary').addClass('btn-success');

                $('#cardFormulario').stop(true, true).slideDown(180);
                $('html, body').animate({scrollTop: $('#cardFormulario').offset().top - 70}, 250);
            })
            .fail(function (xhr) {
                alert(xhr.status === 404 ? 'Registro não encontrado.' : 'Não foi possível carregar o deslocamento.');
            });
    });

    form.on('submit', function (event) {
        if (!$('#origemId').val() || !$('#destinoId').val()) {
            event.preventDefault();
            alert('Selecione a origem e o destino usando as sugestões.');
            return;
        }

        if ($('#origemId').val() === $('#destinoId').val()) {
            event.preventDefault();
            alert('A origem deve ser diferente do destino.');
            return;
        }

        if ($('#saida_em').val() && new Date($('#saida_em').val()) > new Date()) {
            event.preventDefault();
            alert('A data e hora da saída não podem ser futuras.');
            return;
        }

        $('#btnSalvar').prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin mr-1"></i>Salvando...');
    });

    $('.formExcluir').on('submit', function (event) {
        if (!confirm('Confirma a exclusão deste deslocamento?')) {
            event.preventDefault();
        }
    });

    $('.btnVerDetalhes').on('click', function () {
        const button = $(this);
        $('#detColaborador').text(button.data('colaborador'));
        $('#detSaida').text(button.data('saida'));
        $('#detOrigem').text(button.data('origem'));
        $('#detDestino').text(button.data('destino'));
        $('#detTipo').text(button.data('tipo'));
        $('#detChamado').text(button.data('chamado'));
        $('#detMotivo').text(button.data('motivo'));
        $('#modalDetalhes').modal('show');
    });
});
</script>
@stop
