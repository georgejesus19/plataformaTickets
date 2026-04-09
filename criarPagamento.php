<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="mycss/forms.css" rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link href="mycss/forms.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
    <style>
        html, body{
            height:795px;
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
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-lg-6 col-md-7 col-sm-12 mx-auto" style="margin-top:2%">
                <h1>Comprovativo de pagamento</h1>
                <form method="POST" style="margin-bottom:130px;" action="db/submeterPagamento.php" enctype="multipart/form-data">
 
                    <div class="mb-3">
                        <label for="tipoContrato" class="form-label">Tipo de contrato:</label>
                        <select class="form-select" id="tipoContrato" name="tipoContrato" required>
                            <option value="1" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Incubação Física") echo 'selected'; ?>>Incubação Física</option>
                            <option value="2" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Incubação Virtual") echo 'selected'; ?>>Incubação Virtual</option>
                            <option value="3" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Gabinete") echo 'selected'; ?>>Gabinete</option>
                            <option value="4" <?php if(isset($row->tipo_contrato) && $row->tipo_contrato == "Domicilio Fiscal") echo 'selected'; ?>>Domicilio Fiscal</option>
                        </select>
                    </div>
 
                    <div class="mb-3">
                        <label for="mes">Mês:</label>
                        <select class="form-select" name="mes" id="mes">
                            <option value="" selected disabled>Selecione uma opção...</option>
                            <option value="1">Janeiro</option>
                            <option value="2">Fevereiro</option>
                            <option value="3">Março</option>
                            <option value="4">Abril</option>
                            <option value="5">Maio</option>
                            <option value="6">Junho</option>
                            <option value="7">Julho</option>
                            <option value="8">Agosto</option>
                            <option value="9">Setembro</option>
                            <option value="10">Outubro</option>
                            <option value="11">Novembro</option>
                            <option value="12">Dezembro</option>
                        </select>
                    </div>
 
                    <div class="mb-3">
                        <label for="mensalidade">Mensalidade (€):</label>
                        <input type="number" class="form-control" id="mensalidade" name="mensalidade" readonly>
                        <script src="myjs/pagamentos.js"></script>
                    </div>
 
                    <div class="mb-3">
                        <label for="formFile" class="form-label">Comprovativo</label>
                        <input class="form-control" type="file" id="formFile" name="comprovativo_pdf" required accept="application/pdf" />
                    </div>
           
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Submeter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>