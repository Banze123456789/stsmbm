@extends('adminlte::page')

@section('title', 'Editar Equipamento')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-laptop"></i>
        Editar Equipamento
    </h1>


    <a href="{{ route('equipamentos.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>

</div>

@stop





@section('content')


<div class="card card-primary">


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

      action="{{ route('equipamentos.update',$equipamento->id) }}"

      enctype="multipart/form-data">



@csrf

@method('PUT')







<div class="row">



<div class="col-md-6">


<div class="form-group">


<label>

Categoria

<span class="text-danger">*</span>

</label>




<select name="equipamento_categoria_id"

        class="form-control"

        required>



<option value="">

Selecione...

</option>





@foreach($categorias as $categoria)



<option value="{{ $categoria->id }}"


{{ old(
'equipamento_categoria_id',
$equipamento->equipamento_categoria_id
) == $categoria->id ? 'selected':'' }}


>


{{ $categoria->descricao }}


</option>




@endforeach




</select>



</div>


</div>







<div class="col-md-6">


<div class="form-group">


<label>

Descrição

<span class="text-danger">*</span>

</label>




<input type="text"

       name="descricao"

       class="form-control"

       value="{{ old('descricao',$equipamento->descricao) }}"

       required>



</div>


</div>



</div>








<div class="row">



<div class="col-md-6">


<div class="form-group">


<label>

Marca

</label>



<input type="text"

       name="marca"

       class="form-control"

       value="{{ old('marca',$equipamento->marca) }}">



</div>


</div>








<div class="col-md-6">


<div class="form-group">


<label>

Modelo

</label>



<input type="text"

       name="modelo"

       class="form-control"

       value="{{ old('modelo',$equipamento->modelo) }}">



</div>


</div>



</div>








<div class="row">


<div class="col-md-6">


<div class="form-group">


<label>

Alterar Foto

</label>



<input type="file"

       name="foto"

       id="foto"

       accept="image/jpeg,image/png,image/webp"

       class="form-control-file">





<small class="text-muted">


Caso não selecione uma nova foto,

a atual será mantida.


<br>


Formatos:

JPG, PNG, WEBP


<br>


Máximo:

2MB


</small>


</div>


</div>



</div>







<div class="row">


<div class="col-md-6">


<div class="card">


<div class="card-header">


Foto do Equipamento


</div>





<div class="card-body text-center">




@if($equipamento->foto)



<img id="previewFoto"

     src="{{ asset('storage/'.$equipamento->foto) }}"

     class="img-thumbnail"

     style="max-height:250px;">





<div id="semFoto"

     class="text-muted d-none">


<i class="fas fa-image fa-4x"></i>


<br>


Sem foto cadastrada


</div>





@else



<img id="previewFoto"

     src=""

     class="img-thumbnail d-none"

     style="max-height:250px;">





<div id="semFoto"

     class="text-muted">


<i class="fas fa-image fa-4x"></i>


<br>


Sem foto cadastrada


</div>




@endif





</div>


</div>


</div>


</div>
id="8x4f2m"
<div class="form-group mt-3">


<label>

Observação

</label>




<textarea name="observacao"

          rows="4"

          class="form-control"

          placeholder="Informações adicionais">{{ old('observacao',$equipamento->observacao) }}</textarea>



</div>









<div class="form-group">


<label>

Status

</label>





<select name="ativo"

        class="form-control">





<option value="1"


{{ old('ativo',$equipamento->ativo) == 1 ? 'selected':'' }}

>


Ativo


</option>







<option value="0"


{{ old('ativo',$equipamento->ativo) == 0 ? 'selected':'' }}

>


Inativo


</option>





</select>




</div>









<hr>









<button type="submit"

        class="btn btn-success">



<i class="fas fa-save"></i>


Salvar Alterações



</button>









<a href="{{ route('equipamentos.index') }}"

   class="btn btn-secondary">



<i class="fas fa-times"></i>


Cancelar



</a>







</form>




</div>


</div>




@stop











@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>





<script>


document

.getElementById('foto')

.addEventListener('change', function(event){





const arquivo = event.target.files[0];





if(!arquivo){


return;


}








if(arquivo.size > 2097152){





Swal.fire({


icon:'error',


title:'Arquivo muito grande',


text:'A foto deve possuir no máximo 2MB.'



});





this.value='';




return;



}









const leitor = new FileReader();








leitor.onload = function(e){






$('#previewFoto')

.attr('src',e.target.result)

.removeClass('d-none');






$('#semFoto')

.addClass('d-none');





}








leitor.readAsDataURL(arquivo);






});




</script>



@stop