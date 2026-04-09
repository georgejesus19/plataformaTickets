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
            height: 810px;
            margin: 0;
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
            $result = $da->getUser($id);
            $row = mysqli_fetch_object($result);
        } 
    ?>
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12 mx-auto" style="margin-top:2%">
                <h1>Editar utilizador</h1>
                <form method="POST" action="db/edit.php?id=<?php echo $row->id;?>">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" value='<?php echo $row->nome;?>' readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email" value='<?php echo $row->email;?>' readonly>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Tipo de utilizador</label>
                        <select class="form-select" id="tipoUtilizador" name="tipoUtilizador">
                            <option value="1" <?php if(isset($row->idTipoUtilizador) && $row->idTipoUtilizador == 1) echo 'selected'; ?>>Empreendedor</option>
                            <option value="2" <?php if(isset($row->idTipoUtilizador) && $row->idTipoUtilizador == 2) echo 'selected'; ?>>Equipa incubadora</option>
                            <option value="3" <?php if(isset($row->idTipoUtilizador) && $row->idTipoUtilizador == 3) echo 'selected'; ?>>Administrador</option>
                            <option value="4" <?php if(isset($row->idTipoUtilizador) && $row->idTipoUtilizador == 4) echo 'selected'; ?>>Externo</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Editar</button>
                        <button type="button" class=" btn btn-voltar" style="margin-top:10px; text-align:center;" onclick="window.location.href='manageUsers.php'">Voltar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>