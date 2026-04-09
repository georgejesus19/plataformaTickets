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
    <link rel="stylesheet" href="css/tooplate-gymso-style.css">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php
        include_once('navbars/navbar.php');
        include_once('controlo/controlo.php');
    ?>
    <div class="container flex-grow-1">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12" style="padding:0; margin:0; margin-top:2%;">
                <h1>Horas disponíveis para reserva</h1>               
                <div class="table-responsive">
                    <table class="minha-tabela">
                        <thead>
                            <tr>
                                <th scope="col">Auditório da Startup</th>
                                <th scope="col">Sala de reuniões Rio Tejo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include_once('db/dataAccess.php');
                                $da = new dataAccess();
                                $res = $da->getHorasReseva($_SESSION['id']);
                                while ($row = mysqli_fetch_object($res)){
                                    echo  "<tr>
                                        <td>$row->horaReservasAuditorio horas</td>
                                        <td>$row->horaReservasSalaReunioes horas</td>
                                    </tr>"; 
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <p>*No início de cada mês o número de horas é reiniciado</p>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
