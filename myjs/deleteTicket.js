function eliminarTicket(id, botao) {
    if (!confirm("Tem a certeza?")) return;

    fetch('db/deleteTicket.php?id=' + id)
        .then(response => {
            if (!response.ok) throw new Error("Erro ao eliminar");
            return response.text();
        })
        .then(data => {
            if (data.trim() === "ok") {
                // Remove a linha da tabela
                const row = botao.closest("tr");
                row.parentNode.removeChild(row);
            } else {
                alert("Erro ao eliminar o ticket.");
            }
        })
        .catch(() => alert("Erro: Contacte o administrador"));
}