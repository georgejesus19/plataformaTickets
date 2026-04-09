<?php
    session_start();
    if(isset($_POST['empreendedor'])){
        include_once('dataAccess.php');
        $dataInicio = $_POST['dataInicio'];
        $dataFim = $_POST['dataFim'];
        $empreendedor = $_POST['empreendedor'];
        $tipoContrato = $_POST['tipoContrato'];
        $da = new dataAccess();
        $result = $da->createContrato($dataInicio, $dataFim, $empreendedor, $tipoContrato);
        if ($result == 1){
            echo "<script>alert('Contrato criado com sucesso.')</script>";
            if($_SESSION['tipoUtilizador'] == 2){
                echo "<script>window.location.href='../login_staff.php'</script>";       
            } elseif($_SESSION['tipoUtilizador'] == 3){
                echo "<script>window.location.href='../login_admin.php'</script>";       
            }
        } else {
            echo "<script>alert('Erro: Contacte o administrador.')</script>";
            if($_SESSION['tipoUtilizador'] == 2){
                echo "<script>window.location.href='../login_staff.php'</script>";       
            } elseif($_SESSION['tipoUtilizador'] == 3){
                echo "<script>window.location.href='../login_admin.php'</script>";       
            }
        }

    } else {
        if($_SESSION['tipoUtilizador'] == 2){
            echo "<script>window.location.href='../login_staff.php'</script>";       
        } elseif($_SESSION['tipoUtilizador'] == 3){
            echo "<script>window.location.href='../login_admin.php'</script>";       
        }
    }
?>
