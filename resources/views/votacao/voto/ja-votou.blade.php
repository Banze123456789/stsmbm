@extends('votacao.voto.layout')

@section('title', 'Votação realizada')

@section('content')

<style>
    .votacao-realizada-page {
        font-size: 12.5px;
    }

    .votacao-realizada-card {
        border: 1px solid #dbe4ee;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .votacao-realizada-header {
        background: linear-gradient(135deg, #f0fdf4, #ffffff);
        border-bottom: 1px solid #dbe4ee;
        padding: 14px 18px;
    }

    .votacao-realizada-header .card-title {
        margin: 0;
        color: #166534;
        font-size: 15px;
        font-weight: 700;
    }

    .votacao-realizada-header .card-title i {
        margin-right: 7px;
    }

    .votacao-realizada-body {
        padding: 24px;
    }

    .votacao-confirmacao-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #dcfce7;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }

    .votacao-realizada-titulo {
        margin: 0;
        color: #172554;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.25;
    }

    .votacao-realizada-texto {
        max-width: 650px;
        margin: 9px auto 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }

    .votacao-realizada-divider {
        margin: 22px 0;
        border-top: 1px solid #e2e8f0;
    }

    .votacao-comprovante-card {
        margin: 0;
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        box-shadow: none;
        overflow: hidden;
        text-align: left;
    }

    .votacao-comprovante-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 14px;
    }

    .votacao-comprovante-header h5 {
        margin: 0;
        color: #173b68;
        font-size: 13px;
        font-weight: 700;
    }

    .votacao-comprovante-header i {
        margin-right: 6px;
        color: #0d6efd;
    }

    .votacao-comprovante-body {
        padding: 14px;
    }

    .votacao-dado {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 9px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .votacao-dado:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .votacao-dado:first-child {
        padding-top: 0;
    }

    .votacao-dado-icone {
        width: 28px;
        min-width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #eff6ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .votacao-dado-conteudo {
        min-width: 0;
        flex: 1;
    }

    .votacao-dado-label {
        display: block;
        margin-bottom: 2px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
    }

    .votacao-dado-valor {
        display: block;
        color: #1e293b;
        font-size: 12px;
        line-height: 1.4;
        word-break: break-word;
    }

    .votacao-protocolo {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 5px;
        background: #dcfce7;
        color: #166534;
        font-size: 11px;
        font-weight: 700;
    }

    .votacao-acoes {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .votacao-btn {
        min-height: 36px;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
    }

    .votacao-btn i {
        margin-right: 5px;
        font-size: 13px;
    }

    .votacao-btn-voltar {
        margin-top: 18px;
    }

    @media (max-width: 575.98px) {
        .votacao-realizada-body {
            padding: 18px 12px;
        }

        .votacao-realizada-titulo {
            font-size: 19px;
        }

        .votacao-acoes {
            flex-direction: column;
        }

        .votacao-acoes .votacao-btn,
        .votacao-btn-voltar {
            width: 100%;
        }
    }
</style>

<div class="votacao-realizada-page">

    <div class="row justify-content-center">

        <div class="col-12 col-lg-8">

            <div class="card votacao-realizada-card">

                <div class="card-header votacao-realizada-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle"></i>
                        Votação realizada
                    </h3>
                </div>

                <div class="card-body votacao-realizada-body text-center">

                    <div class="votacao-confirmacao-icon">
                        <i class="fas fa-check"></i>
                    </div>

                    <h3 class="votacao-realizada-titulo">
                        Seu voto já foi registrado.
                    </h3>

                    <p class="votacao-realizada-texto">
                        Nosso sistema identificou que você já participou desta votação.
                        Cada usuário pode votar apenas uma vez por evento.
                    </p>

                    <div class="votacao-realizada-divider"></div>

                    @if(isset($voto))

                        <div class="card votacao-comprovante-card">

                            <div class="card-header votacao-comprovante-header">
                                <h5>
                                    <i class="fas fa-file-alt"></i>
                                    Dados do comprovante
                                </h5>
                            </div>

                            <div class="card-body votacao-comprovante-body">

                                <div class="votacao-dado">
                                    <div class="votacao-dado-icone">
                                        <i class="fas fa-vote-yea"></i>
                                    </div>

                                    <div class="votacao-dado-conteudo">
                                        <span class="votacao-dado-label">Evento</span>
                                        <span class="votacao-dado-valor">
                                            {{ $evento->titulo }}
                                        </span>
                                    </div>
                                </div>

                       

                                <div class="votacao-dado">
                                    <div class="votacao-dado-icone">
                                        <i class="far fa-calendar-alt"></i>
                                    </div>

                                    <div class="votacao-dado-conteudo">
                                        <span class="votacao-dado-label">Data do voto</span>
                                        <span class="votacao-dado-valor">
                                            {{ $voto->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="votacao-dado">
                                    <div class="votacao-dado-icone">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>

                                    <div class="votacao-dado-conteudo">
                                        <span class="votacao-dado-label">Protocolo</span>
                                        <span class="votacao-protocolo">
                                            {{ $voto->protocolo }}
                                        </span>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="votacao-acoes">

                            <a href="{{ route('votacao.comprovante', $voto->id) }}"
                               class="btn btn-primary votacao-btn">

                                <i class="fas fa-eye"></i>
                                Visualizar comprovante

                            </a>

                            <a href="{{ route('votacao.comprovante.pdf', $voto->id) }}"
                               class="btn btn-danger votacao-btn">

                                <i class="fas fa-file-pdf"></i>
                                Baixar PDF

                            </a>

                        </div>

                    @endif

                    <a href="{{ route('votacao.index') }}"
                       class="btn btn-secondary votacao-btn votacao-btn-voltar">

                        <i class="fas fa-home"></i>
                        Voltar ao início

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@stop
