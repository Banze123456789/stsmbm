@extends('adminlte::page')

@section('title', 'Editar Colaborador')

@section('content_header')
<div class="edit-page-header">
    <div class="edit-header-main">
        <div class="edit-header-icon">
            <i class="fas fa-user-edit"></i>
        </div>
        <div>
            <div class="edit-kicker">COLABORADOR</div>
            <h1>Editar Colaborador</h1>
            <p>Atualize as informações cadastrais do colaborador.</p>
        </div>
    </div>

    <a href="{{ route('buscacolaboradores') }}" class="btn btn-light edit-back-btn">
        <i class="fas fa-arrow-left"></i>
        Voltar para a lista
    </a>
</div>
@stop

@section('content')

<form action="{{ route('colaboradores.update', $colaborador->id_colab) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- 01 - DADOS PESSOAIS --}}
    <div class="modern-section">
        <div class="section-heading">
            <div class="section-number">01</div>
            <div>
                <h3><i class="fas fa-user"></i> Dados Pessoais</h3>
                <span>Informações básicas do colaborador</span>
            </div>
        </div>

        <div class="form-grid personal-grid">
            <div class="field field-name">
                <label>Nome <span class="required">*</span></label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nome" class="form-control"
                           value="{{ old('nome', $colaborador->nome) }}" required>
                </div>
            </div>

            <div class="field">
                <label>CPF</label>
                <div class="input-icon">
                    <i class="fas fa-id-card"></i>
                    <input type="text" name="cpf" class="form-control"
                           value="{{ old('cpf', $colaborador->cpf ?? '') }}">
                </div>
                @error('cpf')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Status</label>
                <div class="input-icon select-icon">
                    <i class="fas fa-toggle-on"></i>
                    <select name="ativo" class="form-control">
                        <option value="1" {{ $colaborador->ativo ? 'selected' : '' }}>Ativo</option>
                        <option value="0" {{ !$colaborador->ativo ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label>Cartão SUS</label>
                <div class="input-icon">
                    <i class="fas fa-id-card-alt"></i>
                    <input type="text" name="cartao_sus" class="form-control"
                           value="{{ old('cartao_sus', $colaborador->cartao_sus) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- 02 - INFORMAÇÕES PROFISSIONAIS --}}
    <div class="modern-section">
        <div class="section-heading">
            <div class="section-number">02</div>
            <div>
                <h3><i class="fas fa-briefcase"></i> Informações Profissionais</h3>
                <span>Cargo, função, unidade e registro profissional</span>
            </div>
        </div>

        <div class="form-grid professional-grid">
            <div class="field">
                <label>Cargo (CBO) <span class="required">*</span></label>
                <div class="select-modern">
                    <i class="fas fa-briefcase"></i>
                    <select name="codigo" id="codigo" class="form-control select2"
                            style="width:100%" required>
                        <option value="">Selecione o CBO</option>
                        @foreach($cbos as $cbo)
                            <option value="{{ $cbo->codigo }}"
                                {{ old('codigo', $colaborador->codigo) == $cbo->codigo ? 'selected' : '' }}>
                                {{ $cbo->codigo }} - {{ $cbo->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('codigo')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Função</label>
                <div class="select-modern">
                    <i class="fas fa-cog"></i>
                    <select name="id_funcao" id="id_funcao" class="form-control select2"
                            style="width:100%">
                        <option value="">Selecione a Função</option>
                        @foreach($funcoes as $funcao)
                            <option value="{{ $funcao->id_funcao }}"
                                {{ old('id_funcao', $colaborador->id_funcao) == $funcao->id_funcao ? 'selected' : '' }}>
                                {{ $funcao->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('id_funcao')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Unidade de Lotação <span class="required">*</span></label>
                <div class="select-modern">
                    <i class="fas fa-building"></i>
                    <select name="id_unidade_exercicio" id="id_unidade_exercicio"
                            class="form-control select2" style="width:100%" required>
                        <option value="">Selecione a Unidade</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->idunidade }}"
                                {{ old('id_unidade_exercicio', $colaborador->id_unidade_exercicio) == $unidade->idunidade ? 'selected' : '' }}>
                                {{ $unidade->unidade }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('id_unidade_exercicio')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label>Número do Conselho</label>
                <div class="input-icon">
                    <i class="fas fa-certificate"></i>
                    <input type="text" name="nr_conselho" class="form-control"
                           value="{{ old('nr_conselho', $colaborador->nr_conselho) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- 03 - CONTATO E ENDEREÇO --}}
    <div class="modern-section">
        <div class="section-heading">
            <div class="section-number">03</div>
            <div>
                <h3><i class="fas fa-address-card"></i> Contato e Endereço</h3>
                <span>Informações complementares do colaborador</span>
            </div>
        </div>

        <div class="form-grid contact-grid">
            <div class="field">
                <label>Data de Nascimento</label>
                <div class="input-icon">
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" name="datanasc" class="form-control"
                           value="{{ old('datanasc', optional($colaborador->datanasc)->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="field">
                <label>Telefone</label>
                <div class="input-icon">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="telefone" class="form-control"
                           value="{{ old('telefone', $colaborador->telefone) }}">
                </div>
            </div>

            <div class="field">
                <label>CEP</label>
                <div class="input-icon">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="cep" class="form-control"
                           value="{{ old('cep', $colaborador->cep) }}">
                </div>
            </div>

            <div class="field field-address">
                <label>Endereço</label>
                <div class="input-icon">
                    <i class="fas fa-road"></i>
                    <input type="text" name="endereco" class="form-control"
                           value="{{ old('endereco', $colaborador->endereco) }}">
                </div>
            </div>

            <div class="field field-neighborhood">
                <label>Bairro</label>
                <div class="input-icon">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="bairro" class="form-control"
                           value="{{ old('bairro', $colaborador->bairro) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- AÇÕES --}}
    <div class="actions-card">
        <a href="{{ route('buscacolaboradores') }}" class="btn btn-light btn-action-cancel">
            <i class="fas fa-times"></i>
            Cancelar
        </a>

        <button type="submit" class="btn btn-primary btn-action-save">
            <i class="fas fa-save"></i>
            Salvar Alterações
        </button>
    </div>
</form>

@stop

@section('plugins.Select2', true)

@section('js')
<script>
$(document).ready(function(){

    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%',
        placeholder: 'Digite para pesquisar',
        allowClear: true
    });

});
</script>

<style>
.edit-page-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    padding:16px 20px;
    margin-bottom:14px;
    background:linear-gradient(135deg,#f8fbff 0%,#eef6ff 100%);
    border:1px solid #dce9f7;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(15,61,102,.06);
}

.edit-header-main {
    display:flex;
    align-items:center;
    gap:14px;
    min-width:0;
}

.edit-header-icon {
    width:52px;
    height:52px;
    flex:0 0 52px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:13px;
    background:#0d6efd;
    color:#fff;
    font-size:23px;
    box-shadow:0 5px 12px rgba(13,110,253,.20);
}

.edit-kicker {
    color:#6c7a89;
    font-size:10px;
    font-weight:800;
    letter-spacing:.8px;
    text-transform:uppercase;
}

.edit-page-header h1 {
    margin:1px 0 1px;
    color:#122a55;
    font-size:24px;
    font-weight:700;
}

.edit-page-header p {
    margin:0;
    color:#718096;
    font-size:12px;
}

.edit-back-btn {
    border:1px solid #cddbea;
    color:#243b5a;
    border-radius:8px;
    padding:9px 14px;
    font-weight:600;
    white-space:nowrap;
}

.modern-section,
.actions-card {
    background:#fff;
    border:1px solid #dfe8f2;
    border-radius:12px;
    margin-bottom:14px;
    box-shadow:0 3px 12px rgba(20,50,80,.05);
    overflow:hidden;
}

.section-heading {
    display:flex;
    align-items:center;
    gap:13px;
    padding:13px 17px;
    border-bottom:1px solid #e8eef5;
    background:#fbfdff;
}

.section-number {
    width:42px;
    height:42px;
    flex:0 0 42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    font-size:15px;
    font-weight:800;
}

.section-heading h3 {
    margin:0;
    color:#142c57;
    font-size:17px;
    font-weight:700;
}

.section-heading h3 i {
    color:#0d6efd;
    margin-right:6px;
}

.section-heading span {
    display:block;
    margin-top:2px;
    color:#718096;
    font-size:11px;
}

.form-grid {
    display:grid;
    gap:15px;
    padding:16px 18px 18px;
}

.personal-grid {
    grid-template-columns:2fr 1fr 1fr 1.2fr;
}

.professional-grid {
    grid-template-columns:1.35fr 1fr 1.35fr .85fr;
}

.contact-grid {
    grid-template-columns:1fr 1fr .75fr 1.6fr 1fr;
}

.field label {
    display:block;
    margin:0 0 6px;
    color:#172b4d;
    font-size:12px;
    font-weight:700;
}

.required {
    color:#dc3545;
}

.input-icon,
.select-modern {
    position:relative;
}

.input-icon > i,
.select-modern > i {
    position:absolute;
    left:11px;
    top:50%;
    transform:translateY(-50%);
    z-index:2;
    color:#7b8ba1;
    font-size:12px;
    pointer-events:none;
}

.input-icon .form-control {
    padding-left:33px;
}

.form-control {
    height:38px;
    border:1px solid #ced9e6;
    border-radius:7px;
    color:#26384f;
    font-size:12px;
    box-shadow:none;
    transition:border-color .15s ease,box-shadow .15s ease;
}

.form-control:focus {
    border-color:#80bdff;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.10);
}

.select-modern .select2-container {
    width:100% !important;
}

.select-modern .select2-selection {
    padding-left:24px !important;
}

.field-error {
    margin-top:4px;
    color:#dc3545;
    font-size:11px;
    font-weight:600;
}

.actions-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 16px;
}

.btn-action-cancel,
.btn-action-save {
    border-radius:8px;
    padding:9px 16px;
    font-size:12px;
    font-weight:700;
}

.btn-action-cancel {
    border:1px solid #d1dbe7;
    color:#52657d;
}

.btn-action-save {
    box-shadow:0 4px 10px rgba(13,110,253,.16);
}

/* Select2 */
.select2-container--bootstrap4 .select2-selection--single {
    height:38px !important;
    background:#fff !important;
    border:1px solid #ced9e6 !important;
    border-radius:7px !important;
}

.select2-container--bootstrap4
.select2-selection--single
.select2-selection__rendered {
    color:#26384f !important;
    line-height:36px !important;
    padding-left:12px !important;
    font-size:12px !important;
}

.select2-container--bootstrap4
.select2-selection--single
.select2-selection__placeholder {
    color:#7b8ba1 !important;
}

.select2-container--bootstrap4 .select2-results__option {
    color:#212529 !important;
    background:#fff !important;
    font-size:12px;
}

.select2-container--bootstrap4
.select2-results__option--highlighted[aria-selected] {
    background:#0d6efd !important;
    color:#fff !important;
}

.select2-container--bootstrap4
.select2-results__option[aria-selected="true"] {
    background:#e9f2ff !important;
    color:#212529 !important;
}

.select2-container--bootstrap4
.select2-selection--single
.select2-selection__arrow {
    height:36px !important;
}

@media (max-width:1100px) {
    .personal-grid,
    .professional-grid,
    .contact-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .field-name,
    .field-address,
    .field-neighborhood {
        grid-column:auto;
    }
}

@media (max-width:767px) {
    .edit-page-header {
        align-items:flex-start;
        flex-direction:column;
        padding:13px;
    }

    .edit-back-btn {
        width:100%;
        text-align:center;
    }

    .form-grid {
        grid-template-columns:1fr !important;
        padding:13px;
    }

    .section-heading {
        padding:11px 13px;
    }

    .section-number {
        width:36px;
        height:36px;
        flex-basis:36px;
        font-size:13px;
    }

    .section-heading h3 {
        font-size:15px;
    }

    .actions-card {
        gap:8px;
        flex-direction:column-reverse;
    }

    .btn-action-cancel,
    .btn-action-save {
        width:100%;
        text-align:center;
    }
}
</style>
@stop
