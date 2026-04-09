function eliminarUtilizador(id, botao) {
    if (!confirm("Tem a certeza?")) return;

    fetch('db/delete.php?id=' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error("Erro ao eliminar");
            }
            return response.text();
        })
        .then(data => {
            if (data.trim() === "ok") {
                const row = botao.closest("tr");
                row.remove();
            } else {
                alert("Erro ao eliminar o utilizador.");
            }
        })
        .catch(error => {
            alert("Erro ao eliminar.");
        });
}
