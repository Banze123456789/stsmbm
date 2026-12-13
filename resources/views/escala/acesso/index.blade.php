@extends('adminlte::page')



@section('title', 'Acesso às Escalas')



@section('content_header')

<div class="ea-heading">

    <i class="fas fa-shield-alt"></i>

    <div>

        <h1>Acesso às Escalas</h1>

        <p>Controle de permissões das escalas 12x36 e 40h.</p>

    </div>

</div>

@stop



@section('content')

<div class="ea-page">

    @if(session('success'))

        <div class="alert alert-success" role="status">{{ session('success') }}</div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>

    @endif



    <div class="ea-profiles">

        <div class="ea-profile">

            <i class="fas fa-users-cog"></i>

            <div><h2>Super Admin das Escalas</h2><p>Gerencia turnos, colaboradores e configurações.</p></div>

        </div>

        <div class="ea-profile">

            <i class="far fa-user"></i>

            <div><h2>Analista de Suporte</h2><p>Consulta a própria escala e seleciona suas folgas.</p></div>

        </div>

    </div>



    <div class="ea-panel">

        <h2>Permissões por usuário</h2>

        <div class="ea-filter"><i class="fas fa-filter"></i><span><strong>CBO:</strong> Analista de desenvolvimento de sistemas</span></div>



        <form method="GET" action="{{ route('acesso.escalas.index') }}" class="ea-search">

            <div>

                <i class="fas fa-search"></i>

                <label class="sr-only" for="ea-busca">Buscar por nome ou login</label>

                <input id="ea-busca" name="busca" value="{{ $busca }}" maxlength="255" placeholder="Buscar por nome ou login">

            </div>

            <button type="submit" class="btn btn-primary">Buscar</button>

        </form>



        <form id="ea-lote" method="POST" action="{{ route('acesso.escalas.lote') }}" class="ea-bulk">

            @csrf

            <input type="hidden" name="todos" id="ea-todos" value="0">

            <input type="hidden" name="busca" value="{{ $busca }}">

            <span id="ea-count" aria-live="polite">Nenhum usuário selecionado</span>

            <label class="sr-only" for="ea-perfil">Perfil para os selecionados</label>

            <select id="ea-perfil" name="perfil" class="form-control" required>

                <option value="">Escolher perfil para o grupo</option>

                <option value="super-admin">Super Admin das Escalas</option>

                <option value="analista">Analista de Suporte</option>

                <option value="sem-acesso">Sem acesso</option>

            </select>

            <button id="ea-apply" type="submit" class="btn ea-save" disabled>Aplicar aos selecionados</button>

        </form>



        <div class="ea-selection">

            <button type="button" id="ea-all-results" class="btn btn-link" @disabled(!$totalSelecionavel)>Selecionar todos os {{ $totalSelecionavel }} usuários do resultado</button>

            <button type="button" id="ea-clear" class="btn btn-link">Limpar seleção</button>

        </div>



        <div class="table-responsive">

            <table class="table ea-table">

                <thead><tr><th class="ea-check"><input type="checkbox" id="ea-page-all" aria-label="Selecionar todos desta página"></th><th>Usuário</th><th>Login</th><th>Perfil de acesso</th><th>Ação</th></tr></thead>

                <tbody>

                @forelse($usuarios as $usuario)

                    @php

                        $perfil = $acessos->get($usuario->id)?->perfil ?? 'sem-acesso';

                        $partes = preg_split('/\s+/', trim((string) $usuario->nome));

                        $iniciais = mb_strtoupper(mb_substr($partes[0] ?? '', 0, 1) . (count($partes) > 1 ? mb_substr(end($partes), 0, 1) : ''));

                    @endphp

                    <tr>

                        <td><input type="checkbox" class="ea-user-check" name="usuarios[]" value="{{ $usuario->id }}" form="ea-lote" aria-label="Selecionar {{ $usuario->nome }}"></td>

                        <td><div class="ea-person"><span class="ea-avatar ea-color-{{ $loop->index % 4 }}">{{ $iniciais }}</span><strong>{{ $usuario->nome }}</strong></div></td>

                        <td class="ea-login">{{ $usuario->login }}</td>

                        <td>

                            <select name="perfil" form="ea-user-{{ $usuario->id }}" class="form-control ea-role" aria-label="Perfil de {{ $usuario->nome }}">

                                <option value="super-admin" @selected($perfil === 'super-admin')>Super Admin das Escalas</option>

                                <option value="analista" @selected($perfil === 'analista')>Analista de Suporte</option>

                                <option value="sem-acesso" @selected($perfil === 'sem-acesso')>Sem acesso</option>

                            </select>

                        </td>

                        <td><form id="ea-user-{{ $usuario->id }}" method="POST" action="{{ route('acesso.escalas.update', $usuario) }}">@csrf @method('PUT')<button type="submit" class="btn ea-save">Salvar</button></form></td>

                    </tr>

                @empty

                    <tr><td colspan="5" class="text-center py-4">Nenhum usuário encontrado para este CBO e busca.</td></tr>

                @endforelse

                </tbody>

            </table>

        </div>



        <div class="ea-bottom"><span>{{ $usuarios->total() }} usuários encontrados</span><div>{{ $usuarios->links('pagination::bootstrap-4') }}</div></div>

    </div>



    <p class="ea-note"><i class="fas fa-info-circle"></i> Somente o Super Admin do SIS20 pode alterar estes acessos. Todos os usuários listados podem ter o perfil das escalas alterado, inclusive Super Admins.</p>

    <a class="btn ea-back" href="{{ route('acesso.index') }}"><i class="fas fa-arrow-left mr-2"></i>Voltar à Gestão de Acesso</a>

</div>

@stop



@section('css')

<style>

.ea-heading{display:flex;align-items:center;gap:16px;margin:0 0 22px;color:#103b63}.ea-heading>i{font-size:38px}.ea-heading h1{font-size:27px;font-weight:700;margin:0}.ea-heading p{margin:4px 0 0;color:#718096;font-size:13px}

.ea-page{padding-bottom:18px}.ea-profiles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:20px}.ea-profile{display:flex;align-items:center;gap:22px;background:#fff;border:1px solid #d6e0ec;border-radius:8px;padding:22px 24px;min-height:98px}.ea-profile>i{font-size:38px;color:#103f68}.ea-profile h2{font-size:17px;font-weight:700;margin:0 0 6px;color:#172b43}.ea-profile p{margin:0;color:#647b96;font-size:13px}

.ea-panel{background:#fff;border:1px solid #d6e0ec;border-radius:8px;padding:20px}.ea-panel>h2{font-size:20px;font-weight:700;color:#173b5e;margin:0 0 16px}.ea-filter{display:flex;align-items:center;gap:12px;background:#e1f0ff;color:#075b9c;padding:14px 16px;border-radius:6px;font-size:12px;margin-bottom:14px}.ea-search{display:flex;gap:10px;margin-bottom:14px}.ea-search>div{position:relative;flex:1}.ea-search i{position:absolute;left:14px;top:14px;color:#183d60}.ea-search input{height:46px;width:100%;border:1px solid #cbd7e4;border-radius:6px;padding:8px 12px 8px 40px}.ea-search button{min-width:96px}

.ea-bulk{display:flex;align-items:center;gap:10px;justify-content:space-between;background:#f1f6fc;border:1px solid #dce6f1;border-radius:6px;padding:10px 12px;margin-bottom:8px;color:#234766;font-size:13px}.ea-bulk select{max-width:260px}.ea-save{background:#103f68;color:#fff;border:0;border-radius:5px;padding:8px 18px;min-width:90px}.ea-save:hover{background:#0b3152;color:#fff}.ea-save:disabled{opacity:.45}.ea-selection{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}.ea-selection .btn{font-size:12px;padding:4px 0}.ea-table{margin-bottom:0;font-size:12px;color:#23415f}.ea-table thead th{background:#edf2f8;border:0;vertical-align:middle;padding:12px 10px}.ea-table tbody td{vertical-align:middle;border-top:1px solid #e4ebf3;padding:9px 10px}.ea-check{width:38px}.ea-person{display:flex;align-items:center;gap:10px}.ea-person strong{font-weight:500}.ea-avatar{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:#24527c;background:#e1edff}.ea-color-1{background:#e0f5e9;color:#24734b}.ea-color-2{background:#eee5ff;color:#6543a1}.ea-color-3{background:#ffeadb;color:#a45c20}.ea-login{color:#607b99}.ea-role{min-width:220px;height:36px;font-size:12px}.ea-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:14px;color:#607b99;font-size:12px}.ea-note{margin:14px 0;color:#657b94;font-size:12px}.ea-note i{margin-right:6px}.ea-back{background:#103f68;color:#fff}.ea-back:hover{color:#fff;background:#0b3152}

@media(max-width:767px){.ea-profiles{grid-template-columns:1fr}.ea-bulk{align-items:stretch;flex-direction:column}.ea-bulk select{max-width:none}.ea-search{flex-direction:column}.ea-bottom{align-items:flex-start;flex-direction:column;gap:8px}.ea-panel{padding:12px}}

</style>

@stop



@section('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const boxes = [...document.querySelectorAll('.ea-user-check:not(:disabled)')];

    const page = document.getElementById('ea-page-all');

    const mode = document.getElementById('ea-todos');

    const total = {{ (int) $totalSelecionavel }};

    const count = document.getElementById('ea-count');

    const apply = document.getElementById('ea-apply');

    const allResults = document.getElementById('ea-all-results');

    const clear = document.getElementById('ea-clear');

    function refresh() {

        const n = mode.value === '1' ? total : boxes.filter(box => box.checked).length;

        count.textContent = n ? n + ' usuário(s) selecionado(s)' + (mode.value === '1' ? ' em todas as páginas' : '') : 'Nenhum usuário selecionado';

        apply.disabled = n === 0;

        page.disabled = boxes.length === 0;

        page.checked = boxes.length > 0 && boxes.every(box => box.checked);

        page.indeterminate = boxes.some(box => box.checked) && !page.checked;

    }

    page.addEventListener('change', () => { mode.value = '0'; boxes.forEach(box => box.checked = page.checked); refresh(); });

    boxes.forEach(box => box.addEventListener('change', () => { mode.value = '0'; refresh(); }));

    allResults.addEventListener('click', () => { mode.value = '1'; boxes.forEach(box => box.checked = true); refresh(); });

    clear.addEventListener('click', () => { mode.value = '0'; boxes.forEach(box => box.checked = false); refresh(); });

    document.getElementById('ea-lote').addEventListener('submit', event => {

        const n = mode.value === '1' ? total : boxes.filter(box => box.checked).length;

        const select = document.getElementById('ea-perfil');

        if (!n || !select.value || !confirm('Aplicar o perfil "' + select.options[select.selectedIndex].text + '" a ' + n + ' usuário(s)' + (mode.value === '1' ? ' de todas as páginas deste resultado' : ' selecionado(s)') + '?')) {

            event.preventDefault();

        } else {

            apply.disabled = true;

            apply.textContent = 'Aplicando…';

        }

    });

    refresh();

});

</script>

@stop
