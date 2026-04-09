function atualizarEstadoPagamento(id, selectElement) {
    const novoEstado = selectElement.value;

    fetch('db/editEstadoPagamento.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${encodeURIComponent(id)}&estado=${encodeURIComponent(novoEstado)}`
    })
    .then(response => {
        if (!response.ok) throw new Error("Erro ao atualizar estado.");
        return response.text();
    })
    .then(data => {
        if (data.trim() === 'ok') {
            alert("Estado atualizado com sucesso!");
        } else {
            alert("Erro ao atualizar o estado. Tente novamente.");
            // Opcional: Repor valor anterior, para evitar confusão:
            //selectElement.value = selectElement.getAttribute('data-previous');
        }
    })
    .catch(error => {
        alert("Erro na comunicação com o servidor.");
        // Repor valor anterior
        //selectElement.value = selectElement.getAttribute('data-previous');
        console.error(error);
    });
}
