<?php
    header('Content-Type: application/json');
    include_once('dataAccess.php');

    $da = new dataAccess();
    $result = $da->getTicketsPorTipo();

    $dados = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dados[] = $row; // Cada linha tem ['tipo' => ..., 'total' => ...]
        }
    }

    echo json_encode($dados);
?>