@extends('adminlte::page')

@section('title', 'Editar Solicitação')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1>

                <i class="fas fa-edit text-warning"></i>

                Editar Solicitação

            </h1>

            <small class="text-muted">

                Almoxarifado de Informática

            </small>

        </div>

        <div class="mt-3 mt-md-0">

            <a href="{{ route('almoxarifado.solicitacoes.index') }}" class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>

        </div>

    </div>

@stop


@section('content')

    <form action="{{ route('almoxarifado.solicitacoes.update', $solicitacao->id) }}" method="POST" id="formSolicitacao">

        @csrf

        @method('PUT')

        @include('almoxarifado.solicitacoes.form')

    </form>

@stop


@section('css')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css"
        rel="stylesheet" />

@stop


@section('js')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(function() {

            $('.select2').select2({

                theme: 'bootstrap4',

                width: '100%'

            });

            /*
            |--------------------------------------------------------------------------
            | Carrega automaticamente os itens da solicitação
            |--------------------------------------------------------------------------
            */

            let itens = [
                @foreach ($solicitacao->itens as $item)

                    {

                        material_id: '{{ $item->material_id }}',

                        material: '{{ addslashes($item->material->codigo . ' - ' . $item->material->nome) }}',

                        quantidade: {{ $item->quantidade_solicitada }}

                    }
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach

            ];

            atualizarTabela();

            $('#btnAdicionar').click(function() {

                let materialId = $('#material_id').val();

                let material = $('#material_id option:selected').text();

                let quantidade = parseInt($('#quantidade').val());

                if (materialId == '') {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Atenção',

                        text: 'Selecione um material.'

                    });

                    return;

                }

                if (!quantidade || quantidade < 1) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Atenção',

                        text: 'Informe uma quantidade válida.'

                    });

                    return;

                }

                let existente = itens.find(function(item) {

                    return item.material_id == materialId;

                });

                if (existente) {

                    Swal.fire({

                        icon: 'question',

                        title: 'Material já adicionado',

                        text: 'Deseja somar a quantidade?',

                        showCancelButton: true,

                        confirmButtonText: 'Sim',

                        cancelButtonText: 'Não'

                    }).then((result) => {

                        if (result.isConfirmed) {

                            existente.quantidade += quantidade;

                            atualizarTabela();

                        }

                    });

                    return;

                }

                itens.push({

                    material_id: materialId,

                    material: material,

                    quantidade: quantidade

                });

                atualizarTabela();

                $('#material_id').val(null).trigger('change');

                $('#quantidade').val(1);

                $('#material_id').select2('open');

            });

            function atualizarTabela() {

                let tbody = '';

                let hidden = '';
                if (itens.length === 0) {

                    tbody = `
                <tr>

                    <td colspan="3" class="text-center text-muted py-4">

                        Nenhum item adicionado.

                    </td>

                </tr>
            `;

                } else {

                    itens.forEach(function(item, index) {

                        tbody += `

                    <tr>

                        <td>

                            ${item.material}

                        </td>

                        <td class="text-center">

                            ${item.quantidade}

                        </td>

                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-danger btn-sm remover"
                                data-index="${index}">

                                <i class="fas fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                `;

                        hidden += `

                    <input
                        type="hidden"
                        name="itens[${index}][material_id]"
                        value="${item.material_id}">

                    <input
                        type="hidden"
                        name="itens[${index}][quantidade]"
                        value="${item.quantidade}">

                `;

                    });

                }

                $('#tabelaItens tbody').html(tbody);

                $('#inputsHidden').html(hidden);

                $('#totalItens').text(itens.length);

            }

            $(document).on('click', '.remover', function() {

                let index = $(this).data('index');

                Swal.fire({

                    title: 'Remover Item?',

                    text: 'Deseja realmente remover este item da solicitação?',

                    icon: 'question',

                    showCancelButton: true,

                    confirmButtonText: 'Sim',

                    cancelButtonText: 'Não'

                }).then((result) => {

                    if (result.isConfirmed) {

                        itens.splice(index, 1);

                        atualizarTabela();

                    }

                });

            });

            $('#formSolicitacao').submit(function(e) {

                if (itens.length === 0) {

                    e.preventDefault();

                    Swal.fire({

                        icon: 'warning',

                        title: 'Atenção',

                        text: 'Adicione pelo menos um item à solicitação.'

                    });

                    return false;

                }

            });
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({

                toast: true,

                position: 'top-end',

                icon: 'success',

                title: "{{ session('success') }}",

                showConfirmButton: false,

                timer: 3000,

                timerProgressBar: true

            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({

                icon: 'error',

                title: 'Erro',

                text: "{{ session('error') }}"

            });
        </script>
    @endif

@stop
