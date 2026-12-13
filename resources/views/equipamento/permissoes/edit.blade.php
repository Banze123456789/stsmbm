@extends('adminlte::page')

@section('title', 'Editar Permissão')


@section('content_header')

<div class="sis20-page-header d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1><i class="fas fa-user-lock text-primary"></i>Editar Permissão de Analista</h1>
        <span class="sis20-page-subtitle">Atualize o status de acesso do analista.</span>
    </div>
    <div class="sis20-page-actions">
        <a href="{{ route('permissoes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Voltar
        </a>
    </div>
</div>

@stop







@section('content')



<div class="card sis20-form-card">



<div class="card-body">





@if($errors->any())


<div class="alert alert-danger">


<strong>
Verifique os campos abaixo:
</strong>


<ul class="mb-0">


@foreach($errors->all() as $erro)


<li>

{{ $erro }}

</li>


@endforeach


</ul>


</div>


@endif







<form method="POST"
      action="{{ route('permissoes.update',$permissao->id) }}">


@csrf

@method('PUT')







<div class="form-group">


<label>

Analista

</label>



<input type="text"
       class="form-control"
       value="{{ $permissao->usuario->nome ?? '-' }}"
       readonly>



</div>









<div class="form-group">


<label>

Status

</label>




<select name="ativo"
        class="form-control">





<option value="1"

{{ $permissao->ativo ? 'selected' : '' }}

>

Ativo

</option>






<option value="0"

{{ !$permissao->ativo ? 'selected' : '' }}

>

Inativo

</option>





</select>



</div>








<button type="submit"
        class="btn btn-success sis20-action-btn">


<i class="fas fa-save"></i>


Salvar Alterações


</button>







<a href="{{ route('permissoes.index') }}"
   class="btn btn-secondary sis20-action-btn">


<i class="fas fa-times"></i>


Cancelar


</a>





</form>



</div>



</div>



@stop

@section('css')
<style>

/* =========================================================
   SIS20 — padrão visual moderno e compacto
   Apenas apresentação; lógica/rotas/variáveis preservadas.
   ========================================================= */
.sis20-page-header {
    margin-bottom: 14px;
}

.sis20-page-header h1 {
    margin: 0;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 600;
    color: #343a40;
}

.sis20-page-header h1 i {
    font-size: 20px;
    margin-right: 7px;
}

.sis20-page-subtitle {
    display: block;
    margin-top: 3px;
    font-size: 12px;
    color: #6c757d;
}

.sis20-page-actions .btn {
    font-size: 12px;
    line-height: 1.25;
    padding: 6px 10px;
    border-radius: 5px;
}

.sis20-form-card {
    max-width: 820px;
    margin: 0 auto;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,.055);
    overflow: hidden;
}

.sis20-form-card .card-header {
    padding: 11px 16px;
    background: #fff;
    border-bottom: 1px solid #e9ecef;
}

.sis20-form-card .card-title {
    margin: 0;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 600;
    color: #343a40;
}

.sis20-form-card .card-title i {
    font-size: 13px;
    margin-right: 6px;
}

.sis20-form-card .card-body {
    padding: 17px 18px;
}

.sis20-form-card .form-group {
    margin-bottom: 14px;
}

.sis20-form-card label {
    display: block;
    margin-bottom: 5px;
    font-size: 12px;
    font-weight: 600;
    color: #495057;
}

.sis20-form-card .form-control,
.sis20-form-card select.form-control {
    height: 36px;
    min-height: 36px;
    padding: 6px 10px;
    font-size: 12px;
    line-height: 1.4;
    border-radius: 5px;
    border-color: #ced4da;
}

.sis20-form-card .form-control:focus {
    box-shadow: 0 0 0 2px rgba(0,123,255,.10);
}

.sis20-form-card .card-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
    padding: 10px 16px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.sis20-form-card .btn {
    font-size: 12px;
    line-height: 1.25;
    padding: 6px 11px;
    border-radius: 5px;
}

.sis20-form-card .btn i {
    font-size: 11px;
    margin-right: 4px;
}

.sis20-alert {
    max-width: 820px;
    margin: 0 auto 10px;
    padding: 8px 11px;
    font-size: 12px;
    border-radius: 5px;
}

.sis20-alert ul {
    font-size: 11px;
}

@media (max-width: 767.98px) {
    .sis20-page-header h1 {
        font-size: 22px;
    }

    .sis20-page-header {
        margin-bottom: 10px;
    }

    .sis20-page-actions {
        width: 100%;
        margin-top: 8px;
    }

    .sis20-page-actions .btn {
        width: 100%;
    }

    .sis20-form-card {
        max-width: none;
        border-radius: 6px;
    }

    .sis20-form-card .card-body {
        padding: 14px 12px;
    }

    .sis20-form-card .card-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .sis20-form-card .card-footer .btn {
        width: 100%;
    }
}

</style>
@stop
