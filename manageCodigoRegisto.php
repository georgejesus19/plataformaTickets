<?php session_start();?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="mycss/manage.css" rel="stylesheet" />
    <link href="mycss/navbar.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include_once('navbars/navbar.php'); ?>
    <?php include_once('controlo/controlo.php');?>
    <!-- Hero Section -->
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10 offset-1" style='margin-top:2%;'>
                <h1>Códigos de registo</h1>
               
                <div class="table-responsive">
                    <table class="minha-tabela">
                            <thead>
                                <tr>
                                    <th scope="col">Código</th>
                                    <th scope="col">Tipo de Utilizador</th>
                                    <th scope="col">Editar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    include_once("db/dataAccess.php");
                                    $da = new dataAccess();
                                    $res = $da->getcodigoRegistos();

                                    if (is_int($res) && $res == -1) {
                                        echo "<tr><td colspan='3'>Erro ao carregar os dados</td></tr>";
                                    } else {
                                        while ($row = mysqli_fetch_object($res)) {
                                            echo "
                                                <tr>
                                                    <td>{$row->codigo}</td>
                                                    <td>{$row->nome}</td>
                                                    <td>
                                                        <a href='editCodigoregisto.php?id={$row->id}'>
                                                            <img style='height:16px' src='images/edit.png' alt='Editar' />
                                                        </a>
                                                    </td>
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
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
