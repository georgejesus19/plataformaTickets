<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StartUp Barreiro tickets</title>
  <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="mycss/manage.css" rel="stylesheet">
  <link href="mycss/navbar.css" rel="stylesheet">
  <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
  <style>
    .btn-criar {
      background-color: #000000;
      border-color: #000000;
    }

    .btn-criar:hover {
      background-color: #f13a11;
      border-color: #f13a11;
      color: #ffffff;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
  <?php include_once('navbars/navbar.php'); ?>
  <?php include_once('controlo/controlo.php'); ?>
  <div class="container-fluid flex-grow-1" style="padding:0; margin:0;">
    <div class="row">
      <div class="col-lg-10 col-md-10 col-sm-10 offset-1" style='margin-top:2%;'>
        <?php
        include_once("db/dataAccess.php");
        $da = new dataAccess();
        $res = $da->getContratos();
        if ( mysqli_num_rows($res) == 0 ){
        ?>
        <div style="margin-top:10%; margin-bottom:10%"><h1>Não existem contratos</h1></div>
        <?php
        }else{
        ?>

        <h1>Gestão de contratos</h1>

        <div class="table-responsive">
          <table class="minha-tabela">
            <thead>
              <tr>
                <th scope="col">Tipo</th>
                <th scope="col">Estado</th>
                <th scope="col">Data de Criação</th>
                <th scope="col">Data de Inicio</th>
                <th scope="col">Data fim</th>
                <th scope="col">Valor mensalidade</th>
                <th scope="col">Empreendedor</th>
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
              if (is_int($res) && $res == -1) {
                echo "<script>alert('Erro. Contacte o administrador')</script>";
              } else {
                while ($row = mysqli_fetch_object($res)) {
                  $anoNascimentoUsuario = $row->anoNascimento;  // pegar do banco, precisa existir na query
                  $idade = date("Y") - $anoNascimentoUsuario;

                  echo "
                    <tr>
                        <td>{$row->tipocontrato}</td>
                        <td>{$row->estadocontrato}</td>
                        <td>{$row->dataCriacao}</td>
                        <td>{$row->dataInicio}</td>
                        <td>{$row->dataFim}</td>
                        <td>";
                  if ($idade <= 30) {
                    $final = $row->ValorMensalidade / 2;
                    echo number_format($final, 2, ',', '') . " €";
                  } else {
                    echo number_format($row->ValorMensalidade, 2, ',', '') . " €";
                  }
                  echo "</td>
                        <td>{$row->utilizador}</td>
                    
                          <td>
                            <a href='editContrato.php?id={$row->id}'>
                                <img style='height:16px' src='images/edit.png' alt='Editar'/>
                            </a>
                        </td>";

                  if ($_SESSION['tipoUtilizador'] == 3) {
                    echo "<td>
                            <button class='btn' onclick='eliminarContrato({$row->id}, this)'>
                                <img style='height:16px' src='images/delete.png' alt='Eliminar'/>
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
        <?php } ?>
      </div>
    </div>
  </div>
  <div class="d-grid gap-2 col-6 mx-auto">
    <button type="button" class="btn btn-criar" style="color:white;"
      onclick="window.location.href='criarContrato.php'">Criar contrato</button>
  </div>
  <?php include_once 'navbars/footer.php'; ?>
  <script src="myjs/deleteContrato.js"></script>
  <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>