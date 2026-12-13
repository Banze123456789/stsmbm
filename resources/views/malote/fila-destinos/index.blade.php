@extends('adminlte::page')

@section('title', 'Fila de destinos')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1 class="mb-1"><i class="fas fa-list-alt text-primary mr-2"></i>Fila de destinos</h1>
        <p class="text-muted mb-0">Selecione a unidade para visualizar os protocolos liberados pela CTA.</p>
    </div>
    <div>
        <a href="{{ route('malote.fila-destinos.sede.index') }}" class="btn btn-info btn-sm mr-2">
            <i class="fas fa-file-alt mr-1"></i> Relação de Malotes Enviados para SEDE
        </a>
        <a href="{{ route('malote.central.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Não foi possível realizar a operação.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter mr-1"></i>Selecionar unidade de destino</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('malote.fila-destinos.index') }}" id="form-selecionar-destino">
            <div class="form-row align-items-end">
                <div class="col-md-9">
                    <label for="unidade_destino_id">Unidade de destino</label>
                    <select name="unidade_destino_id" id="unidade_destino_id" class="form-control">
                        <option value="">Selecione uma unidade...</option>
                        @foreach($unidadesDestino as $unidade)
                            <option value="{{ $unidade->idunidade }}"
                                {{ (string) $destinoSelecionadoId === (string) $unidade->idunidade ? 'selected' : '' }}>
                                {{ $unidade->unidade }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">
                        São exibidas somente unidades que possuem protocolos aguardando organização.
                    </small>
                </div>
                <div class="col-md-3 mt-2 mt-md-0">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i> Consultar destino
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if($destinoSelecionadoId)
    @if($protocolosPorDestino->isNotEmpty())
        @foreach($protocolosPorDestino as $destinoId => $protocolos)
            @php
                $unidadeDestino = $protocolos->first()->unidadeDestino;
                $destinoEhSede = mb_strtoupper(trim((string) ($unidadeDestino->unidade ?? ''))) === 'SEDE';
            @endphp

            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-hospital mr-1"></i>
                        {{ $unidadeDestino->unidade ?? 'Unidade não identificada' }}
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">{{ $protocolos->count() }} protocolo(s)</span>
                    </div>
                </div>

                <form method="POST"
                    action="{{ $destinoEhSede ? route('malote.fila-destinos.sede.finalizar') : route('malote.fila-destinos.enviar') }}"
                    class="form-fila-destino"
                    data-destino-sede="{{ $destinoEhSede ? '1' : '0' }}">
                    @csrf
                    <input type="hidden" name="unidade_destino_id" value="{{ $destinoId }}">

                    <div class="card-body">
                        <div class="form-row align-items-end mb-3">
                            <div class="col-md-4">
                                <label>{{ $destinoEhSede ? 'Novo lacre da remessa' : 'Novo número do lacre' }}</label>
                                <input type="text" name="lacre" class="form-control" maxlength="60"
                                    inputmode="numeric" pattern="[0-9]+" placeholder="Informe o lacre" required>
                                <small class="form-text text-muted">Informe somente números. Zeros à esquerda serão preservados.</small>
                            </div>
                            <div class="col-md-8 text-md-right mt-2 mt-md-0">
                                <button type="submit" class="btn {{ $destinoEhSede ? 'btn-primary' : 'btn-success' }} btn-sm">
                                    <i class="fas {{ $destinoEhSede ? 'fa-check-circle' : 'fa-paper-plane' }} mr-1"></i>
                                    {{ $destinoEhSede ? 'Finalizar remessa' : 'Encaminhar selecionados' }}
                                </button>
                            </div>
                        </div>

                        @if($destinoEhSede)
                            <div class="alert alert-info py-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Para a SEDE, a CTA registra a remessa física. Não haverá encaminhamento nem confirmação de recebimento eletrônico no SIS20.
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="40" class="text-center">
                                            <input type="checkbox" class="selecionar-todos" title="Selecionar todos">
                                        </th>
                                        <th>Protocolo</th>
                                        <th>Lacre anterior</th>
                                        <th>Data de envio</th>
                                        <th>Status</th>
                                        <th width="90">Detalhes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($protocolos as $protocolo)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" name="protocolos[]" value="{{ $protocolo->id }}" class="selecionar-protocolo">
                                        </td>
                                        <td><strong>{{ $protocolo->numero_protocolo }}</strong></td>
                                        <td>{{ $protocolo->lacre ?: '-' }}</td>
                                        <td>{{ $protocolo->data_envio ? $protocolo->data_envio->format('d/m/Y H:i') : '-' }}</td>
                                        <td><span class="badge badge-warning">Aguardando organização</span></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-default btn-xs" data-toggle="collapse"
                                                data-target="#detalhes-protocolo-{{ $protocolo->id }}"
                                                aria-expanded="false"
                                                aria-controls="detalhes-protocolo-{{ $protocolo->id }}">
                                                <i class="fas fa-eye"></i> Ver
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="collapse bg-light" id="detalhes-protocolo-{{ $protocolo->id }}">
                                        <td colspan="6" class="p-3">
                                            <div class="font-weight-bold mb-2">
                                                <i class="fas fa-clipboard-list text-primary mr-1"></i>
                                                Conteúdo do protocolo
                                            </div>
                                            @if($protocolo->itens->isNotEmpty())
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered mb-0 bg-white">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th style="width:22%;">Categoria</th>
                                                                <th style="width:28%;">Item</th>
                                                                <th>Descrição / Identificação</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($protocolo->itens as $item)
                                                            <tr>
                                                                <td>{{ data_get($item, 'categoria.nome') ?: 'Não informada' }}</td>
                                                                <td>{{ data_get($item, 'tipoItem.descricao') ?: 'Não informado' }}</td>
                                                                <td>
                                                                    {{ $item->descricao ?: 'Não informada' }}
                                                                    @if($item->observacao_catalogo)
                                                                        <div class="small text-muted mt-1">
                                                                            <strong>Orientação:</strong> {{ $item->observacao_catalogo }}
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <span class="text-muted">Nenhum item cadastrado neste protocolo.</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    @else
        <div class="card card-outline card-secondary">
            <div class="card-body text-center text-muted py-4">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5 class="mb-1">Nenhum protocolo aguardando organização</h5>
                <p class="mb-0">Esta unidade não possui protocolos pendentes neste momento.</p>
            </div>
        </div>
    @endif
@else
    <div class="card card-outline card-secondary">
        <div class="card-body text-center text-muted py-5">
            <i class="fas fa-inbox fa-3x mb-3"></i>
            <h5>Selecione uma unidade de destino</h5>
            <p class="mb-0">Os protocolos serão carregados aqui depois que você escolher o destino.</p>
        </div>
    </div>
@endif
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function () {
    $('#unidade_destino_id').on('change', function () {
        if (this.value) {
            $('#form-selecionar-destino').trigger('submit');
        } else {
            window.location.href = @json(route('malote.fila-destinos.index'));
        }
    });

    $('.selecionar-todos').on('change', function () {
        $(this).closest('form').find('.selecionar-protocolo').prop('checked', this.checked);
    });

    $('.selecionar-protocolo').on('change', function () {
        const form = $(this).closest('form');
        const total = form.find('.selecionar-protocolo').length;
        const marcados = form.find('.selecionar-protocolo:checked').length;
        form.find('.selecionar-todos').prop('checked', total > 0 && total === marcados);
    });

    $('.form-fila-destino').on('submit', function (event) {
        const form = this;
        if (form.dataset.confirmado === 'true') return true;
        event.preventDefault();

        const selecionados = $(form).find('.selecionar-protocolo:checked').length;
        const sede = form.dataset.destinoSede === '1';

        if (!selecionados) {
            Swal.fire({
                icon: 'warning',
                title: 'Nenhum protocolo selecionado',
                text: 'Selecione ao menos um protocolo.',
                confirmButtonText: 'Entendi'
            });
            return;
        }

        Swal.fire({
            icon: 'question',
            title: sede ? 'Finalizar remessa para SEDE?' : 'Confirmar encaminhamento?',
            text: sede
                ? 'Confirma a finalização da remessa física para a SEDE com o lacre informado?'
                : 'Confirma o encaminhamento dos ' + selecionados + ' protocolo(s) selecionados para esta unidade?',
            showCancelButton: true,
            confirmButtonText: sede ? 'Sim, finalizar' : 'Sim, encaminhar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmado = 'true';
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });
});
</script>
@stop
