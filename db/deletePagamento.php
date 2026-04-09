<?php
    if (isset($_GET['id'])){
        $id = $_GET['id'];
        include_once('dataAccess.php');
        $da = new dataAccess();
        $result = $da->deletePagamento($id);
        if ($result == -1){
            echo "<script>alert('Erro: Contacte o administrador.')</script>";
            echo "<script>window.location.href='../managePagamentos.php'</script>";
        } else {
            echo "<script>alert('Registo de pagamento eliminado com sucesso.')</script>";
            echo "<script>window.location.href='../managePagamentos.php'</script>";
        }
    } else {
        echo "<script>window.location.href='managePagamentos.php'</script>";
    }
?>
