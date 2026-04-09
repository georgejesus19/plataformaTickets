<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $codigo = $_POST['codigo'];  
   
    include_once('dataAccess.php');
    $da = new dataAccess();
    $result = $da->editCodigoRegisto($id, $codigo);
 
    if ($result == -1) {
        echo "<script>alert('Erro: Contacte o administrador.')</script>";
        echo "<script>window.location.href='../manageCodigoRegisto.php'</script>";
    } else {
        echo "<script>alert('Código atualizado com sucesso.')</script>";
        echo "<script>window.location.href='../manageCodigoRegisto.php'</script>";
    }
} else {
    echo "<script>window.location.href='../manageCodigoRegisto.php'</script>";
}
?>