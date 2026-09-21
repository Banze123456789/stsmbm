<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Selecionar Posto</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{box-sizing:border-box}
:root{--blue:#0d6efd;--blue-dark:#123b78;--green:#18a957;--red:#e83245;--text:#14213d;--muted:#718096;--border:#dbe6f2;--bg:#f4f8fc}
body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:linear-gradient(180deg,#f8fbff 0%,var(--bg) 100%);color:var(--text)}
.page{max-width:1500px;margin:auto;padding:14px}
.topbar{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:12px;padding:2px 4px}
.brand{display:flex;align-items:center;gap:12px}.brand-icon{width:46px;height:46px;border-radius:13px;background:linear-gradient(135deg,#087cff,#39a7ff);color:#fff;display:flex;align-items:center;justify-content:center;font-size:21px;box-shadow:0 7px 18px #0d6efd25}
h1{font-size:24px;margin:0;font-weight:700;line-height:1.15}.subtitle{font-size:12px;color:var(--muted);margin-top:4px}
.back{border:1px solid #cbd9e8;background:#fff;color:#263a56;border-radius:9px;padding:9px 14px;font-size:13px;font-weight:600;cursor:pointer;box-shadow:0 3px 10px #17365d0c}.back:hover{border-color:#8fc1ff;color:var(--blue);background:#f3f8ff}
.section{background:#fff;border:1px solid var(--border);border-radius:13px;margin-bottom:12px;box-shadow:0 5px 18px #274d780d;overflow:hidden}.section-head{display:flex;align-items:center;justify-content:space-between;padding:11px 15px;border-bottom:1px solid #e5edf6}.title{display:flex;align-items:center;gap:10px}.step{width:31px;height:31px;border-radius:9px;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700}.title h2{font-size:15px;margin:0}.title small{display:block;color:var(--muted);font-size:11px;margin-top:2px}.body{padding:13px 15px}
.select-wrap{position:relative}.select-wrap i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--blue);pointer-events:none}.select-wrap select{width:100%;height:43px;border:1px solid #cbd9e8;border-radius:9px;background:#fff;padding:8px 38px;font-size:13px;color:#344766;outline:none}.select-wrap select:focus{border-color:#72b3ff;box-shadow:0 0 0 3px #0d6efd14}
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.card{background:#fff!important;border:1px solid var(--border)!important;border-radius:11px!important;margin:0!important;width:auto!important;padding:11px 12px 10px 14px!important;box-shadow:0 3px 12px #274d780d!important;text-align:left!important;position:relative;min-height:126px;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden}
.card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:11px 0 0 11px}
.livre::before{background:var(--green)}.ocupado::before{background:var(--red)}
.card-main{display:flex;align-items:center;gap:10px;min-width:0}
.card-icon{width:40px;height:40px;min-width:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px}
.livre .card-icon{background:#e9f8f0;color:var(--green)}.ocupado .card-icon{background:#fff0f1;color:var(--red)}
.card-info{min-width:0;flex:1}
.card h3{font-size:14px;margin:0 0 6px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.card p{font-size:12px;margin:0;min-height:18px;display:flex;align-items:center;gap:5px}
.livre p{color:#168b50}.ocupado p{color:#d82d40}
.status-dot{display:inline-block;width:8px;height:8px;border-radius:50%;flex:0 0 auto}
.dot-green{background:#20c777;box-shadow:0 0 0 3px #20c77722}.dot-red{background:#ef3340;box-shadow:0 0 0 3px #ef334022}
.occupant{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.card button{width:100%;margin-top:10px;padding:8px 10px;border:0;border-radius:8px;background:var(--blue);color:#fff;font-size:12px;font-weight:700;cursor:pointer;transition:.18s ease}
.card button:hover:not(:disabled){background:#095dcc;box-shadow:0 5px 12px #0d6efd22;transform:translateY(-1px)}
.card button:disabled{background:#b9c5d5;color:#fff;cursor:not-allowed}
.empty{min-height:155px;border:1px dashed #cddbeb;border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--muted);text-align:center}.empty i{font-size:35px;color:#a8bbd0;margin-bottom:8px}.empty strong{color:var(--text);font-size:14px}.empty span{font-size:12px;margin-top:3px}
.notice{display:flex;align-items:center;gap:10px;background:#eef6ff;border:1px solid #cfe2ff;border-radius:9px;padding:10px 12px;color:#526984;font-size:12px}.notice i{width:29px;height:29px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#d9ebff;color:var(--blue)}
@media(max-width:1050px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:760px){.grid{grid-template-columns:1fr}.topbar{align-items:flex-start}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}h1{font-size:20px}}@media(max-width:520px){.page{padding:9px}.topbar{flex-direction:column}.back{width:100%}.grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="page">
<header class="topbar">
<div class="brand"><div class="brand-icon"><i class="fas fa-desktop"></i></div><div><h1>Selecionar Posto de Atendimento</h1><div class="subtitle">Escolha o setor e selecione um guichê disponível para iniciar o atendimento.</div></div></div>
<button type="button" class="back" onclick="window.location.href='{{ url('/painel-central') }}'"><i class="fas fa-arrow-left"></i> Voltar</button>
</header>
<form method="POST" action="{{ route('postosalvar') }}">
@csrf
<section class="section"><div class="section-head"><div class="title"><div class="step">1</div><div><h2>Selecione o Setor</h2><small>Escolha o setor para visualizar os guichês disponíveis.</small></div></div></div><div class="body"><div class="select-wrap"><i class="fas fa-building"></i><select name="setor_id" id="setor" onchange="carregarGuiches()" required><option value="">Selecione o Setor</option>@foreach($setores as $setor)<option value="{{ $setor->painel_setoresespecialidades_id }}">{{ $setor->setor }}</option>@endforeach</select></div></div></section>
<section class="section"><div class="section-head"><div class="title"><div class="step">2</div><div><h2>Guichês Disponíveis</h2><small>Selecione um guichê livre para iniciar o atendimento.</small></div></div></div><div class="body"><div id="listaGuiches"><div class="empty"><i class="fas fa-inbox"></i><strong>Selecione um setor acima</strong><span>Os guichês serão exibidos aqui.</span></div></div></div></section>
<input type="hidden" name="guiche_id" id="guicheSelecionado">
</form>
<div class="section"><div class="body"><div class="notice"><i class="fas fa-info"></i><div><strong>Atenção</strong><br>Após selecionar o guichê, o sistema iniciará seu atendimento.</div></div></div></div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script defer>
document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM pronto');
    limparGuiches();
});
</script>

<script>
function getToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
}

function limparGuiches() {
    console.log('Executou limparGuiches');

    fetch('/guiche/limpar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getToken()
        }
    });
}

window.addEventListener('load', function () {
    console.log('LOAD OK');
    limparGuiches();
});
function carregarGuiches() {
    
    let setorId = document.getElementById('setor').value;

    if (!setorId) return;

        fetch(`/getguiches/${setorId}`)
            .then(res => {
                if (!res.ok) throw new Error("Erro na requisição");
                return res.json();
            })
            .then(data => {
        console.log(data);
            let html = '<div class="grid">';

            data.forEach(guiche => {

                if (guiche.ocupado) {
                    html += `
                        <div class="card ocupado">
                            <div class="card-main">
                                <div class="card-icon"><i class="fas fa-desktop"></i></div>
                                <div class="card-info">
                                    <h3>${guiche.nome}</h3>
                                    <p>
                                        <span class="status-dot dot-red"></span>
                                        <span class="occupant">Ocupado por: ${guiche.usuario ?? 'Outro usuário'}</span>
                                    </p>
                                </div>
                            </div>
                            <button disabled>
                                <i class="fas fa-ban"></i> Indisponível
                            </button>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="card livre">
                            <div class="card-main">
                                <div class="card-icon"><i class="fas fa-desktop"></i></div>
                                <div class="card-info">
                                    <h3>${guiche.nome}</h3>
                                    <p>
                                        <span class="status-dot dot-green"></span>
                                        <span class="livre-text">Livre</span>
                                    </p>
                                </div>
                            </div>
                            <button onclick="selecionarGuiche(${guiche.id})">
                                <i class="fas fa-check"></i> Selecionar
                            </button>
                        </div>
                    `;
                }

            });

            html += '</div>';
            document.getElementById('listaGuiches').innerHTML = html;
        });
}

function selecionarGuiche(id) {

    // 🔥 trava todos os botões
    document.querySelectorAll('button').forEach(btn => {
        btn.disabled = true;
        btn.innerText = 'Processando...';
    });

    document.getElementById('guicheSelecionado').value = id;
    document.forms[0].submit();
}
setInterval(() => {
    fetch('/guiche/ping', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': getToken()
        }
    });
}, 5000);
</script>

</body>
</html>