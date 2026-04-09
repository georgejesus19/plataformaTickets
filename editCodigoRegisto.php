<?php session_start();?>
<!DOCTYPE html>
<html lang="pt">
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
            height: 700px;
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
    if (isset($_GET['id'])) {
        include_once('db/dataAccess.php');
        $da = new dataAccess();
        $id = $_GET['id'];
        $result = $da->getCodigoRegisto($id); // função para buscar um código pelo ID
        $tipos = $da->getTiposUtilizadores(); // buscar tipos de utilizador
        $row = mysqli_fetch_object($result);
    }
    ?>
 
<div class="container-fluid flex-grow-1">
    <div class="row">
        <div class="col-lg-6 col-md-8 col-sm-12 mx-auto" style="margin-top:2%">
            <form method="POST" action="db/editarCodigoRegisto.php?id=<?php echo $row->id; ?>">
 
                <div class="mb-3">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="text" class="form-control" id="codigo" name="codigo" minlength="9" maxlenght="19" required
                    value="<?php echo htmlspecialchars($row->codigo); ?>">
                </div>
 
                <div class="d-grid gap-2 col-6 mx-auto">
                    <button type="submit" class="btn btn-editar">Editar</button>
                    <button type="button" class="btn btn-voltar mt-2" onclick="window.location.href='manageCodigoRegisto.php'">Voltar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include_once 'navbars/footer.php';?>
<script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>