{{-- resources/views/protocolos/prostata/pesquisa/index.blade.php --}}

@extends('adminlte::page')

@section('title', 'Pesquisar Paciente - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0" style="font-size: 24px; font-weight: 600;">
                <i class="fas fa-search text-primary mr-2"></i>
                Pesquisar Paciente
            </h1>
            <p class="text-muted mb-0 mt-1" style="font-size: 12px;">
                Protocolo de Próstata
            </p>
        </div>
    </div>
@stop

@section('content')

    @php
        $termoPesquisa = request('busca', '');
        $consultarOutrasUnidades = request('outras_unidades') == '1';
    @endphp

    <div class="row">
        <div class="col-12">

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title" style="font-size: 15px; font-weight: 600;">
                        <i class="fas fa-user mr-1"></i>
                        Localizar paciente no protocolo
                    </h3>
                </div>

                <div class="card-body">

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Esta pesquisa considera pacientes que possuem registro no Protocolo de Próstata.
                    </div>

                    <form method="GET" action="{{ request()->url() }}" id="formPesquisaProstata">

                        <div class="form-group">
                            <label for="busca" style="font-size: 12px;">
                                Nome do paciente, CNS ou CPF
                            </label>

                            <div class="input-group">
                                <input
                                    type="text"
                                    name="busca"
                                    id="busca"
                                    class="form-control"
                                    value="{{ $termoPesquisa }}"
                                    placeholder="Digite o nome, CNS ou CPF do paciente"
                                    autocomplete="off"
                                    maxlength="150"
                                >

                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search mr-1"></i>
                                        Pesquisar
                                    </button>
                                </div>
                            </div>

                            <small class="form-text text-muted">
                                Informe pelo menos parte do nome ou os números do CNS ou CPF.
                            </small>
                        </div>

                        <div class="border rounded p-3 mt-3">
                            <div class="custom-control custom-checkbox">
                                <input
                                    type="checkbox"
                                    class="custom-control-input"
                                    id="outras_unidades"
                                    name="outras_unidades"
                                    value="1"
                                    {{ $consultarOutrasUnidades ? 'checked' : '' }}
                                >

                                <label
                                    class="custom-control-label"
                                    for="outras_unidades"
                                    style="font-size: 13px; font-weight: 600;"
                                >
                                    Consultar também outras unidades
                                </label>
                            </div>

                            <small class="text-muted d-block mt-2 ml-4">
                                Quando selecionada, permite visualizar se o paciente possui registro
                                do protocolo em outra unidade, apenas para conhecimento.
                                Essa consulta não concede permissão para alterar o acompanhamento
                                de outra unidade.
                            </small>
                        </div>

                    </form>

                </div>
            </div>

            @if(request()->has('busca'))

                <div class="card card-outline card-secondary">

                    <div class="card-header">
                        <h3 class="card-title" style="font-size: 15px; font-weight: 600;">
                            <i class="fas fa-list mr-1"></i>
                            Resultado da pesquisa
                        </h3>
                    </div>

                    <div class="card-body p-0">

                        @if(isset($pacientes) && count($pacientes) > 0)

                            <div class="table-responsive">
                                <table class="table table-hover table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Paciente</th>
                                            <th>CNS</th>
                                            <th>CPF</th>
                                            <th>Unidade</th>
                                            <th>Situação</th>
                                            <th class="text-center">Ação</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($pacientes as $registro)
                                            @php
                                                $paciente = data_get($registro, 'paciente');
                                                $nomePaciente = data_get($registro, 'nome_paciente', data_get($paciente, 'nome', data_get($registro, 'nome', 'Não informado')));
                                                $cnsPaciente = data_get($registro, 'cartaosus', data_get($paciente, 'cartaosus', ''));
                                                $cpfPaciente = data_get($registro, 'cpf', data_get($paciente, 'cpf', ''));
                                                $unidadePaciente = data_get($registro, 'unidade_nome', data_get($registro, 'nome_unidade', 'Não informada'));
                                                $situacaoPaciente = data_get($registro, 'situacao', data_get($registro, 'status', 'Não informada'));
                                                $outraUnidade = (bool) data_get($registro, 'outra_unidade', false);
                                            @endphp

                                            <tr>
                                                <td>
                                                    <strong>{{ $nomePaciente }}</strong>

                                                    @if($outraUnidade)
                                                        <span class="badge badge-info ml-1">
                                                            Outra unidade
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>{{ $cnsPaciente ?: 'Não informado' }}</td>

                                                <td>{{ $cpfPaciente ?: 'Não informado' }}</td>

                                                <td>{{ $unidadePaciente }}</td>

                                                <td>
                                                    <span class="badge badge-secondary">
                                                        {{ $situacaoPaciente }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if(!$outraUnidade)
                                                        @if(!empty(data_get($registro, 'url_acompanhamento')))
                                                            <a
                                                                href="{{ data_get($registro, 'url_acompanhamento') }}"
                                                                class="btn btn-sm btn-primary"
                                                            >
                                                                <i class="fas fa-folder-open mr-1"></i>
                                                                Acessar
                                                            </a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted" title="Consulta somente informativa">
                                                            <i class="fas fa-eye mr-1"></i>
                                                            Informativo
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        @else

                            <div class="p-4 text-center">
                                <i class="fas fa-search fa-2x text-muted mb-3"></i>

                                <h5>Nenhum registro encontrado</h5>

                                <p class="text-muted mb-0">
                                    Não foram encontrados pacientes no Protocolo de Próstata.
                                </p>
                            </div>

                        @endif

                    </div>
                </div>

            @endif

@stop
