document.addEventListener("DOMContentLoaded", function () {
    const tipoContratoSelect = document.getElementById("tipoContrato");
    const mensalidadeInput = document.getElementById("mensalidade");
    const idadeUser = parseInt(document.getElementById("idadeUser").value);

    const valoresBase = {
        1: 24.6, // Incubação Física
        2: 18.45,  // Incubação Virtual
        3: 61.5, // Gabinete
        4: 18.45   // Domicílio Fiscal
    };

    function atualizarMensalidade() {
        const tipoSelecionado = parseInt(tipoContratoSelect.value);
        const valorBase = valoresBase[tipoSelecionado];

        if (!isNaN(idadeUser) && !isNaN(valorBase)) {
            const valorFinal = idadeUser <= 30 ? valorBase / 2 : valorBase;
            mensalidadeInput.value = valorFinal.toFixed(2);
        }
    }

    tipoContratoSelect.addEventListener("change", atualizarMensalidade);
    // Dispara a função ao carregar a página
    atualizarMensalidade();
});
