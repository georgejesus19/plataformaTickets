    document.getElementById('tipoContrato').addEventListener('change', function() {
        const mensalidadeInput = document.getElementById('mensalidade');
        const tipo = this.value;

        let valor = 0;
        switch(tipo) {
            case '1': // Incubação Física
                valor = 24.6;
                break;
            case '2': // Incubação Virtual
                valor = 18.45;
                break;
            case '3': // Gabinete
                valor = 61.5;
                break;
            case '4': // Domicilio Fiscal
                valor = 18.45;
                break;
        }

        mensalidadeInput.value = valor;
    });

    // Define o valor inicial ao carregar a página
    window.addEventListener('DOMContentLoaded', () => {
        document.getElementById('tipoContrato').dispatchEvent(new Event('change'));
    });
