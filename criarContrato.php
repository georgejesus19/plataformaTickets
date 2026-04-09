<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="mycss/forms.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
    <style>
        html, body{
            height:995px;
            margin:0;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php
        include_once('navbars/navbar.php');
        include_once('controlo/controlo.php');
    ?>

    <?php
       include_once('db/dataAccess.php');
       $da = new dataAccess();
       $result = $da->getEmpreendedores();
       $result1 = $da->getTipoContratos();
       $row = mysqli_fetch_object($result1);
    ?>
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12 mx-auto" style="margin-top:2%">
                <h1>Novo Contrato</h1>
                <form method="POST"  action="db/criarContratos.php">
                    <div class="mb-3">
                        <label for="estadoContrato" class="form-label">Empreendedores</label>
                        <select class="form-select" id="empreendedor" name="empreendedor" required>
                            <?php
                                while($row1 = mysqli_fetch_object($result)){
                                    echo "<option value='{$row1->id}'>{$row1->nome}</option>";
                                }
                            ?>
                        </select>
                    </div>
 
                    <div class="mb-3">
                        <label for="tipoContrato" class="form-label">Tipo de contrato</label>
                        <select class="form-select" id="tipoContrato" name="tipoContrato" required>
                            <option value="1" <?php if(isset($row->nome) && $row->nome == "Incubação Física") echo 'selected'; ?>>Incubação Física</option>
                            <option value="2" <?php if(isset($row->nome) && $row->nome == "Incubação Virtual") echo 'selected'; ?>>Incubação Virtual</option>
                            <option value="3" <?php if(isset($row->nome) && $row->nome == "Gabinete") echo 'selected'; ?>>Gabinete</option>
                            <option value="4" <?php if(isset($row->nome) && $row->nome == "Domicilio Fiscal") echo 'selected'; ?>>Domicilio Fiscal</option>
                        </select>
                    </div>
 
                    <div class="mb-3">
                        <label for="dataFim">Data de Início</label>
                        <input type="date" class="form-control" id="dataInicio" name="dataInicio" required>
                    </div>
 
                    <div class="mb-3">
                        <label for="dataFim">Data de Fim</label>
                        <input type="date" class="form-control" id="dataFim" name="dataFim" required>
                    </div>
 
                    <div class="mb-3">
                        <label for="mensalidade">Mensalidade (€)</label>
                        <input type="number" class="form-control" id="mensalidade" name="mensalidade" readonly>
                        <script src="myjs/contrato.js"></script>
                    </div>
           
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Criar</button>
                        <button type="button" class="btn btn-voltar" style="margin-top:10px; text-align:center;" onclick="window.location.href='manageContratos.php'">Voltar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>