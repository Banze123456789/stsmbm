@extends('votacao.voto.layout')

@section('title', 'Meus Comprovantes')

@section('content')

<div class="meus-comprovantes-page">

    {{-- =====================================================
         CABEÇALHO
         ===================================================== --}}
    <div class="meus-comprovantes-header">

        <div class="meus-comprovantes-title">

            <div class="meus-comprovantes-icon">
                <i class="fas fa-file-alt"></i>
            </div>

            <div>

                <h1>
                    Meus Comprovantes
                </h1>

                <p>
                    Consulte os comprovantes das suas votações realizadas.
                </p>

            </div>

        </div>


        <a href="{{ url('/votacao-central') }}"
           class="btn meus-comprovantes-voltar">

            <i class="fas fa-arrow-left"></i>
            Voltar
            

        </a>

    </div>


    {{-- =====================================================
         CARD PRINCIPAL
         ===================================================== --}}
    <div class="meus-comprovantes-card">

        <div class="meus-comprovantes-card-header">

            <div>

                <h2>
                    <i class="fas fa-check-circle"></i>
                    Comprovantes de votação
                </h2>

                <span>
                    Histórico das suas participações
                </span>

            </div>


            @if(!$votos->isEmpty())

                <div class="meus-comprovantes-total">

                    <strong>
                        {{ $votos->count() }}
                    </strong>

                    <span>
                        {{ $votos->count() == 1 ? 'comprovante' : 'comprovantes' }}
                    </span>

                </div>

            @endif

        </div>


        <div class="meus-comprovantes-body">


            {{-- =================================================
                 VAZIO
                 ================================================= --}}
            @if($votos->isEmpty())

                <div class="meus-comprovantes-empty">

                    <div class="meus-comprovantes-empty-icon">
                        <i class="fas fa-file-circle-xmark"></i>
                    </div>

                    <strong>
                        Você ainda não possui comprovantes de votação.
                    </strong>

                    <span>
                        Após participar de uma votação, o comprovante ficará disponível aqui.
                    </span>

                    <a href="{{ route('votacao.index') }}"
                       class="btn meus-comprovantes-btn-votar">

                        <i class="fas fa-vote-yea"></i>
                        Ver votações disponíveis

                    </a>

                </div>


            @else


                {{-- =================================================
                     DESKTOP / TABLET
                     ================================================= --}}
                <div class="table-responsive meus-comprovantes-table-wrap">

                    <table class="table meus-comprovantes-table">

                        <thead>

                            <tr>

                                <th>
                                    <i class="fas fa-vote-yea"></i>
                                    Evento
                                </th>

                                <th>
                                    <i class="far fa-calendar-alt"></i>
                                    Data
                                </th>

                                <th>
                                    <i class="fas fa-shield-alt"></i>
                                    Protocolo
                                </th>

                                <th class="text-right">
                                    Ações
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($votos as $voto)

                            <tr>

                                {{-- EVENTO --}}
                                <td>

                                    <div class="meus-comprovantes-evento">

                                        <div class="meus-comprovantes-evento-icon">
                                            <i class="fas fa-file-signature"></i>
                                        </div>

                                        <div>

                                            <strong>
                                                {{ $voto->evento->titulo ?? '-' }}
                                            </strong>

                                            <small>
                                                Comprovante de votação
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                {{-- DATA --}}
                                <td>

                                    <div class="meus-comprovantes-data">

                                        <i class="far fa-clock"></i>

                                        <span>
                                            {{ $voto->created_at
                                                ? $voto->created_at->format('d/m/Y H:i')
                                                : '-'
                                            }}
                                        </span>

                                    </div>

                                </td>


                                {{-- PROTOCOLO --}}
                                <td>

                                    <span class="meus-comprovantes-protocolo">

                                        <i class="fas fa-fingerprint"></i>

                                        {{ $voto->protocolo }}

                                    </span>

                                </td>


                                {{-- AÇÕES --}}
                                <td>

                                    <div class="meus-comprovantes-acoes">

                                        <a href="{{ route(
                                            'votacao.comprovante',
                                            $voto->id
                                        ) }}"
                                           class="btn meus-comprovantes-btn-visualizar">

                                            <i class="fas fa-eye"></i>
                                            Visualizar

                                        </a>


                                        <a href="{{ route(
                                            'votacao.comprovante.pdf',
                                            $voto->id
                                        ) }}"
                                           class="btn meus-comprovantes-btn-pdf">

                                            <i class="fas fa-file-pdf"></i>
                                            PDF

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                     MOBILE
                     ================================================= --}}
                <div class="meus-comprovantes-mobile-list">

                    @foreach($votos as $voto)

                        <article class="meus-comprovante-mobile-card">

                            <div class="meus-comprovante-mobile-top">

                                <div class="meus-comprovante-mobile-icon">
                                    <i class="fas fa-file-signature"></i>
                                </div>

                                <div>

                                    <strong>
                                        {{ $voto->evento->titulo ?? '-' }}
                                    </strong>

                                    <span>
                                        Comprovante de votação
                                    </span>

                                </div>

                            </div>


                            <div class="meus-comprovante-mobile-info">

                                <div>

                                    <span>
                                        Data
                                    </span>

                                    <strong>
                                        {{ $voto->created_at
                                            ? $voto->created_at->format('d/m/Y H:i')
                                            : '-'
                                        }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Protocolo
                                    </span>

                                    <strong>
                                        {{ $voto->protocolo }}
                                    </strong>

                                </div>

                            </div>


                            <div class="meus-comprovante-mobile-acoes">

                                <a href="{{ route(
                                    'votacao.comprovante',
                                    $voto->id
                                ) }}"
                                   class="btn meus-comprovantes-btn-visualizar">

                                    <i class="fas fa-eye"></i>
                                    Visualizar

                                </a>


                                <a href="{{ route(
                                    'votacao.comprovante.pdf',
                                    $voto->id
                                ) }}"
                                   class="btn meus-comprovantes-btn-pdf">

                                    <i class="fas fa-file-pdf"></i>
                                    PDF

                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</div>

@stop


@section('css')

<style>

/* ==========================================================
   SIS20 — MEUS COMPROVANTES
   Visual alinhado ao Comprovante de Votação aprovado.
   ========================================================== */

.content-header {
    padding: 10px 20px 5px !important;
}

.content {
    padding: 0 20px 24px !important;
}

.meus-comprovantes-page {
    max-width: 1240px;
    margin: 0 auto;
    padding-bottom: 18px;
}


/* ==========================================================
   CABEÇALHO
   ========================================================== */

.meus-comprovantes-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 11px;
}

.meus-comprovantes-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.meus-comprovantes-icon {
    width: 49px;
    height: 49px;
    flex: 0 0 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 19px;
}

.meus-comprovantes-title h1 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
}

.meus-comprovantes-title p {
    margin: 3px 0 0;
    color: #64748b;
    font-size: 12px;
}

.meus-comprovantes-voltar {
    min-height: 36px;
    padding: 8px 14px;
    border: 0;
    border-radius: 6px;
    background: #64748b;
    color: #fff !important;
    font-size: 12px;
    font-weight: 700;
}

.meus-comprovantes-voltar:hover {
    background: #475569;
}


/* ==========================================================
   CARD
   ========================================================== */

.meus-comprovantes-card {
    overflow: hidden;
    border: 1px solid #dbe4ee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(15,23,42,.055);
}

.meus-comprovantes-card-header {
    min-height: 63px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 10px 15px;
    border-bottom: 1px solid #dfe8f1;
    background: linear-gradient(90deg,#f5f9fd,#fff);
}

.meus-comprovantes-card-header h2 {
    margin: 0;
    color: #172554;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 800;
}

.meus-comprovantes-card-header h2 i {
    margin-right: 5px;
    color: #16a34a;
    font-size: 14px;
}

.meus-comprovantes-card-header span {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: 10.5px;
}

.meus-comprovantes-total {
    min-width: 100px;
    padding: 6px 11px;
    border: 1px solid #cfe1f5;
    border-radius: 7px;
    background: #f5f9ff;
    text-align: center;
}

.meus-comprovantes-total strong {
    color: #0d6efd;
    font-size: 18px;
    line-height: 1;
    font-weight: 800;
}

.meus-comprovantes-total span {
    margin-top: 2px;
    color: #64748b;
    font-size: 9px;
}


/* ==========================================================
   BODY
   ========================================================== */

.meus-comprovantes-body {
    padding: 13px 15px 15px;
}


/* ==========================================================
   TABELA
   ========================================================== */

.meus-comprovantes-table-wrap {
    overflow-x: auto;
}

.meus-comprovantes-table {
    margin: 0;
    border: 1px solid #dbe4ee;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
}

.meus-comprovantes-table thead th {
    padding: 9px 11px;
    border: 0;
    border-bottom: 1px solid #d6e1ec;
    background: #eef4f9;
    color: #334155;
    font-size: 11px;
    line-height: 1.25;
    font-weight: 800;
    white-space: nowrap;
    vertical-align: middle;
}

.meus-comprovantes-table thead th i {
    margin-right: 4px;
    color: #64748b;
    font-size: 10px;
}

.meus-comprovantes-table tbody td {
    padding: 9px 11px;
    border-top: 1px solid #edf2f7;
    color: #334155;
    font-size: 12px;
    vertical-align: middle;
}

.meus-comprovantes-table tbody tr:first-child td {
    border-top: 0;
}

.meus-comprovantes-table tbody tr {
    transition: background .12s ease;
}

.meus-comprovantes-table tbody tr:hover {
    background: #f8fbfe;
}


/* EVENTO */

.meus-comprovantes-evento {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 250px;
}

.meus-comprovantes-evento-icon {
    width: 37px;
    height: 37px;
    flex: 0 0 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #eaf4ff;
    color: #0d6efd;
    font-size: 14px;
}

.meus-comprovantes-evento strong {
    display: block;
    color: #172554;
    font-size: 12px;
    line-height: 1.25;
    font-weight: 800;
}

.meus-comprovantes-evento small {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 9.5px;
}


/* DATA */

.meus-comprovantes-data {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #475569;
    white-space: nowrap;
}

.meus-comprovantes-data i {
    color: #0d6efd;
    font-size: 12px;
}


/* PROTOCOLO */

.meus-comprovantes-protocolo {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border: 1px solid #cfe1f5;
    border-radius: 5px;
    background: #f5f9ff;
    color: #173b68;
    font-size: 10.5px;
    font-weight: 700;
    white-space: nowrap;
}

.meus-comprovantes-protocolo i {
    color: #0d6efd;
    font-size: 10px;
}


/* AÇÕES */

.meus-comprovantes-acoes {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}

.meus-comprovantes-acoes .btn {
    min-height: 33px;
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
}

.meus-comprovantes-btn-visualizar {
    background: #0d6efd;
    color: #fff !important;
}

.meus-comprovantes-btn-visualizar:hover {
    background: #0b5ed7;
}

.meus-comprovantes-btn-pdf {
    background: #ef4444;
    color: #fff !important;
}

.meus-comprovantes-btn-pdf:hover {
    background: #dc2626;
}


/* ==========================================================
   MOBILE LIST
   ========================================================== */

.meus-comprovantes-mobile-list {
    display: none;
}


/* ==========================================================
   ESTADO VAZIO
   ========================================================== */

.meus-comprovantes-empty {
    min-height: 235px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 5px;
    padding: 25px 15px;
    border: 1px dashed #cbd8e5;
    border-radius: 9px;
    background: #f8fafc;
    text-align: center;
}

.meus-comprovantes-empty-icon {
    width: 54px;
    height: 54px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eaf2ff;
    color: #64748b;
    font-size: 22px;
}

.meus-comprovantes-empty strong {
    color: #334155;
    font-size: 13px;
}

.meus-comprovantes-empty span {
    max-width: 420px;
    color: #64748b;
    font-size: 11px;
}

.meus-comprovantes-btn-votar {
    margin-top: 9px;
    min-height: 35px;
    padding: 7px 13px;
    border-radius: 6px;
    background: #16a34a;
    color: #fff !important;
    font-size: 11px;
    font-weight: 700;
}


/* ==========================================================
   RESPONSIVO
   ========================================================== */

@media (max-width: 767.98px) {

    .content-header {
        padding: 7px 10px 4px !important;
    }

    .content {
        padding: 0 9px 15px !important;
    }

    .meus-comprovantes-page {
        padding-bottom: 10px;
    }

    .meus-comprovantes-header {
        align-items: stretch;
        flex-direction: column;
        gap: 8px;
    }

    .meus-comprovantes-title h1 {
        font-size: 21px;
    }

    .meus-comprovantes-title p {
        font-size: 10.5px;
    }

    .meus-comprovantes-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        font-size: 16px;
    }

    .meus-comprovantes-voltar {
        width: 100%;
        text-align: center;
    }

    .meus-comprovantes-card-header {
        min-height: 56px;
        padding: 9px 10px;
    }

    .meus-comprovantes-total {
        min-width: 73px;
        padding: 5px 7px;
    }

    .meus-comprovantes-total strong {
        font-size: 15px;
    }

    .meus-comprovantes-body {
        padding: 9px;
    }

    .meus-comprovantes-table-wrap {
        display: none;
    }

    .meus-comprovantes-mobile-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .meus-comprovante-mobile-card {
        padding: 10px;
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        background: #fff;
    }

    .meus-comprovante-mobile-top {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .meus-comprovante-mobile-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #eaf4ff;
        color: #0d6efd;
        font-size: 14px;
    }

    .meus-comprovante-mobile-top strong {
        display: block;
        color: #172554;
        font-size: 12px;
        line-height: 1.25;
        font-weight: 800;
    }

    .meus-comprovante-mobile-top span {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 9.5px;
    }

    .meus-comprovante-mobile-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
        margin-top: 9px;
    }

    .meus-comprovante-mobile-info > div {
        padding: 7px 8px;
        border-radius: 6px;
        background: #f8fafc;
    }

    .meus-comprovante-mobile-info span {
        display: block;
        color: #64748b;
        font-size: 9px;
    }

    .meus-comprovante-mobile-info strong {
        display: block;
        margin-top: 2px;
        color: #334155;
        font-size: 10.5px;
    }

    .meus-comprovante-mobile-acoes {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        margin-top: 8px;
    }

    .meus-comprovante-mobile-acoes .btn {
        min-height: 34px;
        padding: 7px 8px;
        border-radius: 5px;
        font-size: 10.5px;
        font-weight: 700;
        text-align: center;
    }

}


/* ==========================================================
   MOBILE PEQUENO
   ========================================================== */

@media (max-width: 380px) {

    .meus-comprovantes-card-header span {
        display: none;
    }

    .meus-comprovantes-total {
        min-width: 62px;
    }

}

</style>

@stop
