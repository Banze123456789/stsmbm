@extends('adminlte::page')

@section('title', 'Configurações de Transporte')

@section('content_header')

<div>
    <h1>
        <i class="fas fa-cogs text-primary"></i>
        Configurações de Transporte
    </h1>

    <small class="text-muted">
        Parâmetros gerais do módulo de transportes
    </small>
</div>

@stop

@section('content')

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="fas fa-check-circle"></i>

        {{ session('success') }}

        <button
            type="button"
            class="close"
            data-dismiss="alert"
            aria-label="Fechar">

            <span aria-hidden="true">&times;</span>

        </button>

    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <h5>
            <i class="fas fa-exclamation-triangle"></i>
            Existem erros:
        </h5>

        <ul class="mb-0">

            @foreach($errors->all() as $erro)

                <li>{{ $erro }}</li>

            @endforeach

        </ul>

        <button
            type="button"
            class="close"
            data-dismiss="alert"
            aria-label="Fechar">

            <span aria-hidden="true">&times;</span>

        </button>

    </div>

@endif

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-sliders-h"></i>

            Parâmetros Gerais

        </h3>

    </div>

    <form
        method="POST"
        action="{{ route('transportes.configuracoes.update') }}">

        @csrf

        @method('PUT')

        <div class="card-body">

            @foreach($configuracoes as $index => $configuracao)

                <div class="form-group">

                    <label>

                        {{ $configuracao->descricao }}

                    </label>

                    <input
                        type="hidden"
                        name="configuracoes[{{ $index }}][id]"
                        value="{{ $configuracao->id }}"
                    >

                    {{-- =====================================================
                         PRAZO MÍNIMO PARA SOLICITAR TRANSPORTE
                    ====================================================== --}}

                    @if($configuracao->chave === 'prazo_solicitacao_horas')

                        <select
                            name="configuracoes[{{ $index }}][valor]"
                            class="form-control">

                            <option
                                value="0"
                                {{ (string) $configuracao->valor === '0' ? 'selected' : '' }}>

                                Tempo real — sem antecedência mínima

                            </option>

                            <option
                                value="12"
                                {{ (string) $configuracao->valor === '12' ? 'selected' : '' }}>

                                12 horas

                            </option>

                            <option
                                value="24"
                                {{ (string) $configuracao->valor === '24' ? 'selected' : '' }}>

                                24 horas

                            </option>

                            <option
                                value="48"
                                {{ (string) $configuracao->valor === '48' ? 'selected' : '' }}>

                                48 horas

                            </option>

                            <option
                                value="72"
                                {{ (string) $configuracao->valor === '72' ? 'selected' : '' }}>

                                72 horas

                            </option>

                            <option
                                value="96"
                                {{ (string) $configuracao->valor === '96' ? 'selected' : '' }}>

                                96 horas

                            </option>

                            <option
                                value="120"
                                {{ (string) $configuracao->valor === '120' ? 'selected' : '' }}>

                                120 horas

                            </option>

                            <option
                                value="168"
                                {{ (string) $configuracao->valor === '168' ? 'selected' : '' }}>

                                7 dias

                            </option>

                        </select>

                        <small class="form-text text-muted">

                            Define com quanto tempo de antecedência uma solicitação
                            de transporte deve ser realizada.

                        </small>

                    {{-- =====================================================
                         PRAZO PARA CANCELAMENTO
                    ====================================================== --}}

                    @elseif($configuracao->chave === 'prazo_cancelamento_horas')

                        <select
                            name="configuracoes[{{ $index }}][valor]"
                            class="form-control">

                            <option
                                value="2"
                                {{ (string) $configuracao->valor === '2' ? 'selected' : '' }}>

                                2 horas

                            </option>

                            <option
                                value="4"
                                {{ (string) $configuracao->valor === '4' ? 'selected' : '' }}>

                                4 horas

                            </option>

                            <option
                                value="6"
                                {{ (string) $configuracao->valor === '6' ? 'selected' : '' }}>

                                6 horas

                            </option>

                            <option
                                value="8"
                                {{ (string) $configuracao->valor === '8' ? 'selected' : '' }}>

                                8 horas

                            </option>

                            <option
                                value="12"
                                {{ (string) $configuracao->valor === '12' ? 'selected' : '' }}>

                                12 horas

                            </option>

                            <option
                                value="24"
                                {{ (string) $configuracao->valor === '24' ? 'selected' : '' }}>

                                24 horas

                            </option>

                            <option
                                value="36"
                                {{ (string) $configuracao->valor === '36' ? 'selected' : '' }}>

                                36 horas

                            </option>

                            <option
                                value="48"
                                {{ (string) $configuracao->valor === '48' ? 'selected' : '' }}>

                                48 horas

                            </option>

                            <option
                                value="72"
                                {{ (string) $configuracao->valor === '72' ? 'selected' : '' }}>

                                72 horas

                            </option>

                            <option
                                value="96"
                                {{ (string) $configuracao->valor === '96' ? 'selected' : '' }}>

                                96 horas

                            </option>

                            <option
                                value="120"
                                {{ (string) $configuracao->valor === '120' ? 'selected' : '' }}>

                                120 horas

                            </option>

                            <option
                                value="168"
                                {{ (string) $configuracao->valor === '168' ? 'selected' : '' }}>

                                7 dias

                            </option>

                        </select>

                        <small class="form-text text-muted">

                            Define com quantas horas de antecedência o solicitante
                            poderá cancelar o transporte.

                            O prazo é contado retroativamente a partir do horário
                            do transporte.

                        </small>

                    {{-- =====================================================
                         OUTRAS CONFIGURAÇÕES
                    ====================================================== --}}

                    @else

                        <input
                            type="text"
                            class="form-control"
                            name="configuracoes[{{ $index }}][valor]"
                            value="{{ $configuracao->valor }}"
                        >

                    @endif

                </div>

            @endforeach

        </div>

        <div class="card-footer">

            <button
                type="submit"
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Salvar

            </button>

        </div>

    </form>

</div>

@stop