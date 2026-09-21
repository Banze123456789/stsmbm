@extends('adminlte::page')

@section('title', 'Solicitação de Reserva de Sala')

@section('content_header')
    <h1>
        <i class="fas fa-door-open"></i>
        Solicitação de Reserva de Sala
    </h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Verifique os dados:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Dados da Solicitação</h3>

            <div class="card-tools">
                @if($solicitacao->status === 'pre_solicitada')
                    <span class="badge badge-warning">Pré-solicitada</span>
                @elseif($solicitacao->status === 'agendado')
                    <span class="badge badge-success">Agendada</span>
                @elseif($solicitacao->status === 'cancelada')
                    <span class="badge badge-danger">Cancelada</span>
                @else
                    <span class="badge badge-secondary">{{ $solicitacao->status }}</span>
                @endif
            </div>
        </div>

        <div class="card-body">

            <h5>
                <i class="fas fa-calendar-alt"></i>
                Dados da Reunião
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="data_reuniao">Data da reunião</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="date"
                                   name="data_reuniao"
                                   id="data_reuniao"
                                   class="form-control"
                                   value="{{ old('data_reuniao', optional($solicitacao->data_reuniao)->format('Y-m-d')) }}"
                                   required>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->data_reuniao->format('d/m/Y') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="hora_inicio">Horário inicial</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="time"
                                   name="hora_inicio"
                                   id="hora_inicio"
                                   class="form-control"
                                   min="06:00"
                                   max="20:00"
                                   step="1800"
                                   value="{{ old('hora_inicio', substr($solicitacao->hora_inicio, 0, 5)) }}"
                                   required>
                        @else
                            <div class="form-control bg-light">
                                {{ substr($solicitacao->hora_inicio, 0, 5) }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="hora_fim">Horário final</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="time"
                                   name="hora_fim"
                                   id="hora_fim"
                                   class="form-control"
                                   min="06:00"
                                   max="20:00"
                                   step="1800"
                                   value="{{ old('hora_fim', substr($solicitacao->hora_fim, 0, 5)) }}"
                                   required>
                        @else
                            <div class="form-control bg-light">
                                {{ substr($solicitacao->hora_fim, 0, 5) }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantidade_pessoas">Quantidade de pessoas</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="number"
                                   name="quantidade_pessoas"
                                   id="quantidade_pessoas"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('quantidade_pessoas', $solicitacao->quantidade_pessoas) }}"
                                   required>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->quantidade_pessoas }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="form-group">
                        <label for="responsavel_reuniao">Responsável pela reunião</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="text"
                                   name="responsavel_reuniao"
                                   id="responsavel_reuniao"
                                   class="form-control"
                                   value="{{ old('responsavel_reuniao', $solicitacao->responsavel_reuniao) }}"
                                   required>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->responsavel_reuniao }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <div class="form-group">
                <label for="tema_reuniao">Tema da Reunião / Treinamento</label>

                @if($solicitacao->status === 'pre_solicitada')
                    <textarea name="tema_reuniao"
                              id="tema_reuniao"
                              class="form-control"
                              rows="3"
                              required>{{ old('tema_reuniao', $solicitacao->tema_reuniao) }}</textarea>
                @else
                    <div class="form-control bg-light"
                         style="height:auto; min-height:80px;">
                        {{ $solicitacao->tema_reuniao }}
                    </div>
                @endif
            </div>

            <hr>

            <h5>
                <i class="fas fa-map-marker-alt"></i>
                Local
            </h5>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="local">Local</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <select name="local"
                                    id="local"
                                    class="form-control"
                                    required>

                                <option value="">Selecione</option>

                                <option value="sala_cta"
                                    {{ old('local', $solicitacao->local) === 'sala_cta' ? 'selected' : '' }}>
                                    Sala de Reunião CTA
                                </option>

                                <option value="sala_area_tecnica"
                                    {{ old('local', $solicitacao->local) === 'sala_area_tecnica' ? 'selected' : '' }}>
                                    Sala Área Técnica
                                </option>

                                <option value="externo"
                                    {{ old('local', $solicitacao->local) === 'externo' ? 'selected' : '' }}>
                                    Externo
                                </option>

                            </select>
                        @else
                            <div class="form-control bg-light">

                                @if($solicitacao->local === 'sala_cta')
                                    Sala de Reunião CTA
                                @elseif($solicitacao->local === 'sala_area_tecnica')
                                    Sala Área Técnica
                                @elseif($solicitacao->local === 'externo')
                                    Externo
                                @else
                                    {{ $solicitacao->local }}
                                @endif

                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-6"
                     id="campo_local_externo"
                     style="{{ $solicitacao->local === 'externo' ? '' : 'display:none;' }}">

                    <div class="form-group">
                        <label for="local_externo">Informe o local externo</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <input type="text"
                                   name="local_externo"
                                   id="local_externo"
                                   class="form-control"
                                   value="{{ old('local_externo', $solicitacao->local_externo) }}">
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->local_externo ?: '-' }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <hr>

            <h5>
                <i class="fas fa-coffee"></i>
                Coffee Break
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="cafe">Solicitação de café</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <select name="cafe"
                                    id="cafe"
                                    class="form-control"
                                    required>

                                <option value="sem_cafe"
                                    {{ old('cafe', $solicitacao->cafe) === 'sem_cafe' ? 'selected' : '' }}>
                                    Sem café
                                </option>

                                <option value="so_cafe"
                                    {{ old('cafe', $solicitacao->cafe) === 'so_cafe' ? 'selected' : '' }}>
                                    Só café
                                </option>

                                <option value="cafe_acompanhamento"
                                    {{ old('cafe', $solicitacao->cafe) === 'cafe_acompanhamento' ? 'selected' : '' }}>
                                    Café e acompanhamento
                                </option>

                                <option value="cafe_diferenciado"
                                    {{ old('cafe', $solicitacao->cafe) === 'cafe_diferenciado' ? 'selected' : '' }}>
                                    Café diferenciado
                                </option>

                            </select>
                        @else
                            <div class="form-control bg-light">

                                @if($solicitacao->cafe === 'sem_cafe')
                                    Sem café
                                @elseif($solicitacao->cafe === 'so_cafe')
                                    Só café
                                @elseif($solicitacao->cafe === 'cafe_acompanhamento')
                                    Café e acompanhamento
                                @elseif($solicitacao->cafe === 'cafe_diferenciado')
                                    Café diferenciado
                                @else
                                    {{ $solicitacao->cafe }}
                                @endif

                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="toalha_tnt">Toalha ou TNT</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <select name="toalha_tnt"
                                    id="toalha_tnt"
                                    class="form-control"
                                    required>

                                <option value="0"
                                    {{ old('toalha_tnt', $solicitacao->toalha_tnt ? '1' : '0') == '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                                <option value="1"
                                    {{ old('toalha_tnt', $solicitacao->toalha_tnt ? '1' : '0') == '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                            </select>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->toalha_tnt ? 'Sim' : 'Não' }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="necessario_copa">Necessário copeira?</label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <select name="necessario_copa"
                                    id="necessario_copa"
                                    class="form-control"
                                    required>

                                <option value="0"
                                    {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                                <option value="1"
                                    {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                            </select>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->necessario_copa ? 'Sim' : 'Não' }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <hr>

            <h5>
                <i class="fas fa-bus"></i>
                Transporte
            </h5>

            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="necessario_transporte">
                            Necessário transporte?
                        </label>

                        @if($solicitacao->status === 'pre_solicitada')
                            <select name="necessario_transporte"
                                    id="necessario_transporte"
                                    class="form-control"
                                    required>

                                <option value="0"
                                    {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                                <option value="1"
                                    {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                            </select>
                        @else
                            <div class="form-control bg-light">
                                {{ $solicitacao->necessario_transporte ? 'Sim' : 'Não' }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <div id="dados_transporte"
                 style="{{ $solicitacao->necessario_transporte ? '' : 'display:none;' }}">

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    O transporte desta reserva não possui nenhum vínculo com o módulo
                    <strong>Solicitação de Transporte</strong>.
                </div>

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="hora_saida_transporte">
                                Horário de saída do transporte
                            </label>

                            @if($solicitacao->status === 'pre_solicitada')
                                <input type="time"
                                       name="hora_saida_transporte"
                                       id="hora_saida_transporte"
                                       class="form-control"
                                       min="06:00"
                                       max="20:00"
                                       step="1800"
                                       value="{{ old('hora_saida_transporte', $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '') }}">
                            @else
                                <div class="form-control bg-light">
                                    {{ $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '-' }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="hora_retorno_transporte">
                                Horário de retorno do transporte
                            </label>

                            @if($solicitacao->status === 'pre_solicitada')
                                <input type="time"
                                       name="hora_retorno_transporte"
                                       id="hora_retorno_transporte"
                                       class="form-control"
                                       min="06:00"
                                       max="20:00"
                                       step="1800"
                                       value="{{ old('hora_retorno_transporte', $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '') }}">
                            @else
                                <div class="form-control bg-light">
                                    {{ $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '-' }}
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            @if($solicitacao->status === 'pre_solicitada')

                <hr>

                <h5>
                    <i class="fas fa-comment-alt"></i>
                    Observação para o solicitante
                </h5>

                <div class="form-group mb-0">

                    <textarea name="observacao"
                              id="observacao"
                              class="form-control"
                              rows="4"
                              maxlength="2000"
                              placeholder="Digite uma informação para o solicitante.">{{ old('observacao', $solicitacao->observacao ?? '') }}</textarea>

                    <small class="form-text text-muted">
                        Campo opcional.
                    </small>

                </div>

            @elseif(!empty($solicitacao->observacao))

                <hr>

                <h5>
                    <i class="fas fa-comment-alt"></i>
                    Observação para o solicitante
                </h5>

                <div class="form-control bg-light"
                     style="height:auto; min-height:80px;">
                    {{ $solicitacao->observacao }}
                </div>

            @endif

            @if($solicitacao->status === 'cancelada')

                <hr>

                <h5>
                    <i class="fas fa-ban"></i>
                    Cancelamento
                </h5>

                <div class="form-group">

                    <label>Motivo do cancelamento</label>

                    <div class="form-control bg-light"
                         style="height:auto; min-height:60px;">
                        {{ $solicitacao->motivo_cancelamento ?: '-' }}
                    </div>

                </div>

                @if($solicitacao->data_cancelamento)

                    <div class="form-group">

                        <label>Data do cancelamento</label>

                        <div class="form-control bg-light">
                            {{ $solicitacao->data_cancelamento->format('d/m/Y H:i') }}
                        </div>

                    </div>

                @endif

            @endif

            @if($solicitacao->status === 'agendado')

                <hr>

                <h5>
                    <i class="fas fa-check-circle"></i>
                    Agendamento
                </h5>

                @if($solicitacao->data_agendamento)

                    <div class="form-group mb-0">

                        <label>Data do agendamento</label>

                        <div class="form-control bg-light">
                            {{ $solicitacao->data_agendamento->format('d/m/Y H:i') }}
                        </div>

                    </div>

                @endif

            @endif

        </div>

        <div class="card-footer">

            <a href="{{ route('reserva-salas.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>
                Voltar

            </a>

            @if($solicitacao->status === 'pre_solicitada')

                <form method="POST"
                      action="{{ route('reserva-salas.admin.agendar', $solicitacao->id) }}"
                      class="d-inline">

                    @csrf

                    <input type="hidden"
                           name="data_reuniao"
                           value="{{ old('data_reuniao', optional($solicitacao->data_reuniao)->format('Y-m-d')) }}">

                    <input type="hidden"
                           name="hora_inicio"
                           value="{{ old('hora_inicio', substr($solicitacao->hora_inicio, 0, 5)) }}">

                    <input type="hidden"
                           name="hora_fim"
                           value="{{ old('hora_fim', substr($solicitacao->hora_fim, 0, 5)) }}">

                    <input type="hidden"
                           name="quantidade_pessoas"
                           value="{{ old('quantidade_pessoas', $solicitacao->quantidade_pessoas) }}">

                    <input type="hidden"
                           name="tema_reuniao"
                           value="{{ old('tema_reuniao', $solicitacao->tema_reuniao) }}">

                    <input type="hidden"
                           name="local"
                           value="{{ old('local', $solicitacao->local) }}">

                    <input type="hidden"
                           name="local_externo"
                           value="{{ old('local_externo', $solicitacao->local_externo) }}">

                    <input type="hidden"
                           name="responsavel_reuniao"
                           value="{{ old('responsavel_reuniao', $solicitacao->responsavel_reuniao) }}">

                    <input type="hidden"
                           name="cafe"
                           value="{{ old('cafe', $solicitacao->cafe) }}">

                    <input type="hidden"
                           name="toalha_tnt"
                           value="{{ old('toalha_tnt', $solicitacao->toalha_tnt ? '1' : '0') }}">

                    <input type="hidden"
                           name="necessario_copa"
                           value="{{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') }}">

                    <input type="hidden"
                           name="necessario_transporte"
                           value="{{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') }}">

                    <input type="hidden"
                           name="hora_saida_transporte"
                           value="{{ old('hora_saida_transporte', $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '') }}">

                    <input type="hidden"
                           name="hora_retorno_transporte"
                           value="{{ old('hora_retorno_transporte', $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '') }}">

                    <input type="hidden"
                           name="observacao"
                           value="{{ old('observacao', $solicitacao->observacao ?? '') }}">

                    <button type="submit"
                            class="btn btn-success"
                            onclick="return confirmarAgendamento();">

                        <i class="fas fa-check"></i>
                        Agendar

                    </button>

                </form>

            @endif

        </div>

    </div>

@stop

@section('js')
<script>
$(function () {

    function atualizarLocal() {
        const externo = $('#local').val() === 'externo';

        $('#campo_local_externo').toggle(externo);

        if ($('#local_externo').length) {
            $('#local_externo').prop('required', externo);

            if (!externo) {
                $('#local_externo').val('');
            }
        }
    }

    function atualizarTransporte() {
        const transporte = $('#necessario_transporte').val() === '1';

        $('#dados_transporte').toggle(transporte);

        if ($('#hora_saida_transporte').length) {
            $('#hora_saida_transporte').prop('required', transporte);
        }

        if ($('#hora_retorno_transporte').length) {
            $('#hora_retorno_transporte').prop('required', transporte);
        }

        if (!transporte) {
            $('#hora_saida_transporte').val('');
            $('#hora_retorno_transporte').val('');
        }
    }

    $('#local').on('change', atualizarLocal);
    $('#necessario_transporte').on('change', atualizarTransporte);

    atualizarLocal();
    atualizarTransporte();

});

function confirmarAgendamento(botao) {

    const form = botao.closest('form');

    if (!form) {
        return true;
    }

    const campos = [
        'data_reuniao',
        'hora_inicio',
        'hora_fim',
        'quantidade_pessoas',
        'tema_reuniao',
        'local',
        'local_externo',
        'responsavel_reuniao',
        'cafe',
        'toalha_tnt',
        'necessario_copa',
        'necessario_transporte',
        'hora_saida_transporte',
        'hora_retorno_transporte',
        'observacao'
    ];

    campos.forEach(function (campo) {

        const original = document.getElementById(campo);

        const hidden = form.querySelector(
            'input[type="hidden"][name="' + campo + '"]'
        );

        if (original && hidden) {
            hidden.value = original.value;
        }

    });

    return confirm('Deseja realmente agendar esta reserva com os dados informados?');
}
</script>
@stop