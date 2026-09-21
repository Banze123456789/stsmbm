@extends('adminlte::page')

@section('title', 'Abrir Atendimento')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-tools"></i>
        Abertura de Atendimento
    </h1>


    <a href="{{ route('atendimentos.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>
        Voltar

    </a>

</div>

@stop



@section('content')


<div class="card card-primary">


<form method="POST"
      action="{{ route('atendimentos.store') }}"
      enctype="multipart/form-data">

@csrf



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





<div class="row">


<div class="col-md-6">


<div class="form-group">

<label>
Equipamento
<span class="text-danger">*</span>
</label>


<select name="equipamento_id"
        class="form-control"
        required>


<option value="">
Selecione o equipamento
</option>



@foreach($equipamentos as $equipamento)


<option value="{{ $equipamento->id }}"
{{ old('equipamento_id') == $equipamento->id ? 'selected':'' }}>


{{ $equipamento->descricao }}


@if($equipamento->marca)

- {{ $equipamento->marca }}

@endif


@if($equipamento->modelo)

- {{ $equipamento->modelo }}

@endif


@if($equipamento->patrimonio)

(Patrimônio:
{{ $equipamento->patrimonio }}
)

@endif


</option>


@endforeach


</select>


</div>


</div>





<div class="col-md-6">


<div class="form-group">


<label>

Unidade Origem

<span class="text-danger">*</span>

</label>



<select name="unidade_origem_id"
        class="form-control"
        required>


<option value="">
Selecione a unidade
</option>



@foreach($unidades as $unidade)


<option value="{{ $unidade->idunidade }}"
{{ old('unidade_origem_id') == $unidade->idunidade ? 'selected':'' }}>


{{ $unidade->unidade }}


</option>


@endforeach


</select>


</div>


</div>


</div>





<div class="row">


<div class="col-md-6">


<div class="form-group">


<label>

Status Inicial

<span class="text-danger">*</span>

</label>



<select name="equipamento_status_id"
        class="form-control"
        required>


<option value="">
Selecione o encaminhamento
</option>



@foreach($status as $item)


<option value="{{ $item->id }}"
{{ old('equipamento_status_id') == $item->id ? 'selected':'' }}>


{{ $item->descricao }}


</option>


@endforeach



</select>


</div>


</div>





<div class="col-md-6">


<div class="form-group">


<label>

Patrimônio

</label>


<input type="text"
       name="patrimonio"
       class="form-control"
       value="{{ old('patrimonio') }}"
       placeholder="Informe o patrimônio">


</div>


</div>


</div>





<div class="row">


<div class="col-md-6">


<div class="form-group">


<label>

Número de Série

</label>


<input type="text"
       name="numero_serie"
       class="form-control"
       value="{{ old('numero_serie') }}"
       placeholder="Informe o número de série">


</div>


</div>


</div>





<div class="form-group">


<label>

Problema informado

<span class="text-danger">*</span>

</label>



<textarea name="problema"
          rows="4"
          class="form-control"
          required
          placeholder="Informe o problema apresentado">{{ old('problema') }}</textarea>


</div>





<div class="form-group">


<label>

Fotos do equipamento

</label>



<input type="file"
       id="fotos"
       name="fotos[]"
       class="form-control-file"
       multiple
       accept="image/jpeg,image/png,image/webp">



<small class="text-muted">

Formatos permitidos:
JPG, PNG e WEBP

<br>

Tamanho máximo:
2MB por imagem

</small>


</div>




<div class="card">


<div class="card-header">

<strong>
Pré-visualização das Fotos
</strong>

</div>


<div class="card-body">


<div class="row"
     id="previewFotos">


<div class="col-md-12 text-center text-muted">


<i class="fas fa-images fa-4x"></i>


<br>

Nenhuma foto selecionada


</div>


</div>


</div>


</div>
<div class="form-group mt-3">


<label>

Observação

</label>



<textarea name="observacao"
          rows="4"
          class="form-control"
          placeholder="Informações adicionais">

{{ old('observacao') }}

</textarea>



</div>







<div class="alert alert-info">


<i class="fas fa-info-circle"></i>


O equipamento será encaminhado conforme o status selecionado pelo TI:


<br><br>


<strong>
Enviado para Concerto
</strong>


ou


<strong>
Enviado para o CTA
</strong>



</div>





</div>







<div class="card-footer">


<button type="submit"
        class="btn btn-success">


<i class="fas fa-save"></i>


Abrir Atendimento


</button>





<a href="{{ route('atendimentos.index') }}"
   class="btn btn-secondary">


Cancelar


</a>



</div>




</form>


</div>


@stop







@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(document).ready(function(){



    $('#fotos').on('change', function(){



        let arquivos = this.files;


        let preview = $('#previewFotos');



        preview.empty();





        if(arquivos.length === 0){



            preview.html(`

                <div class="col-md-12 text-center text-muted">

                    <i class="fas fa-images fa-4x"></i>

                    <br>

                    Nenhuma foto selecionada

                </div>

            `);


            return;


        }





        Array.from(arquivos).forEach(function(arquivo){



            if(arquivo.size > 2097152){



                Swal.fire({

                    icon:'error',

                    title:'Arquivo muito grande',

                    text:'Cada imagem deve possuir no máximo 2MB.'

                });



                return;


            }





            let leitor = new FileReader();





            leitor.onload = function(e){



                preview.append(`



                    <div class="col-md-3 mb-3">



                        <div class="card">



                            <img src="${e.target.result}"

                                 class="img-thumbnail"

                                 style="
                                 width:100%;
                                 height:180px;
                                 object-fit:cover;
                                 ">



                        </div>



                    </div>



                `);



            };





            leitor.readAsDataURL(arquivo);



        });



    });



});



</script>


@stop