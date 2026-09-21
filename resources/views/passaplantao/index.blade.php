@extends('adminlte::page')

@section('title', 'Passa Plantão')


@section('css')
<style>
    /* PASSA PLANTÃO — visual moderno e compacto; lógica preservada */

    .pp-page-title {
        display:flex; align-items:center; gap:10px; margin-bottom:14px;
    }
    .pp-title-icon {
        width:43px; height:43px; min-width:43px; display:flex;
        align-items:center; justify-content:center; border-radius:9px;
        background:#e8f2ff; color:#007bff; font-size:20px;
    }
    .pp-page-title h1 {
        margin:0; color:#172033; font-size:26px; font-weight:600; line-height:1.15;
    }
    .pp-page-title small {
        display:block; margin-top:3px; color:#718096; font-size:10.5px;
    }

    .pp-card {
        border:1px solid #dfe6ee !important;
        border-top:3px solid #007bff !important;
        border-radius:8px !important;
        box-shadow:0 3px 14px rgba(15,23,42,.065);
        overflow:visible !important;
    }
    .pp-card .card-header {
        min-height:55px; padding:10px 15px; display:flex;
        align-items:center; justify-content:flex-end;
        background:#fff; border-bottom:1px solid #e8edf3;
    }
    .pp-card .card-header .btn-success {
        height:34px; padding:6px 12px; border:0; border-radius:5px;
        font-size:11px; font-weight:600;
        box-shadow:0 2px 6px rgba(40,167,69,.14);
    }
    .pp-card .card-body { padding:13px 15px 15px; }

    #table-passaplantao {
        margin:0 !important; border-collapse:separate; border-spacing:0; font-size:11px;
    }
    #table-passaplantao thead th {
        padding:9px; background:#eef6fc; color:#172033;
        border-top:1px solid #dbe7f1; border-bottom:1px solid #d8e3ed;
        font-size:10.5px; font-weight:700; white-space:nowrap; vertical-align:middle;
    }
    #table-passaplantao thead th:first-child {
        border-left:1px solid #dbe7f1; border-radius:6px 0 0 0;
    }
    #table-passaplantao thead th:last-child {
        border-right:1px solid #dbe7f1; border-radius:0 6px 0 0;
    }
    #table-passaplantao tbody td {
        padding:9px; color:#344054; border-color:#e5ebf1;
        vertical-align:middle; line-height:1.4;
    }
    #table-passaplantao tbody tr:hover { background:#f7fbff; }
    #table-passaplantao .badge {
        padding:5px 7px; border-radius:5px; font-size:9px;
        font-weight:700; white-space:nowrap;
    }
    #table-passaplantao .btn {
        height:29px; padding:5px 8px; border:0; border-radius:5px;
        font-size:10px; font-weight:600; white-space:nowrap; box-shadow:none;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom:10px; color:#475569; font-size:11px;
    }
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label { margin-bottom:0; font-size:11px; }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height:32px; border:1px solid #d4dde7; border-radius:5px;
        background:#fff; font-size:10.5px; box-shadow:none;
    }
    .dataTables_wrapper .dataTables_length select { min-width:54px; padding:4px 7px; }
    .dataTables_wrapper .dataTables_filter input {
        width:175px; margin-left:5px; padding:5px 9px;
    }
    .dataTables_wrapper .dataTables_info {
        padding-top:12px; color:#64748b; font-size:10.5px;
    }

    /* Paginação alinhada */
    .dataTables_wrapper .dataTables_paginate {
        display:flex !important; align-items:center !important;
        justify-content:flex-end !important; gap:5px !important;
        float:right !important; padding-top:6px !important; white-space:nowrap;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing:border-box !important; display:inline-flex !important;
        align-items:center !important; justify-content:center !important;
        min-width:34px !important; height:34px !important;
        margin:0 !important; padding:0 10px !important;
        border:1px solid #d8e0e9 !important; border-radius:6px !important;
        background:#fff !important; background-image:none !important;
        color:#526174 !important; font-size:10.5px !important;
        line-height:1 !important; box-shadow:none !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next {
        min-width:75px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        min-width:34px !important; height:34px !important; margin:0 !important;
        border:1px solid #007bff !important; border-radius:6px !important;
        background:#007bff !important; color:#fff !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color:#b9cde2 !important; background:#f4f8fc !important; color:#007bff !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        border-color:#e1e6ec !important; background:#fafbfc !important; color:#a0a9b5 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:before,
    .dataTables_wrapper .dataTables_paginate .paginate_button:after { display:none !important; }

    .modal .modal-content {
        border:0; border-radius:8px; box-shadow:0 12px 35px rgba(15,23,42,.18); overflow:hidden;
    }
    .modal .modal-header { padding:11px 15px; }
    .modal .modal-title { font-size:14px; font-weight:600; }
    .modal .modal-body { padding:15px; font-size:11px; }
    .modal .modal-body h5 { color:#172033; font-size:13px; font-weight:700; }
    .modal .modal-footer { padding:9px 14px; }

    @media (max-width:767.98px) {
        .pp-page-title h1 { font-size:22px; }
        .pp-card .card-header { justify-content:flex-start; }
        .pp-card .card-body { padding:10px; }
        .dataTables_wrapper .dataTables_filter { text-align:left; }
        .dataTables_wrapper .dataTables_filter input { width:100%; max-width:240px; }
        .dataTables_wrapper .dataTables_paginate {
            float:none !important; justify-content:center !important; margin-top:7px;
        }
        #table-passaplantao { font-size:10px; }
    }
</style>
@stop

@section('content_header')
    <div class="pp-page-title">
        <div class="pp-title-icon"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <h1>Passa Plantão</h1>
            <small>Acompanhe e gerencie os registros de passas de plantão.</small>
        </div>
    </div>
@stop

@section('content')

<div class="card pp-card">

    <div class="card-header">
        <a href="{{ route('passaplantao.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Novo Registro
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table id="table-passaplantao" 
                class="table table-bordered table-hover table-striped">

            <thead>
                <tr>
                    <th width="150">DATA</th>
                    <th width="250">UNIDADE</th>
                    <th width="120">PRIORIDADE</th>
                    <th width="120">STATUS</th>
                    <th width="200">USUÁRIO</th>
                    <th>DESCRIÇÃO</th>
                    <th width="90" class="text-center">FOTO</th>
                    <th width="120">AÇÃO</th>
                    <th width="120">EXCLUIR</th>
                </tr>
            </thead>

            <tbody>

                @foreach($registros as $registro)

                    @php
                        $lido = in_array($registro->id, $lidos ?? []);
                    @endphp

                    <tr>

                        <td>{{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i') }}</td>

                        <td>{{ $registro->unidade ?? '-' }}</td>

                        <td>
                            @php $id = $registro->passaplantao_prioridade_id; @endphp

                            @if($id == 4)
                                <span class="badge badge-danger">{{ $registro->prioridade }}</span>
                            @elseif($id == 3)
                                <span class="badge badge-warning">{{ $registro->prioridade }}</span>
                            @elseif($id == 2)
                                <span class="badge badge-primary">{{ $registro->prioridade }}</span>
                            @elseif($id == 1)
                                <span class="badge badge-success">{{ $registro->prioridade }}</span>
                            @else
                                <span class="badge badge-secondary">{{ $registro->prioridade ?? '-' }}</span>
                            @endif
                        </td>

                        <td id="status-lido-{{ $registro->id }}">
                            @if($lido)
                                <span class="badge badge-success">Lido</span>
                            @else
                                <span class="badge badge-warning">Não lido</span>
                            @endif
                        </td>

                        <td>{{ $registro->usuario ?? '-' }}</td>

                        <td>{{ Str::limit($registro->descricao, 100) }}</td>

                        {{-- FOTO --}}
                        <td class="text-center">

                            @if(!empty($registro->foto))

                                <span class="badge badge-success">
                                    <i class="fas fa-camera"></i> Sim
                                </span>

                            @else

                                <span class="badge badge-secondary">
                                    <i class="fas fa-times"></i> Não
                                </span>

                            @endif

                        </td>

                        {{-- VISUALIZAR --}}
                        <td>

                            <button class="btn btn-info btn-sm"
                                    data-toggle="modal"
                                    data-target="#modal{{ $registro->id }}"
                                    onclick="marcarLido({{ $registro->id }})">

                                <i class="fas fa-eye"></i> Visualizar

                            </button>

                        </td>

                        {{-- EXCLUIR --}}
                        <td>

                            @if($registro->usuarios_id == auth()->id())

                                <button class="btn btn-danger btn-sm"
                                        onclick="deletarRegistro({{ $registro->id }})">

                                    <i class="fas fa-trash"></i> Excluir

                                </button>

                            @endif

                        </td>

                    </tr>

                    {{-- MODAL --}}
                    <div class="modal fade" id="modal{{ $registro->id }}" tabindex="-1">

                        <div class="modal-dialog modal-lg">

                            <div class="modal-content">

                                <div class="modal-header bg-primary">

                                    <h5 class="modal-title">
                                        Passa Plantão
                                    </h5>

                                    <button type="button"
                                            class="close text-white"
                                            data-dismiss="modal">

                                        <span>&times;</span>

                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="row mb-3">

                                        <div class="col-md-3">
                                            <strong>Data:</strong><br>
                                            {{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i') }}
                                        </div>

                                        <div class="col-md-3">
                                            <strong>Unidade:</strong><br>
                                            {{ $registro->unidade ?? '-' }}
                                        </div>

                                        <div class="col-md-3">
                                            <strong>Prioridade:</strong><br>
                                            {{ $registro->prioridade }}
                                        </div>

                                        <div class="col-md-3">
                                            <strong>Usuário:</strong><br>
                                            {{ $registro->usuario ?? '-' }}
                                        </div>

                                    </div>

                                    <hr>

                                    <h5>Descrição</h5>

                                    <div style="white-space: pre-wrap;">
                                        {{ $registro->descricao }}
                                    </div>

                                    @if(!empty($registro->foto))

                                        <hr>

                                        <h5>
                                            <i class="fas fa-camera"></i>
                                            Evidência do Problema
                                        </h5>

                                        <div class="text-center mt-3">

                                            <a href="{{ asset('storage/'.$registro->foto) }}"
                                               target="_blank">

                                                <img src="{{ asset('storage/'.$registro->foto) }}"
                                                     class="img-fluid img-thumbnail"
                                                     style="max-height:450px;">

                                            </a>

                                            <div class="mt-2">

                                                <small class="text-muted">
                                                    Clique na imagem para ampliar.
                                                </small>

                                            </div>

                                        </div>

                                    @endif

                                </div>

                                <div class="modal-footer">

                                    <button class="btn btn-secondary"
                                            data-dismiss="modal">

                                        Fechar

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </tbody>

        </table>
        </div>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {

        $('#table-passaplantao').DataTable({

            responsive:true,
            autoWidth:false,

            pageLength:25,

            order:[[0,'desc']],

            language:{
                url:'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
            }

        });

});

function marcarLido(id) {

    $.post('/passaplantao/' + id + '/lido', {
        _token: '{{ csrf_token() }}'
    }, function () {

        $('#status-lido-' + id).html(
            '<span class="badge badge-success">Lido</span>'
        );

    });

}

function deletarRegistro(id) {

    Swal.fire({
        title: 'Deseja excluir?',
        text: 'Essa ação não pode ser desfeita!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: '/passaplantao/' + id,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function () {

                    Swal.fire(
                        'Excluído!',
                        'Registro removido.',
                        'success'
                    );

                    location.reload();

                }
            });

        }

    });

}
</script>

@stop