@extends('adminlte::page')

@section('title', 'Acompanhamento Odontológico')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <!-- <h1>Listar Acompanhamento</h1> -->
            </div>
            <div class="col-sm-6 text-right">
                {{-- Espaço para botões globais se necessário --}}
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header"> 
            <a href="{{ route('protesesplano.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Cadastro Plano</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="table-roles" class="table table-bordered table-striped table-hover mt-3">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th> 
                            <th>Fase</th>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Prótese</th>
                            <th>Profissional</th>
                            <th>Cadastro</th>
                            <th width="150px">Ações</th>
                            <th>Gestão</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proteses as $protese)
                            <tr>
                                <td>{{ $protese->id_protese_plano }}</td> 
                                <td>
                                    <span class="badge badge-info p-2">{{ $protese->fase }}</span>
                                </td> 
                                <td><strong>{{ $protese->paciente }}</strong></td>
                                <td>{{ $protese->cartaosus }}</td>
                                <td>{{ $protese->protese }}</td>
                                <td>{{ $protese->profissional }}</td>
                                <td>{{ \Carbon\Carbon::parse($protese->datacadastro)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @if(empty($protese->cpf))
                                            <button type="button" onclick="validarcpf({{ $protese->idpaciente }})" class="btn btn-sm btn-warning" title="Corrigir Inconsistência">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        @else
                                            @if($protese->data_retirada && $protese->data_entrega)
                                                <button type="button" onclick="acompanhamento({{ $protese->id_protese_plano }})" class="btn btn-sm btn-success" data-toggle="modal" data-target="#basicModal" title="Acompanhar">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @elseif($protese->data_retirada && !$protese->data_entrega)
                                                <button type="button" onclick="sohistorico({{ $protese->id_protese_plano }})" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#basicModal2" title="Pendente de Entrega">
                                                    <i class="fas fa-truck"></i>
                                                </button>
                                            @else
                                                <button type="button" onclick="sohistorico({{ $protese->id_protese_plano }})" class="btn btn-sm btn-info" data-toggle="modal" data-target="#basicModal2" title="Enviar Material">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <button type="button" onclick="apagaracompanhamento({{ $protese->id_protese_plano }})" class="btn btn-sm btn-outline-danger" title="Apagar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
@stop

{{-- Estrutura de Modal Genérica para evitar repetição --}}
@section('footer')
    @foreach(range(1, 4) as $i)
        <div class="modal fade" id="basicModal{{ $i == 1 ? '' : $i }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header {{ $i == 4 ? 'bg-danger' : 'bg-primary' }}">
                        <h5 class="modal-title">
                            {{ $i == 3 ? 'Validar CPF' : ($i == 4 ? 'Apagar Acompanhamento' : 'Acompanhamento Odontológico') }}
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="conteudoModal{{ $i == 1 ? '' : $i }}">
                        <div class="text-center p-3">
                            <i class="fas fa-2x fa-spinner fa-spin text-primary"></i>
                            <p class="mt-2">Carregando dados...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@stop

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        $('#table-roles').DataTable({
            "language": { "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json" },
            "responsive": true,
            "order": [[0, "desc"]], {{-- Ordena pelo ID mais novo por padrão --}}
            "pageLength": 25
        });
    });

    {{-- DICA: Centralize as chamadas AJAX em uma única função se possível no futuro --}}
    function loadModalContent(id, type, modalId) {
        let url = type === 'validarcpf' ? '/validarcpf/' + id : '/protesemodal/' + id + '/' + type;
        let container = $('#conteudoModal' + modalId);
        
        container.html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Carregando...</div>');
        
        $.get(url).done(function(data) {
            container.html(data);
            if(type === 'validarcpf') $('.cpf').mask('000.000.000-00');
        }).fail(function() {
            container.html('<div class="alert alert-danger">Erro ao carregar dados.</div>');
        });
    }

    {{-- Funções de gatilho atualizadas para usar a centralizadora --}}
    function acompanhamento(id) { $('#basicModal').modal('show'); loadModalContent(id, 'acompanhar', ''); }
    function sohistorico(id) { $('#basicModal2').modal('show'); loadModalContent(id, 'historico', '2'); }
    function validarcpf(id) { $('#basicModal3').modal('show'); loadModalContent(id, 'validarcpf', '3'); }
    function apagaracompanhamento(id) { $('#basicModal4').modal('show'); loadModalContent(id, 'apagaracompanhamento', '4'); }
</script>
@stop