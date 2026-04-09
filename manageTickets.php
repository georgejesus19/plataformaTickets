<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href='bootstrap-5.3.5-dist/css/bootstrap.min.css' rel="stylesheet">
    <link href="mycss/manage.css" rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>

<body class="d-flex flex-column min-vh-100">
    <?php include_once 'navbars/navbar.php'; ?>
    <?php include_once 'controlo/controlo.php'; ?>
    <div class="container-fluid flex-grow-1" style="padding:0; margin:0;">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-12 mx-auto" style='margin-top:2%;'>
                <?php
                include_once("db/dataAccess.php");
                $da = new dataAccess();
                if ($_SESSION['tipoUtilizador'] == 3) {
                    $res = $da->getAllTickets();
                } elseif ($_SESSION['tipoUtilizador'] == 2) {
                    $res = $da->getMyTickets($_SESSION['id']);
                }

                if ( mysqli_num_rows($res) == 0){
                ?>
                <div style="margin-top:10%; margin-bottom:10%"><h1>Não existem tickets</h1></div>
                <?php
                }else{
                ?>
                <h1>Gestão de Tickets</h1>
                <div class="table-responsive">
                    <table class="minha-tabela">
                        <thead>
                            <tr>
                                <th scope="col">Tipo</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Criado por</th>
                                <?php
                                if ($_SESSION['tipoUtilizador'] == 3) {
                                    echo "<th scope='col'>Responsável</th>";
                                } else {
                                    echo "<th style='display:none;' scope='col'>Responsável</th>";
                                }
                                ?>
                                <th scope="col">Data Criação</th>
                                <th scope="col">Data Reserva</th>
                                <th scope="col">Descrição</th>
                                <th scope="col">Editar</th>
                                <?php
                                if ($_SESSION['tipoUtilizador'] == 3) {
                                    echo "<th scope='col'>Eliminar</th>";
                                }
                                ?>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            if ($_SESSION['tipoUtilizador'] == 3) {
                                $res = $da->getAllTickets();
                            } elseif ($_SESSION['tipoUtilizador'] == 2) {
                                $res = $da->getMyTickets($_SESSION['id']);
                            }

                            if (is_int($res) && $res == -1) {
                                echo "<script>alert('Erro. Contacte o administrador')</script>";
                            } else {
                                while ($row = mysqli_fetch_object($res)) {

                                    echo "<tr>";
                                    echo "<td>{$row->tipo}</td>";
                                    echo "<td>{$row->estado}</td>";
                                    echo "<td>{$row->criador}</td>";
                                    if ($_SESSION['tipoUtilizador'] == 3) {
                                        echo "<td>{$row->responsavel}</td>";
                                    }
                                    echo "<td>{$row->datahora}</td>";
                                    if ($row->dataReserva == '0000-00-00') {
                                        echo "<td> - - -</td>";
                                    } else {
                                        echo "<td>{$row->dataReserva}</td>";
                                    }

                                    echo "<td>{$row->descricao}</td>";
                                    echo "
                                        <td>
                                            <a href='editTicket.php?id={$row->id}'>
                                                <img style='height:20px' src='images/edit.png' alt='Editar'/>
                                            </a>
                                        </td>";

                                    if ($_SESSION['tipoUtilizador'] == 3) {
                                        echo "<td>
                                                    <button class='btn' onclick='eliminarTicket({$row->id}, this)'>
                                                        <img style='height:20px' src='images/delete.png' alt='Eliminar'/>
                                                    </button>
                                                </td>";
                                    }
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php }?>
            </div>
        </div>
    </div>

    <?php include_once 'navbars/footer.php'; ?>

    <script src="myjs/deleteTicket.js"></script>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>