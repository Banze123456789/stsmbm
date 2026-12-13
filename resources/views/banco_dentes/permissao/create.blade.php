@extends('adminlte::page')

@section('title', 'Conceder acesso ao Relatório do Banco de Dentes')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

<div>

<h1 class="m-0">

<i class="fas fa-user-plus text-success mr-2"></i>

Conceder acesso ao Relatório do Banco de Dentes

</h1>

<small class="text-muted">

Selecione o usuário que poderá acessar o relatório geral.

</small>

</div>

<div class="mt-2 mt-md-0">

<a

href="{{ route('banco-dentes.permissao.index') }}"

class="btn btn-secondary btn-sm"

>

<i class="fas fa-arrow-left mr-1"></i>

Voltar

</a>

</div>

</div>

@stop

@section('content')

@if($errors->any())

<div class="alert alert-danger alert-dismissible fade show">

<i class="fas fa-exclamation-triangle mr-1"></i>

<strong>Verifique os dados informados.</strong>

<ul class="mb-0 mt-2">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

<button

type="button"

class="close"

data-dismiss="alert"

aria-label="Fechar"

>

<span aria-hidden="true">&times;</span>

</button>

</div>

@endif

<div class="card card-success card-outline">

<div class="card-header">

<h3 class="card-title">

<i class="fas fa-user-lock mr-1"></i>

Novo acesso

</h3>

</div>

<form

method="POST"

action="{{ route('banco-dentes.permissao.store') }}"

id="formPermissao"

>

@csrf

<div class="card-body">

<div class="form-group mb-0">

<label for="usuario_busca">

Usuário

<span class="text-danger">*</span>

</label>

<input

type="hidden"

name="idusuario"

id="idusuario"

value="{{ old('idusuario') }}"

>

<div

class="usuario-autocomplete"

id="usuarioAutocomplete"

>

<div class="input-group">

<input

type="text"

id="usuario_busca"

class="form-control"

placeholder="Digite o nome do profissional para pesquisar..."

autocomplete="off"

value="{{ old('idusuario') ? optional($usuarios->firstWhere('id', old('idusuario')))->nome : '' }}"

>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-search"></i>

</span>

</div>

</div>

<div

id="usuarios_resultados"

class="usuarios-resultados"

></div>

</div>
<div

id="usuario_selecionado"

class="usuario-selecionado"

style="{{ old('idusuario') ? '' : 'display:none;' }}"

>

<i class="fas fa-check-circle mr-1"></i>

<span id="usuario_selecionado_nome">

{{ old('idusuario') ? optional($usuarios->firstWhere('id', old('idusuario')))->nome : '' }}

</span>

</div>

</div>

</div>

<div class="card-footer d-flex justify-content-end">

<a

href="{{ route('banco-dentes.permissao.index') }}"

class="btn btn-secondary mr-2"

>

<i class="fas fa-times mr-1"></i>

Cancelar

</a>

<button

type="submit"

class="btn btn-success"

id="btnConceder"

>

<i class="fas fa-check mr-1"></i>

Conceder acesso

</button>

</div>

</form>

</div>

@stop

@section('css')

<style>

.usuario-autocomplete {

position: relative;

}

.usuario-autocomplete .form-control {

height: 38px;

font-size: 13px;

}

.usuario-autocomplete .input-group-text {

height: 38px;

background: #fff;

color: #6c757d;

}

.usuarios-resultados {

display: none;

position: absolute;

top: 100%;

left: 0;

right: 0;

z-index: 1050;

background: #fff;

border: 1px solid #ced4da;

border-top: none;

border-radius: 0 0 5px 5px;

max-height: 280px;

overflow-y: auto;

box-shadow: 0 5px 12px rgba(0, 0, 0, .12);

}

.usuario-resultado {

padding: 9px 12px;

border-bottom: 1px solid #f0f0f0;

cursor: pointer;

background: #fff;

}

.usuario-resultado:last-child {

border-bottom: none;

}

.usuario-resultado:hover,

.usuario-resultado.active {

background: #f4f8ff;

}

.usuario-resultado-nome {

display: block;

color: #212529;

font-size: 13px;

font-weight: 600;

line-height: 1.3;

}

.usuario-resultado-detalhes {

display: block;

margin-top: 2px;

color: #6c757d;

font-size: 11px;

line-height: 1.3;

}

.usuario-resultado-vazio {

padding: 12px;

color: #6c757d;

font-size: 12px;

text-align: center;

}

.usuario-selecionado {

margin-top: 8px;

padding: 7px 10px;

border-radius: 4px;

background: #eaf7ee;

border: 1px solid #c8e6d0;

color: #218838;

font-size: 12px;

}

</style>

@stop

@section('js')

<script>

$(function () {

const usuarios = @json($usuarios);

const $busca = $('#usuario_busca');

const $idUsuario = $('#idusuario');

const $resultados = $('#usuarios_resultados');

const $selecionado = $('#usuario_selecionado');

const $selecionadoNome = $('#usuario_selecionado_nome');

const $form = $('#formPermissao');

let indiceAtivo = -1;

function normalizar(valor) {

return String(valor || '')

.normalize('NFD')

.replace(/[\u0300-\u036f]/g, '')

.toLowerCase()

.trim();

}

function escaparHtml(valor) {

return $('<div>')

.text(valor || '')

.html();

}

function esconderResultados() {

$resultados

.hide()

.empty();

indiceAtivo = -1;

}

function selecionarUsuario(usuario) {

$idUsuario.val(usuario.id);

$busca.val(usuario.nome || '');

$selecionadoNome.text(

usuario.nome || ''

);

$selecionado.show();

esconderResultados();

}

function pesquisarUsuarios() {

const termo = normalizar(

$busca.val()

);

if (termo.length < 2) {

esconderResultados();

return;

}

const encontrados = usuarios

.filter(function (usuario) {

const nome = normalizar(usuario.nome);
const login = normalizar(usuario.login);
const email = normalizar(usuario.email);

return nome.includes(termo) || login.includes(termo) || email.includes(termo);

})

.slice(0, 20);

$resultados.empty();

if (encontrados.length === 0) {

$resultados

.html(

'<div class="usuario-resultado-vazio">' +

'<i class="fas fa-search mr-1"></i>' +

'Nenhum profissional encontrado.' +

'</div>'

)

.show();

return;

}

encontrados.forEach(function (usuario) {

const nome = escaparHtml(

usuario.nome

);

let detalhes = '';

if (usuario.login) {

detalhes =

'<i class="fas fa-id-badge mr-1"></i>' +

escaparHtml(usuario.login);

}

const $item = $(

'<div class="usuario-resultado" tabindex="0">' +

'<span class="usuario-resultado-nome">' +

nome +

'</span>' +

(

detalhes

? '<span class="usuario-resultado-detalhes">' +

detalhes +

'</span>'

: ''

) +

'</div>'

);

$item.on('mousedown', function (event) {

event.preventDefault();

selecionarUsuario(usuario);

});

$resultados.append($item);

});

$resultados.show();

indiceAtivo = -1;

}

$busca.on('input', function () {

$idUsuario.val('');

$selecionado.hide();

pesquisarUsuarios();

});

$busca.on('keydown', function (event) {

const $itens = $resultados.find(

'.usuario-resultado'

);

if (!$resultados.is(':visible')) {

return;

}

if (event.key === 'ArrowDown') {

event.preventDefault();

if (!$itens.length) {

return;

}

indiceAtivo++;

if (indiceAtivo >= $itens.length) {

indiceAtivo = 0;

}

$itens

.removeClass('active')

.eq(indiceAtivo)

.addClass('active');

}

if (event.key === 'ArrowUp') {

event.preventDefault();

if (!$itens.length) {

return;

}

indiceAtivo--;

if (indiceAtivo < 0) {

indiceAtivo = $itens.length - 1;

}

$itens

.removeClass('active')

.eq(indiceAtivo)

.addClass('active');

}

if (event.key === 'Enter') {

if (

indiceAtivo >= 0 &&

indiceAtivo < $itens.length

) {

event.preventDefault();

$itens

.eq(indiceAtivo)

.trigger('mousedown');

}

}

if (event.key === 'Escape') {

esconderResultados();

}

});

$(document).on('mousedown', function (event) {

if (

!$(event.target).closest(

'#usuarioAutocomplete'

).length

) {

esconderResultados();

}

});

$form.on('submit', function (event) {

if (!$idUsuario.val()) {

event.preventDefault();

$busca.focus();

$resultados

.html(

'<div class="usuario-resultado-vazio text-danger">' +

'<i class="fas fa-exclamation-triangle mr-1"></i>' +

'Selecione um usuário da lista.' +

'</div>'

)

.show();

return false;

}

$('#btnConceder')

.prop('disabled', true);

});

if ($idUsuario.val()) {

const usuarioSelecionado = usuarios.find(

function (usuario) {

return String(usuario.id) ===

String($idUsuario.val());

}

);

if (usuarioSelecionado) {

selecionarUsuario(

usuarioSelecionado

);

}

}

});

</script>

@stop
