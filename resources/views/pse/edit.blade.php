@extends('adminlte::page')

@section('title', 'Editar Avaliação PSE')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-tooth text-warning"></i>
        Editar Avaliação PSE
    </h1>

    <a
        href="{{ route('pse.index') }}"
        class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>
        Voltar

    </a>

</div>

@stop


@section('content')

<form
    action="{{ route('pse.update', $avaliacao->id) }}"
    method="POST"
    id="formPse">

    @csrf

    @method('PUT')


    @include('pse.partials._avaliacao')

    @include('pse.partials._paciente')

    @include('pse.partials._triagem')

    @include('pse.partials._carie')

    @include('pse.partials._periodontal')

    @include('pse.partials._condicoes')

    @include('pse.partials._procedimentos')


    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-end">

                <a
                    href="{{ route('pse.index') }}"
                    class="btn btn-secondary mr-2">

                    <i class="fas fa-arrow-left"></i>
                    Cancelar

                </a>


                <button
                    type="submit"
                    class="btn btn-warning">

                    <i class="fas fa-save"></i>
                    Atualizar Avaliação

                </button>

            </div>

        </div>

    </div>

</form>

@stop


@section('js')

<script>
window.PSE = {

    pesquisarPaciente:
        "{{ route('pacientes.pesquisar') }}",

    pacienteJson:
        "{{ url('/pacientes') }}",

    novoPaciente:
        "{{ route('pacientes.create', ['return' => 'pse.edit']) }}",

    editarPaciente:
        "{{ url('/pse/paciente/:id/edit') }}",

    retornoPaciente:
        "pse.edit",

    retornoPacienteId:
        "{{ $avaliacao->id }}",

    pacienteInicial:
        @json($paciente),

    pesquisarEscolas:
        "{{ route('pse.pesquisar-escolas') }}"

};
</script>


<script src="{{ asset('js/pse/paciente.js') }}"></script>

<script src="{{ asset('js/pse/escola.js') }}"></script>

<script src="{{ asset('js/pse/data.js') }}"></script>

<script src="{{ asset('js/pse/carie.js') }}"></script>

<script src="{{ asset('js/pse/periodontal.js') }}"></script>

<script src="{{ asset('js/pse/condicoes.js') }}"></script>

<script src="{{ asset('js/pse/procedimentos.js') }}"></script>

@stop