<?php
    header('Content-Type: application/json');
    include_once('dataAccess.php');
    $da = new dataAccess();
    $result = $da->getQuantidadeTicketsPorEstado(); 

    $dados = [
        'Aberto' => 0,
        'Em Processo' => 0,
        'Resolvido' => 0,
        'Fechado' => 0
    ];

    while ($row = mysqli_fetch_assoc($result)) {
        $nome = $row['nome'];
        $dados[$nome] = (int)$row['total'];
    }

    echo json_encode($dados);
?>