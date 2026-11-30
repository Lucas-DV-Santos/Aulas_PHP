
const luzes = [
    document.getElementById("light1"),
    document.getElementById("light2"),
    document.getElementById("light3"),
    document.getElementById("light4"),
    document.getElementById("light5")
];

const status = document.getElementById("status");

const iniciar = document.getElementById("startButton");
const reset = document.getElementById("resetButton");

let executando = false;
let identificador = 0;


// ESPERA
function esperar(tempo) {

    return new Promise(resolve => {
        setTimeout(resolve, tempo);
    });

}


// INICIAR LARGADA
iniciar.addEventListener("click", async function () {

    if (executando) return;

    executando = true;

    const minhaExecucao = ++identificador;

    iniciar.disabled = true;

    apagarLuzes();

    try {

        status.textContent = "LENDO DADOS DO ARDUINO...";
        status.className = "status running";

        // Buscar dados no Python
        const resposta = await fetch("/dados", {
    cache: "no-store"
});

const texto = await resposta.text();

let dados;

try {
    dados = JSON.parse(texto);
} catch (erro) {
    throw new Error(
        "O servidor retornou HTML em vez de JSON. Verifique se está acessando http://localhost:8000."
    );
}

if (!resposta.ok) {
    throw new Error("Erro ao buscar dados do servidor.");
}

        if (!resposta.ok || dados.disponivel === false) {
            throw new Error("Pressione o botão físico do Arduino primeiro.");
        }

        const tempoFixo = Number(dados.tempoFixo);
        const tempoAleatorio = Number(dados.tempoAleatorio);

        if (
            !Number.isFinite(tempoFixo) ||
            !Number.isFinite(tempoAleatorio) ||
            tempoFixo < 0 ||
            tempoAleatorio < 0
        ) {
            throw new Error("Dados inválidos recebidos.");
        }

        console.log("Tempo fixo:", tempoFixo);
        console.log("Tempo aleatório:", tempoAleatorio);

        // Acender as cinco luzes
        for (let i = 0; i < 5; i++) {

            if (identificador !== minhaExecucao) return;

            luzes[i].classList.add("active");

            status.textContent = `${i + 1} / 5 LUZES ACESAS`;

            if (i < 4) {
                await esperar(tempoFixo);
            }
        }

        if (identificador !== minhaExecucao) return;

        // Aguardar tempo aleatório
        status.textContent = "AGUARDANDO LARGADA...";

        await esperar(tempoAleatorio);

        if (identificador !== minhaExecucao) return;

        // Apagar todas as luzes
        
apagarLuzes();

status.textContent = "PRESSIONE O BOTÃO DE REAÇÃO!";
status.className = "status running";

// Inicia a contagem no Arduino
const inicio = await fetch(
    "http://localhost:8000/iniciar_reacao",
    { cache: "no-store" }
);

if (!inicio.ok) {
    throw new Error("Não foi possível iniciar a contagem.");
}

// Aguarda o botão físico D7 ser pressionado
while (identificador === minhaExecucao) {
    await esperar(100);

    const respostaReacao = await fetch(
        "http://localhost:8000/dados",
        { cache: "no-store" }
    );

    const resultado = await respostaReacao.json();

    if (resultado.reacao !== null && resultado.reacao !== undefined) {
        status.textContent = `TEMPO DE REAÇÃO: ${resultado.reacao} ms`;
        status.className = "status finished";
        break;
    }
}


    } catch (erro) {

        if (identificador !== minhaExecucao) return;

        console.error(erro);

        status.textContent = erro.message;
        status.className = "status error";

    }

    if (identificador === minhaExecucao) {

        executando = false;
        iniciar.disabled = false;

    }

});


// APAGAR LUZES
function apagarLuzes() {

    luzes.forEach(luz => {
        luz.classList.remove("active");
    });

}


// RESET
reset.addEventListener("click", function () {

    identificador++;

    executando = false;

    iniciar.disabled = false;

    apagarLuzes();

    status.textContent = "AGUARDANDO INÍCIO";
    status.className = "status";

});
