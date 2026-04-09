<?php session_start();?>
<!DOCTYPE html>
<html lang="pt">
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
    <?php
        include_once('navbars/navbar.php');
        include_once('controlo/controlo.php');
    ?>
    <div class="container-fluid flex-grow-1" style="padding:0; margin:0;">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10 offset-1" style='margin-top:2%;'>
                
                <?php
                    include_once('db/dataAccess.php');
                    $da = new dataAccess();
                    $result = $da->getMyCreatedTickets($_SESSION['id']);
                    if ( mysqli_num_rows($result) == 0 ){
                ?>
                    <div style="margin-top:10%; margin-bottom:10%"><h1>Não existem tickets</h1></div>
                <?php
                    }else{                    
                ?>                
                <h1>Tickets</h1>
                <div class="table-responsive">
                    <table class="minha-tabela">
                        <thead class='thead-light'>
                            <tr>
                            <th scope="col">Tipo</th>
                            <th scope="col">Data/Hora</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Descrição</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                while ($row = mysqli_fetch_object($result)){
                                    echo "
                                    <tr>
                                        <td>$row->nome</td>
                                        <td>$row->datahora</td>
                                        <td>$row->estado</td>
                                        <td>$row->descricao</td>
                                    </tr>
                                    ";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>