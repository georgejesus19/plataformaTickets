<?php
    session_start();
    if(isset($_POST['tipoContrato'])){
        include_once('dataAccess.php');
        $da = new dataAccess();
        $mes = date('m', strtotime($_POST['mes']));
        $tipoContrato = $_POST['tipoContrato'];
        $comprovativo = $_FILES['comprovativo_pdf'];
    
          // Trata o upload do PDF
        if (isset($_FILES['comprovativo_pdf']) && $_FILES['comprovativo_pdf']['error'] === 0) {
            $nomeOriginal = $_FILES['comprovativo_pdf']['name'];
            $extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
            $novoNome = 'comprovativo_'. $_SESSION['id'] .'_'. time() .'.'. $extensao;
            $destino = '../uploads/' . $novoNome;  // Ajuste o caminho para a pasta uploads
        
            if (move_uploaded_file($_FILES['comprovativo_pdf']['tmp_name'], $destino)) {
                // Salva o caminho relativo na BD
                $caminhoArquivo = 'uploads/' . $novoNome;
            } else {
                echo "<script>alert('Erro ao enviar o comprovativo. Tente novamente.')</script>";
                exit;
            }
        } else {
            $caminhoArquivo = ''; // Ou NULL, caso não envie arquivo
        }

        $result = $da->createPagamento($_SESSION['id'], $mes, $tipoContrato, $caminhoArquivo);

        if($result == 1){
            echo "<script>alert('Comprovativo enviado com sucesso.')</script>";
            echo "<script>window.location.href='../login_empreendedor.php'</script>";
        }
    } else {
         echo "<script>alert('Erro: Contacte o administrador.')</script>";
    }
?>