<?php
    session_start();
    include_once('dataAccess.php');

    if (isset($_POST['id'], $_POST['estado'])) {
        $id = intval($_POST['id']);
        $estado = $_POST['estado'];
        
        $da = new dataAccess();
        $result = $da->editEstadoPagamento($id, $estado); // cria este método

        if ($result == 1) {
            echo "ok";
        } else {
            http_response_code(500);
            echo "erro";
        }
    } else {
        http_response_code(400);
        echo "erro";
    }
?>