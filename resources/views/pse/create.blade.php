@extends('adminlte::page')

@section('title', 'Nova Avaliação PSE')


@section('content_header')

<h1>

    <i class="fas fa-school"></i>

    Nova Avaliação PSE

</h1>

@stop


@section('content')


<form
    action="{{ route('pse.store') }}"
    method="POST"
    id="formPse">

    @csrf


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

                    Voltar

                </a>


                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="fas fa-save"></i>

                    Salvar Avaliação

                </button>


            </div>

        </div>

    </div>


</form>

@stop


@section('css')

<style>

    /* Campos principais do PSE */

    #formPse .campo-destaque {

        padding: 14px 16px 16px;

        margin-bottom: 8px;

        background: #f8fbff;

        border: 1px solid #d5e3ef;

        border-radius: 8px;

        box-shadow:
            0 2px 8px rgba(0, 0, 0, .08);

    }


    #formPse .campo-destaque > label {

        display: block;

        margin-bottom: 8px;

        font-size: 15px;

        font-weight: 700;

        color: #263746;

    }


    #formPse .campo-destaque
    .select2-container {

        width: 100% !important;

    }


    #formPse .campo-destaque
    .select2-selection--single {

        height: 50px !important;

        border: 2px solid #8faabd !important;

        border-radius: 6px !important;

        background: #fff !important;

        box-shadow:
            inset 0 1px 2px rgba(0, 0, 0, .04);

    }


    #formPse .campo-destaque
    .select2-selection__rendered {

        line-height: 48px !important;

        padding-left: 14px !important;

        font-size: 15px;

    }


    #formPse .campo-destaque
    .select2-selection__arrow {

        height: 48px !important;

    }


    #formPse .campo-destaque
    .select2-container--focus
    .select2-selection--single,

    #formPse .campo-destaque
    .select2-container--open
    .select2-selection--single {

        border-color: #17a2b8 !important;

        box-shadow:
            0 0 0 3px
            rgba(23, 162, 184, .15) !important;

    }

</style>

@stop


@section('js')


<script>

window.PSE = {


    pesquisarPaciente:
        "{{ route('pacientes.pesquisar') }}",


    pacienteJson:
        "{{ url('/pacientes') }}",


    /*
    |--------------------------------------------------------------------------
    | NOVO PACIENTE PELO PSE
    |--------------------------------------------------------------------------
    */

    novoPaciente:
        "{{ route('pse.paciente.create') }}",


    /*
    |--------------------------------------------------------------------------
    | EDIÇÃO DO PACIENTE PELO PSE
    |--------------------------------------------------------------------------
    */

    editarPaciente:
        "{{ url('/pse/paciente') }}",


    /*
    |--------------------------------------------------------------------------
    | PACIENTE RETORNADO DO CADASTRO
    |--------------------------------------------------------------------------
    */

    pacienteInicial:
        @json($paciente),


    pesquisarEscolas:
        "{{ route('pse.pesquisar-escolas') }}"

};

</script>


<script src="{{ asset('js/pse/paciente.js') }}"></script>

<script src="{{ asset('js/pse/escola.js') }}"></script>

<script src="{{ asset('js/pse/dentista.js') }}"></script>

<script src="{{ asset('js/pse/carie.js') }}"></script>

<script src="{{ asset('js/pse/periodontal.js') }}"></script>

<script src="{{ asset('js/pse/condicoes.js') }}"></script>

<script src="{{ asset('js/pse/procedimentos.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="{{ asset('js/pse/data.js') }}"></script>


@stop