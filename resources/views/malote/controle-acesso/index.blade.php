@extends('adminlte::page')

@section('title', 'Controle de Acesso do Malote')

@section('content_header')
    <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h1 class="mb-1"><i class="fas fa-box text-primary mr-2"></i>Controle de Acesso do Malote</h1>
            <small class="text-muted">Permissões administrativas independentes do controle operacional do Malote.</small>
        </div>
        <a href="{{ url('/acesso') }}" class="btn btn-outline-secondary btn-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-user-plus mr-1"></i> Conceder acesso</h3></div>
        <form method="POST" action="{{ route('malote-controle-acesso.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="usuario_id">Usuário</label>
                    <select name="usuario_id" id="usuario_id" class="form-control select2" required>
                        <option value="">Selecione um usuário</option>
                        @foreach($usuariosDisponiveis as $usuario)
                            <option value="{{ $usuario->id }}" @selected(old('usuario_id') == $usuario->id)>
                                {{ $usuario->nome }}{{ $usuario->login ? ' — ' . $usuario->login : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="acesso_administrativo" name="acesso_administrativo" value="1" @checked(old('acesso_administrativo'))>
                            <label class="custom-control-label" for="acesso_administrativo">Acesso administrativo do Malote</label>
                        </div>
                        <small class="form-text text-muted">Libera os cartões Fila de Destinos e Setores de Recebimento CTA, além dos cartões tradicionais.</small>
                    </div>
                    <div class="col-md-6">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="acesso_transporte_fisico" name="acesso_transporte_fisico" value="1" @checked(old('acesso_transporte_fisico'))>
                            <label class="custom-control-label" for="acesso_transporte_fisico">Acesso ao Transporte Físico de Protocolos</label>
                        </div>
                        <small class="form-text text-muted">Permissão independente para exibir o cartão Transporte Físico.</small>
                    </div>
                </div>
                <small class="text-muted d-block mt-3">Estas permissões são armazenadas em controle separado. Não alteram o acesso operacional do Malote, o acesso geral da CTA ou o cadastro de transporte existente.</small>
            </div>
            <div class="card-footer text-right"><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Salvar acessos</button></div>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-users mr-1"></i> Usuários e permissões</h3></div>
        <div class="card-body table-responsive">
            <form method="GET" class="form-inline mb-3">
                <input type="text" name="busca" value="{{ $busca }}" class="form-control form-control-sm mr-2 mb-2" placeholder="Nome ou login">
                <button class="btn btn-sm btn-primary mb-2" type="submit"><i class="fas fa-search mr-1"></i> Buscar</button>
                @if($busca !== '')<a href="{{ route('malote-controle-acesso.index') }}" class="btn btn-sm btn-outline-secondary mb-2 ml-2">Limpar</a>@endif
            </form>
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-light"><tr><th>Usuário</th><th>Unidade</th><th class="text-center">Acesso administrativo</th><th class="text-center">Transporte físico</th></tr></thead>
                <tbody>
                    @forelse($acessos as $acesso)
                        <tr>
                            <td>{{ $acesso->usuario->nome ?? 'Usuário não localizado' }}<br><small class="text-muted">{{ $acesso->usuario->login ?? '' }}</small></td>
                            <td>{{ $acesso->usuario->unidade->unidade ?? '—' }}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('malote-controle-acesso.toggle-administrativo', $acesso->id) }}" class="d-inline">@csrf @method('PATCH')
                                    <button class="btn btn-xs {{ $acesso->acesso_administrativo ? 'btn-success' : 'btn-outline-secondary' }}" type="submit">{{ $acesso->acesso_administrativo ? 'Liberado' : 'Bloqueado' }}</button>
                                </form>
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('malote-controle-acesso.toggle-transporte-fisico', $acesso->id) }}" class="d-inline">@csrf @method('PATCH')
                                    <button class="btn btn-xs {{ $acesso->acesso_transporte_fisico ? 'btn-success' : 'btn-outline-secondary' }}" type="submit">{{ $acesso->acesso_transporte_fisico ? 'Liberado' : 'Bloqueado' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Nenhum usuário cadastrado neste controle.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $acessos->links() }}
        </div>
    </div>
@stop

@section('css')
<style>
    .custom-control-label{font-weight:600}.table td,.table th{vertical-align:middle}.btn-xs{padding:.2rem .45rem;font-size:.75rem;line-height:1.4;border-radius:.2rem}
</style>
@stop

@section('js')
<script>
$(function () {
    if ($.fn.select2) {
        $('#usuario_id').select2({ theme: 'bootstrap4', width: '100%', placeholder: 'Selecione um usuário', allowClear: true });
    }
});
</script>
@stop
