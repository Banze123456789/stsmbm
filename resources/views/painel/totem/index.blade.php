<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Totem Atendimento</title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #f4f6f9;
        }

        h1 {
            margin-top: 30px;
        }


        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 40px;
        }

        .card {
            background: white;
            padding: 40px;
            margin: 15px;
            border-radius: 10px;
            width: 250px;
            cursor: pointer;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: 0.2s;
        }

        .card:hover {
            background: #007bff;
            color: white;
        }

        #voltar {
            display: none;
            margin-top: 20px;
            padding: 10px 20px;
            cursor: pointer;
        }
        * {
    box-sizing: border-box;
}
    </style>
</head>
<body>

<h1 id="titulo">Selecione o Setor</h1>

    <div style="text-align:center; padding:10px;">
    <button onclick="window.location.href='{{ route('home') }}'" style="
        background:#6c757d;
        color:white;
        border:none;
        padding:4px 10px;
        border-radius:4px;
        cursor:pointer;
        font-size:12px;
        display:inline-block;
        width:auto;
    ">
        ← HOME
    </button>
    </div>
<button onclick="confirmar('${nomeFila}', '${nomeSetor}', ${filaId}, ${setorId})">

<div class="grid" id="conteudo">

    @foreach($setores as $setor)
        <div class="card" onclick="carregarFilas({{ $setor->id }}, '{{ $setor->nome }}')">
            {{ $setor->nome }}
        </div>
    @endforeach
</div>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function carregarFilas(idSetor, nomeSetor) {

    window.setorAtual = {
        id: idSetor,
        nome: nomeSetor
    };

    fetch(`/filas/${idSetor}`)
        .then(res => res.json())
       .then(data => {

    window.filasCache = data; // 🔥 GUARDA AS FILAS
    document.getElementById('titulo').innerText = "Informe a Fila";
    let html = '';
     
        html += `
            <div card="
                display: flex;
                justify-content: center;
                margin-bottom: 20px;
            ">
                <button onclick="location.reload()"
                    style="
                        padding: 12px 25px;
                        font-size: 16px;
                        cursor: pointer;
                        border: none;
                        background: #6c757d;
                        color: white;
                        border-radius: 8px;
                    ">
                    ⬅ Voltar Setor
                </button>
            </div>
        `;
    data.forEach(fila => {
        html += `
            <div class="card"
                onclick="selecionarFila(${fila.id}, ${idSetor})">
                ${fila.nome}
            </div>
        `;
    });

    document.getElementById('conteudo').innerHTML = html;
});
}

function voltar() {
    location.reload();
}

function selecionarFila(filaId, setorId) {

    let fila = window.filasCache.find(f => f.id === filaId);

    document.getElementById('titulo').innerText = "Informe o nome do paciente";
    
   let html = `<div style=" width: 95%; max-width: 1200px;  margin: 0 auto; padding: 10px;     ">

                <button onclick="voltarFilas()"
                    style="
                        padding: 12px 25px;
                        font-size: 16px;
                        cursor: pointer;
                        border: none;
                        background: #6c757d;
                        color: white;
                        border-radius: 8px;
                    ">
                    ⬅ Voltar Fila
                </button>

            <h2>Fila: ${fila.nome}</h2>
            

                <input type="text" id="nomePaciente"
                    placeholder="Digite o nome do paciente"
                    style="
                        width: 100%;
                        padding: 15px;
                        font-size: 18px;
                        box-sizing: border-box;
                        text-transform: uppercase;
                    "
                    oninput="this.value = this.value.toUpperCase()"
                />

            <button onclick="confirmar(this, ${filaId}, ${setorId})"
                style="width: 100%; padding: 15px; margin-top: 20px;">
                Confirmar
            </button>

        </div>
    `;

    document.getElementById('conteudo').innerHTML = html;
}
function voltarFilas() {

    if (!window.setorAtual) return;

    carregarFilas(window.setorAtual.id, window.setorAtual.nome);
}



function confirmar(btn, filaId, setorId) {

    if (btn.disabled) return;

    btn.disabled = true;
    btn.innerText = "Aguarde...";

    let nome = document.getElementById('nomePaciente').value;



    let nomePaciente = document.getElementById('nomePaciente').value;

    if (!nomePaciente) {
        alert("Digite o nome do paciente!");
        return;
    }

fetch('/gravaratendimento', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({
        paciente: nomePaciente,
        painel_setoresespecialidades_id: setorId,
        painel_fila_id: filaId
    })
})
.then(async (res) => {
    const data = await res.json();

    if (!res.ok) {
        throw new Error(data.message || 'Erro no servidor');
    }

    return data;
})
.then(data => {
    if (data.success) {
        Swal.fire({
            icon: 'success',
            title: 'Sucesso',
            text: 'Atendimento registrado com sucesso!',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            location.reload();
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: data.message || 'Não foi possível registrar'
        });
    }
})
.catch(err => {
    console.error(err);
    Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: 'Erro ao registrar atendimento'
    });
});
}







</script>

</body>
</html>