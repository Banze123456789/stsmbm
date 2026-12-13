@extends('adminlte::page')

@section('title', 'Acessos do quadro | Kanban')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-shield text-primary mr-2"></i>
                Acessos do quadro
            </h1>
            <small class="text-muted">
                {{ $quadro->nome }} — {{ $quadro->equipe?->nome ?? 'Institucional' }}
            </small>
        </div>

        <a href="{{ route('kanban.quadros.show', $quadro) }}"
           class="btn btn-default btn-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar ao quadro
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique as informações:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CONCEDER ACESSO --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus mr-1"></i>
                Conceder acesso individual
            </h3>
        </div>

        <form method="POST"
              action="{{ route('kanban.quadros.acessos.store', $quadro) }}">
            @csrf

            <div class="card-body">
                <div class="form-row align-items-end">
                    <div class="form-group col-md-5">
                        <label for="cpf">CPF do profissional</label>
                        <input type="text"
                               name="cpf"
                               id="cpf"
                               class="form-control"
                               value="{{ old('cpf') }}"
                               maxlength="14"
                               placeholder="Digite o CPF"
                               required>
                    </div>

                    <div class="form-group col-md-3">
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="visualizar"
                                   name="visualizar"
                                   value="1"
                                   {{ old('visualizar', '1') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="visualizar">
                                Visualizar
                            </label>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="gerenciar"
                                   name="gerenciar"
                                   value="1"
                                   {{ old('gerenciar') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="gerenciar">
                                Gerenciar
                            </label>
                        </div>
                    </div>

                    <div class="form-group col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i>
                            Conceder acesso
                        </button>
                    </div>
                </div>

                <small class="text-muted">
                    A participação em uma equipe não concede acesso automático.
                    Selecione ao menos uma permissão.
                    Gerenciar também permite visualizar o quadro.
                    Somente o gestor responsável pela equipe proprietária pode conceder acessos.
                </small>
            </div>
        </form>
    </div>

    {{-- PROFISSIONAIS AUTORIZADOS --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-users mr-1"></i>
                Profissionais autorizados
            </h3>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped table-sm mb-0">
                <thead>
                    <tr>
                        <th>Profissional</th>
                        <th>Unidade</th>
                        <th>CPF / Login</th>
                        <th>Permissões</th>
                        <th>Situação</th>
                        <th>Concedido por</th>
                        <th>Data da concessão</th>
                        <th>Última alteração por</th>
                        <th>Data da alteração</th>
                        <th style="min-width: 310px;">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($acessos as $acesso)
                        <tr>
                            <td>
                                <strong>
                                    {{ $acesso->usuario?->nome ?? ('Usuário '.$acesso->usuario_id) }}
                                </strong>
                            </td>

                            <td>
                                {{ $acesso->usuario?->unidade?->unidade ?? 'Unidade não definida' }}
                            </td>

                            <td>
                                {{ $acesso->usuario?->login ?? '—' }}
                            </td>

                            <td>
                                @if($acesso->visualizar)
                                    <span class="badge badge-info">Visualizar</span>
                                @endif
                                @if($acesso->gerenciar)
                                    <span class="badge badge-primary">Gerenciar</span>
                                @endif
                            </td>

                            <td>
                                @if($acesso->ativo)
                                    <span class="badge badge-success">Ativo</span>
                                @else
                                    <span class="badge badge-secondary">Suspenso</span>
                                @endif
                            </td>

                            <td>{{ $acesso->concedidoPor?->nome ?? '—' }}</td>

                            <td class="text-nowrap">
                                {{ $acesso->created_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>

                            <td>{{ $acesso->alteradoPor?->nome ?? '—' }}</td>

                            <td class="text-nowrap">
                                {{ $acesso->updated_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>

                            <td>
                                <form method="POST"
                                      action="{{ route('kanban.quadros.acessos.update', [$quadro, $acesso]) }}"
                                      class="d-flex flex-wrap align-items-center">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="visualizar" value="0">
                                    <label class="mr-2 mb-1 small">
                                        <input type="checkbox"
                                               name="visualizar"
                                               value="1"
                                               {{ $acesso->visualizar ? 'checked' : '' }}>
                                        Visualizar
                                    </label>

                                    <input type="hidden" name="gerenciar" value="0">
                                    <label class="mr-2 mb-1 small">
                                        <input type="checkbox"
                                               name="gerenciar"
                                               value="1"
                                               {{ $acesso->gerenciar ? 'checked' : '' }}>
                                        Gerenciar
                                    </label>

                                    <input type="hidden" name="ativo" value="0">
                                    <label class="mr-2 mb-1 small">
                                        <input type="checkbox"
                                               name="ativo"
                                               value="1"
                                               {{ $acesso->ativo ? 'checked' : '' }}>
                                        Ativo
                                    </label>

                                    <button type="submit" class="btn btn-xs btn-primary">
                                        Salvar
                                    </button>
                                </form>

                                @if($acesso->ativo)
                                    <form method="POST"
                                          action="{{ route('kanban.quadros.acessos.destroy', [$quadro, $acesso]) }}"
                                          class="mt-1"
                                          onsubmit="return confirm('Suspender o acesso deste profissional?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-xs btn-outline-danger">
                                            Suspender acesso
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Nenhum acesso individual cadastrado para este quadro.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $acessos->links() }}
        </div>
    </div>
@stop
