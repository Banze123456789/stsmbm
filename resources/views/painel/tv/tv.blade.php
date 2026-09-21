<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Chamadas Profissional</title>
    @vite('resources/js/app.js')
    <style>
        :root {
            --bg-color: #05070a;
            --primary: #007bff;
            --secondary: #f39c12;
            --text-main: #ffffff;
            --sidebar-bg: #12161d;
            --card-bg: #1e242c;
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg-color);
            color: var(--text-main);
            overflow: hidden;
        }

        .container {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* PAINEL ESQUERDA (DESTAQUE) */
        .chamada-atual {
            flex: 2;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-right: 6px solid var(--primary);
            padding: 40px;
            background: radial-gradient(circle at center, #161b22 0%, #05070a 100%);
            text-align: center;
        }

        .label {
            font-size: 2.2rem;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 10px;
            font-weight: bold;
        }

        .nome-destaque {
            font-size: 7.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin: 40px 0;
            color: #fff;
            text-shadow: 0 10px 30px rgba(0,0,0,0.8);
            text-transform: uppercase;
        }

        .local-destaque {
            font-size: 5.5rem;
            background: var(--primary);
            color: white;
            padding: 20px 80px;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            font-weight: bold;
        }

        /* PAINEL DIREITA (HISTÓRICO) */
        .historico {
            flex: 1;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
        }

        .historico-header {
            padding: 30px;
            font-size: 1.8rem;
            text-align: center;
            background: #1a2029;
            border-bottom: 4px solid var(--primary);
            font-weight: bold;
            color: var(--primary);
        }

        .lista-chamadas {
            padding: 20px;
            flex-grow: 1;
        }

        .card-historico {
            background: var(--card-bg);
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 15px;
            border-left: 10px solid var(--secondary);
            animation: slideIn 0.6s ease-out;
        }

        .card-nome { 
            font-size: 2.2rem; 
            font-weight: bold; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
        }

        .card-info { 
            font-size: 1.5rem; 
            color: #a0a7b1; 
            margin-top: 5px; 
        }

        /* BOTÃO ÁUDIO */
        #btn-audio {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            padding: 20px 40px;
            background: var(--secondary);
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 50px;
            font-size: 1.4rem;
            font-weight: bold;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }

        /* ANIMAÇÕES */
        @keyframes slideIn {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes alertFlash {
            0% { background-color: transparent; }
            50% { background-color: rgba(243, 156, 18, 0.2); }
            100% { background-color: transparent; }
        }
        .animar-chamada { animation: alertFlash 0.5s ease-in-out 4; }

            #logos-footer {
                margin-top: 20px;
                padding: 15px;
                display: flex;
                justify-content: space-around;
                align-items: center;
                border-top: 1px solid #2c3440;
                background: #1a2029;
            }

            .logo-tv {
                max-height: 80px;
                max-width: 45%;
                object-fit: contain;
                filter: drop-shadow(0 5px 10px rgba(0,0,0,0.6));
            }
    </style>
</head>
<body>
@if(!$setor)
<div id="tela-setor" style="display:flex;flex-direction:column;justify-content:center;align-items:center;height:100vh;background:#05070a;color:#fff;">

    <h1>SELECIONE O SETOR</h1>

    <div style="display:flex;gap:20px;margin-top:40px;flex-wrap:wrap;justify-content:center;">

        @foreach(\App\Models\PainelChamador\PainelSetorEspecialidade::where('idunidade', $idunidade)->where('ativo', true)->get() as $s)
            <button onclick="abrirSetor({{ $idunidade }}, {{ $s->id }})"
                style="padding:30px 50px;font-size:20px;background:#007bff;border:none;color:#fff;border-radius:15px;cursor:pointer;">
                {{ $s->nome }}
            </button>
        @endforeach

    </div>

</div>
@endif
@if(!empty($setor))
    <button id="btn-audio" onclick="ativarVoz()">
        🔊 ATIVAR ÁUDIO DO PAINEL
    </button>
@endif

<div class="container" id="body-container">
    <div class="chamada-atual">
        <div class="label">Paciente</div>
        <div class="nome-destaque" id="main-nome">AGUARDANDO</div>
        <div class="label">Local</div>
        <div class="local-destaque" id="main-guiche">---</div>
    </div>

    <div class="historico">
        <div class="historico-header">ÚLTIMOS CHAMADOS</div>
        <div id="lista-historico" class="lista-chamadas"> </div>
        <div id="logos-footer">
        <img src="{{ asset('assets/img/SUS_Horizontal.png') }}" class="logo-tv">
        <img src="{{ asset('assets/img/SECRETARIA SAÚDE__HORIZONTAL SEC SAÚDE_VERTICAL_FUNDO AZUL.png') }}" class="logo-tv">
    </div>
    </div>
   
</div>

<script>

let ultimoFaladoEm = null;
let falando = false;
let audioLiberado = false;

function atualizarPainel() {

    const paths = window.location.pathname.split('/').filter(p => p !== "");

    let ID_UNIDADE = null;
    let SETOR_ID = null;

    if (paths[0] === 'tv') {
        ID_UNIDADE = paths[1] || null;
        SETOR_ID = paths[2] || null;
    }

    if (!ID_UNIDADE) return;

    let url = `/tv/painel/${ID_UNIDADE}`;

    if (SETOR_ID) {
        url += `/${SETOR_ID}`;
    }

    fetch(url, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(response => {

        const lista = Array.isArray(response)
            ? response
            : (response.data || []);

        renderizarPainel(lista);

    })
    .catch(err => console.error("Erro ao carregar dados:", err));
}


function renderizarPainel(lista) {

    if (!lista || lista.length === 0) {
        return;
    }

    // Mantém exatamente a regra atual:
    // o primeiro registro é a chamada atual.
    const atual = lista[0];

    const nomeAtu = (atual?.paciente ?? "SEM NOME").toString();
    const localAtu = (atual?.guiche ?? "---").toString();
    const dataAtu = atual?.chamado_em ?? atual?.created_at ?? "";

    const mainNome = document.getElementById('main-nome');
    const mainGuiche = document.getElementById('main-guiche');
    const listaHistorico = document.getElementById('lista-historico');

    if (mainNome) {
        mainNome.innerText = nomeAtu.toUpperCase();
    }

    if (mainGuiche) {
        mainGuiche.innerText = localAtu;
    }

    // Mantém os quatro registros seguintes como histórico.
    const historico = lista.slice(1, 5);

    let htmlHistorico = '';

    historico.forEach(item => {

        if (!item) {
            return;
        }

        const hNome = item.paciente ?? "Sem Nome";
        const hGuiche = item.guiche ?? "---";
        const hHora = item.chamado_em ?? item.created_at ?? "";

        htmlHistorico += `
            <div class="card-historico">
                <div class="card-nome">${hNome}</div>
                <div class="card-info">${hGuiche} • ${formatarHora(hHora)}</div>
            </div>`;
    });

    if (listaHistorico) {
        listaHistorico.innerHTML = htmlHistorico;
    }

    // Só dispara o aviso/voz quando a chamada atual realmente mudou.
    if (atual && dataAtu && dataAtu !== ultimoFaladoEm) {

        ultimoFaladoEm = dataAtu;

        if (audioLiberado) {
            alertaAviao();

            setTimeout(() => {
                falar(nomeAtu, localAtu);
            }, 900);
        }

        dispararAlerta();
    }
}

function formatarHora(dataISO) {
    if (!dataISO) return "--:--";
    try {
        const d = new Date(dataISO);
        return d.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
    } catch (e) { return "--:--"; }
}

function dispararAlerta() {
    const container = document.getElementById('body-container');
    container.classList.add('animar-chamada');
    setTimeout(() => container.classList.remove('animar-chamada'), 3000);
}

function falar(nome, guiche) {
    if (!audioLiberado || falando) return;

    falando = true;
    speechSynthesis.cancel();

    const mensagem = new SpeechSynthesisUtterance(
        `Atenção. Paciente, ${nome}. Comparecer a ${guiche}`
    );

    mensagem.lang = 'pt-BR';
    mensagem.rate = 0.9;

    mensagem.onend = () => {
        falando = false;
    };

    speechSynthesis.speak(mensagem);
}

function ativarVoz() {
    audioLiberado = true;
    document.getElementById('btn-audio').style.display = 'none';

    const inicial = new SpeechSynthesisUtterance("Sistema iniciado");
    inicial.lang = "pt-BR";
    speechSynthesis.speak(inicial);

    atualizarPainel();
}

window.addEventListener('load', () => {
    speechSynthesis.resume();
    assinarReverbPainelChamador();
    atualizarPainel();
});

document.addEventListener('click', () => {
    speechSynthesis.resume();
});

function alertaAviao() {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();

    function tam(freq, duration, delay = 0) {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = 'triangle';
        osc.frequency.setValueAtTime(freq, ctx.currentTime + delay);

        gain.gain.setValueAtTime(0.001, ctx.currentTime + delay);
        gain.gain.exponentialRampToValueAtTime(0.6, ctx.currentTime + delay + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start(ctx.currentTime + delay);
        osc.stop(ctx.currentTime + delay + duration);
    }

    tam(700, 0.25);
    tam(900, 0.25, 0.3);
}

function abrirSetor(unidade, setor) {
    window.location.href = `/tv/${unidade}/${setor}`;
}

function assinarReverbPainelChamador() {

    const paths = window.location.pathname
        .split('/')
        .filter(p => p !== '');

    if (paths[0] !== 'tv') {
        return;
    }

    const ID_UNIDADE = paths[1] || null;

    if (!ID_UNIDADE) {
        return;
    }

    if (!window.Echo) {
        console.error(
            '🔴 REVERB: window.Echo não foi carregado.'
        );

        return;
    }

    console.log(
        '🟡 ASSINANDO CANAL PAINEL CHAMADOR:',
        `painel.chamador.unidade.${ID_UNIDADE}`
    );

    window.Echo
        .channel(`painel.chamador.unidade.${ID_UNIDADE}`)
        .listen('.painel.chamador.atualizado', function (event) {

            console.log(
                '🟢 PAINEL CHAMADOR REVERB RECEBIDO:',
                event
            );

            // O evento é transmitido para a unidade.
            // Cada TV deve buscar novamente os dados usando o seu próprio
            // setor da URL (/tv/{unidade}/{setor}), evitando que uma TV
            // exiba a chamada destinada ao outro setor.
            atualizarPainel();

        });

    console.log(
        '🟢 CANAL PAINEL CHAMADOR ASSINADO:',
        `painel.chamador.unidade.${ID_UNIDADE}`
    );
}


</script>

</body>
</html>