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
        html,body{
            height: 890px;
            margin: 0;
        }
    </style>
</head>
<body>
    <?php 
        include_once 'navbars/navbar.php';
        include_once 'controlo/controlo.php';
    ?>
    <?php
      if(isset($_GET['id'])){
       include_once('db/dataAccess.php');
       $id = $_GET['id'];
       $da = new dataAccess();
       $result = $da->getContrato($id);
       $row = mysqli_fetch_object($result);
       $anoNascimento = $row->ano_nascimento; // vem do getContrato()
       $idade = date("Y") - $anoNascimento;
      }
    ?>
    <input type="hidden" id="idadeUser" value="<?php echo $idade; ?>">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12 mx-auto" style="margin-top:2%">
                <h1>Editar contrato</h1>
                <form method="POST" action="db/editContratos.php?id=<?php echo $row->id;?>">
                    <div class="mb-3">
                        <label for="estadoContrato" class="form-label">Estado do contrato:</label>
                        <select class="form-select" id="estadoContrato" name="estadoContrato">
                            <option value="1" <?php if(isset($row->estado_contrato) && $row->estado_contrato == "Ativo") echo 'selected'; ?>>Ativo</option>
                            <option value="2" <?php if(isset($row->estado_contrato) && $row->estado_contrato == "Expirado") echo 'selected'; ?>>Expirado</option>
                            <option value="3" <?php if(isset($row->estado_contrato) && $row->estado_contrato == "Cancelado") echo 'selected'; ?>>Cancelado</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tipoContrato" class="form-label">Tipo de contrato:</label>
                        <select class="form-select" id="tipoContrato" name="tipoContrato">
                            <option value="1" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Incubação Física") echo 'selected'; ?>>Incubação Física</option>
                            <option value="2" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Incubação Virtual") echo 'selected'; ?>>Incubação Virtual</option>
                            <option value="3" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Gabinete") echo 'selected'; ?>>Gabinete</option>
                            <option value="4" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Domicilio Fiscal") echo 'selected'; ?>>Domicilio Fiscal</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="dataFim">Data de Fim de contrato:</label>
                        <input type="date" class="form-control" id="dataFim" name="dataFim" value='<?php echo $row->dataFim;?>'>
                    </div>

                    <div class="mb-3">
                        <label for="mensalidade">Valor mensalidade (€):</label>
                        <input type="number" class="form-control" id="mensalidade" name="mensalidade" readonly>
                        <script src="myjs/valor_contratos.js"></script>
                    </div>
            
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Editar</button>
                        <button type="button" class="btn btn-voltar" style="margin-top:10px; text-align:center;" onclick="window.location.href='manageContratos.php'">voltar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>