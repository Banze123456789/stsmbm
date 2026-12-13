@extends('adminlte::page')

@section('title', 'Regra de Bloqueio por Não Conformidade')

@section('content_header')
    <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h1 class="mb-1">Regra de Bloqueio por Não Conformidade</h1>
            <p class="text-muted mb-0">Configure o prazo máximo para regularização das pendências das unidades.</p>
        </div>
        <a href="{{ route('malote.central.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>

    <div class="card card-outline card-danger mt-4">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Unidades bloqueadas</h3>
            <span class="badge badge-danger">{{ $unidadesBloqueadas->count() }} unidade(s)</span>
        </div>

        <div class="card-body p-0">
            @if(!$configuracao->ativo)
                <div class="alert alert-secondary m-3 mb-0">
                    <i class="fas fa-info-circle mr-1"></i> O bloqueio automático está desativado. A listagem será preenchida quando a regra for ativada.
                </div>
            @elseif($unidadesBloqueadas->isEmpty())
                <div class="alert alert-success m-3 mb-0">
                    <i class="fas fa-check-circle mr-1"></i> Nenhuma unidade está bloqueada neste momento.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Unidade</th>
                                <th class="text-center">NCs vencidas</th>
                                <th>Não conformidade mais antiga</th>
                                <th class="text-center">Maior atraso</th>
                                <th class="text-center">Detalhes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unidadesBloqueadas as $indice => $dadosUnidade)
                                <tr>
                                    <td class="font-weight-bold">{{ $dadosUnidade['unidade']->unidade }}</td>
                                    <td class="text-center"><span class="badge badge-danger">{{ $dadosUnidade['quantidade'] }}</span></td>
                                    <td>{{ $dadosUnidade['data_mais_antiga']->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">{{ $dadosUnidade['maior_atraso'] }} dia(s)</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#pendencias-unidade-{{ $indice }}" aria-expanded="false" aria-controls="pendencias-unidade-{{ $indice }}">
                                            <i class="fas fa-search mr-1"></i> Visualizar pendências
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse bg-light" id="pendencias-unidade-{{ $indice }}">
                                    <td colspan="5" class="p-3">
                                        <div class="font-weight-bold mb-2">Pendências que mantêm o bloqueio</div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered bg-white mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Protocolo</th>
                                                        <th>Motivo</th>
                                                        <th>Abertura</th>
                                                        <th>Status</th>
                                                        <th>Responsabilidade</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($dadosUnidade['ocorrencias'] as $ocorrencia)
                                                        <tr>
                                                            <td>
                                                                @if($ocorrencia->protocolo)
                                                                    <a href="{{ route('malote-protocolos.visualizar', ['id' => $ocorrencia->protocolo_id]) }}" target="_blank">{{ $ocorrencia->protocolo->numero_protocolo }}</a>
                                                                @else
                                                                    #{{ $ocorrencia->protocolo_id }}
                                                                @endif
                                                            </td>
                                                            <td>{{ $ocorrencia->motivo }}</td>
                                                            <td>{{ optional($ocorrencia->created_at)->format('d/m/Y H:i') }}</td>
                                                            <td>{{ str_replace('_', ' ', ucfirst($ocorrencia->status)) }}</td>
                                                            <td>{{ $dadosUnidade['unidade']->unidade }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        <div class="card-footer text-muted small">
            A listagem considera somente não conformidades pendentes cujo prazo já foi ultrapassado. A unidade é removida automaticamente quando não possui mais pendências vencidas sob sua responsabilidade.
        </div>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-sliders-h mr-2"></i>Configuração geral</h3>
        </div>

        <form method="POST" action="{{ route('malote-setores.bloqueio-nao-conformidades.update') }}">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="ativo"
                            name="ativo"
                            value="1"
                            {{ old('ativo', $configuracao->ativo) ? 'checked' : '' }}
                        >
                        <label class="custom-control-label font-weight-bold" for="ativo">Ativar bloqueio automático de envio</label>
                    </div>
                    <small class="form-text text-muted">Quando ativo, unidades com não conformidades vencidas não poderão enviar protocolos nem montar e enviar malotes. O CTA/Núcleo nunca será bloqueado.</small>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="prazo_dias">Prazo máximo para regularização</label>
                        <div class="input-group">
                            <input
                                type="number"
                                class="form-control"
                                id="prazo_dias"
                                name="prazo_dias"
                                min="1"
                                max="365"
                                step="1"
                                value="{{ old('prazo_dias', $configuracao->prazo_dias) }}"
                                required
                            >
                            <div class="input-group-append">
                                <span class="input-group-text" id="unidade-prazo">{{ old('tipo_contagem', $configuracao->tipo_contagem ?? 'uteis') === 'uteis' ? 'dias úteis' : 'dias corridos' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="tipo_contagem">Tipo de contagem do prazo</label>
                        <select class="form-control" id="tipo_contagem" name="tipo_contagem" required>
                            <option value="uteis" {{ old('tipo_contagem', $configuracao->tipo_contagem ?? 'uteis') === 'uteis' ? 'selected' : '' }}>Dias úteis (segunda a sexta-feira)</option>
                            <option value="corridos" {{ old('tipo_contagem', $configuracao->tipo_contagem ?? 'uteis') === 'corridos' ? 'selected' : '' }}>Dias corridos</option>
                        </select>
                    </div>
                </div>
                <small class="form-text text-muted">A contagem começa na data de abertura da não conformidade. Na opção dias úteis, sábados e domingos não são contabilizados. Feriados ainda são considerados dias úteis nesta versão.</small>

                <div class="alert alert-info mt-4 mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    A responsabilidade é identificada conforme a etapa atual da não conformidade. Quando a ocorrência é regularizada, o bloqueio da unidade é liberado automaticamente, desde que não existam outras pendências vencidas.
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Salvar configuração
                </button>
            </div>
        </form>
    </div>

    <div class="card card-outline card-danger mt-4">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Unidades bloqueadas</h3>
            <span class="badge badge-danger">{{ $unidadesBloqueadas->count() }} unidade(s)</span>
        </div>

        <div class="card-body p-0">
            @if(!$configuracao->ativo)
                <div class="alert alert-secondary m-3 mb-0">
                    <i class="fas fa-info-circle mr-1"></i> O bloqueio automático está desativado. A listagem será preenchida quando a regra for ativada.
                </div>
            @elseif($unidadesBloqueadas->isEmpty())
                <div class="alert alert-success m-3 mb-0">
                    <i class="fas fa-check-circle mr-1"></i> Nenhuma unidade está bloqueada neste momento.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Unidade</th>
                                <th class="text-center">NCs vencidas</th>
                                <th>Não conformidade mais antiga</th>
                                <th class="text-center">Maior atraso</th>
                                <th class="text-center">Detalhes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unidadesBloqueadas as $indice => $dadosUnidade)
                                <tr>
                                    <td class="font-weight-bold">{{ $dadosUnidade['unidade']->unidade }}</td>
                                    <td class="text-center"><span class="badge badge-danger">{{ $dadosUnidade['quantidade'] }}</span></td>
                                    <td>{{ $dadosUnidade['data_mais_antiga']->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">{{ $dadosUnidade['maior_atraso'] }} dia(s)</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#pendencias-unidade-{{ $indice }}" aria-expanded="false" aria-controls="pendencias-unidade-{{ $indice }}">
                                            <i class="fas fa-search mr-1"></i> Visualizar pendências
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse bg-light" id="pendencias-unidade-{{ $indice }}">
                                    <td colspan="5" class="p-3">
                                        <div class="font-weight-bold mb-2">Pendências que mantêm o bloqueio</div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered bg-white mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Protocolo</th>
                                                        <th>Motivo</th>
                                                        <th>Abertura</th>
                                                        <th>Status</th>
                                                        <th>Responsabilidade</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($dadosUnidade['ocorrencias'] as $ocorrencia)
                                                        <tr>
                                                            <td>
                                                                @if($ocorrencia->protocolo)
                                                                    <a href="{{ route('malote-protocolos.visualizar', ['id' => $ocorrencia->protocolo_id]) }}" target="_blank">{{ $ocorrencia->protocolo->numero_protocolo }}</a>
                                                                @else
                                                                    #{{ $ocorrencia->protocolo_id }}
                                                                @endif
                                                            </td>
                                                            <td>{{ $ocorrencia->motivo }}</td>
                                                            <td>{{ optional($ocorrencia->created_at)->format('d/m/Y H:i') }}</td>
                                                            <td>{{ str_replace('_', ' ', ucfirst($ocorrencia->status)) }}</td>
                                                            <td>{{ $dadosUnidade['unidade']->unidade }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        <div class="card-footer text-muted small">
            A listagem considera somente não conformidades pendentes cujo prazo já foi ultrapassado. A unidade é removida automaticamente quando não possui mais pendências vencidas sob sua responsabilidade.
        </div>
    </div>
@stop

@section('js')
<script>
    $(function () {
        $('#tipo_contagem').on('change', function () {
            $('#unidade-prazo').text($(this).val() === 'uteis' ? 'dias úteis' : 'dias corridos');
        });
    });
</script>
@stop
