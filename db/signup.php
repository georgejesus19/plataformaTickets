<?php
function isEmailValido(string $email): bool {
  return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}
 
function verificarPasswordRequisitos(string $password): bool {
  if (strlen($password) < 8) return false;
  if (!preg_match('/[A-Z]/', $password)) return false;
  if (!preg_match('/\d/', $password)) return false;
  return true;
}
 
if (isset($_POST['name'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $codigo = $_POST['codigo'];
    $dataNascimento = $_POST['dataNascimento'];
 
    if (isEmailValido($email) && verificarPasswordRequisitos($pwd) && !empty($codigo)){
        $pwd = md5($pwd);
 
        include_once("dataAccess.php");
        $da = new dataAccess();
        $resultado = $da->signup($name,$email, $pwd, $codigo, $dataNascimento);
 
        if ($resultado == 1) {
            echo "<script>alert('Registo de utilizador efetuado com sucesso, já pode iniciar sessão')</script>";
            echo "<script>window.location.href='../index.php'</script>";
            
        } else if ($resultado == 0) {
            echo "<script>alert('Erro: email já existente.')</script>";
            echo "<script>window.location.href='../index.php'</script>";

        } else if ($resultado == -2) {
            echo "<script>alert('Erro: Contacte o administrador')</script>";
            echo "<script>window.location.href='../index.php'</script>";
        } else {
            echo "<script>alert('Erro inesperado ao registar.')</script>";
            echo "<script>window.location.href='../index.php'</script>";
        }
    } else {
        echo "<script>alert('Valores inválidos, verifique:email: Tenha a certeza que é um email válido; password: deve ter no mínimo 8 letras e deve incluir letras minúsculas e maiúsculas; código de registo: verifique se o código de registo é o correto, em função do cargo escolhido.')</script>";
        echo "<script>window.location.href='../index.php'</script>";
    }
}  
?>