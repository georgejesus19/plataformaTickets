<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $estado = $_POST['estadoContrato'];
        $dataFim = $_POST['dataFim'];
        $mensalidade = $_POST['mensalidade'];
        $tipoContrato = $_POST['tipoContrato'];

        include_once('dataAccess.php');
        $da = new dataAccess();
        $result = $da->editContrato($id, $estado, $dataFim, $tipoContrato);
        if ($result == 1){
            echo "<script>alert('Contrato editado com sucesso.')</script>";
            echo "<script>window.location.href='../manageContratos.php'</script>";
        } elseif($result == -1){
            echo "<script>alert('Erro: Contacte o administrador.')</script>";
            echo "<script>window.location.href='../manageContratos.php'</script>";
        }
    } else {
        echo "<script>window.location.href='../manageContratos.php'</script>";
    }
?>