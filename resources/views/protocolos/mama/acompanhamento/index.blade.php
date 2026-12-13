@extends('adminlte::page')







@section('title', 'Acompanhamento - Protocolo de Mama')







@section('content_header')



    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">



        <div>



            <h1 class="mb-1" style="font-size:24px; font-weight:700; line-height:1.2;">



                <i class="fas fa-notes-medical mr-2"></i>



                Acompanhamento



            </h1>







            <div style="font-size:12px; color:#64748b; line-height:1.4;">



                Protocolo de Mama



            </div>



        </div>







        <div class="mt-3 mt-md-0">



            <a href="{{ url('/protocolos') }}"



               class="btn btn-secondary btn-sm"



               style="font-size:12px; font-weight:700;">



                <i class="fas fa-arrow-left mr-1"></i>



                Voltar



            </a>



        </div>



    </div>



@stop







@section('content')







    {{-- MENSAGENS --}}



    @if(session('success'))



        <div class="alert alert-success alert-dismissible fade show"



             style="font-size:12px; border-radius:10px;">



            <button type="button" class="close" data-dismiss="alert">



                <span>&times;</span>



            </button>







            <i class="fas fa-check-circle mr-1"></i>



            {{ session('success') }}



        </div>



    @endif







    @if(session('error'))



        <div class="alert alert-danger alert-dismissible fade show"



             style="font-size:12px; border-radius:10px;">



            <button type="button" class="close" data-dismiss="alert">



                <span>&times;</span>



            </button>







            <i class="fas fa-exclamation-circle mr-1"></i>



            {{ session('error') }}



        </div>



    @endif











    {{-- INDICADORES --}}



    <div class="row">







        {{-- TOTAL --}}



        <div class="col-xl-3 col-md-6 col-12">



            <div class="card border-0 shadow-sm"



                 style="border-radius:12px; overflow:hidden;">







                <div class="card-body p-3">



                    <div class="d-flex align-items-center">







                        <div class="mr-3 d-flex align-items-center justify-content-center"



                             style="



                                width:44px;



                                height:44px;



                                border-radius:10px;



                                background:#eef2ff;



                                color:#4f46e5;



                             ">



                            <i class="fas fa-users" style="font-size:18px;"></i>



                        </div>







                        <div>



                            <div style="



                                font-size:11px;



                                color:#64748b;



                                font-weight:700;



                                text-transform:uppercase;



                            ">



                                Pacientes em acompanhamento



                            </div>







                            <div style="



                                font-size:24px;



                                font-weight:700;



                                line-height:1.2;



                                color:#1e293b;



                            ">



                                {{ $totalPacientes }}



                            </div>



                        </div>







                    </div>



                </div>







            </div>



        </div>











        {{-- AGUARDANDO SOLICITAÇÃO --}}



        <div class="col-xl-3 col-md-6 col-12">



            <div class="card border-0 shadow-sm"



                 style="border-radius:12px; overflow:hidden;">







                <div class="card-body p-3">



                    <div class="d-flex align-items-center">







                        <div class="mr-3 d-flex align-items-center justify-content-center"



                             style="



                                width:44px;



                                height:44px;



                                border-radius:10px;



                                background:#fff7ed;



                                color:#ea580c;



                             ">



                            <i class="fas fa-file-medical" style="font-size:18px;"></i>



                        </div>







                        <div>



                            <div style="



                                font-size:11px;



                                color:#64748b;



                                font-weight:700;



                                text-transform:uppercase;



                            ">



                                Aguardando solicitação



                            </div>







                            <div style="



                                font-size:24px;



                                font-weight:700;



                                line-height:1.2;



                                color:#1e293b;



                            ">



                                {{ $aguardandoBiopsia }}



                            </div>



                        </div>







                    </div>



                </div>







            </div>



        </div>











        {{-- BIÓPSIAS REALIZADAS --}}



        <div class="col-xl-3 col-md-6 col-12">



            <div class="card border-0 shadow-sm"



                 style="border-radius:12px; overflow:hidden;">







                <div class="card-body p-3">



                    <div class="d-flex align-items-center">







                        <div class="mr-3 d-flex align-items-center justify-content-center"



                             style="



                                width:44px;



                                height:44px;



                                border-radius:10px;



                                background:#ecfdf5;



                                color:#059669;



                             ">



                            <i class="fas fa-microscope" style="font-size:18px;"></i>



                        </div>







                        <div>



                            <div style="



                                font-size:11px;



                                color:#64748b;



                                font-weight:700;



                                text-transform:uppercase;



                            ">



                                Biópsias realizadas



                            </div>







                            <div style="



                                font-size:24px;



                                font-weight:700;



                                line-height:1.2;



                                color:#1e293b;



                            ">



                                {{ $biopsiasRealizadas }}



                            </div>



                        </div>







                    </div>



                </div>







            </div>



        </div>











        {{-- AGUARDANDO RESULTADO --}}



        <div class="col-xl-3 col-md-6 col-12">



            <div class="card border-0 shadow-sm"



                 style="border-radius:12px; overflow:hidden;">







                <div class="card-body p-3">



                    <div class="d-flex align-items-center">







                        <div class="mr-3 d-flex align-items-center justify-content-center"



                             style="



                                width:44px;



                                height:44px;



                                border-radius:10px;



                                background:#fef2f2;



                                color:#dc2626;



                             ">



                            <i class="fas fa-hourglass-half" style="font-size:18px;"></i>



                        </div>







                        <div>



                            <div style="



                                font-size:11px;



                                color:#64748b;



                                font-weight:700;



                                text-transform:uppercase;



                            ">



                                Aguardando resultado



                            </div>







                            <div style="



                                font-size:24px;



                                font-weight:700;



                                line-height:1.2;



                                color:#1e293b;



                            ">



                                {{ $aguardandoResultado }}



                            </div>



                        </div>







                    </div>



                </div>







            </div>



        </div>







    </div>











    {{-- LISTAGEM --}}



    <div class="card border-0 shadow-sm"



         style="border-radius:12px; overflow:hidden;">







        <div class="card-header bg-white border-0"



             style="padding:16px 18px 10px;">







            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">







                <div>



                    <div style="



                        font-size:15px;



                        font-weight:700;



                        line-height:1.25;



                        color:#1e293b;



                    ">



                        <i class="fas fa-list-ul mr-1"></i>



                        Pacientes em acompanhamento



                    </div>







                    <div style="



                        font-size:11px;



                        color:#64748b;



                        margin-top:3px;



                    ">



                        Pacientes ativos inseridos no Protocolo de Mama da unidade.



                    </div>



                </div>







                <div class="mt-2 mt-md-0 d-flex align-items-center flex-wrap justify-content-md-end"



                     style="gap:8px;">







                    <a href="{{ route('protocolos.mama.acompanhamento.exportar.excel') }}"



                       class="btn btn-success btn-sm"



                       style="



                            font-size:12px;



                            font-weight:700;



                            border-radius:7px;



                            padding:7px 11px;



                       "



                       title="Exportar acompanhamento para Excel">



                        <i class="fas fa-file-excel mr-1"></i>



                        Exportar Excel



                    </a>







                    <span class="badge badge-light"



                          style="



                            font-size:11px;



                            font-weight:700;



                            padding:7px 10px;



                            border-radius:8px;



                          ">



                        <i class="fas fa-hospital mr-1"></i>



                        Unidade atual



                    </span>







                </div>







            </div>







        </div>











        <div class="card-body p-0">







            <div class="table-responsive">







                <table class="table table-hover mb-0"



                       style="font-size:12px;">







                    <thead style="background:#f8fafc;">







                        <tr>







                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                PACIENTE



                            </th>







                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                CNS / CPF



                            </th>



                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                UNIDADE DE REFERÊNCIA



                            </th>







                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                MÉDICO SOLICITANTE



                            </th>







                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                INSERÇÃO



                            </th>







                            <th style="



                                font-size:11px;



                                font-weight:700;



                                color:#475569;



                                white-space:nowrap;



                                padding:12px;



                            ">



                                STATUS



                            </th>







                            <th class="text-right"



                                style="



                                    font-size:11px;



                                    font-weight:700;



                                    color:#475569;



                                    white-space:nowrap;



                                    padding:12px;



                                ">



                                AÇÃO



                            </th>







                        </tr>







                    </thead>







                    <tbody>







                        @forelse($acompanhamentos as $acompanhamento)







                            @php



                                $paciente = $acompanhamento->paciente;







                                $status = $acompanhamento->status_acompanhamento



                                    ?? 'Aguardando resolução';







                                $statusClass = 'badge-secondary';



                                $statusIcon = 'fas fa-clock';







                                if (str_contains(mb_strtolower($status), 'aguardando solicitação')) {



                                    $statusClass = 'badge-warning';



                                    $statusIcon = 'fas fa-file-medical';



                                } elseif (str_contains(mb_strtolower($status), 'aguardando realização')) {



                                    $statusClass = 'badge-warning';



                                    $statusIcon = 'fas fa-microscope';



                                } elseif (str_contains(mb_strtolower($status), 'aguardando resultado')) {



                                    $statusClass = 'badge-danger';



                                    $statusIcon = 'fas fa-hourglass-half';



                                } elseif (str_contains(mb_strtolower($status), 'mastologia')) {



                                    $statusClass = 'badge-info';



                                    $statusIcon = 'fas fa-user-md';



                                } elseif (str_contains(mb_strtolower($status), 'oncologia')) {



                                    $statusClass = 'badge-primary';



                                    $statusIcon = 'fas fa-hospital';



                                } elseif (str_contains(mb_strtolower($status), 'resolvido')) {



                                    $statusClass = 'badge-success';



                                    $statusIcon = 'fas fa-check-circle';



                                } elseif (str_contains(mb_strtolower($status), 'câncer')) {



                                    $statusClass = 'badge-danger';



                                    $statusIcon = 'fas fa-exclamation-triangle';



                                } elseif (str_contains(mb_strtolower($status), 'atraso')) {



                                    $statusClass = 'badge-danger';



                                    $statusIcon = 'fas fa-exclamation-circle';



                                }



                            @endphp







                            <tr class="mama-acomp-row">







                                {{-- PACIENTE --}}



                                <td style="padding:12px; vertical-align:middle;">







                                    <div style="



                                        font-size:12px;



                                        font-weight:700;



                                        color:#1e293b;



                                    ">



                                        <i class="fas fa-user-circle mr-1"



                                           style="color:#64748b;"></i>







                                        {{ $paciente->paciente ?? 'Paciente não localizada' }}



                                    </div>







                                    @if(!empty($paciente?->cpf))



                                        <div style="



                                            font-size:11px;



                                            color:#64748b;



                                            margin-top:2px;



                                        ">



                                            CPF: {{ $paciente->cpf }}



                                        </div>



                                    @endif







                                </td>











                                {{-- CNS / CPF --}}



                                <td style="



                                    padding:12px;



                                    vertical-align:middle;



                                    white-space:nowrap;



                                ">







                                    <div style="



                                        font-size:11px;



                                        color:#64748b;



                                        font-weight:700;



                                    ">



                                        <i class="fas fa-id-card mr-1"



                                           style="color:#64748b;"></i>



                                        CNS:



                                        <span style="



                                            font-size:12px;



                                            color:#334155;



                                            font-weight:600;



                                        ">



                                            {{ !empty($paciente?->cartaosus) ? $paciente->cartaosus : 'Não informado' }}



                                        </span>



                                    </div>







                                    <div style="



                                        font-size:11px;



                                        color:#64748b;



                                        font-weight:700;



                                        margin-top:3px;



                                    ">



                                        <i class="fas fa-address-card mr-1"



                                           style="color:#64748b;"></i>



                                        CPF:



                                        <span style="



                                            font-size:12px;



                                            color:#334155;



                                            font-weight:600;



                                        ">



                                            {{ !empty($paciente?->cpf) ? $paciente->cpf : 'Não informado' }}



                                        </span>



                                    </div>







                                </td>



                                {{-- UNIDADE DE REFERÊNCIA --}}



                                <td style="



                                    padding:12px;



                                    vertical-align:middle;



                                    min-width:180px;



                                ">



                                    @if(!empty($acompanhamento->unidade_referencia))



                                        <span style="



                                            font-size:12px;



                                            color:#334155;



                                            font-weight:600;



                                        ">



                                            <i class="fas fa-hospital mr-1"



                                               style="color:#64748b;"></i>



                                            {{ $acompanhamento->unidade_referencia }}



                                        </span>



                                    @else



                                        <span style="



                                            font-size:11px;



                                            color:#94a3b8;



                                        ">



                                            Não informada



                                        </span>



                                    @endif



                                </td>













                                {{-- MÉDICO --}}



                                <td style="



                                    padding:12px;



                                    vertical-align:middle;



                                ">







                                    @if($acompanhamento->medicoSolicitante)



                                        <div style="



                                            font-size:12px;



                                            font-weight:700;



                                            color:#334155;



                                        ">



                                            <i class="fas fa-user-md mr-1"



                                               style="color:#64748b;"></i>







                                            {{ $acompanhamento->medicoSolicitante->nome }}



                                        </div>







                                        @if(!empty($acompanhamento->medicoSolicitante->codigo))



                                            <div style="



                                                font-size:10px;



                                                color:#94a3b8;



                                                margin-top:2px;



                                            ">



                                                CBO: {{ $acompanhamento->medicoSolicitante->codigo }}



                                            </div>



                                        @endif



                                    @else



                                        <span style="



                                            font-size:11px;



                                            color:#94a3b8;



                                        ">



                                            Não informado



                                        </span>



                                    @endif







                                </td>











                                {{-- DATA INSERÇÃO --}}



                                <td style="



                                    padding:12px;



                                    vertical-align:middle;



                                    white-space:nowrap;



                                ">







                                    @if($acompanhamento->data_inicio)



                                        <span style="



                                            font-size:12px;



                                            color:#334155;



                                            font-weight:600;



                                        ">



                                            <i class="far fa-calendar-alt mr-1"



                                               style="color:#64748b;"></i>







                                            {{ \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y') }}



                                        </span>



                                    @else



                                        <span style="



                                            font-size:11px;



                                            color:#94a3b8;



                                        ">



                                            Não informado



                                        </span>



                                    @endif







                                </td>











                                {{-- STATUS --}}



                                <td style="



                                    padding:12px;



                                    vertical-align:middle;



                                ">







                                    <span class="badge {{ $statusClass }}"



                                          style="



                                            font-size:11px;



                                            font-weight:700;



                                            padding:6px 9px;



                                            border-radius:7px;



                                            white-space:normal;



                                            display:inline-flex;



                                            align-items:center;



                                            gap:4px;



                                          ">







                                        <i class="{{ $statusIcon }}"></i>







                                        {{ $status }}







                                    </span>







                                </td>











                                {{-- AÇÃO --}}



                                <td class="text-right"



                                    style="



                                        padding:12px;



                                        vertical-align:middle;



                                        white-space:nowrap;



                                    ">







                                    <a href="{{ route(



                                        'protocolos.mama.acompanhamento.acompanhar',



                                        $acompanhamento



                                    ) }}"



                                       class="btn btn-primary btn-sm"



                                       style="



                                            font-size:12px;



                                            font-weight:700;



                                            border-radius:7px;



                                            padding:6px 10px;



                                       "



                                       title="Acompanhar paciente">







                                        <i class="fas fa-notes-medical mr-1"></i>



                                        Acompanhar







                                    </a>







                                </td>







                            </tr>







                        @empty







                            <tr>







                                <td colspan="7"



                                    class="text-center"



                                    style="padding:45px 20px;">







                                    <div style="



                                        width:58px;



                                        height:58px;



                                        margin:0 auto 12px;



                                        border-radius:14px;



                                        background:#f1f5f9;



                                        display:flex;



                                        align-items:center;



                                        justify-content:center;



                                        color:#94a3b8;



                                    ">



                                        <i class="fas fa-notes-medical"



                                           style="font-size:24px;"></i>



                                    </div>







                                    <div style="



                                        font-size:14px;



                                        font-weight:700;



                                        color:#334155;



                                    ">



                                        Nenhuma paciente em acompanhamento



                                    </div>







                                    <div style="



                                        font-size:11px;



                                        color:#64748b;



                                        margin-top:4px;



                                    ">



                                        Não existem pacientes ativos no Acompanhamento



                                        do Protocolo de Mama para esta unidade.



                                    </div>







                                </td>







                            </tr>







                        @endforelse







                    </tbody>







                </table>







            </div>







            {{-- PAGINAÇÃO --}}



            @if($acompanhamentos->count())



                <div id="mamaAcompanhamentoPaginacao"



                     class="d-flex flex-column flex-md-row justify-content-between align-items-center"



                     style="



                        padding:12px 16px;



                        border-top:1px solid #e2e8f0;



                        background:#ffffff;



                        gap:10px;



                     ">



                    <div id="mamaAcompanhamentoInfo"



                         style="



                            font-size:11px;



                            color:#64748b;



                            font-weight:600;



                         ">



                    </div>







                    <div id="mamaAcompanhamentoPages"



                         class="d-flex align-items-center flex-wrap justify-content-center"



                         style="gap:4px;">



                    </div>



                </div>



            @endif







        </div>







    </div>







@stop











@section('css')







<style>







    .card {



        transition:



            transform .18s ease,



            box-shadow .18s ease;



    }







    .card:hover {



        transform: translateY(-1px);



        box-shadow: 0 8px 22px rgba(15, 23, 42, .08) !important;



    }







    .table td,



    .table th {



        border-top: 1px solid #f1f5f9;



    }







    .table-hover tbody tr:hover {



        background-color: #f8fafc;



    }







    .badge {



        line-height: 1.3;



    }







    .mama-paginacao-btn {



        min-width: 32px;



        height: 30px;



        padding: 0 8px;



        border: 1px solid #e2e8f0;



        border-radius: 7px;



        background: #ffffff;



        color: #475569;



        font-size: 11px;



        font-weight: 700;



        cursor: pointer;



        transition: all .15s ease;



    }







    .mama-paginacao-btn:hover:not(:disabled) {



        background: #f8fafc;



        border-color: #cbd5e1;



        color: #1e293b;



    }







    .mama-paginacao-btn.active {



        background: #007bff;



        border-color: #007bff;



        color: #ffffff;



        box-shadow: 0 2px 6px rgba(0, 123, 255, .20);



    }







    .mama-paginacao-btn:disabled {



        opacity: .45;



        cursor: not-allowed;



    }







    @media (max-width: 767.98px) {







        .content-header h1 {



            font-size: 21px !important;



        }







        .card-body {



            padding-left: 12px !important;



            padding-right: 12px !important;



        }







        .table {



            min-width: 950px;



        }







        .table-responsive {



            border-radius: 0 0 12px 12px;



        }







    }







</style>







@stop







@section('js')



<script>



$(document).ready(function () {







    const $rows = $('.mama-acomp-row');



    const $pagination = $('#mamaAcompanhamentoPages');



    const $info = $('#mamaAcompanhamentoInfo');







    if (!$rows.length || !$pagination.length) {



        return;



    }







    const porPagina = 10;



    let paginaAtual = 1;



    const totalRegistros = $rows.length;



    const totalPaginas = Math.ceil(totalRegistros / porPagina);







    function renderPagina() {



        const inicio = (paginaAtual - 1) * porPagina;



        const fim = inicio + porPagina;







        $rows.hide().slice(inicio, fim).show();







        const primeiro = inicio + 1;



        const ultimo = Math.min(fim, totalRegistros);







        $info.text(



            'Mostrando ' + primeiro + '–' + ultimo +



            ' de ' + totalRegistros + ' pacientes'



        );







        $pagination.empty();







        const $anterior = $('<button>', {



            type: 'button',



            class: 'mama-paginacao-btn',



            html: '<i class="fas fa-chevron-left"></i>',



            title: 'Página anterior'



        });







        $anterior.prop('disabled', paginaAtual === 1);







        $anterior.on('click', function () {



            if (paginaAtual > 1) {



                paginaAtual--;



                renderPagina();



            }



        });







        $pagination.append($anterior);







        /*



         * Exibe todas as páginas quando houver poucas páginas.



         * Em listas maiores, mantém a navegação compacta.



         */



        let paginas = [];







        if (totalPaginas <= 7) {



            for (let i = 1; i <= totalPaginas; i++) {



                paginas.push(i);



            }



        } else {



            paginas.push(1);







            if (paginaAtual > 4) {



                paginas.push('...');



            }







            const inicioPaginas = Math.max(2, paginaAtual - 1);



            const fimPaginas = Math.min(totalPaginas - 1, paginaAtual + 1);







            for (let i = inicioPaginas; i <= fimPaginas; i++) {



                paginas.push(i);



            }







            if (paginaAtual < totalPaginas - 3) {



                paginas.push('...');



            }







            paginas.push(totalPaginas);



        }







        paginas.forEach(function (pagina) {







            if (pagina === '...') {



                const $ellipsis = $('<span>', {



                    text: '...',



                    style: 'padding:0 5px; color:#94a3b8; font-size:11px; font-weight:700;'



                });







                $pagination.append($ellipsis);



                return;



            }







            const $botao = $('<button>', {



                type: 'button',



                class: 'mama-paginacao-btn',



                text: pagina



            });







            if (pagina === paginaAtual) {



                $botao.addClass('active');



            }







            $botao.on('click', function () {



                paginaAtual = pagina;



                renderPagina();



            });







            $pagination.append($botao);



        });







        const $proxima = $('<button>', {



            type: 'button',



            class: 'mama-paginacao-btn',



            html: '<i class="fas fa-chevron-right"></i>',



            title: 'Próxima página'



        });







        $proxima.prop('disabled', paginaAtual === totalPaginas);







        $proxima.on('click', function () {



            if (paginaAtual < totalPaginas) {



                paginaAtual++;



                renderPagina();



            }



        });







        $pagination.append($proxima);



    }







    renderPagina();



});



</script>



@stop
