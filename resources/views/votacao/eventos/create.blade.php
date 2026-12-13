@extends('adminlte::page')

@section('title', 'Criar Votação')

@section('content_header')
<div class="evento-header">
    <div class="evento-header-main">
        <div class="evento-header-icon"><i class="fas fa-vote-yea"></i></div>
        <div>
            <h1>Criar Novo Evento</h1>
            <div class="evento-header-subtitle">Preencha os dados para criar um novo evento de votação.</div>
        </div>
    </div>
    <a href="{{ route('votacao-eventos.index') }}" class="btn btn-light evento-btn-voltar">
        <i class="fas fa-arrow-left"></i> Voltar para a lista
    </a>
</div>
@stop

@section('content')
<div class="evento-page">
    @if ($errors->any())
        <div class="alert alert-danger evento-alert"><i class="fas fa-exclamation-circle mr-1"></i><strong>Verifique os campos abaixo.</strong><ul class="mb-0 mt-1">@foreach ($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger evento-alert"><i class="fas fa-exclamation-circle mr-1"></i>{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success evento-alert"><i class="fas fa-check-circle mr-1"></i>{{ session('success') }}</div>
    @endif

    <form action="{{ route('votacao-eventos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

        <div class="evento-grid-top">
            <div class="evento-card evento-card-foto">
                <div class="evento-section-head">
                    <div class="evento-section-icon blue"><i class="fas fa-image"></i></div>
                    <div><h3>Imagem do Evento</h3><span>Selecione uma imagem para representar o evento.</span></div>
                </div>
                <div class="foto-preview-box">
                    <img id="previewFoto" src="{{ asset('assets/img/photo1.png') }}" alt="Pré-visualização">
                </div>
                <div class="custom-file evento-file">
                    <input type="file" name="foto" id="foto" class="custom-file-input" accept="image/*">
                    <label class="custom-file-label" for="foto">Escolher imagem...</label>
                </div>
                <small class="evento-help">Formatos permitidos: JPG, JPEG e PNG.</small>
            </div>

            <div class="evento-card">
                <div class="evento-section-head">
                    <div class="evento-section-icon blue"><i class="fas fa-user"></i></div>
                    <div><h3>Dados do Evento</h3><span>Informações principais sobre o evento de votação.</span></div>
                </div>

                <div class="form-group">
                    <label for="titulo">Nome do Evento <span class="text-danger">*</span></label>
                    <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ex.: Eleição CIPA 2026" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao" rows="3" class="form-control" placeholder="Descreva o objetivo e demais informações do evento..."></textarea>
                </div>

                <div class="row compact-row">
                    <div class="col-md-6"><div class="form-group"><label for="inicio">Data/Hora Início <span class="text-danger">*</span></label><input type="datetime-local" name="inicio" id="inicio" class="form-control" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="fim">Data/Hora Fim <span class="text-danger">*</span></label><input type="datetime-local" name="fim" id="fim" class="form-control" required></div></div>
                </div>
            </div>
        </div>

        <div class="evento-card resultado-card">
            <div class="evento-section-head">
                <div class="evento-section-icon green"><i class="fas fa-chart-bar"></i></div>
                <div><h3>Divulgação do Resultado</h3><span>Defina quando o resultado da votação ficará disponível.</span></div>
            </div>
            <div class="resultado-grid">
                <div>
                    <div class="form-group mb-0">
                        <label for="resultado_em">Data/Hora da Divulgação <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="resultado_em" id="resultado_em" class="form-control" required>
                    </div>
                    <small class="evento-help">O resultado ficará disponível nesta data e hora para os participantes aptos que registraram voto neste evento.<br>A divulgação deve ocorrer no mesmo horário ou após o encerramento da votação.</small>
                </div>
                <div class="regra-info">
                    <div class="regra-info-icon"><i class="fas fa-info-circle"></i></div>
                    <div><strong>Regra de apresentação dos resultados:</strong><br>Eventos da mesma unidade que possuem a mesma data e horário de divulgação do resultado serão apresentados como uma única apuração.<br>Os cargos serão exibidos separados dentro do resultado da eleição.</div>
                </div>
            </div>
        </div>

        <div class="evento-grid-bottom">
            <div class="evento-card">
                <div class="evento-section-head">
                    <div class="evento-section-icon green"><i class="fas fa-cog"></i></div>
                    <div><h3>Status</h3><span>Defina se o evento ficará ativo ou inativo.</span></div>
                </div>
                <div class="form-group mb-0">
                    <label for="ativo">Status</label>
                    <select name="ativo" id="ativo" class="form-control">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
            </div>

            <div class="evento-card">
                <div class="evento-section-head">
                    <div class="evento-section-icon purple"><i class="fas fa-shield-alt"></i></div>
                    <div><h3>Regras da Eleição</h3><span>Configure as regras de participação e votação.</span></div>
                </div>

                <div class="switch-list">
                    <div class="switch-item">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="validar_unidade" name="validar_unidade" value="1">
                            <label class="custom-control-label" for="validar_unidade">Validar Unidade</label>
                        </div>
                    </div>
                    <div class="switch-item">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="validar_cbo" name="validar_cbo" value="1">
                            <label class="custom-control-label" for="validar_cbo">Validar CBO</label>
                        </div>
                    </div>
                </div>

                <div id="divUnidades" class="conditional-box" style="display:none;">
                    <div class="form-group mb-0">
                        <label><i class="fas fa-hospital mr-1"></i> Unidades Permitidas</label>
                        <select name="unidades[]" class="form-control select2" multiple style="width:100%;">
                            @foreach ($unidades as $unidade)<option value="{{ $unidade->idunidade }}">{{ $unidade->unidade }}</option>@endforeach
                        </select>
                        <small class="evento-help">Se habilitado, somente usuários destas unidades poderão participar.</small>
                    </div>
                </div>

                <div id="divCbos" class="conditional-box" style="display:none;">
                    <div class="form-group mb-0">
                        <label><i class="fas fa-user-md mr-1"></i> CBOs Permitidos</label>
                        <select name="cbos[]" class="form-control select2" multiple style="width:100%;">
                            @foreach ($cbos as $cbo)<option value="{{ $cbo->codigo }}">{{ $cbo->codigo }} - {{ $cbo->descricao }}</option>@endforeach
                        </select>
                        <small class="evento-help">Se habilitado, somente usuários com estes CBOs poderão participar.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="evento-footer">
            <a href="{{ route('votacao-eventos.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Criar Evento</button>
        </div>
    </form>
</div>
@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.content-header{padding:10px 20px 8px!important}.content{padding:0 20px 20px!important}.evento-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:12px}.evento-header-main{display:flex;align-items:center;gap:11px}.evento-header-icon{width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:#e9f2ff;color:#2563eb;font-size:16px}.evento-header h1{margin:0;color:#172554;font-size:24px;line-height:1.2;font-weight:700}.evento-header-subtitle{margin-top:3px;color:#64748b;font-size:12px}.evento-btn-voltar{min-height:36px;padding:8px 13px;border:1px solid #d5dfeb;border-radius:7px;background:#f8fafc;color:#334155;font-size:12px;font-weight:700}.evento-btn-voltar i{margin-right:5px}.evento-page{font-size:12.5px}.evento-alert{margin-bottom:10px;padding:8px 11px;border-radius:7px;font-size:12px}.evento-grid-top{display:grid;grid-template-columns:360px minmax(0,1fr);gap:12px}.evento-grid-bottom{display:grid;grid-template-columns:360px minmax(0,1fr);gap:12px;margin-top:12px}.evento-card{border:1px solid #dbe4ee;border-radius:10px;background:#fff;box-shadow:0 3px 14px rgba(15,23,42,.045);padding:14px}.evento-section-head{display:flex;align-items:center;gap:9px;margin-bottom:12px}.evento-section-icon{width:31px;height:31px;flex:0 0 31px;display:flex;align-items:center;justify-content:center;border-radius:8px;font-size:12px}.evento-section-icon.blue{background:#e9f2ff;color:#2563eb}.evento-section-icon.green{background:#eafaf1;color:#16a34a}.evento-section-icon.purple{background:#f0edff;color:#6d5dfc}.evento-section-head h3{margin:0;color:#172554;font-size:15px;font-weight:700;line-height:1.2}.evento-section-head span{display:block;margin-top:2px;color:#64748b;font-size:11px;line-height:1.25}.foto-preview-box{height:190px;border:1px dashed #cbd9e8;border-radius:9px;background:#f8fbfe;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:9px}.foto-preview-box img{width:100%;height:100%;object-fit:cover}.evento-file{height:38px;margin-bottom:4px}.evento-file .custom-file-label{height:38px;border-radius:6px;border-color:#cbd7e3;font-size:12px;padding:9px}.evento-help{display:block;color:#64748b;font-size:10.5px;line-height:1.4;margin-top:4px}.form-group{margin-bottom:9px}.form-group label{display:block;margin-bottom:4px;color:#334155;font-size:12px;font-weight:700}.form-control{height:38px;border:1px solid #cbd7e3;border-radius:6px;font-size:12px;padding:7px 9px;color:#1e293b;box-shadow:none!important}.form-control:focus{border-color:#2563eb;box-shadow:0 0 0 2px rgba(37,99,235,.08)!important}.compact-row{margin-left:-5px;margin-right:-5px}.compact-row>[class*=col-]{padding-left:5px;padding-right:5px}.compact-row .form-group{margin-bottom:0}textarea.form-control{height:auto;min-height:78px;resize:vertical}.resultado-card{margin-top:12px}.resultado-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(300px,.85fr);gap:14px;align-items:start}.regra-info{display:flex;gap:9px;padding:11px 12px;border:1px solid #cfe0f4;border-radius:8px;background:#eef6ff;color:#475569;font-size:11px;line-height:1.45}.regra-info strong{color:#1d4ed8}.regra-info-icon{color:#2563eb;font-size:16px}.switch-list{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:11px}.switch-item{padding:9px 10px;border:1px solid #e5ebf1;border-radius:8px;background:#fbfdff}.custom-control-label{font-size:12px;font-weight:700;color:#334155;padding-top:1px}.conditional-box{margin-top:9px;padding:10px;border:1px solid #e1e8f0;border-radius:8px;background:#f8fafc}.select2-container--default .select2-selection--multiple{min-height:38px;border:1px solid #cbd7e3!important;border-radius:6px!important;background:#fff!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{font-size:11px;background:#2563eb!important;border-color:#2563eb!important;color:#fff!important}.select2-container--default .select2-results__option{font-size:12px;color:#212529;background:#fff}.select2-container--default .select2-results__option--highlighted{background:#2563eb;color:#fff}.evento-footer{display:flex;justify-content:flex-end;gap:7px;margin-top:12px;padding:9px 0 0;border-top:1px solid #e2e8f0}.evento-footer .btn{min-height:36px;padding:7px 14px;border-radius:6px;font-size:12px;font-weight:700}.evento-footer .btn i{font-size:13px;margin-right:4px}.evento-footer .btn-primary{background:#2563eb;border-color:#2563eb}.evento-footer .btn-secondary{background:#fff;border-color:#cbd5e1;color:#475569}
@media(max-width:992px){.evento-grid-top,.evento-grid-bottom{grid-template-columns:1fr}.resultado-grid{grid-template-columns:1fr}.foto-preview-box{height:180px}}
@media(max-width:767.98px){.content-header{padding:9px 10px 8px!important}.content{padding:0 9px 12px!important}.evento-header{align-items:stretch;flex-direction:column;gap:8px}.evento-header h1{font-size:20px}.evento-header-subtitle{font-size:11px}.evento-btn-voltar{width:100%;text-align:center}.evento-card{padding:11px}.evento-section-head{margin-bottom:10px}.evento-section-head h3{font-size:14px}.evento-section-head span{font-size:10.5px}.resultado-grid{gap:9px}.switch-list{grid-template-columns:1fr}.evento-footer{flex-direction:column-reverse}.evento-footer .btn{width:100%}.foto-preview-box{height:180px}}
@media(max-width:400px){.evento-header h1{font-size:18px}.evento-header-subtitle{font-size:10.5px}.evento-card{padding:9px}.foto-preview-box{height:150px}.evento-section-head span{display:none}}
</style>
@stop

@section('js')


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>


$(function () {



    /*
    |--------------------------------------------------------------------------
    | SELECT2
    |--------------------------------------------------------------------------
    */


    $('.select2').select2({

        placeholder:'Selecione...',

        width:'100%',

        allowClear:true

    });





    /*
    |--------------------------------------------------------------------------
    | PREVIEW FOTO
    |--------------------------------------------------------------------------
    */


    $('#foto').change(function () {


        let arquivo = this.files[0];


        if (!arquivo) {

            return;

        }



        $('.custom-file-label').text(arquivo.name);



        let reader = new FileReader();



        reader.onload = function(e){


            $('#previewFoto')
                .attr('src', e.target.result);


        };



        reader.readAsDataURL(arquivo);



    });






    /*
    |--------------------------------------------------------------------------
    | VALIDAR UNIDADE
    |--------------------------------------------------------------------------
    */


    $('#validar_unidade').change(function () {



        if ($(this).is(':checked')) {



            $('#divUnidades')
                .slideDown();



        } else {



            $('#divUnidades')
                .slideUp();



            $('select[name="unidades[]"]')
                .val(null)
                .trigger('change');



        }


    });







    /*
    |--------------------------------------------------------------------------
    | VALIDAR CBO
    |--------------------------------------------------------------------------
    */


    $('#validar_cbo').change(function () {



        if ($(this).is(':checked')) {



            $('#divCbos')
                .slideDown();



        } else {



            $('#divCbos')
                .slideUp();



            $('select[name="cbos[]"]')
                .val(null)
                .trigger('change');



        }


    });







    /*
    |--------------------------------------------------------------------------
    | RESTAURA ESTADO INICIAL
    |--------------------------------------------------------------------------
    */


    if ($('#validar_unidade').is(':checked')) {


        $('#divUnidades').show();


    }



    if ($('#validar_cbo').is(':checked')) {


        $('#divCbos').show();


    }



});



</script>


@stop
