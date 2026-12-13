@extends('adminlte::page')

@section('title', 'Editar Status de Atendimento')

@section('content_header')
<div class="sis20-page-header">
    <div class="sis20-title-zone">
        <div class="sis20-title-icon">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <div class="sis20-kicker">PAINEL DE ATENDIMENTO</div>
            <h1>Editar Status</h1>
            <p>Atualize o nome e a identificação visual do status selecionado.</p>
        </div>
    </div>
    <a href="{{ route('painelstatus.index') }}" class="btn btn-light sis20-head-back">
        <i class="fas fa-arrow-left"></i>
        <span>Voltar</span>
    </a>
</div>
@stop

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="sis20-main-card h-100">
                <div class="sis20-card-head">
                    <div class="sis20-card-title">
                        <div class="sis20-card-title-icon">
                            <i class="fas fa-pen"></i>
                        </div>
                        <div>
                            <span>EDIÇÃO</span>
                            <h2>Alterar Informações</h2>
                        </div>
                    </div>
                    <div class="sis20-card-meta">
                        <i class="fas fa-hashtag"></i> ID {{ $status->id }}
                    </div>
                </div>

                <form action="{{ route('painelstatus.update', $status->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="sis20-card-body">
                        <div class="form-group sis20-field">
                            <label for="nome">
                                <i class="fas fa-tag"></i> Nome do Status
                            </label>
                            <input type="text"
                                   name="nome"
                                   id="nome"
                                   class="form-control @error('nome') is-invalid @enderror"
                                   value="{{ old('nome', $status->nome) }}"
                                   placeholder="Ex: Em Atendimento"
                                   required>
                            @error('nome')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small>Este nome será exibido no painel de atendimento.</small>
                        </div>

                        <div class="form-group sis20-field mb-0">
                            <label for="cor">
                                <i class="fas fa-palette"></i> Cor de Identificação
                            </label>

                            <div class="sis20-color-row">
                                <input type="color"
                                       name="cor"
                                       id="cor"
                                       class="sis20-color-input"
                                       value="{{ old('cor', $status->cor) }}"
                                       required>

                                <div class="sis20-color-preview" id="colorPreview">
                                    <div class="sis20-preview-dot"></div>
                                    <div>
                                        <strong id="previewName">{{ old('nome', $status->nome) }}</strong>
                                        <span id="previewHex">{{ strtoupper(old('cor', $status->cor)) }}</span>
                                    </div>
                                </div>
                            </div>

                            <small>Clique no seletor para alterar a cor exibida no painel.</small>
                        </div>
                    </div>

                    <div class="sis20-card-footer">
                        <a href="{{ route('painelstatus.index') }}" class="btn btn-light sis20-btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary sis20-btn-primary">
                            <i class="fas fa-save"></i> Atualizar Status
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sis20-side-card">
                <div class="sis20-side-head">
                    <div class="sis20-side-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div>
                        <span>PRÉ-VISUALIZAÇÃO</span>
                        <h3>Status atual</h3>
                    </div>
                </div>

                <div class="sis20-live-preview">
                    <div class="sis20-preview-label">STATUS DE ATENDIMENTO</div>
                    <div class="sis20-preview-card">
                        <span class="sis20-preview-status-dot"></span>
                        <strong id="liveStatusName">{{ old('nome', $status->nome) }}</strong>
                    </div>
                    <p>A alteração de cor e nome pode ser visualizada antes de atualizar.</p>
                </div>

                <div class="sis20-current">
                    <span>IDENTIFICAÇÃO ATUAL</span>
                    <div>
                        <span class="sis20-current-dot" style="background-color: {{ $status->cor }}"></span>
                        <strong>{{ strtoupper($status->cor) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.sis20-page-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px}.sis20-title-zone{display:flex;align-items:center;gap:13px}.sis20-title-icon{width:48px;height:48px;border-radius:14px;background:#eef5ff;color:#007bff;display:flex;align-items:center;justify-content:center;font-size:20px}.sis20-kicker{font-size:10px;font-weight:700;letter-spacing:.9px;color:#89939d}.sis20-page-header h1{margin:2px 0 0;font-size:24px;font-weight:700;color:#283542}.sis20-page-header p{margin:3px 0 0;font-size:12px;color:#6f7b86}.sis20-head-back{height:38px;border:1px solid #e3e8ed;border-radius:10px;font-size:12px;font-weight:600;padding:0 14px;display:inline-flex;align-items:center;gap:7px}.sis20-main-card,.sis20-side-card{background:#fff;border:1px solid #e7ebef;border-radius:16px;box-shadow:0 5px 20px rgba(33,37,41,.055);overflow:hidden}.sis20-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:17px 20px;border-bottom:1px solid #edf0f3}.sis20-card-title{display:flex;align-items:center;gap:11px}.sis20-card-title-icon{width:36px;height:36px;border-radius:10px;background:#f1f5f9;color:#536273;display:flex;align-items:center;justify-content:center;font-size:14px}.sis20-card-title span,.sis20-side-head>div:last-child>span,.sis20-current>span{display:block;font-size:9.5px;font-weight:700;letter-spacing:.8px;color:#9aa3ad}.sis20-card-title h2,.sis20-side-head h3{margin:2px 0 0;font-size:15px;font-weight:700;color:#2d3946}.sis20-card-meta{font-size:10.5px;color:#6f7a86;background:#f7f9fb;border:1px solid #e7ecf0;padding:6px 9px;border-radius:20px}.sis20-card-body{padding:20px}.sis20-field label{display:block;margin-bottom:7px;font-size:12px;font-weight:700;color:#46515d}.sis20-field label i{margin-right:5px;color:#7d8994}.sis20-field .form-control{height:39px;border:1px solid #dce3e9;border-radius:9px;font-size:12px;box-shadow:none}.sis20-field .form-control:focus{border-color:#80bdff;box-shadow:0 0 0 2px rgba(0,123,255,.08)}.sis20-field small{display:block;margin-top:6px;font-size:10.5px;color:#8b96a0}.sis20-color-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.sis20-color-input{width:58px;height:42px;padding:3px;border:1px solid #dce3e9;border-radius:9px;background:#fff;cursor:pointer}.sis20-color-preview{min-height:42px;display:flex;align-items:center;gap:9px;padding:7px 11px;border:1px solid #e8edf1;border-radius:10px;background:#fafbfc}.sis20-preview-dot{width:17px;height:17px;border-radius:50%;background:{{ old('cor', $status->cor) }};box-shadow:0 0 0 4px rgba(0,123,255,.08)}.sis20-color-preview strong{display:block;font-size:11.5px;color:#35414c}.sis20-color-preview span{display:block;font-size:10px;color:#9099a2;margin-top:1px}.sis20-card-footer{display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid #edf0f3;background:#fbfcfd}.sis20-card-footer .btn{height:35px;border-radius:9px;font-size:12px;font-weight:600;padding:0 13px;display:inline-flex;align-items:center;gap:6px}.sis20-btn-primary{box-shadow:0 4px 12px rgba(0,123,255,.14)}.sis20-side-card{padding:18px}.sis20-side-head{display:flex;align-items:center;gap:10px;padding-bottom:15px;border-bottom:1px solid #edf0f3}.sis20-side-icon{width:36px;height:36px;border-radius:10px;background:#eef5ff;color:#007bff;display:flex;align-items:center;justify-content:center;font-size:14px}.sis20-live-preview{padding:18px 0}.sis20-preview-label{font-size:9.5px;font-weight:700;letter-spacing:.7px;color:#98a2ac;margin-bottom:8px}.sis20-preview-card{display:flex;align-items:center;gap:10px;padding:13px 14px;border-radius:12px;background:#f7f9fb;border:1px solid #e7ecf0}.sis20-preview-status-dot{width:12px;height:12px;border-radius:50%;background:{{ old('cor', $status->cor) }};box-shadow:0 0 0 5px rgba(0,123,255,.08);flex:0 0 auto}.sis20-preview-card strong{font-size:13px;color:#2f3c49}.sis20-live-preview p{margin:10px 0 0;font-size:10.5px;color:#88939d;line-height:1.45}.sis20-current{padding:11px 12px;border-radius:10px;background:#f8fafc;border:1px solid #e9edf1}.sis20-current>div{display:flex;align-items:center;gap:7px;margin-top:7px}.sis20-current>div strong{font-size:11px;color:#48535f}.sis20-current-dot{width:12px;height:12px;border-radius:50%;display:inline-block}@media(max-width:767px){.sis20-page-header{align-items:flex-start;flex-direction:column}.sis20-head-back{width:100%;justify-content:center}.sis20-title-icon{width:42px;height:42px;border-radius:12px;font-size:18px}.sis20-page-header h1{font-size:21px}.sis20-card-head{align-items:flex-start;flex-direction:column;padding:15px}.sis20-card-body{padding:15px}.sis20-card-footer{flex-direction:column-reverse}.sis20-card-footer .btn{width:100%;justify-content:center}}
</style>
@stop

@section('js')
<script>
$(function(){
    function atualizarPreview() {
        var cor = $('#cor').val() || '{{ $status->cor }}';
        var nome = $.trim($('#nome').val()) || '{{ $status->nome }}';

        $('#previewName').text(nome);
        $('#previewHex').text(cor.toUpperCase());
        $('#liveStatusName').text(nome);

        $('.sis20-preview-dot, .sis20-preview-status-dot').css('background-color', cor);
        $('.sis20-preview-dot').css('box-shadow', '0 0 0 4px ' + cor + '22');
        $('.sis20-preview-status-dot').css('box-shadow', '0 0 0 5px ' + cor + '22');
    }

    $('#cor, #nome').on('input change keyup', atualizarPreview);
    atualizarPreview();
});
</script>
@stop
