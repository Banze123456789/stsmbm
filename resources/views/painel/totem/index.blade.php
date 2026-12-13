<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#007bff">
    <title>Totem Atendimento</title>

    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --success: #28a745;
            --secondary: #6c757d;
            --text: #25313d;
            --muted: #7c8793;
            --border: #e6ebf0;
            --bg: #f4f7fa;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(24, 39, 75, 0.08);
            --radius: 18px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(0, 123, 255, 0.08), transparent 32%),
                radial-gradient(circle at bottom right, rgba(40, 167, 69, 0.06), transparent 28%),
                var(--bg);
            color: var(--text);
            text-align: center;
        }

        .totem-shell {
            width: 100%;
            min-height: 100vh;
            padding: 22px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            width: min(1180px, 100%);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--primary), #1c8dff);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.2);
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
        }

        .brand strong {
            display: block;
            margin-top: 2px;
            font-size: 15px;
        }

        .home-btn,
        .back-btn {
            border: 0;
            border-radius: 11px;
            min-height: 40px;
            padding: 0 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
            touch-action: manipulation;
        }

        .home-btn {
            background: #fff;
            color: #566372;
            border: 1px solid var(--border);
            box-shadow: 0 5px 16px rgba(33, 37, 41, 0.05);
        }

        .home-btn:hover,
        .back-btn:hover {
            transform: translateY(-1px);
        }

        .home-btn:active,
        .back-btn:active,
        .choice-card:active,
        .confirm-btn:active {
            transform: scale(0.98);
        }

        .main {
            width: min(1180px, 100%);
            margin: 0 auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 28px 0 12px;
        }

        .hero {
            margin-bottom: 24px;
        }

        .step-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(0, 123, 255, 0.08);
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        h1 {
            margin: 10px 0 6px;
            font-size: clamp(26px, 4vw, 38px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .content-panel {
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin: 0;
        }

        .choice-card {
            min-height: 120px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: #fff;
            padding: 20px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            box-shadow: 0 5px 16px rgba(33, 37, 41, 0.045);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
            touch-action: manipulation;
        }

        .choice-card:hover {
            border-color: rgba(0, 123, 255, 0.35);
            box-shadow: 0 10px 24px rgba(0, 123, 255, 0.12);
            transform: translateY(-2px);
            background: linear-gradient(180deg, #fff, #f8fbff);
        }

        .choice-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #eef5ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .choice-text {
            line-height: 1.25;
        }

        .nav-row {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 16px;
        }

        .back-btn {
            background: #f4f6f8;
            color: #566372;
        }

        .context-line {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 12px;
        }

        .context-line strong {
            color: var(--text);
        }

        .patient-box {
            width: min(760px, 100%);
            margin: 0 auto;
        }

        .patient-box input {
            width: 100%;
            min-height: 62px;
            border: 2px solid #dce4ec;
            border-radius: 14px;
            padding: 0 18px;
            background: #fff;
            color: var(--text);
            outline: none;
            font-size: 20px;
            text-transform: uppercase;
            text-align: center;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .patient-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.10);
        }

        .confirm-btn {
            width: 100%;
            min-height: 58px;
            margin-top: 14px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--success), #35b953);
            color: #fff;
            font-size: 17px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 9px 22px rgba(40, 167, 69, 0.18);
            transition: transform 0.15s ease, opacity 0.15s ease;
            touch-action: manipulation;
        }

        .confirm-btn:disabled {
            opacity: 0.72;
            cursor: wait;
        }

        .empty-state {
            padding: 36px 12px;
            color: var(--muted);
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            border-radius: 16px;
            background: #f1f4f7;
            color: #8c97a2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .footer-note {
            margin-top: 12px;
            color: #98a2ad;
            font-size: 10px;
        }

        @media (max-width: 767px) {
            .totem-shell {
                padding: 14px;
            }

            .topbar {
                align-items: flex-start;
            }

            .brand-icon {
                width: 40px;
                height: 40px;
                border-radius: 11px;
            }

            .brand strong {
                font-size: 14px;
            }

            .home-btn {
                min-height: 36px;
                padding: 0 10px;
            }

            .main {
                padding-top: 24px;
            }

            .content-panel {
                padding: 14px;
                border-radius: 18px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .choice-card {
                min-height: 96px;
                font-size: 17px;
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
            }

            .patient-box input {
                min-height: 58px;
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<div class="totem-shell">

    <div class="topbar">
        <div class="brand">
            <div class="brand-icon">☰</div>
            <div>
                <small>Atendimento</small>
                <strong>Totem de Atendimento</strong>
            </div>
        </div>

        <button type="button" class="home-btn" onclick="window.location.href='{{ route('home') }}'">
            ← HOME
        </button>
    </div>

    <main class="main">

        <div class="hero">
            <div class="step-label">
                <span>●</span>
                <span>Autoatendimento</span>
            </div>

            <h1 id="titulo">Selecione o Setor</h1>

            <p class="subtitle" id="subtitulo">
                Toque em uma opção para continuar.
            </p>
        </div>

        <div class="content-panel">
            <div class="nav-row" id="navegacao" style="display:none;"></div>

            <div class="grid" id="conteudo">
                @forelse($setores as $setor)
                    <div class="choice-card"
                         onclick='carregarFilas({{ $setor->id }}, @json($setor->nome))'>
                        <div class="choice-icon">▦</div>
                        <div class="choice-text">{{ $setor->nome }}</div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-icon">!</div>
                        <strong>Nenhum setor disponível</strong>
                        <div class="footer-note">Não existem setores cadastrados para atendimento.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="footer-note">
            Selecione uma opção na tela para iniciar o atendimento.
        </div>
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    window.setorAtual = null;
    window.filasCache = [];

    function atualizarTitulo(titulo, subtitulo) {
        document.getElementById('titulo').innerText = titulo;
        document.getElementById('subtitulo').innerText = subtitulo || '';
    }

    function mostrarVoltar(texto, callback) {
        const navegacao = document.getElementById('navegacao');

        navegacao.innerHTML = `
            <button type="button" class="back-btn" onclick="${callback}">
                ← ${texto}
            </button>
        `;

        navegacao.style.display = 'flex';
    }

    function esconderVoltar() {
        const navegacao = document.getElementById('navegacao');
        navegacao.innerHTML = '';
        navegacao.style.display = 'none';
    }

    function carregarFilas(idSetor, nomeSetor) {
        window.setorAtual = {
            id: idSetor,
            nome: nomeSetor
        };

        atualizarTitulo('Informe a Fila', `Selecione uma fila do setor ${nomeSetor}.`);
        mostrarVoltar('Voltar para Setores', 'voltarSetores()');

        document.getElementById('conteudo').innerHTML = `
            <div class="empty-state" style="grid-column:1 / -1;">
                <div class="empty-icon">…</div>
                <strong>Carregando filas...</strong>
                <div class="footer-note">Aguarde um instante.</div>
            </div>
        `;

        fetch(`/filas/${idSetor}`)
            .then(res => {
                if (!res.ok) {
                    throw new Error('Não foi possível carregar as filas.');
                }

                return res.json();
            })
            .then(data => {
                window.filasCache = Array.isArray(data) ? data : [];

                const conteudo = document.getElementById('conteudo');

                if (window.filasCache.length === 0) {
                    conteudo.innerHTML = `
                        <div class="empty-state" style="grid-column:1 / -1;">
                            <div class="empty-icon">!</div>
                            <strong>Nenhuma fila disponível</strong>
                            <div class="footer-note">Não existem filas cadastradas para este setor.</div>
                        </div>
                    `;
                    return;
                }

                let html = '';

                window.filasCache.forEach(fila => {
                    html += `
                        <div class="choice-card"
                             onclick="selecionarFila(${fila.id}, ${idSetor})">
                            <div class="choice-icon">☷</div>
                            <div class="choice-text">${fila.nome}</div>
                        </div>
                    `;
                });

                conteudo.innerHTML = html;
            })
            .catch(err => {
                console.error(err);

                document.getElementById('conteudo').innerHTML = `
                    <div class="empty-state" style="grid-column:1 / -1;">
                        <div class="empty-icon">!</div>
                        <strong>Não foi possível carregar as filas</strong>
                        <div class="footer-note">Tente novamente em alguns segundos.</div>
                    </div>
                `;
            });
    }

    function voltarSetores() {
        window.location.reload();
    }

    function voltarFilas() {
        if (!window.setorAtual) {
            voltarSetores();
            return;
        }

        carregarFilas(window.setorAtual.id, window.setorAtual.nome);
    }

    function selecionarFila(filaId, setorId) {
        const fila = window.filasCache.find(f => f.id === filaId);

        if (!fila) {
            Swal.fire({
                icon: 'error',
                title: 'Fila não encontrada',
                text: 'Não foi possível identificar a fila selecionada.'
            });
            return;
        }

        atualizarTitulo('Informe o nome do paciente', 'Digite o nome completo do paciente para registrar o atendimento.');
        mostrarVoltar('Voltar para Filas', 'voltarFilas()');

        document.getElementById('conteudo').innerHTML = `
            <div class="patient-box">
                <p class="context-line">
                    Setor: <strong>${window.setorAtual ? window.setorAtual.nome : ''}</strong>
                    &nbsp;•&nbsp;
                    Fila: <strong>${fila.nome}</strong>
                </p>

                <input
                    type="text"
                    id="nomePaciente"
                    placeholder="Digite o nome do paciente"
                    autocomplete="off"
                    oninput="this.value = this.value.toUpperCase()"
                >

                <button type="button"
                        id="btnConfirmar"
                        class="confirm-btn"
                        data-fila-id="${filaId}"
                        data-setor-id="${setorId}"
                        onclick="confirmar(this, ${filaId}, ${setorId})">
                    Confirmar Atendimento
                </button>
            </div>
        `;

        setTimeout(() => {
            const input = document.getElementById('nomePaciente');
            if (input) {
                input.focus();
            }
        }, 120);
    }

    function confirmar(btn, filaId, setorId) {
        if (!btn || btn.disabled) {
            return;
        }

        const campo = document.getElementById('nomePaciente');
        const nomePaciente = campo ? campo.value.trim() : '';

        if (!nomePaciente) {
            Swal.fire({
                icon: 'warning',
                title: 'Informe o paciente',
                text: 'Digite o nome do paciente para continuar.'
            });

            if (campo) {
                campo.focus();
            }

            return;
        }

        btn.disabled = true;
        btn.innerText = 'Registrando atendimento...';

        fetch('/gravaratendimento', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                paciente: nomePaciente,
                painel_setoresespecialidades_id: setorId,
                painel_fila_id: filaId
            })
        })
        .then(async res => {
            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.message || 'Erro no servidor.');
            }

            return data;
        })
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Atendimento registrado',
                    text: 'Atendimento registrado com sucesso!',
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                btn.disabled = false;
                btn.innerText = 'Confirmar Atendimento';

                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: data.message || 'Não foi possível registrar o atendimento.'
                });
            }
        })
        .catch(err => {
            console.error(err);

            btn.disabled = false;
            btn.innerText = 'Confirmar Atendimento';

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: err.message || 'Erro ao registrar atendimento.'
            });
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            const input = document.getElementById('nomePaciente');
            const btn = document.getElementById('btnConfirmar');

            if (input && btn) {
                event.preventDefault();
                confirmar(btn, btn.dataset.filaId, btn.dataset.setorId);
            }
        }
    });
</script>

</body>
</html>
