@extends('adminlte::page')

@section('title', 'Retirada Física de Protocolo')

@section('content_header')
    <h1>Retirada Física de Protocolo</h1>
    <p class="text-muted">Selecione os protocolos que serão retirados e valide o CPF do profissional.</p>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique as informações:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">1. Pesquisar protocolos por setor</h3>
        </div>

        <form method="POST" action="{{ route('malote.cta.retirada-protocolo.buscar') }}">
            @csrf

            <div class="card-body">
                <div class="form-group mb-0">
                    <label for="setor_id">Setor CTA responsável</label>
                    <select name="setor_id" id="setor_id" class="form-control" required>
                        <option value="">Selecione o setor</option>
                        @foreach($setores as $setor)
                            <option value="{{ $setor->id }}"
                                {{ (session('lista_retirada.setor_id') == $setor->id || session('confirmacao_retirada.setor_id') == $setor->id) ? 'selected' : '' }}>
                                {{ $setor->nome }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">
                        Ao pesquisar, serão exibidos os protocolos deste setor que aguardam recebimento pela CTA.
                    </small>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Pesquisar protocolos
                </button>
            </div>
        </form>
    </div>

    @if(session('lista_retirada'))
        @php
            $lista = session('lista_retirada');
            $protocolos = $lista['protocolos'] ?? [];
            $confirmacao = session('confirmacao_retirada');
            $idsConfirmados = $confirmacao['protocolo_ids'] ?? [];
        @endphp

        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">2. Protocolos aguardando recebimento — {{ $lista['setor_nome'] }}</h3>
            </div>

            <div class="card-body">
                @if(count($protocolos))
                    <form method="POST" action="{{ route('malote.cta.retirada-protocolo.buscar') }}" id="form-validar-cpf">
                        @csrf
                        <input type="hidden" name="setor_id" value="{{ $lista['setor_id'] }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 55px;">
                                            <input type="checkbox" id="selecionar-todos" title="Selecionar todos">
                                        </th>
                                        <th>Número do protocolo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($protocolos as $protocolo)
                                        <tr>
                                            <td class="text-center align-middle">
                                                <input
                                                    type="checkbox"
                                                    class="protocolo-checkbox"
                                                    name="protocolo_ids[]"
                                                    value="{{ $protocolo['id'] }}"
                                                    {{ in_array($protocolo['id'], $idsConfirmados) ? 'checked' : '' }}
                                                >
                                            </td>
                                            <td>
                                                <strong>{{ $protocolo['numero_protocolo'] }}</strong>

                                                @if(!empty($protocolo['itens']))
                                                    <div class="table-responsive mt-2">
                                                        <table class="table table-sm table-bordered mb-0">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th style="width: 22%;">Categoria</th>
                                                                    <th style="width: 25%;">Item</th>
                                                                    <th>Descrição / Identificação</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($protocolo['itens'] as $item)
                                                                    <tr>
                                                                        <td>{{ $item['categoria'] ?: '—' }}</td>
                                                                        <td>{{ $item['item'] ?: '—' }}</td>
                                                                        <td>{{ $item['descricao'] ?: '—' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <div class="text-muted small mt-1">Este protocolo não possui itens detalhados cadastrados.</div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group mt-4">
                            <label for="cpf">CPF do profissional que está retirando</label>
                            <div class="row">
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="cpf"
                                        id="cpf"
                                        class="form-control"
                                        value="{{ $confirmacao['cpf'] ?? '' }}"
                                        inputmode="numeric"
                                        pattern="[0-9]{11}"
                                        maxlength="11"
                                        minlength="11"
                                        placeholder="Digite os 11 números do CPF"
                                        required
                                    >
                                </div>
                            </div>
                            <small class="form-text text-muted">Informe somente números, sem pontos ou traços.</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted" id="total-selecionados">0 protocolo(s) selecionado(s)</span>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-check"></i> Validar CPF
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        Não há protocolos aguardando recebimento da CTA para este setor.
                    </div>
                @endif
            </div>
        </div>

        @if($confirmacao)
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">3. Confirmar retirada</h3>
                </div>

                <div class="card-body">
                    <p><strong>Profissional identificado:</strong> {{ $confirmacao['nome'] }}</p>
                    <p><strong>CPF:</strong> {{ $confirmacao['cpf'] }}</p>
                    <p><strong>Setor:</strong> {{ $confirmacao['setor_nome'] }}</p>
                    <p><strong>Protocolos selecionados:</strong></p>
                    <ul>
                        @foreach($confirmacao['protocolos'] as $numero)
                            <li>{{ $numero }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-footer">
                    <form method="POST" action="{{ route('malote.cta.retirada-protocolo.registrar') }}">
                        @csrf
                        <input type="hidden" name="setor_id" value="{{ $confirmacao['setor_id'] }}">
                        <input type="hidden" name="cpf" value="{{ $confirmacao['cpf'] }}">

                        @foreach($confirmacao['protocolo_ids'] as $id)
                            <input type="hidden" name="protocolo_ids[]" value="{{ $id }}">
                        @endforeach

                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Confirma a retirada física dos protocolos selecionados?')">
                            <i class="fas fa-check"></i> Confirmar retirada
                        </button>
                    </form>
                </div>
            </div>
        @endif
    @endif

@stop

@section('js')
<script>
    (function () {
        var cpf = document.getElementById('cpf');

        if (cpf) {
            cpf.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '').substring(0, 11);
            });
        }

        var selecionarTodos = document.getElementById('selecionar-todos');
        var checkboxes = document.querySelectorAll('.protocolo-checkbox');
        var totalSelecionados = document.getElementById('total-selecionados');

        function atualizarTotal() {
            var marcados = document.querySelectorAll('.protocolo-checkbox:checked').length;

            if (totalSelecionados) {
                totalSelecionados.textContent = marcados + ' protocolo(s) selecionado(s)';
            }

            if (selecionarTodos) {
                selecionarTodos.checked = checkboxes.length > 0 && marcados === checkboxes.length;
                selecionarTodos.indeterminate = marcados > 0 && marcados < checkboxes.length;
            }
        }

        if (selecionarTodos) {
            selecionarTodos.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selecionarTodos.checked;
                });
                atualizarTotal();
            });
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', atualizarTotal);
        });

        var form = document.getElementById('form-validar-cpf');

        if (form) {
            form.addEventListener('submit', function (event) {
                var marcados = document.querySelectorAll('.protocolo-checkbox:checked').length;

                if (marcados === 0) {
                    event.preventDefault();
                    alert('Selecione ao menos um protocolo.');
                    return;
                }

                if (!cpf || cpf.value.length !== 11) {
                    event.preventDefault();
                    alert('Informe um CPF com exatamente 11 números.');
                }
            });
        }

        atualizarTotal();
    })();
</script>
@stop
