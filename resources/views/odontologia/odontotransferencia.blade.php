@extends('adminlte::page')

@section('title', 'Detalhar Colaboradores Transferencia')


@section('title')
   Colaboradores Transferencia
@stop

@section('content_header')
    
@stop

@section('content')
   <div class="card">
        <div class="card-body">

        <h2>{{ $colaboradores->nome }}</h2>
        <br><br>

      <form action="{{ route('gravartransferencia', $colaboradores->id_colab) }}" method="POST">
            @csrf
          

            <div class="form-group col-md-6">
                <label for="id_unidade_exercicio">Unidade a ser transferida</label>

                <select name="id_unidade_exercicio" class="form-control">
                    @foreach($unidades as $unidade)
                        <option value="{{ $unidade->idunidade }}"
                            {{ (old('idunidade') ?? $colaboradores->idunidade) == $unidade->idunidade ? 'selected' : '' }}>
                            {{ $unidade->unidade }}
                        </option>
                    @endforeach
                </select>

                @error('idunidade')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror

                {{-- BOTÃO ABAIXO DO SELECT --}}
                <div class="mt-3 text-right">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Gravar
                    </button>
                </div>
            </div>

        </form>

        </div>
    </div>

@stop

@section('css')
   <!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet"/> -->
@stop

@section('js')
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

    </script>
  
@stop