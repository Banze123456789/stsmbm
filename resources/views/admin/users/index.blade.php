@extends('adminlte::page')

@section('title', 'Usuários')


@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-2 mb-md-0">

                <i class="fas fa-users"></i>

                Gestão de Usuários

            </h1>

        </div>


        <div class="d-flex flex-wrap">

            {{-- EXPORTAR EXCEL --}}
            <a
                href="{{ route('users.exportar.excel') }}"
                class="btn btn-success mr-2 mb-2 mb-md-0"
            >

                <i class="fas fa-file-excel"></i>

                Exportar Excel

            </a>


            {{-- NOVO USUÁRIO --}}
            <a
                href="{{ route('users.create') }}"
                class="btn btn-primary"
            >

                <i class="fas fa-plus"></i>

                Novo Usuário

            </a>

        </div>

    </div>

@stop


@section('content')

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-list"></i>

                Usuários cadastrados

            </h3>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="table-roles"
                    class="table table-bordered table-striped table-hover nowrap"
                    style="width:100%"
                >

                    <thead>

                        <tr>
                            <th>Usuário</th>
                            <th>Contato / Login</th>
                            <th>Unidade / Cargo</th>
                            <th>Unidades de Acesso</th>
                            <th>Acessos (Painéis)</th>
                            <th>Status</th>
                            <th style="width:100px;">Ações</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach($users as $user)

                            <tr>
                                <td class="usuario-cell" data-order="{{ mb_strtolower($user->nome ?? '', 'UTF-8') }}">
                                    <div class="d-flex align-items-center">
                                        @if($user->foto)
                                            <a href="{{ asset('storage/'.$user->foto) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$user->foto) }}" class="img-circle elevation-1 mr-2 avatar-usuario" alt="{{ $user->nome }}">
                                            </a>
                                        @else
                                            <img src="{{ asset('assets/img/avatar.png') }}" class="img-circle elevation-1 mr-2 avatar-usuario" alt="{{ $user->nome }}">
                                        @endif
                                        <div class="usuario-info">
                                            <strong class="usuario-nome">{{ $user->nome }}</strong>
                                            @if($user->colaborador)
                                                <small class="usuario-subinfo">Colaborador: {{ $user->colaborador->nome }}</small>
                                            @else
                                                <small class="usuario-subinfo text-muted">Sem colaborador</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="contato-cell">
                                    <div class="login-info"><i class="far fa-id-card"></i> {{ $user->login }}</div>
                                    @if(!empty($user->email))
                                        <div class="email-info"><i class="fas fa-envelope"></i> {{ $user->email }}</div>
                                    @else
                                        <span class="badge badge-soft-danger"><i class="fas fa-times-circle"></i> Sem e-mail</span>
                                    @endif
                                </td>
                                <td class="unidade-cell">
                                    <div class="unidade-info"><i class="fas fa-building"></i> {{ $user->unidade->unidade ?? '-' }}</div>
                                    <div class="cargos-info">
                                        @forelse($user->roles as $role)
                                            <span class="badge badge-role">{{ $role->name }}</span>
                                        @empty
                                            <span class="text-muted">Sem cargo</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="unidades-acesso-cell">
                                    @php($unidadesAcesso = $user->unidadesPermitidas)
                                    @php($quantidadeUnidades = $unidadesAcesso->unique('idunidade')->count())
                                    @if($quantidadeUnidades > 1)
                                        <span class="badge badge-multiplas-unidades" title="{{ $unidadesAcesso->unique('idunidade')->pluck('unidade')->implode(', ') }}">
                                            <i class="fas fa-building"></i> {{ $quantidadeUnidades }} unidades
                                        </span>
                                        <small class="unidades-acesso-nomes">{{ $unidadesAcesso->unique('idunidade')->pluck('unidade')->implode(', ') }}</small>
                                    @elseif($quantidadeUnidades === 1)
                                        <span class="badge badge-uma-unidade">1 unidade</span>
                                        <small class="unidades-acesso-nomes">{{ $unidadesAcesso->unique('idunidade')->pluck('unidade')->implode(', ') }}</small>
                                    @else
                                        <span class="text-muted">Não informado</span>
                                    @endif
                                </td>
                                <td class="coluna-paineis">
                                    @php($dashboards = $user->dashboards)
                                    @if($dashboards->count())
                                        <div class="paineis-lista">
                                            @foreach($dashboards as $index => $dashboard)
                                                <span
                                                    class="badge badge-light border painel-badge {{ $index >= 2 ? 'painel-extra' : '' }}"
                                                    title="{{ $dashboard->descricao }}"
                                                >
                                                    <i class="{{ $dashboard->icone ?? 'fas fa-chart-bar' }}"></i>
                                                    {{ $dashboard->modulo }} - {{ $dashboard->nome }}
                                                </span>
                                            @endforeach
                                        </div>

                                        @if($dashboards->count() > 2)
                                            <button
                                                type="button"
                                                class="painel-mais"
                                                data-expanded="false"
                                                title="Mostrar todos os painéis"
                                                aria-expanded="false"
                                            >
                                                +{{ $dashboards->count() - 2 }}
                                            </button>
                                        @endif
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-ban"></i> Nenhum painel
                                        </span>
                                    @endif
                                </td>
                                <td class="status-cell">
                                    @if($user->ativo)
                                        <span class="status-badge status-ativo"><span class="status-dot"></span>Ativo</span>
                                    @else
                                        <span class="status-badge status-inativo"><span class="status-dot"></span>Inativo</span>
                                    @endif
                                </td>
                                <td class="text-center acoes-cell">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm btn-editar" title="Editar usuário">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop


@section('css')
<style>
#table-roles{width:100%!important;border-collapse:separate!important;border-spacing:0!important;margin-bottom:0!important}
#table-roles thead th{background:#edf3f9;color:#183b66;font-size:12px;font-weight:700;padding:11px 12px;border:0;border-bottom:1px solid #dbe5ef;white-space:nowrap}
#table-roles tbody td{vertical-align:middle;padding:9px 12px;font-size:12px;color:#334155;border-color:#e2e8f0}
#table-roles tbody tr:hover{background:#f4f8fd!important}
.avatar-usuario{width:40px;height:40px;min-width:40px;object-fit:cover}
.usuario-nome{display:block;color:#153b68;font-size:12px;line-height:1.25;white-space:nowrap}
.usuario-subinfo{display:block;margin-top:3px;color:#718096;font-size:10px;white-space:nowrap}
.contato-cell,.unidade-cell{min-width:180px}
#table-roles .unidades-acesso-cell{min-width:190px;max-width:280px;white-space:normal}
#table-roles .badge-multiplas-unidades{display:inline-block;background:#e3efff!important;color:#145db5!important;border:1px solid #c5dcff;border-radius:12px;padding:5px 8px;font-size:10px;font-weight:700;white-space:nowrap}
#table-roles .badge-uma-unidade{display:inline-block;background:#edf2f7!important;color:#526579!important;border-radius:12px;padding:5px 8px;font-size:10px;font-weight:600}
#table-roles .unidades-acesso-nomes{display:block;margin-top:5px;color:#64748b;font-size:10px;line-height:1.4;white-space:normal}
.login-info,.email-info,.unidade-info{display:flex;align-items:center;gap:7px;line-height:1.35;white-space:nowrap}
.login-info{color:#365b86;font-weight:500}
.login-info i,.unidade-info i{width:14px;color:#4d78a6;text-align:center}
.email-info{margin-top:4px;color:#159447;font-size:11px;max-width:250px;overflow:hidden;text-overflow:ellipsis}
.email-info i{color:#20a65a}
.cargos-info{margin-top:5px}
.badge-role{background:#e4f5fb!important;color:#087e9d!important;border:0!important;border-radius:12px;font-size:10px;font-weight:600;padding:4px 8px}
.badge-soft-danger{background:#ffe8ec!important;color:#d92d4b!important;border:0!important;border-radius:12px;font-size:10px;padding:4px 8px}
#table-roles .coluna-paineis{min-width:220px;max-width:310px;white-space:normal!important}
#table-roles .paineis-lista{display:block}
#table-roles .painel-badge{display:inline-flex;align-items:center;gap:4px;margin:2px 3px 2px 0;padding:4px 7px;border-radius:9px;color:#37516f;font-size:10px;font-weight:500;background:#f5f8fc;border-color:#dce6f0!important}
#table-roles .painel-extra{display:none}
#table-roles .painel-extra.painel-extra-visivel{display:inline-flex}
#table-roles .painel-mais{display:inline-flex;align-items:center;justify-content:center;margin:3px 0 2px 2px;border:0;border-radius:10px;padding:4px 8px;background:#e7f1ff!important;color:#1670d2!important;font-size:10px;font-weight:700;line-height:1;cursor:pointer;transition:all .15s ease}
#table-roles .painel-mais:hover{background:#1677e8!important;color:#fff!important;transform:translateY(-1px)}
#table-roles .painel-mais:focus{outline:0;box-shadow:0 0 0 2px rgba(22,119,232,.18)}
#table-roles .painel-mais.expandido{background:#eef4fb!important;color:#37516f!important}
.status-badge{display:inline-flex;align-items:center;gap:6px;border-radius:14px;padding:5px 10px;font-size:10px;font-weight:700;white-space:nowrap}
.status-dot{width:7px;height:7px;border-radius:50%;display:inline-block}
.status-ativo{background:#e1f7ec;color:#138a51}.status-ativo .status-dot{background:#16a765}
.status-inativo{background:#ffe7ec;color:#d92d4b}.status-inativo .status-dot{background:#e52f50}
.acoes-cell{white-space:nowrap}
.btn-editar{width:38px;height:34px;border:0;border-radius:8px;background:#ffc107;color:#263238}
#table-roles_wrapper{width:100%}
#table-roles_wrapper .dataTables_filter input{border:1px solid #cfdbe8;border-radius:8px;padding:6px 10px;height:34px}
#table-roles_wrapper .dataTables_length select{min-width:65px;height:34px;border:1px solid #cfdbe8;border-radius:8px}
#table-roles_wrapper .dataTables_info,#table-roles_wrapper .dataTables_paginate{margin-top:10px;font-size:12px}
#table-roles_wrapper .paginate_button{border-radius:7px!important;border:1px solid #dce5ef!important;background:#fff!important;margin:0 2px}
#table-roles_wrapper .paginate_button.current{background:#1677e8!important;color:#fff!important;border-color:#1677e8!important}
</style>
@stop


@section('js')

    <script>

        $(document).ready(function () {

            $('#table-roles').on('click', '.painel-mais', function () {
                const $button = $(this);
                const $cell = $button.closest('.coluna-paineis');
                const expandido = $button.attr('data-expanded') === 'true';

                $cell.find('.painel-extra').toggleClass('painel-extra-visivel', !expandido);

                if (expandido) {
                    $button
                        .attr('data-expanded', 'false')
                        .attr('aria-expanded', 'false')
                        .removeClass('expandido')
                        .text('+' + $cell.find('.painel-extra').length)
                        .attr('title', 'Mostrar todos os painéis');
                } else {
                    $button
                        .attr('data-expanded', 'true')
                        .attr('aria-expanded', 'true')
                        .addClass('expandido')
                        .text('−')
                        .attr('title', 'Ocultar painéis extras');
                }
            });

            $('#table-roles').DataTable({

                responsive: false,

                scrollX: true,

                autoWidth: false,

                pageLength: 10,

                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "Todos"]
                ],

                order: [
                    [0, 'asc']
                ],

                columnDefs: [

                    {
                        targets: 6,
                        orderable: false,
                        searchable: false
                    }

                ],

                language: {

                    decimal: ",",

                    thousands: ".",

                    processing: "Processando...",

                    search: "Pesquisar:",

                    lengthMenu: "Mostrar _MENU_ registros",

                    info: "Mostrando _START_ até _END_ de _TOTAL_ registros",

                    infoEmpty: "Mostrando 0 até 0 de 0 registros",

                    infoFiltered: "(filtrado de _MAX_ registros)",

                    infoPostFix: "",

                    loadingRecords: "Carregando...",

                    zeroRecords: "Nenhum usuário encontrado",

                    emptyTable: "Nenhum usuário cadastrado",

                    paginate: {

                        first: "Primeiro",

                        previous: "Anterior",

                        next: "Próximo",

                        last: "Último"

                    }

                }

            });

        });

    </script>

@stop