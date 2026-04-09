<?php
    session_start();
    if(isset($_POST['descricao'])){
        include_once('dataAccess.php');
        $da = new dataAccess();
        $categoria = $_POST['categoria'];
        $descricao = $_POST['descricao'];
        $descricao_verificada = trim($descricao);
        $idUtilizador = $_SESSION['id'];
        $tempo = $_POST['horas'];
        $espaco = $_POST['local'];
        $dataReserva = $_POST['dataCampo'];
        $dataAtual = new DateTime(); // Data e hora atuais
        $dataComparar = new DateTime($dataReserva);

        if (($dataAtual > $dataComparar) && $categoria == 1){
            echo "<script>alert('Data inválida')</script>";    
            echo "<script>window.location.href='../criarTicket.php'</script>";  
            exit;
        }

        if (strlen($descricao_verificada) == 0){
            echo "<script>alert('Descrição inválida')</script>";    
            echo "<script>window.location.href='../criarTicket.php'</script>";  
            exit;
        }
        
        if($tempo <= 0 && $categoria == 1){
                echo "<script>alert('O valor de horas deve ser maior que 0.')</script>";
                echo "<script>window.location.href='../criarTicket.php'</script>";  
            exit;
        }

        if ($categoria == 1){
            $horas = $da->getHorasReseva($idUtilizador);
            $row = mysqli_fetch_object($horas);
            if ($row->horaReservasAuditorio == 0 && $row->horaReservasSalaReunioes == 0){
                echo "<script>alert('Antigiste o limite de horas mensais na sala de reuniões e no auditório')</script>";
                if ($_SESSION['tipoUtilizador'] == 1){
                echo "<script>window.location.href='../login_empreendedor.php'</script>";
                }
                elseif($_SESSION['tipoUtilizador'] == 2){
                    echo "<script>window.location.href='../login_staff.php'</script>";
                } elseif($_SESSION['tipoUtilizador'] == 3) {
                    echo "<script>window.location.href='../login_admin.php'</script>";
                } else {
                    echo "<script>window.location.href='../login_externo.php'</script>";
                }
                exit;

            } elseif($tempo > $row->horaReservasAuditorio && $espaco == "1"){
                if($row->horaReservasAuditorio == 0){
                    echo "<script>alert('Antigiste o limite de horas mensais para o auditório')</script>";
                } elseif($tempo > $row->horaReservasAuditorio) {
                    echo "<script>alert('Não tem horas suficientes para esta reserva.')</script>";
                }
                echo "<script>window.location.href='../criarTicket.php'</script>";  
                exit;

            } elseif($tempo > $row->horaReservasSalaReunioes && $espaco == "2"){
                if($row->horaReservasSalaReunioes == 0){
                    echo "<script>alert('Antigiste o limite de horas mensais para a sala de reuniões')</script>";
                } elseif($tempo > $row->horaReservasSalaReunioes) { 
                    echo "<script>alert('Não tem horas suficientes para esta reserva.')</script>";
                }
                echo "<script>window.location.href='../criarTicket.php'</script>";  
                exit;
            }
            
            $result = $da->reserva($idUtilizador, $tempo, $espaco);
            if ($result == -2){
                echo "<script>alert('Não pode reservar mais que 8 horas no seguinte espaço: $espaco')</script>";
                echo "<script>window.location.href='../criarTicket.php'</script>";  
            }
            $result1 = $da->createTicket($categoria, 1, $idUtilizador, $descricao, $dataReserva);
            if ($result == 1 && $result1 == 1){
                echo "<script>alert('Ticket criado com sucesso')</script>";
                if ($_SESSION['tipoUtilizador'] == 1){
                echo "<script>window.location.href='../login_empreendedor.php'</script>";
                }
                elseif($_SESSION['tipoUtilizador'] == 2){
                    echo "<script>window.location.href='../login_staff.php'</script>";
                } elseif($_SESSION['tipoUtilizador'] == 3) {
                    echo "<script>window.location.href='../login_admin.php'</script>";
                } else {
                    echo "<script>window.location.href='../login_externo.php'</script>";
                }
            } else {
                echo "<script>alert('Erro: Contacte o administrador')</script>";
                if ($_SESSION['tipoUtilizador'] == 1){
                echo "<script>window.location.href='../login_empreendedor.php'</script>";
                }
                elseif($_SESSION['tipoUtilizador'] == 2){
                    echo "<script>window.location.href='../login_staff.php'</script>";
                } elseif($_SESSION['tipoUtilizador'] == 3) {
                    echo "<script>window.location.href='../login_admin.php'</script>";
                } else {
                    echo "<script>window.location.href='../login_externo.php'</script>";
                }
            }

        } else {
            $result = $da->createTicket($categoria, 1, $idUtilizador, $descricao, NULL);
            if ($result == 1){
                echo "<script>alert('Ticket criado com sucesso')</script>";
                if ($_SESSION['tipoUtilizador'] == 1){
                echo "<script>window.location.href='../login_empreendedor.php'</script>";
                }
                elseif($_SESSION['tipoUtilizador'] == 2){
                    echo "<script>window.location.href='../login_staff.php'</script>";
                } elseif($_SESSION['tipoUtilizador'] == 3) {
                    echo "<script>window.location.href='../login_admin.php'</script>";
                } else {
                    echo "<script>window.location.href='../login_externo.php'</script>";
                }
            } else {
                 echo "<script>alert('Erro: Contacte o administrador')</script>";
                if ($_SESSION['tipoUtilizador'] == 1){
                echo "<script>window.location.href='../login_empreendedor.php'</script>";
                }
                elseif($_SESSION['tipoUtilizador'] == 2){
                    echo "<script>window.location.href='../login_staff.php'</script>";
                } elseif($_SESSION['tipoUtilizador'] == 3) {
                    echo "<script>window.location.href='../login_admin.php'</script>";
                } else {
                    echo "<script>window.location.href='../login_externo.php'</script>";
                }
            }
        }

    } else {
        if ($_SESSION['tipoUtilizador'] == 1){
            echo "<script>window.location.href='../login_empreendedor.php'</script>";
        }
        elseif($_SESSION['tipoUtilizador'] == 2){
            echo "<script>window.location.href='../login_staff.php'</script>";
        } elseif($_SESSION['tipoUtilizador'] == 3) {
            echo "<script>window.location.href='../login_admin.php'</script>";
        } else {
            echo "<script>window.location.href='../login_externo.php'</script>";
        }
    }

?>
