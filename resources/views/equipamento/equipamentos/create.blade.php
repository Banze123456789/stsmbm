@extends('adminlte::page')

@section('title', 'Novo Equipamento')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">


<h1>

    <i class="fas fa-laptop"></i>

    Novo Equipamento

</h1>



<a href="{{ route('equipamentos.index') }}"
   class="btn btn-secondary">


    <i class="fas fa-arrow-left"></i>

    Voltar


</a>


</div>

@stop







@section('content')


<div class="card">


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
      action="{{ route('equipamentos.store') }}"
      enctype="multipart/form-data">


@csrf







<div class="row">



<div class="col-md-6">


<div class="form-group">



<label>

Categoria

<span class="text-danger">
*
</span>

</label>





<select name="equipamento_categoria_id"
        class="form-control @error('equipamento_categoria_id') is-invalid @enderror"
        required>



<option value="">

Selecione...

</option>





@foreach($categorias as $categoria)



<option value="{{ $categoria->id }}"
{{ old('equipamento_categoria_id') == $categoria->id ? 'selected':'' }}>


{{ $categoria->descricao }}


</option>





@endforeach





</select>





@error('equipamento_categoria_id')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror




</div>



</div>









<div class="col-md-6">



<div class="form-group">



<label>


Descrição

<span class="text-danger">
*
</span>


</label>






<input type="text"
       name="descricao"
       class="form-control @error('descricao') is-invalid @enderror"
       value="{{ old('descricao') }}"
       placeholder="Ex: Notebook Dell Latitude"
       required>





@error('descricao')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror




</div>



</div>



</div>









<div class="row">





<div class="col-md-4">


<div class="form-group">


<label>

Marca

</label>




<input type="text"
       name="marca"
       class="form-control"
       value="{{ old('marca') }}"
       placeholder="Ex: Dell">



</div>


</div>








<div class="col-md-4">


<div class="form-group">


<label>

Modelo

</label>




<input type="text"
       name="modelo"
       class="form-control"
       value="{{ old('modelo') }}"
       placeholder="Ex: Latitude 5420">



</div>


</div>








<div class="col-md-4">


<div class="form-group">


<label>

Foto do Equipamento

</label>




<input type="file"
       name="foto"
       id="foto"
       accept="image/jpeg,image/png,image/webp"
       class="form-control-file">






<small class="text-muted">

Formatos permitidos:
JPG, PNG, WEBP.

<br>

Tamanho máximo:
2MB.

</small>



</div>


</div>




</div>









<div class="row">


<div class="col-md-6">



<div class="card">


<div class="card-header">

Preview da Foto

</div>




<div class="card-body text-center">





<img id="previewFoto"
     src=""
     class="img-thumbnail d-none"
     style="max-height:250px;">






<div id="semFoto"
     class="text-muted">



<i class="fas fa-image fa-4x"></i>


<br>


Nenhuma imagem selecionada



</div>





</div>



</div>



</div>


</div>









<div class="form-group">



<label>

Observação

</label>





<textarea name="observacao"
          rows="4"
          class="form-control"
          placeholder="Informações adicionais do equipamento">{{ old('observacao') }}</textarea>




</div>









<hr>








<button type="submit"
        class="btn btn-success">


<i class="fas fa-save"></i>


Salvar Equipamento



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





leitor.onload=function(e){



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