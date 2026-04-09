document.getElementById('tipoContrato').addEventListener('change', function() {
        const mensalidadeInput = document.getElementById('mensalidade');
        var campoIdade = parseInt(document.getElementById('idadeUser'));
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
        if (campoIdade > 30){
            mensalidadeInput.value = valor;
        } else{
            mensalidadeInput.value = (valor/ 2).toFixed(2);
        }
    });
 
    // Define o valor inicial ao carregar a página
    window.addEventListener('DOMContentLoaded', () => {
        document.getElementById('tipoContrato').dispatchEvent(new Event('change'));
    });