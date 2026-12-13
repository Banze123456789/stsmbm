@extends('adminlte::page')

@section('title', 'Configuração Escala 40h')

@section('css')
<style>
/* Ajuste local da lista de colaboradores - Escala 40h */
.e40-config-person {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: start;
    gap: 10px 14px;
    padding: 15px 16px !important;
}

.e40-config-person > .name {
    grid-column: 1 / -1;
    min-width: 0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px 10px;
    padding-right: 30px;
}

.e40-config-person > .name strong {
    flex: 0 0 100%;
    color: #1e293b;
    font-size: 13px;
    font-weight: 700;
}

.e40-config-person > .name small {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #64748b;
    font-size: 11px;
}

.e40-config-person > .time-form {
    grid-column: 1;
    min-width: 0;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin: 0;
}

.e40-time-fields {
    display: grid !important;
    grid-template-columns: minmax(110px, 1fr) auto minmax(110px, 1fr);
    align-items: center;
    gap: 9px;
    width: 100%;
}

.e40-time-fields input[type="time"] {
    display: block;
    width: 100% !important;
    min-width: 0;
    height: 36px;
    padding: 5px 8px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    background: #fff;
    color: #334155;
    font-size: 12px;
}

.e40-time-fields span {
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.e40-phone-save-group {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 8px;
    width: 100%;
}

.e40-phone-input {
    width: 100% !important;
    min-width: 0;
    height: 36px;
    padding: 6px 9px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    color: #334155;
    font-size: 12px;
}

.e40-save-phone-btn {
    min-height: 36px;
    padding: 6px 11px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.e40-config-person > form:not(.time-form) {
    grid-column: 2;
    grid-row: 2;
    align-self: end;
    margin: 0;
}

.e40-config-person > form:not(.time-form) .btn {
    width: 36px;
    height: 36px;
    padding: 6px;
    border-radius: 5px;
}

/* Listas de ocorrências e feriados no padrão visual SIS20 */
.e40-config-card {
    overflow: hidden;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
    margin-bottom: 16px;
}

.e40-config-card > .card-header {
    display: flex;
    align-items: center;
    min-height: 46px;
    padding: 11px 15px;
    background: #fff;
    border-bottom: 1px solid #e8edf3;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
}

.e40-config-card > .card-header i {
    color: #2878b8;
}

.e40-config-card > .card-body.p-0 {
    background: #fff;
}

.e40-config-event {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    min-height: 66px;
    padding: 11px 15px;
    border-bottom: 1px solid #edf1f5;
    background: #fff;
    transition: background-color .15s ease;
}

.e40-config-event:last-child {
    border-bottom: 0;
}

.e40-config-event:hover {
    background: #f8fafc;
}

.e40-config-event > div {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    align-items: flex-start;
    gap: 3px;
    min-width: 0;
}

.e40-config-event > div strong {
    color: #243b53;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}

.e40-config-event > div span {
    color: #475569;
    font-size: 11px;
    line-height: 1.4;
}

.e40-config-event > div small {
    color: #8795a5;
    font-size: 10px;
    line-height: 1.4;
}

.e40-config-event > form {
    flex: 0 0 auto;
    margin: 0;
}

.e40-config-event > form .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 5px;
    font-size: 11px;
}

.e40-config-card .card-body > .p-3.text-muted {
    padding: 18px 15px !important;
    color: #8795a5 !important;
    font-size: 12px;
}

@media (max-width: 575.98px) {
    .e40-config-event {
        align-items: flex-start;
        gap: 10px;
        padding: 11px 12px;
    }

    .e40-config-event > div strong {
        font-size: 11px;
    }

    .e40-config-event > form .btn {
        width: 30px;
        height: 30px;
    }
}

@media (max-width: 575.98px) {
    .e40-config-person {
        grid-template-columns: minmax(0, 1fr) 36px;
        gap: 9px;
        padding: 12px !important;
    }

    .e40-time-fields {
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        gap: 6px;
    }

    .e40-time-fields input[type="time"] {
        padding: 4px;
        font-size: 11px;
    }

    .e40-phone-save-group {
        grid-template-columns: minmax(0, 1fr);
    }

    .e40-save-phone-btn {
        width: 100%;
    }
}
</style>
@stop

@section('content_header')
<div class="e40-header">
    <div class="e40-title-wrap">
        <div class="e40-title-icon"><i class="fas fa-cog"></i></div>
        <div>
            <h1>Configuração da Escala 40h</h1>
            <p>Colaboradores, horários, Banco de Horas, Férias, Afastamentos e feriados.</p>
        </div>
    </div>
    <div class="e40-header-actions">
        <a href="{{ route('escala40h.index') }}" class="btn btn-light border">
            <i class="fas fa-arrow-left mr-1"></i> Voltar para escala
        </a>
    </div>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $erro)<div>{{ $erro }}</div>@endforeach
    </div>
@endif

<div class="row">
    <div class="col-xl-5">
        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-user-plus mr-2"></i>Adicionar colaborador</div>
            <div class="card-body">
                <form method="POST" action="{{ route('escala40h.colaboradores.store') }}">
                    @csrf

                    <div class="form-group">
                        <label>Usuário / Colaborador do SIS20</label>
                        <select name="usuario_id" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach($usuariosDisponiveis as $usuario)
                                <option value="{{ $usuario->id }}">{{ $usuario->nome }} · {{ $usuario->login }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            Somente usuários do CBO Analista de desenvolvimento de sistemas.
                        </small>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Entrada</label>
                            <input type="time" name="hora_entrada" class="form-control" value="08:00" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Saída</label>
                            <input type="time" name="hora_saida" class="form-control" value="17:00" required>
                        </div>
                    </div>

                    {{-- ESCALA40H_TELEFONE_CONFIGURAVEL_V1_0_1 --}}
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="text" name="telefone" class="form-control" maxlength="30" placeholder="Ex.: (11) 99999-9999">
                        <small class="form-text text-muted">
                            Se ficar vazio, usa o telefone do cadastro do colaborador.
                        </small>
                    </div>

                    <button class="btn btn-primary btn-block">
                        <i class="fas fa-plus mr-1"></i>Adicionar à Escala 40h
                    </button>
                </form>
            </div>
        </div>

        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-calendar-plus mr-2"></i>Adicionar ocorrência</div>
            <div class="card-body">
                <form method="POST" action="{{ route('escala40h.eventos.store') }}">
                    @csrf

                    <div class="form-group">
                        <label>Colaborador</label>
                        <select name="escala40h_colaborador_id" class="form-control" required>
                            <option value="">Selecione...</option>
                            @foreach($vinculos->where('ativo', true) as $vinculo)
                                <option value="{{ $vinculo->id }}">
                                    {{ $vinculo->colaborador->nome ?? $vinculo->usuario->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control" required>
                            <option value="bh">BH - Banco de Horas</option>
                            <option value="ferias">Férias</option>
                            <option value="afastamento">Afastamento</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Início</label>
                            <input type="date" name="data_inicio" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Fim</label>
                            <input type="date" name="data_fim" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Observação</label>
                        <input type="text" name="observacao" maxlength="255" class="form-control" placeholder="Opcional">
                    </div>

                    <button class="btn btn-primary btn-block">
                        <i class="fas fa-save mr-1"></i>Salvar ocorrência
                    </button>
                </form>
            </div>
        </div>

        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-calendar-times mr-2"></i>Feriado personalizado</div>
            <div class="card-body">
                <form method="POST" action="{{ route('escala40h.feriados.store') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-5">
                            <label>Data</label>
                            <input type="date" name="data" class="form-control" required>
                        </div>
                        <div class="form-group col-md-7">
                            <label>Nome</label>
                            <input type="text" name="nome" maxlength="160" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-outline-primary btn-block">
                        <i class="fas fa-plus mr-1"></i>Adicionar feriado
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-users mr-2"></i>Colaboradores da Escala 40h</div>
            <div class="card-body p-0">
                @forelse($vinculos as $vinculo)
                    <div class="e40-config-person">
                        <div class="name">
                            <strong>{{ $vinculo->colaborador->nome ?? $vinculo->usuario->nome }}</strong>
                            <small>{{ $vinculo->ativo ? 'Ativo' : 'Inativo' }}</small>
                            <small>
                                <i class="fas fa-phone-alt mr-1"></i>
                                {{ $vinculo->telefone ?: ($vinculo->colaborador->telefone ?? 'Telefone não informado') }}
                            </small>
                        </div>

                        {{-- ESCALA40H_SALVAR_TELEFONE_V1_0_2 --}}
                        <form method="POST" action="{{ route('escala40h.colaboradores.update', $vinculo) }}" class="time-form e40-time-phone-form">
                            @csrf
                            @method('PUT')

                            <div class="e40-time-fields">
                                <input type="time" name="hora_entrada" value="{{ substr($vinculo->hora_entrada,0,5) }}" aria-label="Horário de entrada" title="Horário de entrada" required>
                                <span>às</span>
                                <input type="time" name="hora_saida" value="{{ substr($vinculo->hora_saida,0,5) }}" aria-label="Horário de saída" title="Horário de saída" required>
                            </div>

                            <div class="e40-phone-save-group">
                                <input type="text" name="telefone"
                                       value="{{ $vinculo->telefone ?: ($vinculo->colaborador->telefone ?? '') }}"
                                       maxlength="30"
                                       class="e40-phone-input"
                                       placeholder="Telefone"
                                       title="Telefone do colaborador na Escala 40h">

                                <button class="btn btn-sm btn-primary e40-save-phone-btn" type="submit">
                                    <i class="fas fa-save mr-1"></i>
                                    Salvar telefone
                                </button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('escala40h.colaboradores.destroy', $vinculo) }}" onsubmit="return confirm('Remover este colaborador da Escala 40h?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="p-3 text-muted">Nenhum colaborador configurado.</div>
                @endforelse
            </div>
        </div>

        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-clipboard-list mr-2"></i>Ocorrências cadastradas</div>
            <div class="card-body p-0">
                @forelse($eventos as $evento)
                    <div class="e40-config-event">
                        <div>
                            <strong>{{ $evento->colaboradorEscala->colaborador->nome ?? 'Colaborador' }}</strong>
                            <span>{{ $evento->codigo }} · {{ $evento->rotulo }}</span>
                            <small>{{ $evento->data_inicio->format('d/m/Y') }} a {{ $evento->data_fim->format('d/m/Y') }}</small>
                        </div>

                        <form method="POST" action="{{ route('escala40h.eventos.destroy', $evento) }}" onsubmit="return confirm('Remover esta ocorrência?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="p-3 text-muted">Nenhuma ocorrência cadastrada.</div>
                @endforelse
            </div>
        </div>

        <div class="card e40-config-card">
            <div class="card-header"><i class="fas fa-calendar-times mr-2"></i>Feriados personalizados</div>
            <div class="card-body p-0">
                @forelse($feriados as $feriado)
                    <div class="e40-config-event">
                        <div>
                            <strong>{{ $feriado->nome }}</strong>
                            <small>{{ $feriado->data->format('d/m/Y') }}</small>
                        </div>

                        <form method="POST" action="{{ route('escala40h.feriados.destroy', $feriado) }}" onsubmit="return confirm('Remover este feriado personalizado?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="p-3 text-muted">Nenhum feriado personalizado cadastrado.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@stop
