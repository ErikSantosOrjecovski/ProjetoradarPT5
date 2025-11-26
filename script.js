const input = document.getElementById("placaInput");
const aviso = document.getElementById("avisoPreencher");
const erroMsg = document.getElementById("erroMsg");
const loading = document.getElementById("loading");

// 🔵 SIMULAÇÃO DE BANCO
const bancoSimulado = {
    "ABC-1234": true,
    "XYZ-9999": true
};

document.getElementById("btnBuscar").addEventListener("click", () => {
    const placa = input.value.trim().toUpperCase();

    aviso.classList.add("hidden");
    erroMsg.classList.add("hidden");

    if (placa === "") {
        aviso.classList.remove("hidden");
        return;
    }

    loading.classList.remove("hidden");

    setTimeout(() => {
        loading.classList.add("hidden");

        if (!bancoSimulado[placa]) {
            erroMsg.classList.remove("hidden");
        }

    }, 1500);
});

document.getElementById("btnLimpar").addEventListener("click", () => {
    input.value = "";
    aviso.classList.add("hidden");
    erroMsg.classList.add("hidden");
});

// 🔵 HORA REAL DO SISTEMA LOCAL
function atualizarHoraExemplo() {
    const agora = new Date();
    const hora = agora.toLocaleTimeString("pt-BR");
    document.getElementById("horaAtualExample").textContent = hora;
}

setInterval(atualizarHoraExemplo, 1000);
atualizarHoraExemplo();