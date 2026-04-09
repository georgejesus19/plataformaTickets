<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href='bootstrap-5.3.5-dist/css/bootstrap.min.css' rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
  <style>
    body {
      font: sans-serif;
      color: black;
      text-align:center;
    }

    #meuGrafico {
    width: 100% !important;
    max-width: 800px; /* limite máximo opcional */
    height: auto !important;
  }

  #graficoHorizontal {
    width: 100% !important;
    max-width: 800px;
    height: 314px !important;    
  }

#infoExtra{
  margin-left:30px;
}

.infoExtra2{
  margin-left:30px;
}

  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  <?php include_once('navbars/navbar.php');?>
    <div class="container-fluid flex-grow-1" style="margin-top:2%;">
      <div class="row">
        <h1>Relatórios e estatísticas</h1>
        <div class="col-md-6">
          <canvas id="meuGrafico"></canvas>
          <div id="infoExtra">
            <p><strong>Quem tem feito mais reservas:</strong> <span id="maisReservas"></span></p>
            <p><strong>Total de Tickets criados:</strong> <span id="totalTickets"></span></p>
            <p><strong>Média de horas (Auditório): </strong> <span id="mediaHoras"></span></p>
            <p><strong>Média de horas (Sala de Reuniões Rio Tejo): </strong> <span id="mediaHoras1"></span></p>
          </div>
        </div>

        <div class="col-md-6">
          <canvas id="graficoHorizontal" style="margin-bottom:20px;"></canvas>
          <div class="infoExtra2">
            <p><strong>Tickets Abertos: </strong> <span id="info1"></span></p>
            <p><strong>Tickets Em processo: </strong> <span id="info2"></span></p>
            <p><strong>Tickets Resolvidos: </strong> <span id="info3"></span></p>
            <p><strong>Tickets Fechados: </strong> <span id="info4"></span></p>
          </div>
        </div>
      </div>
    </div>

    <?php include_once 'navbars/footer.php';?>
    <!-- Link para o ficheiro JavaScript externo -->
  <script src="myjs/grf.js"></script>
  <script src="myjs/grf1.js"></script>
  <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>