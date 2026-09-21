@extends('adminlte::page')

@section('title', 'Unificação de Pacientes')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">

                <i class="fas fa-user-check text-primary mr-2"></i>

                Unificação de Pacientes

            </h1>

            <small class="text-muted">

                Consulta e gerenciamento das unificações realizadas

            </small>

        </div>

        <a

            href="{{ route('cadastros.index') }}"

            class="btn btn-secondary btn-sm mt-2 mt-md-0"

        >

            <i class="fas fa-arrow-left mr-1"></i>

            Voltar

        </a>

    </div>

@stop



@section('content')

    {{-- =========================================================

         MENSAGENS

         ========================================================= --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}

            <button

                type="button"

                class="close"

                data-dismiss="alert"

                aria-label="Fechar"

            >

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif



    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle mr-2"></i>

            {{ session('error') }}

            <button

                type="button"

                class="close"

                data-dismiss="alert"

                aria-label="Fechar"

            >

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif



    {{-- =========================================================

         CONSULTA

         ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-search mr-2"></i>

                Consultar paciente

            </h3>

        </div>



        <form

            method="GET"

            action="{{ route('pacientes.unificacoes.index') }}"

        >

            <div class="card-body">

                <div class="alert alert-info mb-4">

                    <i class="fas fa-info-circle mr-2"></i>

                    Informe o <strong>CPF</strong> ou o

                    <strong>Cartão SUS</strong> para consultar o

                    histórico de unificação.

                </div>



                <div class="row">

                        <div class="col-md-4">
                            <div class="form-group mb-md-0">

                                <label for="nome">
                                    Nome do Paciente
                                </label>

                                <input
                                    type="text"
                                    name="nome"
                                    id="nome"
                                    class="form-control"
                                    value="{{ $nome ?? '' }}"
                                    placeholder="Digite o nome do paciente"
                                    autocomplete="off"
                                >

                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-md-0">

                                <label for="cpf">
                                    CPF
                                </label>

                                <input
                                    type="text"
                                    name="cpf"
                                    id="cpf"
                                    class="form-control"
                                    value="{{ $cpf }}"
                                    placeholder="Digite o CPF"
                                    autocomplete="off"
                                >

                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-md-0">

                                <label for="cartaosus">
                                    Cartão SUS
                                </label>

                                <input
                                    type="text"
                                    name="cartaosus"
                                    id="cartaosus"
                                    class="form-control"
                                    value="{{ $cartaosus }}"
                                    placeholder="Digite o Cartão SUS"
                                    autocomplete="off"
                                >

                            </div>
                        </div>

                    </div>

            </div>



            <div class="card-footer">

                <button

                    type="submit"

                    name="pesquisar"

                    value="1"

                    class="btn btn-primary"

                >

                    <i class="fas fa-search mr-1"></i>

                    Pesquisar

                </button>

                <a

                    href="{{ route('pacientes.unificacoes.index') }}"

                    class="btn btn-secondary"

                >

                    <i class="fas fa-eraser mr-1"></i>

                    Limpar

                </a>

            </div>

        </form>

    </div>



    {{-- =========================================================

         RESULTADO

         ========================================================= --}}

    @if($pesquisou)

        @if($unificacoes->isNotEmpty())

            @php

                /*

                 \* O primeiro registro representa o paciente principal.

                 */

                $principal = $unificacoes->first();

                /*

                 \* CPF do principal.

                 */

                $cpfPrincipal = $principal->cpf_principal

                    ? preg_replace('/\D+/', '', $principal->cpf_principal)

                    : null;

                $cpfPrincipalFormatado = $cpfPrincipal;

                if (

                    $cpfPrincipal &&

                    strlen($cpfPrincipal) === 11

                ) {

                    $cpfPrincipalFormatado =

                        substr($cpfPrincipal, 0, 3) . '.' .

                        substr($cpfPrincipal, 3, 3) . '.' .

                        substr($cpfPrincipal, 6, 3) . '-' .

                        substr($cpfPrincipal, 9, 2);

                }

                /*

                 \* Dados do principal.

                 */

                $nomeMaePrincipal =

                    $principal->mae_principal ?? null;

                $dataNascimentoPrincipal =

                    $principal->datanascimento_principal ?? null;

                $cnsPrincipal =

                    $principal->cns_principal

                    ? trim($principal->cns_principal)

                    : null;

                /*

                 \* CNS preservados na tabela de identificadores.

                 */

                $cnsIdentificadores =

                    $principal->cns_identificadores ?? [];

                /*

                 \* Se existir CNS diretamente no paciente e ainda não

                 \* estiver na lista de identificadores, adiciona.

                 */

                if (

                    $cnsPrincipal &&

                    !in_array(

                        $cnsPrincipal,

                        $cnsIdentificadores

                    )

                ) {

                    array_unshift(

                        $cnsIdentificadores,

                        $cnsPrincipal

                    );

                }

                $cnsIdentificadores =

                    collect($cnsIdentificadores)

                        ->filter()

                        ->unique()

                        ->values()

                        ->all();

            @endphp



            {{-- =====================================================

                 PACIENTE PRINCIPAL

                 ===================================================== --}}

            <div

                class="card mb-3"

                style="

                    border: 1px solid #28a745;

                    border-left: 4px solid #28a745;

                "

            >

                <div class="card-body">

                    <div class="row">

                        <div class="col-lg-8">

                            <div class="mb-3">

                                <h5 class="mb-1 text-success">

                                    <strong>

                                        Paciente Principal

                                    </strong>

                                    <span class="badge badge-success ml-2">

                                        PRINCIPAL

                                    </span>

                                </h5>

                                <small class="text-muted">

                                    Cadastro que permaneceu como principal após a unificação.

                                </small>

                            </div>



                            <div class="row">

                                <div class="col-md-6">

                                    <p class="mb-2">

                                        <strong>

                                            ID Paciente:

                                        </strong>

                                        <span class="badge badge-light">

                                            {{ $principal->idpaciente_principal }}

                                        </span>

                                    </p>



                                    <p class="mb-2">

                                        <strong>

                                            Nome:

                                        </strong>

                                        {{ $principal->nome_principal }}

                                    </p>



                                    <p class="mb-2">

                                        <strong>

                                            Nome da Mãe:

                                        </strong>

                                        {{ $nomeMaePrincipal ?: '-' }}

                                    </p>

                                </div>



                                <div class="col-md-6">

                                    <p class="mb-2">

                                        <strong>

                                            Data de Nascimento:

                                        </strong>

                                        @if($dataNascimentoPrincipal)

                                            {{ \Carbon\Carbon::parse(

                                                $dataNascimentoPrincipal

                                            )->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </p>



                                    <p class="mb-2">

                                        <strong>

                                            CPF:

                                        </strong>

                                        {{ $cpfPrincipalFormatado ?: '-' }}

                                    </p>



                                    <p class="mb-0">

                                        <strong>

                                            Cartão SUS:

                                        </strong>

                                        {{ $cnsPrincipal ?: '-' }}

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- DESTAQUE PRINCIPAL --}}

                        <div class="col-lg-4 mt-3 mt-lg-0">

                            <div

                                class="h-100 p-3"

                                style="

                                    border: 1px solid #c8e6c9;

                                    border-radius: 5px;

                                    background-color: #f4fbf5;

                                "

                            >

                                <h6 class="text-success">

                                    <i class="fas fa-star mr-1"></i>

                                    Este é o paciente principal

                                </h6>

                                <p class="mb-2 text-muted">

                                    Todos os demais registros foram

                                    unificados para este cadastro.

                                </p>



                                @if(!empty($cnsIdentificadores))

                                    <hr>

                                    <strong class="text-success">

                                        <i class="fas fa-id-card mr-1"></i>

                                        CNS preservados

                                    </strong>

                                    <div class="mt-2">

                                        @foreach($cnsIdentificadores as $cns)

                                            <span class="badge badge-light mr-1 mb-1">

                                                {{ $cns }}

                                            </span>

                                        @endforeach

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =====================================================

                 HISTÓRICO

                 ===================================================== --}}

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-history mr-2"></i>

                        Histórico de Unificações

                    </h3>

                </div>



                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover mb-0">

                            <thead>

                                <tr>

                                    <th style="width: 90px;">

                                        ID Histórico

                                    </th>

                                    <th style="min-width: 220px;">

                                        Paciente Principal

                                    </th>

                                    <th style="min-width: 220px;">

                                        Paciente Unificado

                                    </th>

                                    <th style="min-width: 280px;">

                                        Dados do Paciente Unificado

                                    </th>

                                    <th style="width: 150px;">

                                        Data/Hora

                                    </th>

                                    <th style="width: 110px;">

                                        Status

                                    </th>

                                    <th

                                        style="width: 100px;"

                                        class="text-center"

                                    >

                                        Ação

                                    </th>

                                </tr>

                            </thead>



                            <tbody>

                                @foreach($unificacoes as $unificacao)

                                    @php

                                        /*

                                         \* Status.

                                         */

                                        $desfeita =

                                            !empty(

                                                $unificacao->desfeito_at

                                            );

                                        /*

                                         \* CPF do paciente unificado.

                                         */

                                        $cpfUnificado =

                                            $unificacao->cpf_unificado

                                            ? preg_replace('/\D+/',

                                                '',

                                                $unificacao->cpf_unificado

                                            )

                                            : null;

                                        $cpfUnificadoFormatado =

                                            $cpfUnificado;

                                        if (

                                            $cpfUnificado &&

                                            strlen($cpfUnificado) === 11

                                        ) {

                                            $cpfUnificadoFormatado =

                                                substr($cpfUnificado, 0, 3) . '.' .

                                                substr($cpfUnificado, 3, 3) . '.' .

                                                substr($cpfUnificado, 6, 3) . '-' .

                                                substr($cpfUnificado, 9, 2);

                                        }

                                        /*

                                         \* Dados atuais.

                                         */

                                        $nomeMaeUnificado =

                                            $unificacao->mae_unificado ?? null;

                                        $dataNascimentoUnificado =

                                            $unificacao->datanascimento_unificado ?? null;

                                        $cnsUnificado =

                                            $unificacao->cns_unificado

                                            ? trim(

                                                $unificacao->cns_unificado

                                            )

                                            : null;

                                        /*

                                         \* Se houver snapshot, ele representa

                                         \* exatamente o cadastro no momento

                                         \* da unificação.

                                         */

                                        if (

                                            !empty(

                                                $unificacao->dados_paciente_unificado

                                            )

                                        ) {

                                            $snapshot =

                                                is_array(

                                                    $unificacao->dados_paciente_unificado

                                                )

                                                ? $unificacao->dados_paciente_unificado

                                                : json_decode(

                                                    $unificacao->dados_paciente_unificado,

                                                    true

                                                );

                                            if (is_array($snapshot)) {

                                                $nomeMaeUnificado =

                                                    $snapshot['mae']

                                                    ?? $nomeMaeUnificado;

                                                $dataNascimentoUnificado =

                                                    $snapshot['datanascimento']

                                                    ?? $dataNascimentoUnificado;

                                                $cpfUnificado =

                                                    isset(

                                                        $snapshot['cpf']

                                                    )

                                                    ? preg_replace('/\D+/',

                                                        '',

                                                        $snapshot['cpf']

                                                    )

                                                    : $cpfUnificado;

                                                $cnsUnificado =

                                                    isset(

                                                        $snapshot['cartaosus']

                                                    )

                                                    ? trim(

                                                        (string)

                                                        $snapshot['cartaosus']

                                                    )

                                                    : $cnsUnificado;

                                                /*

                                                 \* Recalcula CPF formatado

                                                 \* após utilizar o snapshot.

                                                 */

                                                $cpfUnificadoFormatado =

                                                    $cpfUnificado;

                                                if (

                                                    $cpfUnificado &&

                                                    strlen($cpfUnificado) === 11

                                                ) {

                                                    $cpfUnificadoFormatado =

                                                        substr($cpfUnificado, 0, 3) . '.' .

                                                        substr($cpfUnificado, 3, 3) . '.' .

                                                        substr($cpfUnificado, 6, 3) . '-' .

                                                        substr($cpfUnificado, 9, 2);

                                                }

                                            }

                                        }

                                    @endphp



                                    <tr

                                        @if($desfeita)

                                            style="background-color: #fff5f5;"

                                        @else

                                            style="background-color: #f8fff9;"

                                        @endif

                                    >

                                        {{-- ID HISTÓRICO --}}

                                        <td>

                                            <strong>

                                                {{ $unificacao->id }}

                                            </strong>

                                        </td>



                                        {{-- PACIENTE PRINCIPAL --}}

                                        <td>

                                            <div class="mb-1">

                                                <span

                                                    class="badge badge-success mr-1"

                                                >

                                                    PRINCIPAL

                                                </span>

                                            </div>

                                            <div class="mb-1">

                                                <small class="text-muted">

                                                    ID:

                                                </small>

                                                <strong>

                                                    {{ $unificacao->idpaciente_principal }}

                                                </strong>

                                            </div>

                                            <strong>

                                                {{ $unificacao->nome_principal }}

                                            </strong>

                                        </td>



                                        {{-- PACIENTE UNIFICADO --}}

                                        <td>

                                            <div class="mb-1">

                                                <small class="text-muted">

                                                    ID:

                                                </small>

                                                <strong>

                                                    {{ $unificacao->idpaciente_unificado }}

                                                </strong>

                                            </div>

                                            <strong>

                                                {{ $unificacao->nome_unificado }}

                                            </strong>

                                        </td>



                                        {{-- DADOS DO UNIFICADO --}}

                                        <td>

                                            <div class="mb-1">

                                                <strong>

                                                    Nome da Mãe:

                                                </strong>

                                                {{ $nomeMaeUnificado ?: '-' }}

                                            </div>



                                            <div class="mb-1">

                                                <strong>

                                                    Data de Nascimento:

                                                </strong>

                                                @if($dataNascimentoUnificado)

                                                    {{ \Carbon\Carbon::parse(

                                                        $dataNascimentoUnificado

                                                    )->format('d/m/Y') }}

                                                @else

                                                    -

                                                @endif

                                            </div>



                                            <div class="mb-1">

                                                <strong>

                                                    CPF:

                                                </strong>

                                                {{ $cpfUnificadoFormatado ?: '-' }}

                                            </div>



                                            <div>

                                                <strong>

                                                    Cartão SUS:

                                                </strong>

                                                {{ $cnsUnificado ?: '-' }}

                                            </div>

                                        </td>



                                        {{-- DATA --}}

                                        <td>

                                            {{ \Carbon\Carbon::parse(

                                                $unificacao->created_at

                                            )->format('d/m/Y H\:i:s') }}

                                        </td>



                                        {{-- STATUS --}}

                                        <td>

                                            @if($desfeita)

                                                <span

                                                    class="badge badge-secondary"

                                                >

                                                    <i

                                                        class="fas fa-undo mr-1"

                                                    ></i>

                                                    DESFEITA

                                                </span>

                                                @if($unificacao->desfeito_at)

                                                    <div class="mt-2">

                                                        <small class="text-muted">

                                                            Desfeita em:

                                                            <br>

                                                            {{

                                                                \Carbon\Carbon::parse(

                                                                    $unificacao->desfeito_at

                                                                )->format(

                                                                    'd/m/Y H\:i:s'

                                                                )

                                                            }}

                                                        </small>

                                                    </div>

                                                @endif

                                            @else

                                                <span

                                                    class="badge badge-success"

                                                >

                                                    <i

                                                        class="fas fa-check mr-1"

                                                    ></i>

                                                    UNIFICADO

                                                </span>

                                            @endif

                                        </td>



                                        {{-- AÇÃO --}}

                                        <td class="text-center">

                                            @if(!$desfeita)

                                                <button

                                                    type="button"

                                                    class="btn btn-link btn-sm text-primary p-0"

                                                    data-toggle="modal"

                                                    data-target="#modalDesfazer{{ $unificacao->id }}"

                                                >

                                                    <i

                                                        class="fas fa-undo mr-1"

                                                    ></i>

                                                    Desfazer

                                                </button>

                                            @else

                                                <span class="text-muted">

                                                    -

                                                </span>

                                            @endif

                                        </td>

                                    </tr>



                                    {{-- =================================================

                                         MODAL DE CONFIRMAÇÃO

                                         ================================================= --}}

                                    @if(!$desfeita)

                                        <div

                                            class="modal fade"

                                            id="modalDesfazer{{ $unificacao->id }}"

                                            tabindex="-1"

                                            role="dialog"

                                            aria-labelledby="modalDesfazerLabel{{ $unificacao->id }}"

                                            aria-hidden="true"

                                        >

                                            <div

                                                class="modal-dialog modal-dialog-centered"

                                                role="document"

                                            >

                                                <div class="modal-content">

                                                    <div class="modal-header bg-primary">

                                                        <h5

                                                            class="modal-title text-white"

                                                            id="modalDesfazerLabel{{ $unificacao->id }}"

                                                        >

                                                            <i

                                                                class="fas fa-undo mr-2"

                                                            ></i>

                                                            Desfazer Unificação

                                                        </h5>

                                                        <button

                                                            type="button"

                                                            class="close text-white"

                                                            data-dismiss="modal"

                                                            aria-label="Fechar"

                                                        >

                                                            <span

                                                                aria-hidden="true"

                                                            >

                                                                &times;

                                                            </span>

                                                        </button>

                                                    </div>



                                                    <div class="modal-body">

                                                        <div

                                                            class="alert alert-warning"

                                                        >

                                                            <i

                                                                class="fas fa-exclamation-triangle mr-2"

                                                            ></i>

                                                            Esta operação irá

                                                            restaurar o cadastro

                                                            do paciente unificado.

                                                        </div>



                                                        <div class="mb-2">

                                                            <strong>

                                                                ID da Unificação:

                                                            </strong>

                                                            {{ $unificacao->id }}

                                                        </div>



                                                        <div class="mb-2">

                                                            <strong>

                                                                Paciente Principal:

                                                            </strong>

                                                            {{ $unificacao->idpaciente_principal }}

                                                            -

                                                            {{ $unificacao->nome_principal }}

                                                        </div>



                                                        <div class="mb-2">

                                                            <strong>

                                                                Paciente a Restaurar:

                                                            </strong>

                                                            {{ $unificacao->idpaciente_unificado }}

                                                            -

                                                            {{ $unificacao->nome_unificado }}

                                                        </div>



                                                        <hr>



                                                        <p class="mb-0">

                                                            Confirma o

                                                            desfazimento desta

                                                            unificação?

                                                        </p>

                                                    </div>



                                                    <div class="modal-footer">

                                                        <button

                                                            type="button"

                                                            class="btn btn-secondary"

                                                            data-dismiss="modal"

                                                        >

                                                            <i

                                                                class="fas fa-times mr-1"

                                                            ></i>

                                                            Cancelar

                                                        </button>



                                                        <form

                                                            method="POST"

                                                            action="{{ route(

                                                                'pacientes.unificacoes.desfazer',

                                                                $unificacao->id

                                                            ) }}"

                                                            class="d-inline"

                                                        >

                                                            @csrf

                                                            <button

                                                                type="submit"

                                                                class="btn btn-primary"

                                                            >

                                                                <i

                                                                    class="fas fa-undo mr-1"

                                                                ></i>

                                                                Sim, Desfazer

                                                            </button>

                                                        </form>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    @endif

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>



                {{-- =================================================

                     LEGENDA

                     ================================================= --}}

                <div class="card-footer">

                    <strong class="mr-3">

                        Legenda:

                    </strong>

                    <span class="badge badge-success mr-1">

                        UNIFICADO

                    </span>

                    <span class="text-muted mr-4">

                        Unificação ativa

                    </span>



                    <span class="badge badge-secondary mr-1">

                        DESFEITA

                    </span>

                    <span class="text-muted">

                        Unificação desfeita e paciente restaurado

                    </span>

                </div>

            </div>

        @else

            {{-- =====================================================

                 NENHUM RESULTADO

                 ===================================================== --}}

            <div class="card">

                <div class="card-body text-center py-5">

                    <i

                        class="fas fa-search fa-3x text-muted mb-3"

                    ></i>

                    <h5>

                        Nenhuma unificação encontrada

                    </h5>

                    <p class="text-muted mb-0">

                        Não foram encontradas unificações para os

                        dados informados.

                    </p>

                </div>

            </div>

        @endif

    @else

        {{-- =====================================================

             ESTADO INICIAL

             ===================================================== --}}

        <div class="card">

            <div class="card-body text-center py-5">

                <i

                    class="fas fa-search fa-3x text-muted mb-3"

                ></i>

                <p class="text-muted mb-0">

                    Informe o Nome, CPF ou Cartão SUS para consultar.

                </p>

            </div>

        </div>

    @endif

@stop
