<?php
    header('Content-Type: application/json');
    include_once('dataAccess.php'); 
    $da = new dataAccess();
    $result = $da->getTicketsPorEstado();
    $dados = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $dados[] = [
            'estado' => $row['estado'],
            'total' => (int)$row['total']
        ];
    }
    echo json_encode($dados);
?>