<?php
    if(isset($_POST['email'])){
        $email = $_POST['email'];
        $password = $_POST['pwd'];
        include_once('dataAccess.php');
        $da = new dataAccess();
        $result = $da->signin($email, $password);
        $da->reset();
        if (is_int($result) && $result == -1){
            echo "<script>alert('Erro: Contacte o administrador')</script>";
            echo "<script>window.location.href='../index.php'</script>";
        }elseif(mysqli_num_rows($result) == 0){
            echo "<script>alert('Credenciais inválidas.')</script>";
            echo "<script>window.location.href='../login.php'</script>";
        } else {
            session_start();
            $row = mysqli_fetch_object($result);
            $_SESSION['id'] = $row->id;
            $_SESSION['nome'] = $row->nome;
            $_SESSION['tipoUtilizador'] = $row->idTipoUtilizador;
            $_SESSION['anoNascimento'] = $row->anoNascimento;
            //echo "<script>alert('Login efetuado com sucesso.')</script>";
            switch($_SESSION['tipoUtilizador']){
                case 1:       
                    echo "<script>window.location.href='../login_empreendedor.php'</script>";
                    exit;  
                case 2:
                    echo "<script>window.location.href='../login_staff.php'</script>";
                    exit;
                case 3:
                    echo "<script>window.location.href='../login_admin.php'</script>";
                    exit;
                case 4:
                    echo "<script>window.location.href='../login_externo.php'</script>";
                    exit;
            }
        }
    } else {
        echo "<script>window.location.href='../index.php'</script>";
    }
?>