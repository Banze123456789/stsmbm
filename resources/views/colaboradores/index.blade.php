@extends('adminlte::page')

@section('title', 'Colaboradores')

@section('content_header')
<div class="collab-header">
    <div class="collab-header-title">
        <div class="collab-header-icon"><i class="fas fa-users"></i></div>
        <div>
            <h1>Gestão de Colaboradores</h1>
            <p>Cadastre, consulte e gerencie os colaboradores da instituição.</p>
        </div>
    </div>
    <a href="{{ route('colaboradores.create') }}" class="btn btn-success btn-novo-colaborador">
        <i class="fas fa-plus"></i> Novo Colaborador
    </a>
</div>
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mt-2">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <i class="fas fa-check mr-1"></i> {{ session('success') }}
</div>
@endif
@stop

@section('content')
<style>
    .collab-page{background:#f4f8fc;min-height:100%;padding:2px 0 18px}
    .collab-header,.collab-search,.collab-results{background:#fff;border:1px solid #dbe7f3;border-radius:12px;box-shadow:0 3px 14px rgba(31,78,121,.07)}
    .collab-header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;margin-bottom:12px;border-top:3px solid #0d7ff2}
    .collab-header-title{display:flex;align-items:center;gap:12px}
    .collab-header-icon{width:46px;height:46px;border-radius:12px;background:#e8f3ff;color:#0879e8;display:flex;align-items:center;justify-content:center;font-size:23px}
    .collab-header h1{margin:0;color:#123b6b;font-size:24px;font-weight:700;line-height:1.1}
    .collab-header p{margin:4px 0 0;color:#71849a;font-size:12px}
    .btn-novo-colaborador{border:0;border-radius:8px;padding:8px 14px;font-weight:600;font-size:12px;box-shadow:0 3px 8px rgba(40,167,69,.18)}
    .collab-search{padding:14px 16px;margin-bottom:12px}
    .search-title{display:flex;align-items:center;gap:10px;margin-bottom:10px}
    .search-icon{width:38px;height:38px;border-radius:9px;background:#087ff0;color:#fff;display:flex;align-items:center;justify-content:center;font-size:17px}
    .search-title strong{display:block;color:#183b66;font-size:15px}
    .search-title span{display:block;color:#8292a5;font-size:11px;margin-top:2px}
    .search-row{display:flex;gap:10px;align-items:center}
    .search-row .form-control{height:38px;border:1px solid #cfe0f0;border-radius:9px;box-shadow:none;font-size:12px}
    .search-row .form-control:focus{border-color:#1591f2;box-shadow:0 0 0 3px rgba(21,145,242,.09)}
    .btn-pesquisar{height:38px;min-width:140px;border-radius:9px;font-weight:600;font-size:12px}
    .btn-limpar{height:38px;min-width:110px;border-radius:9px;border:1px solid #d8e4ef;background:#fff;color:#31537a;font-weight:600;font-size:12px}
    .collab-results{overflow:hidden}
    .results-head{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-bottom:1px solid #e2ebf4}
    .results-title{display:flex;align-items:center;gap:10px}
    .results-icon{width:38px;height:38px;border-radius:9px;background:#e5f7f8;color:#159ba9;display:flex;align-items:center;justify-content:center}
    .results-title strong{display:block;color:#173d69;font-size:15px}.results-title span{display:block;color:#8494a8;font-size:11px;margin-top:2px}
    .results-count{background:#e7f3ff;color:#1478d4;border-radius:14px;padding:5px 10px;font-size:11px;font-weight:700;margin-left:5px}
    .table-responsive{overflow-x:auto}
    #table-colaboradores{margin:0!important;border:0!important;width:100%!important}
    #table-colaboradores thead th{background:#edf4fa;color:#29496d;border:0;border-bottom:1px solid #d9e5ef;padding:10px 11px;font-size:11px;font-weight:700;white-space:nowrap}
    #table-colaboradores tbody td{padding:8px 11px;vertical-align:middle;border-color:#e1e9f1;font-size:12px;color:#40566f}
    #table-colaboradores tbody tr:hover{background:#f5f9fd!important}
    .nome-colab{font-weight:700;color:#183c68;white-space:nowrap}.nome-wrap{display:flex;align-items:center;gap:9px}.avatar-inicial{width:32px;height:32px;border-radius:50%;background:#e5f1ff;color:#1677d2;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex:none;border:1px solid #cfe2f6}
    .badge-status{display:inline-flex;align-items:center;gap:5px;padding:4px 9px;border-radius:13px;font-size:10px;font-weight:700;white-space:nowrap}.badge-status i{font-size:7px}.status-ativo{background:#dcf7e9;color:#129052}.status-inativo{background:#ffe7ec;color:#d52d4b}
    .cargo-text,.funcao-text,.unidade-text{font-weight:500;color:#36587c}.documento{font-size:11px;color:#516b87;white-space:nowrap}.acoes-colab{white-space:nowrap;text-align:center}.btn-editar-colab{width:34px;height:32px;border-radius:8px;border:0;background:#ffc107;color:#25384d}.btn-ver-colab{width:34px;height:32px;border-radius:8px;border:1px solid #d7e3ef;background:#fff;color:#174f8d;margin-left:4px}
    .collab-footer{padding:10px 16px;font-size:11px;color:#71849a;display:flex;justify-content:space-between;align-items:center}
    @media(max-width:768px){.collab-header{align-items:flex-start;gap:12px}.collab-header h1{font-size:19px}.btn-novo-colaborador{white-space:nowrap}.search-row{flex-direction:column;align-items:stretch}.btn-pesquisar,.btn-limpar{width:100%}.results-head{align-items:flex-start;gap:8px}.collab-page{padding:0}.collab-header{border-radius:8px}.collab-search,.collab-results{border-radius:8px}}
</style>

<div class="collab-page">
    <div class="collab-search">
        <div class="search-title">
            <div class="search-icon"><i class="fas fa-search"></i></div>
            <div><strong>Pesquisar Colaboradores</strong><span>Busque por nome, CPF ou Cartão SUS</span></div>
        </div>
        <form method="POST" id="form" action="{{ route('retornobuscacolaboradores') }}">
            @csrf
            <div class="search-row">
                <input type="text" name="valor" id="valor" class="form-control" placeholder="Digite o nome, CPF ou Cartão SUS..." value="{{ request('valor') }}">
                <button type="button" class="btn btn-primary btn-pesquisar" id="consultar"><i class="fas fa-search mr-1"></i> Pesquisar</button>
                <button type="button" class="btn btn-limpar" id="limparPesquisa"><i class="fas fa-eraser mr-1"></i> Limpar</button>
            </div>
        </form>
    </div>

    @isset($colaboradores)
    <div class="collab-results">
        <div class="results-head">
            <div class="results-title">
                <div class="results-icon"><i class="fas fa-user"></i></div>
                <div><strong>Resultados <span class="results-count">{{ $colaboradores->count() }} colaboradores</span></strong><span>Mostrando os colaboradores encontrados</span></div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table-colaboradores" class="table table-hover table-sm nowrap">
                <thead><tr><th>Colaborador</th><th>Status</th><th>Cargo</th><th>Função</th><th>Cartão SUS</th><th>CPF</th><th>Unidade Lotação</th><th width="90">Ações</th></tr></thead>
                <tbody>
                @foreach($colaboradores as $colaborador)
                    <tr>
                        <td><div class="nome-wrap"><span class="avatar-inicial">{{ strtoupper(substr($colaborador->nome,0,1)) }}</span><span class="nome-colab">{{ $colaborador->nome }}</span></div></td>
                        <td>@if($colaborador->ativo)<span class="badge-status status-ativo"><i class="fas fa-circle"></i> Ativo</span>@else<span class="badge-status status-inativo"><i class="fas fa-circle"></i> Inativo</span>@endif</td>
                        <td class="cargo-text">{{ $colaborador->descricao }}</td>
                        <td class="funcao-text">{{ $colaborador->funcao_descricao ?? '-' }}</td>
                        <td class="documento">{{ $colaborador->cartao_sus }}</td>
                        <td class="documento">{{ $colaborador->cpf }}</td>
                        <td class="unidade-text">{{ $colaborador->unidade }}</td>
                        <td class="acoes-colab"><a href="{{ route('colaboradores.edit', $colaborador->id_colab) }}" class="btn btn-sm btn-editar-colab" title="Editar"><i class="fas fa-edit"></i></a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endisset
</div>
@stop

@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>


$(document).ready(function(){



    $('#table-colaboradores').DataTable({


        responsive:true,


        autoWidth:false,


        pageLength:25,


        order:[

            [0,'asc']

        ],



        language:{


            url:'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'


        },


        columnDefs:[


            {

                responsivePriority:1,

                targets:7

            },


            {

                responsivePriority:2,

                targets:0

            },


            {

                responsivePriority:3,

                targets:2

            },


            {

                responsivePriority:100,

                targets:[

                    1,

                    3,

                    4,

                    5,

                    6

                ]

            }


        ]



    });






    $('#consultar').click(function(e){


        e.preventDefault();



        let valor = $('#valor').val();



        if(valor === ''){


            Swal.fire({


                icon:'error',


                title:'Erro',


                text:'Preencha o campo de pesquisa'


            });



        }else{


            $('#form').submit();


        }



    });



});



</script>


@stop