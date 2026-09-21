@extends('adminlte::page')

@section('title', 'PSE')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

    <h1 class="mb-0">

        <i class="fas fa-tooth text-primary"></i>

        Programa Saúde na Escola (PSE)

    </h1>


    <a href="{{ route('pse.create') }}"
       class="btn btn-success">

        <i class="fas fa-plus"></i>

        Nova Avaliação

    </a>


</div>

@stop



@section('content')


<div class="row mb-3">


    <div class="col-md-4">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>{{ $avaliacoes->total() ?? 0 }}</h3>

                <p>Total de Avaliações</p>

            </div>


            <div class="icon">

                <i class="fas fa-clipboard-list"></i>

            </div>

        </div>

    </div>



    <div class="col-md-4">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>{{ now()->format('d/m/Y') }}</h3>

                <p>Data Atual</p>

            </div>


            <div class="icon">

                <i class="fas fa-calendar-day"></i>

            </div>

        </div>

    </div>



    <div class="col-md-4">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>{{ $avaliacoes->count() }}</h3>

                <p>Registros na Página</p>

            </div>


            <div class="icon">

                <i class="fas fa-list"></i>

            </div>

        </div>

    </div>


</div>




<div class="card card-primary card-outline">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtros

        </h3>


    </div>



    <div class="card-body">


        <form method="GET"
              action="{{ route('pse.index') }}">


            <div class="row">


                <div class="col-md-4">

                    <div class="form-group">

                        <label>Paciente</label>


                        <input
                            type="text"
                            name="paciente"
                            class="form-control"
                            value="{{ request('paciente') }}"
                            placeholder="Nome do paciente">


                    </div>

                </div>



                <div class="col-md-4">

                    <div class="form-group">

                        <label>Escola</label>


                        <input
                            type="text"
                            name="escola"
                            class="form-control"
                            value="{{ request('escola') }}"
                            placeholder="Nome da escola ou INEP">


                    </div>

                </div>



                <div class="col-md-4">

                    <div class="form-group">

                        <label>Dentista</label>


                        <input
                            type="text"
                            name="dentista"
                            class="form-control"
                            value="{{ request('dentista') }}"
                            placeholder="Nome do dentista">


                    </div>

                </div>


            </div>



            <div class="row">


                <div class="col-md-3">

                    <label>Data Inicial</label>

                    <input
                        type="date"
                        name="data_inicial"
                        class="form-control"
                        value="{{ request('data_inicial') }}">


                </div>


                <div class="col-md-3">

                    <label>Data Final</label>

                    <input
                        type="date"
                        name="data_final"
                        class="form-control"
                        value="{{ request('data_final') }}">


                </div>


                <div class="col-md-3">

                    <label>Tipo</label>

                    <select name="tipo"
                            class="form-control">

                        <option value="">Todos</option>

                        <option value="PSE"
                        {{ request('tipo') == 'PSE' ? 'selected':'' }}>
                            PSE
                        </option>

                        <option value="Mutirão"
                        {{ request('tipo') == 'Mutirão' ? 'selected':'' }}>
                            Mutirão
                        </option>

                        <option value="Mutirão Apoio"
                        {{ request('tipo') == 'Mutirão Apoio' ? 'selected':'' }}>
                            Mutirão Apoio
                        </option>


                    </select>


                </div>


                <div class="col-md-3">

                    <label>Período</label>

                    <select name="periodo"
                            class="form-control">


                        <option value="">
                            Todos
                        </option>


                        <option value="Manhã"
                        {{ request('periodo') == 'Manhã' ? 'selected':'' }}>
                            Manhã
                        </option>


                        <option value="Tarde"
                        {{ request('periodo') == 'Tarde' ? 'selected':'' }}>
                            Tarde
                        </option>


                    </select>


                </div>


            </div>



            <div class="mt-3 text-right">


                <a href="{{ route('pse.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-eraser"></i>

                    Limpar

                </a>



                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-search"></i>

                    Pesquisar

                </button>


            </div>


        </form>


    </div>


</div>





<div class="card">


<div class="card-body table-responsive p-0">


<table class="table table-bordered table-striped table-hover">


<thead>

<tr>

<th>Data</th>

<th>Paciente</th>

<th>Escola</th>

<th>Dentista</th>

<th>Turma</th>

<th>Período</th>

<th>Risco</th>

<th width="160">
Ações
</th>

</tr>


</thead>



<tbody>


@forelse($avaliacoes as $avaliacao)


<tr>


<td>
{{ optional($avaliacao->data_avaliacao)->format('d/m/Y') }}
</td>



<td>
{{ $avaliacao->paciente->paciente ?? '' }}
</td>



<td>

{{ $avaliacao->escola->descricao ?? '' }}


@if(!empty($avaliacao->escola->inep))

<br>

<small class="text-muted">

INEP:
{{ $avaliacao->escola->inep }}

</small>

@endif


</td>




<td>

{{ $avaliacao->colaborador->nome ?? '' }}

</td>



<td>

{{ $avaliacao->turma }}

</td>



<td>

{{ $avaliacao->periodo }}

</td>



<td>

    <span class="badge badge-warning">

        {{ $avaliacao->carie->risco ?? '-' }}

    </span>

</td>



<td>


<div class="btn-group btn-group-sm">


<a href="{{ route('pse.show',$avaliacao->id) }}"
class="btn btn-info"
title="Visualizar">

<i class="fas fa-eye"></i>

</a>



<a href="{{ route('pse.edit',$avaliacao->id) }}"
class="btn btn-warning"
title="Editar">

<i class="fas fa-edit"></i>

</a>



<form action="{{ route('pse.destroy', $avaliacao->id) }}"
      method="POST"
      class="d-inline form-inativar">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn btn-danger btn-sm"
            title="Inativar avaliação">

        <i class="fas fa-ban"></i>

    </button>

</form>


</div>


</td>



</tr>



@empty


<tr>

<td colspan="8"
class="text-center">

Nenhuma avaliação cadastrada.

</td>

</tr>


@endforelse



</tbody>


</table>


</div>


</div>




<div class="d-flex justify-content-between mt-3">


<div>

Mostrando
{{ $avaliacoes->firstItem() ?? 0 }}
até
{{ $avaliacoes->lastItem() ?? 0 }}

de
{{ $avaliacoes->total() ?? 0 }}

registros

</div>



<div>

{{ $avaliacoes->links() }}

</div>


</div>
@stop
@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function(){

    $('.form-inativar').on('submit', function(e){

        e.preventDefault();


        let form = this;


        Swal.fire({

            title: 'Inativar avaliação?',

            text: 'O registro não será apagado, apenas ficará inativo.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            cancelButtonColor: '#3085d6',

            confirmButtonText: 'Sim, inativar',

            cancelButtonText: 'Cancelar'


        }).then((result)=>{


            if(result.isConfirmed){

                form.submit();

            }


        });


    });


});

</script>

@stop