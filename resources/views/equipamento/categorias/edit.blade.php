@extends('adminlte::page')

@section('title', 'Nova Categoria de Equipamento')

@section('content_header')

<div class="sis20-form-header">
    <div class="sis20-title-zone">
        <div class="sis20-title-icon">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <h1>Editar Categoria de Equipamento</h1>
            <p>Atualize os dados da categoria selecionada.</p>
        </div>
    </div>

    <a href="{{ route('categorias.index') }}" class="btn btn-secondary sis20-back-btn">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>
</div>

@stop

@section('content')

<div class="sis20-form-grid">

    <div class="sis20-form-card">

        <div class="sis20-card-head">
            <div class="sis20-card-icon"><i class="fas fa-edit"></i></div>
            <div>
                <span>EDIÇÃO</span>
                <h2>Informações da categoria</h2>
            </div>
        </div>

        <div class="sis20-card-body">

        @if($errors->any())

            <div class="alert alert-danger sis20-alert">

                <strong>Verifique os campos abaixo:</strong>

                <ul class="mb-0">

                    @foreach($errors->all() as $erro)

                        <li>{{ $erro }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form method="POST"
              action="{{ route('categorias.store') }}">

            @csrf

            <div class="sis20-field">

                <label>
                    <i class="fas fa-tag text-primary"></i>
                    Descrição
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                        name="descricao"
                        class="form-control"
                        value="{{ old('descricao', $categoria->descricao) }}"
                        required
                        maxlength="100"
                      
                       placeholder="Ex: Notebook, Monitor, Impressora">

            </div>

            <div class="sis20-field">

                <label>
                    <i class="fas fa-toggle-on text-success"></i>
                    Status
                </label>

                <select name="ativo" class="form-control">

                    <option value="1"
                        {{ old('ativo','1') == '1' ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo') == '0' ? 'selected' : '' }}>
                        Inativo
                    </option>

                </select>

            </div>

            </div>

            <div class="sis20-form-footer">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Salvar Categoria
                </button>
            </div>

        </form>

        </div>
    </div>

    <aside class="sis20-help-card">
        <div class="sis20-help-top"><i class="fas fa-sync-alt"></i></div>
        <h3>Atualização da categoria</h3>
        <p>Revise a descrição e o status antes de salvar as alterações.</p>

        <div class="sis20-help-item">
            <i class="fas fa-check-circle"></i>
            <span>A descrição deve identificar claramente o grupo de equipamento.</span>
        </div>

        <div class="sis20-help-item">
            <i class="fas fa-check-circle"></i>
            <span>Use Inativo quando a categoria não deverá mais ser utilizada.</span>
        </div>

        <div class="sis20-help-item">
            <i class="fas fa-check-circle"></i>
            <span>As alterações ficam vinculadas à categoria atual.</span>
        </div>
    </aside>

</div>

@stop

@section('css')
<style>
.sis20-form-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    margin-bottom:18px;
}
.sis20-title-zone{
    display:flex;
    align-items:center;
    gap:12px;
}
.sis20-title-icon{
    width:46px;
    height:46px;
    border-radius:13px;
    background:#f0f5ff;
    color:#007bff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:19px;
}
.sis20-form-header h1{
    margin:0;
    font-size:24px;
    font-weight:700;
    color:#273442;
}
.sis20-form-header p{
    margin:3px 0 0;
    font-size:12px;
    color:#7c8793;
}
.sis20-back-btn{
    height:37px;
    border-radius:9px;
    padding:0 13px;
    display:inline-flex;
    align-items:center;
    gap:7px;
    font-size:12px;
    font-weight:600;
}
.sis20-form-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) 280px;
    gap:16px;
}
.sis20-form-card,
.sis20-help-card{
    background:#fff;
    border:1px solid #e6eaee;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(33,37,41,.05);
    overflow:hidden;
}
.sis20-card-head{
    display:flex;
    align-items:center;
    gap:10px;
    padding:15px 18px;
    border-bottom:1px solid #edf0f3;
}
.sis20-card-icon{
    width:34px;
    height:34px;
    border-radius:10px;
    background:#f3f6fa;
    color:#536273;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
}
.sis20-card-head span{
    display:block;
    font-size:9.5px;
    text-transform:uppercase;
    letter-spacing:.75px;
    font-weight:700;
    color:#9aa3ad;
}
.sis20-card-head h2{
    margin:2px 0 0;
    font-size:15px;
    font-weight:700;
    color:#2d3946;
}
.sis20-card-body{
    padding:19px;
}
.sis20-field{
    margin-bottom:16px;
}
.sis20-field:last-child{
    margin-bottom:0;
}
.sis20-field label{
    display:flex;
    align-items:center;
    gap:5px;
    font-size:12px;
    font-weight:600;
    color:#4d5966;
    margin-bottom:6px;
}
.sis20-field .form-control{
    height:38px;
    border-radius:9px;
    border:1px solid #dfe5eb;
    font-size:12px;
    box-shadow:none;
    transition:border-color .15s, box-shadow .15s;
}
.sis20-field .form-control:focus{
    border-color:#9fc5f8;
    box-shadow:0 0 0 3px rgba(0,123,255,.08);
}
.sis20-help-card{
    padding:18px;
}
.sis20-help-top{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#eef5ff;
    color:#007bff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    margin-bottom:12px;
}
.sis20-help-card h3{
    font-size:14px;
    font-weight:700;
    color:#34404d;
    margin:0 0 6px;
}
.sis20-help-card p{
    font-size:11.5px;
    line-height:1.55;
    color:#7b8793;
    margin:0;
}
.sis20-help-item{
    display:flex;
    align-items:flex-start;
    gap:8px;
    margin-top:13px;
    font-size:11px;
    color:#5f6b77;
}
.sis20-help-item i{
    color:#28a745;
    margin-top:2px;
}
.sis20-form-footer{
    display:flex;
    justify-content:flex-end;
    gap:8px;
    padding:14px 19px;
    background:#fafbfc;
    border-top:1px solid #edf0f3;
}
.sis20-form-footer .btn{
    height:36px;
    border-radius:9px;
    padding:0 13px;
    font-size:12px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:6px;
}
.sis20-alert{
    margin-bottom:16px;
    border-radius:10px;
    font-size:12px;
}
@media(max-width:900px){
    .sis20-form-grid{grid-template-columns:1fr;}
}
@media(max-width:767px){
    .sis20-form-header{
        flex-direction:column;
        align-items:stretch;
    }
    .sis20-back-btn{
        width:100%;
        justify-content:center;
    }
    .sis20-form-header h1{font-size:21px;}
    .sis20-form-footer{
        flex-direction:column-reverse;
    }
    .sis20-form-footer .btn{width:100%;justify-content:center;}
}
</style>
@stop
