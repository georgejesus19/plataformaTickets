<?php
    header('Content-Type: text/plain');
    session_start();

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        include_once('dataAccess.php');
        $da = new dataAccess();
        $result = $da->deleteContrato($id);
        
        if ($result == -1) {
            http_response_code(500);
            echo "erro";
        } else {
            echo "ok";
        }
    } else {
        http_response_code(400);
        echo "erro";
    }
?>