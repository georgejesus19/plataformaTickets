<?php
    session_start();
    if (isset($_GET['id'])) {
            include_once('dataAccess.php');
            $id = $_GET['id'];
            $da = new dataAccess();
            if ($_SESSION['tipoUtilizador'] == 3){
                $estado = $_POST['estadoTicket'];
                $responsavel = $_POST['responsavel'];
                $result = $da->editTicket($id, $estado, $responsavel);

            } elseif($_SESSION['tipoUtilizador'] == 2) {
                $estado = $_POST['estadoTicket'];
                $result = $da->editMyTicket($id, $estado);
            }
            
            if ($result == -1) {
                echo "<script>alert('Erro: Contacte o administrador')</script>";
                echo "<script>window.location.href='../manageTickets.php'</script>";
            } else {
                echo "<script>alert('Ticket atualizado com sucesso.')</script>";
                echo "<script>window.location.href='../manageTickets.php'</script>";
            }
        } else {
            echo "<script>window.location.href='../manageTickets.php'</script>";
        }
?>