
@extends('adminlte::page')

@section('title', 'Equipe - ' . $equipe->nome)

@section('content_header')
    <h1><i class="fas fa-users text-primary"></i> {{ $equipe->nome }}</h1>
    <p class="text-muted">{{ $equipe->descricao ?: 'Gerenciamento dos profissionais e quadros desta equipe.' }}</p>
@stop

@section('content')

    {{-- Explicação dos perfis --}}
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle"></i> Entenda os perfis da equipe
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="border rounded p-3 h-100">
                        <h5>
                            <span class="badge badge-secondary">
                                <i class="fas fa-user"></i> MEMBRO
                            </span>
                        </h5>

                        <p class="text-muted">
                            Participa da equipe e utiliza os quadros conforme as permissões individuais recebidas.
                        </p>

                        <ul class="mb-0 pl-3">
                            <li>Visualiza quadros autorizados.</li>
                            <li>Cria, edita e movimenta cartões conforme suas permissões.</li>
                            <li>Participa das atividades da equipe.</li>
                            <li>Não administra os vínculos dos profissionais.</li>
                            <li>Não concede acessos individuais aos quadros.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <h5>
                            <span class="badge badge-primary">
                                <i class="fas fa-user-shield"></i> GESTOR
                            </span>
                        </h5>

                        <p class="text-muted">
                            Além das atividades de membro, possui atribuições administrativas sobre sua equipe.
                        </p>

                        <ul class="mb-0 pl-3">
                            <li>Possui as funcionalidades de membro.</li>
                            <li>Vincula e atualiza profissionais na equipe.</li>
                            <li>Altera perfis e desativa vínculos.</li>
                            <li>Administra os acessos individuais aos quadros que administra.</li>
                            <li>Organiza a participação dos profissionais nos quadros.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="border rounded p-3 mt-3 bg-light">
                <i class="fas fa-exclamation-circle text-info"></i>
                <strong>Importante:</strong>
                membros e gestores precisam possuir vínculo ativo com a equipe.
                O gestor não recebe automaticamente acesso a todos os quadros institucionais.
                A autorização individual de um quadro também não substitui o vínculo ativo com a equipe.
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">

            {{-- Profissionais ativos --}}
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-friends"></i> Profissionais ativos
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $usuariosAtivos->total() }} ativo(s)</span>
                        <span class="badge {{ $equipe->ativo ? 'badge-success' : 'badge-secondary' }}">
                            {{ $equipe->ativo ? 'Equipe ativa' : 'Equipe inativa' }}
                        </span>
                    </div>
                </div>

                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('kanban.equipes.show', $equipe) }}">
                        <div class="input-group">
                            <input type="text" name="busca" class="form-control"
                                   value="{{ $termo }}"
                                   placeholder="Pesquisar por nome ou CPF">

                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i> Pesquisar
                                </button>

                                @if($termo !== '')
                                    <a href="{{ route('kanban.equipes.show', $equipe) }}" class="btn btn-secondary">
                                        Limpar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Profissional</th>
                                <th>CPF / Login</th>
                                <th>Perfil</th>
                                <th>Status</th>
                                <th class="text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuariosAtivos as $profissional)
                                <tr>
                                    <td class="align-middle">
                                        {{ $profissional->nome ?? $profissional->name ?? ('Usuário #' . $profissional->id) }}
                                    </td>

                                    <td class="align-middle">{{ $profissional->login ?? '—' }}</td>

                                    <td class="align-middle">
                                        @if(($profissional->pivot->perfil ?? '') === 'gestor')
                                            <span class="badge badge-primary">Gestor</span>
                                        @else
                                            <span class="badge badge-secondary">Membro</span>
                                        @endif
                                    </td>

                                    <td class="align-middle">
                                        <span class="badge badge-success">Ativo</span>
                                    </td>

                                    <td class="text-right align-middle">
                                        <form method="POST"
                                              action="{{ route('kanban.equipes.usuarios.status', [$equipe, $profissional->id]) }}"
                                              class="d-inline js-confirmar"
                                              data-titulo="Desativar vínculo?"
                                              data-mensagem="O profissional perderá o acesso aos quadros desta equipe. O histórico será preservado."
                                              data-texto-botao="Sim, desativar"
                                              data-icone="warning">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="ativo" value="0">

                                            <button type="submit" class="btn btn-warning btn-xs" title="Desativar vínculo">
                                                <i class="fas fa-user-slash"></i> Desativar
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('kanban.equipes.usuarios.remover', [$equipe, $profissional->id]) }}"
                                              class="d-inline js-confirmar"
                                              data-titulo="Desativar este vínculo?"
                                              data-mensagem="O histórico será preservado e o profissional perderá o acesso aos quadros desta equipe."
                                              data-texto-botao="Sim, desativar"
                                              data-icone="warning">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-xs" title="Desativar vínculo preservando histórico">
                                                <i class="fas fa-user-minus"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted p-4">
                                        {{ $termo !== '' ? 'Nenhum profissional ativo encontrado para esta pesquisa.' : 'Nenhum profissional ativo vinculado a esta equipe.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($usuariosAtivos->hasPages())
                    <div class="card-footer clearfix">
                        {{ $usuariosAtivos->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>

            {{-- Histórico de vínculos --}}
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i> Histórico de vínculos
                    </h3>

                    <div class="card-tools">
                        <span class="badge badge-secondary">{{ $historico->total() }} inativo(s)</span>

                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Expandir/recolher">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body border-bottom">
                    <small class="text-muted">
                        Vínculos desativados ficam preservados aqui e podem ser reativados quando necessário.
                    </small>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Profissional</th>
                                <th>CPF / Login</th>
                                <th>Último perfil</th>
                                <th>Status</th>
                                <th class="text-right">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($historico as $profissional)
                                <tr>
                                    <td class="align-middle">
                                        {{ $profissional->nome ?? $profissional->name ?? ('Usuário #' . $profissional->id) }}
                                    </td>

                                    <td class="align-middle">{{ $profissional->login ?? '—' }}</td>

                                    <td class="align-middle">
                                        @if(($profissional->pivot->perfil ?? '') === 'gestor')
                                            <span class="badge badge-primary">Gestor</span>
                                        @else
                                            <span class="badge badge-secondary">Membro</span>
                                        @endif
                                    </td>

                                    <td class="align-middle">
                                        <span class="badge badge-secondary">Inativo</span>
                                    </td>

                                    <td class="text-right align-middle">
                                        <form method="POST"
                                              action="{{ route('kanban.equipes.usuarios.status', [$equipe, $profissional->id]) }}"
                                              class="d-inline js-confirmar"
                                              data-titulo="Reativar vínculo?"
                                              data-mensagem="O profissional voltará a ter vínculo ativo com esta equipe. As autorizações individuais existentes serão preservadas, mas só terão efeito conforme as regras de acesso do Kanban."
                                              data-texto-botao="Sim, reativar"
                                              data-icone="question">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="ativo" value="1">

                                            <button type="submit" class="btn btn-success btn-xs" title="Reativar vínculo">
                                                <i class="fas fa-user-check"></i> Reativar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted p-4">
                                        {{ $termo !== '' ? 'Nenhum vínculo inativo encontrado para esta pesquisa.' : 'Não há vínculos inativos no histórico.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($historico->hasPages())
                    <div class="card-footer clearfix">
                        {{ $historico->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>

            {{-- Quadros da equipe --}}
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-columns"></i> Quadros da equipe
                    </h3>
                </div>

                <div class="card-body">
                    @forelse($equipe->quadros as $quadro)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>
                                <i class="fas fa-clipboard-list text-info mr-2"></i>
                                {{ $quadro->nome }}
                            </span>

                            <a href="{{ route('kanban.quadros.show', $quadro) }}" class="btn btn-info btn-xs">
                                Abrir quadro
                            </a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Ainda não existem quadros vinculados a esta equipe.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Coluna lateral --}}
        <div class="col-md-4">

            {{-- Vincular profissional --}}
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus"></i> Vincular / atualizar profissional
                    </h3>
                </div>

                <form method="POST" action="{{ route('kanban.equipes.usuarios.adicionar', $equipe) }}">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="cpf">CPF do profissional</label>

                            <input type="text" id="cpf" name="cpf"
                                   class="form-control @error('cpf') is-invalid @enderror"
                                   value="{{ old('cpf') }}"
                                   placeholder="000.000.000-00"
                                   inputmode="numeric"
                                   maxlength="14"
                                   autocomplete="off"
                                   required>

                            @error('cpf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="form-text text-muted">
                                CPF utilizado como login no SIS20.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="perfil">Perfil na equipe</label>

                            <select id="perfil" name="perfil" class="form-control" required>
                                <option value="membro" {{ old('perfil', 'membro') === 'membro' ? 'selected' : '' }}>
                                    Membro
                                </option>

                                <option value="gestor" {{ old('perfil') === 'gestor' ? 'selected' : '' }}>
                                    Gestor
                                </option>
                            </select>

                            <small class="form-text text-muted">
                                Se o profissional já estiver vinculado, o perfil será atualizado e o vínculo reativado.
                            </small>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-link"></i> Vincular / atualizar
                        </button>
                    </div>
                </form>
            </div>

            {{-- Navegação --}}
            <div class="card card-outline card-secondary">
                <div class="card-body">
                    <a href="{{ route('kanban.equipes.index') }}" class="btn btn-secondary btn-block">
                        <i class="fas fa-arrow-left"></i> Voltar para equipes
                    </a>

                    <a href="{{ route('kanban.equipes.edit', $equipe) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Editar equipe
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')

{{-- SweetAlert2: carregar antes de qualquer utilização --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    'use strict';

    // Verifica se o SweetAlert2 foi carregado.
    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 não foi carregado. Verifique a conexão ou hospede a biblioteca localmente.');
        return;
    }

    // Máscara de CPF
    const campo = document.getElementById('cpf');

    if (campo) {
        campo.addEventListener('input', function () {
            let valor = this.value.replace(/\D/g, '').substring(0, 11);

            if (valor.length > 9) {
                valor = valor.replace(
                    /(\d{3})(\d{3})(\d{3})(\d{1,2})/,
                    '$1.$2.$3-$4'
                );
            } else if (valor.length > 6) {
                valor = valor.replace(
                    /(\d{3})(\d{3})(\d{1,3})/,
                    '$1.$2.$3'
                );
            } else if (valor.length > 3) {
                valor = valor.replace(
                    /(\d{3})(\d{1,3})/,
                    '$1.$2'
                );
            }

            this.value = valor;
        });
    }

    // Confirmações SweetAlert2
    document.querySelectorAll('.js-confirmar').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const formulario = this;

            Swal.fire({
                icon: formulario.dataset.icone || 'warning',
                title: formulario.dataset.titulo || 'Confirma a operação?',
                text: formulario.dataset.mensagem || 'Deseja continuar?',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: formulario.dataset.textoBotao || 'Confirmar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                allowOutsideClick: false
            }).then(function (resultado) {

                if (resultado.isConfirmed) {
                    formulario.submit();
                }

            });
        });

    });

    // Mensagem de sucesso
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sucesso!',
            text: @json(session('success')),
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    // Mensagem de erro
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Atenção!',
            text: @json(session('error')),
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'OK'
        });
    @endif

    // Erros de validação
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Verifique os dados informados',
            html: @json(implode('<br>', $errors->all())),
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Corrigir'
        });
    @endif

})();
</script>

@stop
