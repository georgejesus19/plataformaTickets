<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $tipoUtilizador = $_POST['tipoUtilizador'];
        include_once('dataAccess.php');
        $da = new dataAccess();
        $result = $da->edit($id, $tipoUtilizador);
        if ($result == -1){
            echo "<script>alert('Erro: Contacte o administrador')</script>";
            echo "<script>window.location.href='../manageUsers.php'</script>";    
        } else {
            echo "<script>alert('Campo alterado com sucesso.')</script>";
            echo "<script>window.location.href='../manageUsers.php'</script>";
        }
    } else {
       echo "<script>window.location.href='../manageUsers.php'</script>";
    }
?>