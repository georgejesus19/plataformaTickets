<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="mycss/manage.css" rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include_once('navbars/navbar.php');?>
    <?php include_once('controlo/controlo.php');?>
    <!-- Hero Section -->
     <div class="container-fluid flex-grow-1 "  style="padding:0; margin:0;">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-12 mx-auto" style='margin-top:2%; '>
                <h1>Gestão de utilizadores</h1>
                <div class="table-responsive">
                    <table style="text-align:center; width:100%;" class="minha-tabela">
                        <thead>
                            <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">Email</th>
                            <th scope="col">Tipo de utilizador</th>
                            <th scope="col">Editar</th>
                            <th scope="col">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include_once('db/dataAccess.php');
                                $da = new dataAccess();
                                $result = $da->getUsers();
                                if(is_int($result) && $result == -1){
                                    echo "<script>alert('Erro: Contacte o administrador.')</script>";
                                    echo "<script>window.location.href='../index.php'</script>";
                                } else {
                                    while($row = mysqli_fetch_object($result)){
                                        echo "
                                            <tr>
                                                <td>$row->nome</td>
                                                <td>$row->email</td>
                                                <td>$row->tipo</td>
                                                <td>";
                                                if ($_SESSION['id'] != $row->id){
                                                    echo "<a href='editUsers.php?id=$row->id'>
                                                        <img style='height:20px;' src='images/edit.png'>
                                                    </a>";
                                                } else {
                                                    echo "<span class='text-muted'>Em uso</span>";
                                                }
                                                echo "</td>

                                                <td>";
                                                if ($_SESSION['id'] != $row->id){
                                                    echo "<button class='btn' onclick='eliminarUtilizador({$row->id}, this)'>
                                                        <img style='height:20px;' src='images/delete.png'>
                                                    </button>";
                                                } else {
                                                    echo "<span class='text-muted'>Em uso</span>";
                                                }
                                                
                                                echo "</td>
                                                
                                            </tr>
                                        ";
                                    }   
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="myjs/deleteUser.js"></script>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>