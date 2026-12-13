@extends('adminlte::page')







@section('title', 'Permissões dos Protocolos')







@section('content_header')



<div class="sis20-protocolos-header">



    <div>



        <div class="sis20-protocolos-title">



            <i class="fas fa-users-cog text-primary"></i>



            <h1>Protocolos</h1>



        </div>



        <div class="sis20-protocolos-subtitle">



            Gerenciamento dos usuários autorizados



        </div>



    </div>



</div>



@stop











@section('content')







@if(session('success'))







    <div class="alert alert-success alert-dismissible fade show">







        <button type="button" class="close" data-dismiss="alert">



            <span>&times;</span>



        </button>







        <i class="fas fa-check-circle mr-1"></i>







        {{ session('success') }}







    </div>







@endif











@if(session('error'))







    <div class="alert alert-danger alert-dismissible fade show">







        <button type="button" class="close" data-dismiss="alert">



            <span>&times;</span>



        </button>







        <i class="fas fa-exclamation-circle mr-1"></i>







        {{ session('error') }}







    </div>







@endif











@if($errors->any())







    <div class="alert alert-danger alert-dismissible fade show">







        <button type="button" class="close" data-dismiss="alert">



            <span>&times;</span>



        </button>







        <i class="fas fa-exclamation-circle mr-1"></i>







        <strong>



            Não foi possível concluir a operação.



        </strong>







        <ul class="mb-0 mt-2">







            @foreach($errors->all() as $error)







                <li>{{ $error }}</li>







            @endforeach







        </ul>







    </div>







@endif











{{-- =====================================================



     RESUMO



     ===================================================== --}}







<div class="row sis20-protocolos-kpis">







    <div class="col-lg-4 col-md-6 col-sm-12">







        <div class="small-box bg-primary sis20-protocolos-kpi">







            <div class="inner">







                <h3>



                    {{ $usuarios->count() }}



                </h3>







                <p>



                    Usuários cadastrados



                </p>







            </div>







            <div class="icon">







                <i class="fas fa-users"></i>







            </div>







        </div>







    </div>











    <div class="col-lg-4 col-md-6 col-sm-12">







        <div class="small-box bg-success sis20-protocolos-kpi">







            <div class="inner">







                <h3>



                    {{ $usuarios->where('ativo', true)->count() }}



                </h3>







                <p>



                    Usuários ativos



                </p>







            </div>







            <div class="icon">







                <i class="fas fa-user-check"></i>







            </div>







        </div>







    </div>











    <div class="col-lg-4 col-md-6 col-sm-12">







        <div class="small-box bg-secondary sis20-protocolos-kpi">







            <div class="inner">







                <h3>



                    {{ $usuarios->where('ativo', false)->count() }}



                </h3>







                <p>



                    Usuários inativos



                </p>







            </div>







            <div class="icon">







                <i class="fas fa-user-slash"></i>







            </div>







        </div>







    </div>







</div>











{{-- =====================================================



     LISTAGEM



     ===================================================== --}}







<div class="card card-primary card-outline sis20-protocolos-card">







    <div class="card-header">







        <h3 class="card-title">







            <i class="fas fa-user-shield mr-2"></i>







            Usuários dos Protocolos







        </h3>











        <div class="card-tools">







            <a



                href="{{ route('protocolos-usuarios.create') }}"



                class="btn btn-primary btn-sm"



            >







                <i class="fas fa-user-plus mr-1"></i>







                Adicionar Usuário







            </a>







        </div>







    </div>











    <div class="card-body">







        <div class="table-responsive">







            <table



                id="table-protocolos-usuarios"



                class="table table-bordered table-hover table-striped"



                style="width:100%;"



            >







                <thead>







                    <tr>







                        <th width="60">



                            ID



                        </th>







                        <th>



                            Usuário



                        </th>



                        <th width="135">



                            CPF



                        </th>







                        <th>



                            Unidade



                        </th>







                        <th width="125" class="text-center">



                            Próstata



                        </th>







                        <th width="125" class="text-center">



                            Mama



                        </th>

                        <th width="125" class="text-center">Tireoide</th>







                        <th width="130" class="text-center">



                            Status



                        </th>







                        <th>



                            Cadastrado por



                        </th>







                        <th width="150">



                            Data



                        </th>







                        <th width="130" class="text-center">



                            Ação



                        </th>







                    </tr>







                </thead>











                <tbody>







                    @forelse($usuarios as $usuario)







                        <tr>







                            <td>



                                {{ $usuario->id }}



                            </td>











                            <td>







                                <i class="fas fa-user-circle text-muted mr-1"></i>







                                {{ $usuario->usuario }}







                            </td>



                            <td>



                                {{ preg_replace('/[^0-9]/', '', $usuario->cpf ?? '') ?: '—' }}



                            </td>











                            <td>







                                <i class="fas fa-building text-muted mr-1"></i>







                                {{ $usuario->unidade ?? 'Unidade não definida' }}







                            </td>











                            {{-- PRÓSTATA --}}



                            <td class="text-center">







                                @php



                                    $prostataAcessos = $usuario->acessos



                                        ->where('protocolo', 'prostata')



                                        ->pluck('acesso')



                                        ->values();



                                @endphp







                                @if($prostataAcessos->isNotEmpty())







                                    <div class="protocolo-acessos-lista">







                                        @foreach($prostataAcessos as $acesso)







                                            @if($acesso === 'regulacao')



                                                <span class="protocolo-acesso-badge regulacao" title="Acesso à Regulação">



                                                    <i class="fas fa-search mr-1"></i>



                                                    Regulação



                                                </span>



                                            @elseif($acesso === 'acompanhamento')



                                                <span class="protocolo-acesso-badge acompanhamento" title="Acesso ao Acompanhamento">



                                                    <i class="fas fa-user-md mr-1"></i>



                                                    Acompanhamento



                                                </span>



                                            @elseif($acesso === 'relatorios')



                                                <span class="protocolo-acesso-badge relatorios" title="Acesso aos Relatórios">



                                                    <i class="fas fa-chart-bar mr-1"></i>



                                                    Relatórios



                                                </span>



                                            @endif







                                        @endforeach







                                    </div>







                                @else







                                    <span class="protocolo-acesso-badge sem-acesso">



                                        <i class="fas fa-ban mr-1"></i>



                                        Sem acesso



                                    </span>







                                @endif







                            </td>











                            {{-- MAMA --}}



                            <td class="text-center">







                                @php



                                    $mamaAcessos = $usuario->acessos



                                        ->where('protocolo', 'mama')



                                        ->pluck('acesso')



                                        ->values();



                                @endphp







                                @if($mamaAcessos->isNotEmpty())







                                    <div class="protocolo-acessos-lista">







                                        @foreach($mamaAcessos as $acesso)







                                            @if($acesso === 'regulacao')



                                                <span class="protocolo-acesso-badge regulacao" title="Acesso à Regulação">



                                                    <i class="fas fa-search mr-1"></i>



                                                    Regulação



                                                </span>



                                            @elseif($acesso === 'acompanhamento')



                                                <span class="protocolo-acesso-badge acompanhamento" title="Acesso ao Acompanhamento">



                                                    <i class="fas fa-user-md mr-1"></i>



                                                    Acompanhamento



                                                </span>



                                            @elseif($acesso === 'assistente-social')

                                <span class="protocolo-acesso-badge assistente-social" title="Acesso à Assistente Social">

                                    <i class="fas fa-hands-helping mr-1"></i>

                                    Assistente Social

                                </span>



@elseif($acesso === 'relatorios')



                                                <span class="protocolo-acesso-badge relatorios" title="Acesso aos Relatórios">



                                                    <i class="fas fa-chart-bar mr-1"></i>



                                                    Relatórios



                                                </span>



                                            @endif







                                        @endforeach







                                    </div>







                                @else







                                    <span class="protocolo-acesso-badge sem-acesso">



                                        <i class="fas fa-ban mr-1"></i>



                                        Sem acesso



                                    </span>







                                @endif







                            </td>











                            {{-- TIREOIDE --}}
                            <td class="text-center">
                                @php
                                    $tireoideAcessos = $usuario->acessos
                                        ->where('protocolo', 'tireoide')
                                        ->pluck('acesso')
                                        ->values();
                                @endphp
                                @if($tireoideAcessos->isNotEmpty())
                                    <div class="protocolo-acessos-lista">
                                        @foreach($tireoideAcessos as $acesso)
                                            @if($acesso === 'regulacao')
                                                <span class="protocolo-acesso-badge regulacao"><i class="fas fa-search mr-1"></i>Regulação</span>
                                            @elseif($acesso === 'acompanhamento')
                                                <span class="protocolo-acesso-badge acompanhamento"><i class="fas fa-user-md mr-1"></i>Acompanhamento</span>
                                            @elseif($acesso === 'pesquisa')
                                                <span class="protocolo-acesso-badge regulacao"><i class="fas fa-search-plus mr-1"></i>Pesquisa</span>
                                            @elseif($acesso === 'relatorios')
                                                <span class="protocolo-acesso-badge relatorios"><i class="fas fa-chart-bar mr-1"></i>Relatórios</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="protocolo-acesso-badge sem-acesso"><i class="fas fa-ban mr-1"></i>Sem acesso</span>
                                @endif
                            </td>

                            {{-- STATUS --}}



                            <td class="text-center">







                                @if($usuario->ativo)







                                    <span class="badge badge-success px-2 py-1">







                                        <i class="fas fa-check mr-1"></i>







                                        Ativo







                                    </span>







                                @else







                                    <span class="badge badge-secondary px-2 py-1">







                                        <i class="fas fa-ban mr-1"></i>







                                        Inativo







                                    </span>







                                @endif







                            </td>











                            <td>







                                @if($usuario->cadastrado_por)







                                    <i class="fas fa-user-edit text-muted mr-1"></i>







                                    {{ $usuario->cadastrado_por }}







                                @else







                                    <span class="text-muted">



                                        —



                                    </span>







                                @endif







                            </td>











                            <td>







                                <i class="far fa-calendar-alt text-muted mr-1"></i>







                                {{ \Carbon\Carbon::parse($usuario->created_at)->format('d/m/Y H:i') }}







                            </td>











                            <td class="text-center">







                                <a



                                    href="{{ route('protocolos-usuarios.edit', $usuario->id) }}"



                                    class="btn btn-sm btn-outline-primary btn-editar-protocolo mr-1"



                                    title="Editar permissões"



                                >



                                    <i class="fas fa-edit"></i>



                                </a>







                                <button



                                    type="button"



                                    class="btn btn-sm {{ $usuario->ativo ? 'btn-outline-danger' : 'btn-outline-success' }} btn-alterar-status"



                                    title="{{ $usuario->ativo ? 'Desativar usuário' : 'Ativar usuário' }}"



                                    data-id="{{ $usuario->id }}"



                                    data-ativo="{{ $usuario->ativo ? '1' : '0' }}"



                                >







                                    @if($usuario->ativo)







                                        <i class="fas fa-user-slash"></i>







                                    @else







                                        <i class="fas fa-user-check"></i>







                                    @endif







                                </button>







                            </td>







                        </tr>







                    @empty







                        <tr>







                            <td



                                colspan="11"



                                class="text-center text-muted py-4"



                            >







                                <i class="fas fa-users fa-2x mb-2 d-block"></i>







                                Nenhum usuário foi cadastrado



                                para os Protocolos.







                            </td>







                        </tr>







                    @endforelse







                </tbody>







            </table>







        </div>







    </div>











    <div class="card-footer text-muted">







        <i class="fas fa-info-circle mr-1"></i>







        Somente usuários com status



        <strong>Ativo</strong>



        possuem acesso à



        <strong>Central de Protocolos</strong>.







        O nível definido em cada protocolo determina



        quais áreas o usuário poderá acessar.







    </div>







</div>







@stop











@section('css')



<style>



.sis20-protocolos-header{



    display:flex;



    align-items:center;



    justify-content:space-between;



    gap:12px;



    margin-bottom:12px



}







.sis20-protocolos-title{



    display:flex;



    align-items:center;



    gap:9px



}







.sis20-protocolos-title h1{



    margin:0;



    font-size:22px;



    line-height:1.15;



    font-weight:700;



    color:#172033



}







.sis20-protocolos-title i{



    font-size:21px



}







.sis20-protocolos-subtitle{



    margin:2px 0 0 30px;



    font-size:10px;



    color:#718096



}







.sis20-protocolos-kpis{



    margin-left:-5px;



    margin-right:-5px;



    margin-bottom:8px



}







.sis20-protocolos-kpis>[class*="col-"]{



    padding-left:5px;



    padding-right:5px



}







.sis20-protocolos-kpi{



    position:relative;



    min-height:92px;



    height:92px;



    margin-bottom:10px;



    border-radius:9px;



    overflow:hidden;



    box-shadow:0 2px 7px rgba(15,45,80,.08);



    transition:box-shadow .18s ease,filter .18s ease



}







.sis20-protocolos-kpi:hover{



    box-shadow:0 6px 14px rgba(15,45,80,.15);



    filter:brightness(1.02)



}







.sis20-protocolos-kpi .inner{



    padding:13px 14px



}







.sis20-protocolos-kpi h3{



    margin:0 0 4px;



    font-size:28px;



    line-height:1;



    font-weight:700



}







.sis20-protocolos-kpi p{



    margin:0;



    font-size:11px;



    font-weight:600



}







.sis20-protocolos-kpi .icon{



    right:12px;



    top:10px;



    font-size:55px;



    opacity:.16



}







.sis20-protocolos-card{



    border:1px solid #dfe7f1;



    border-top:2px solid #007bff;



    border-radius:9px;



    box-shadow:0 2px 8px rgba(15,45,80,.06);



    overflow:hidden



}







.sis20-protocolos-card .card-header{



    min-height:48px;



    padding:9px 12px;



    display:flex;



    align-items:center;



    justify-content:space-between;



    gap:10px;



    background:#fff



}







.sis20-protocolos-card .card-title{



    margin:0;



    font-size:13px;



    font-weight:700;



    color:#172033



}







.sis20-protocolos-card .card-tools{



    margin-left:auto



}







.sis20-protocolos-card .card-tools .btn{



    height:34px;



    padding:0 11px;



    font-size:11px;



    display:inline-flex;



    align-items:center;



    justify-content:center;



    border-radius:6px



}







.sis20-protocolos-card .card-body{



    padding:10px 12px



}







#table-protocolos-usuarios{



    margin-bottom:0!important;



    font-size:11px



}







#table-protocolos-usuarios thead th{



    height:40px;



    padding:7px 8px;



    vertical-align:middle;



    background:#f1f5f9;



    color:#24324a;



    font-size:10px;



    font-weight:700;



    border-color:#dfe5ec;



    white-space:nowrap



}







#table-protocolos-usuarios tbody td{



    height:42px;



    padding:7px 8px;



    vertical-align:middle;



    color:#334155;



    border-color:#e5eaf0



}







#table-protocolos-usuarios tbody tr{



    transition:background-color .15s ease



}







#table-protocolos-usuarios tbody tr:hover{



    background:#f8fbff



}







#table-protocolos-usuarios .badge{



    font-size:10px;



    font-weight:600;



    padding:5px 7px!important;



    border-radius:5px



}







#table-protocolos-usuarios .protocolo-badge{



    min-width:105px;



    display:inline-flex;



    align-items:center;



    justify-content:center;



    white-space:nowrap;



}







#table-protocolos-usuarios .protocolo-acessos-lista{



    display:flex;



    flex-wrap:wrap;



    align-items:center;



    justify-content:center;



    gap:4px;



}







#table-protocolos-usuarios .protocolo-acesso-badge{



    display:inline-flex;



    align-items:center;



    justify-content:center;



    white-space:nowrap;



    padding:4px 7px;



    border-radius:12px;



    font-size:9.5px;



    font-weight:700;



    line-height:1.2;



    border:1px solid transparent;



}







#table-protocolos-usuarios .protocolo-acesso-badge.regulacao{



    background:#e8f3ff;



    color:#0069d9;



    border-color:#b8d9fa;



}







#table-protocolos-usuarios .protocolo-acesso-badge.acompanhamento{



    background:#eaf8ef;



    color:#218838;



    border-color:#bfe5ca;



}







#table-protocolos-usuarios .protocolo-acesso-badge.relatorios{



    background:#fff4e5;



    color:#c96a08;



    border-color:#f4d39f;



}



    #table-protocolos-usuarios .protocolo-acesso-badge.assistente-social{

        background:#e8f7ef;

        color:#198754;

        border-color:#bfe5ca;

    }







#table-protocolos-usuarios .protocolo-acesso-badge.sem-acesso{



    background:#f1f3f5;



    color:#6c757d;



    border-color:#d9dee3;



}







#table-protocolos-usuarios .btn-alterar-status{



    width:32px;



    height:32px;



    padding:0;



    display:inline-flex;



    align-items:center;



    justify-content:center;



    border-radius:5px



}







.sis20-protocolos-card .card-footer{



    padding:9px 12px;



    background:#f8fafc;



    border-top:1px solid #e5eaf0;



    font-size:11px



}







.dataTables_wrapper{



    font-size:11px



}







.dataTables_wrapper .dataTables_length,



.dataTables_wrapper .dataTables_filter{



    margin-bottom:8px



}







.dataTables_wrapper .dataTables_length select,



.dataTables_wrapper .dataTables_filter input{



    height:34px;



    min-height:34px;



    font-size:11px;



    border-radius:5px



}







.dataTables_wrapper .dataTables_info{



    font-size:10px;



    padding-top:8px



}







.dataTables_wrapper .dataTables_paginate{



    padding-top:5px



}







.dataTables_wrapper .dataTables_paginate .paginate_button{



    font-size:10px!important;



    padding:5px 9px!important



}







.alert{



    font-size:11px;



    padding:9px 11px;



    margin-bottom:10px;



    border-radius:7px



}











/* =====================================================



   AJUSTE VISUAL SIS20 - SOMENTE APRESENTAÇÃO



   ===================================================== */







.sis20-protocolos-title h1{



    font-size:24px!important;



    line-height:1.15!important;



    font-weight:600!important



}







.sis20-protocolos-title i{



    font-size:19px!important



}







.sis20-protocolos-subtitle{



    font-size:12px!important;



    margin-left:29px!important



}







.sis20-protocolos-kpis{



    margin-bottom:10px!important



}







.sis20-protocolos-kpi{



    min-height:88px!important;



    height:88px!important;



    border-radius:9px!important;



    box-shadow:0 2px 9px rgba(15,45,80,.06)!important



}







.sis20-protocolos-kpi .inner{



    padding:12px 14px!important



}







.sis20-protocolos-kpi h3{



    font-size:24px!important;



    line-height:1!important;



    margin-bottom:4px!important



}







.sis20-protocolos-kpi p{



    font-size:11px!important



}







.sis20-protocolos-kpi .icon{



    font-size:48px!important;



    top:10px!important;



    right:12px!important;



    opacity:.14!important



}







.sis20-protocolos-card{



    border:1px solid #dfe5ec!important;



    border-top:2px solid #007bff!important;



    border-radius:9px!important;



    box-shadow:0 2px 9px rgba(15,45,80,.06)!important



}







.sis20-protocolos-card .card-header{



    min-height:48px!important;



    padding:10px 13px!important



}







.sis20-protocolos-card .card-title{



    font-size:15px!important



}







.sis20-protocolos-card .card-tools .btn{



    height:35px!important;



    padding:0 12px!important;



    font-size:12px!important;



    border-radius:6px!important



}







.sis20-protocolos-card .card-body{



    padding:10px 12px!important



}







#table-protocolos-usuarios{



    font-size:12.5px!important



}







#table-protocolos-usuarios thead th{



    height:38px!important;



    padding:7px 9px!important;



    font-size:11.5px!important;



    background:#f8f9fa!important;



    color:#5f6873!important



}







#table-protocolos-usuarios tbody td{



    height:41px!important;



    padding:7px 9px!important;



    font-size:12.5px!important



}







#table-protocolos-usuarios .badge{



    font-size:11px!important;



    padding:4px 8px!important;



    border-radius:12px!important



}







#table-protocolos-usuarios .protocolo-badge{



    min-width:105px;



}







#table-protocolos-usuarios .protocolo-acesso-badge{



    font-size:10px!important;



    padding:4px 7px!important;



}







#table-protocolos-usuarios .protocolo-acessos-lista{



    gap:4px;



}







#table-protocolos-usuarios .btn-alterar-status{



    width:32px!important;



    height:32px!important;



    border-radius:6px!important



}







#table-protocolos-usuarios .btn-editar-protocolo{



    width:32px!important;



    height:32px!important;



    padding:0!important;



    display:inline-flex!important;



    align-items:center;



    justify-content:center;



    border-radius:6px!important



}







.sis20-protocolos-card .card-footer{



    font-size:11px!important;



    padding:9px 12px!important



}







.dataTables_wrapper{



    font-size:12px!important



}







.dataTables_wrapper .dataTables_length,



.dataTables_wrapper .dataTables_filter{



    font-size:11px!important



}







.dataTables_wrapper .dataTables_length select,



.dataTables_wrapper .dataTables_filter input{



    height:32px!important;



    min-height:32px!important;



    font-size:12px!important;



    border-radius:5px!important



}







.dataTables_wrapper .dataTables_info,



.dataTables_wrapper .dataTables_paginate{



    font-size:11px!important



}







.dataTables_wrapper .dataTables_paginate .paginate_button{



    font-size:11px!important;



    padding:5px 9px!important



}







.alert{



    font-size:12px!important



}











/* =====================================================



   RESPONSIVO



   ===================================================== */







@media(max-width:768px){







    .sis20-protocolos-title h1{



        font-size:20px!important



    }







    .sis20-protocolos-subtitle{



        font-size:11px!important;



        margin-left:0!important



    }







    .sis20-protocolos-header{



        align-items:flex-start



    }







    .sis20-protocolos-kpi{



        height:84px!important;



        min-height:84px!important



    }







    .sis20-protocolos-card .card-header{



        padding:9px 11px!important



    }







    #table-protocolos-usuarios .protocolo-badge{



        min-width:auto;



    }







}



</style>



@stop











@section('js')







<script src="https\://cdn.jsdelivr.net/npm/sweetalert2@11"></script>







<script>







$(document).ready(function () {







    $('#table-protocolos-usuarios').DataTable({







        responsive: true,







        autoWidth: false,







        pageLength: 25,



        searching: true,



        search: {

            smart: true,

            regex: false,

            caseInsensitive: true

        },



        order: [[1, 'asc']],







        language: {



            url: 'https\://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'



        }







    });











    $(document).on(



        'click',



        '.btn-alterar-status',



        function () {







            const id = $(this).data('id');







            const ativo = $(this).data('ativo') == 1;







            alterarStatus(id, ativo);







        }



    );







});











function alterarStatus(id, ativo)



{



    const mensagem = ativo



        ? 'O usuário perderá o acesso à Central de Protocolos.'



        : 'O usuário voltará a ter acesso à Central de Protocolos.';











    Swal.fire({







        title: ativo



            ? 'Desativar usuário?'



            : 'Ativar usuário?',







        text: mensagem,







        icon: 'warning',







        showCancelButton: true,







        confirmButtonText: ativo



            ? 'Sim, desativar'



            : 'Sim, ativar',







        cancelButtonText: 'Cancelar',







        reverseButtons: true







    }).then(function (result) {







        if (!result.isConfirmed) {



            return;



        }











        $.ajax({







            url: '/protocolos-usuarios/status/' + id,







            type: 'POST',







            dataType: 'json',







            data: {



                _token: '{{ csrf_token() }}'



            },











            beforeSend: function () {







                Swal.fire({







                    title: 'Processando...',







                    text: ativo



                        ? 'Desativando usuário.'



                        : 'Ativando usuário.',







                    allowOutsideClick: false,







                    allowEscapeKey: false,







                    showConfirmButton: false,







                    didOpen: function () {



                        Swal.showLoading();



                    }







                });







            },











            success: function (response) {







                if (response && response.success) {







                    Swal.fire({







                        title: 'Sucesso!',







                        text: response.ativo



                            ? 'Usuário ativado com sucesso.'



                            : 'Usuário desativado com sucesso.',







                        icon: 'success',







                        confirmButtonText: 'Fechar'







                    }).then(function () {







                        window.location.reload();







                    });







                    return;



                }











                Swal.fire({







                    title: 'Atenção',







                    text: 'A operação não foi concluída.',







                    icon: 'warning',







                    confirmButtonText: 'Fechar'







                });







            },











            error: function (xhr) {







                let mensagem =



                    'Não foi possível alterar o status do usuário.';











                if (



                    xhr.responseJSON



                    &&



                    xhr.responseJSON.erro



                ) {







                    mensagem = xhr.responseJSON.erro;







                }



                else if (



                    xhr.responseJSON



                    &&



                    xhr.responseJSON.message



                ) {







                    mensagem = xhr.responseJSON.message;







                }



                else if (xhr.status === 419) {







                    mensagem =



                        'A sessão expirou. Atualize a página e tente novamente.';







                }



                else if (xhr.status === 403) {







                    mensagem =



                        'Você não possui permissão para realizar esta operação.';







                }



                else if (xhr.status === 404) {







                    mensagem =



                        'A rota para alterar o status do usuário não foi encontrada.';







                }











                Swal.fire({







                    title: 'Erro',







                    html:



                        mensagem



                        +



                        '<br><br><small class="text-muted">Código HTTP: '



                        +



                        xhr.status



                        +



                        '</small>',







                    icon: 'error',







                    confirmButtonText: 'Fechar'







                });







            }







        });







    });







}







</script>







@stop
