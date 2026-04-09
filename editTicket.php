<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link href="mycss/forms.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
    <style>
        html, body{
            height: 600px;
            margin: 0;
        }

        .site-footer{
            margin-top:48px;
        }

    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php 
        include_once('navbars/navbar.php');
        include_once('controlo/controlo.php');
    ?>
    
    <?php
        if(isset($_GET['id'])){
            include_once('db/dataAccess.php');
            $da = new dataAccess();
            $id = $_GET['id'];
            $result = $da->getTicket($id);
            $row = mysqli_fetch_object($result);

            $responsaveis = $da->getUsersResponsable($id);
            $result1 = $responsaveis['responsaveis'];
            $idResponsavelAtual = $responsaveis['responsavelAtual'];
        } 
    ?>
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12 mx-auto" style="margin-top:2%">
                <h1>Editar ticket</h1>
                <form method="POST" action="db/editTickets.php?id=<?php echo $row->idTicket;?>">
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estadoTicket" name="estadoTicket">
                            <option value="1" <?php if(isset($row->estado) && $row->estado == "Aberto") echo 'selected'; ?>>Aberto</option>
                            <option value="2" <?php if(isset($row->estado) && $row->estado == "Em Processo") echo 'selected'; ?>>Em processo</option>
                            <option value="3" <?php if(isset($row->estado) && $row->estado == "Resolvido") echo 'selected'; ?>>Resolvido</option>
                            <option value="4" <?php if(isset($row->estado) && $row->estado == "Fechado") echo 'selected'; ?>>Fechado</option>        
                        </select>
                    </div>
                    

                    <?php
                        if ($_SESSION['tipoUtilizador'] == 3) {
                            echo "<div class='mb-3'>
                                    <label for='responsavel' class='form-label'>Responsável</label>
                                    <select class='form-select' id='responsavel' name='responsavel'>";
                            
                            while ($user = mysqli_fetch_object($result1)) {
                                $selected = ($user->id == $idResponsavelAtual) ? 'selected' : '';
                                echo "<option value='{$user->id}' $selected>" . htmlspecialchars($user->nome) . "</option>";
                            }

                            echo "  </select>
                                </div>";
                        }
                    ?>

                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Editar</button>
                        <button type="button" class="btn btn-voltar" style="margin-top:10px; text-align:center;" onclick="window.location.href='manageTickets.php'">Voltar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>