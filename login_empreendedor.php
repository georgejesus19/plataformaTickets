<?php session_start();?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>StartUp Barreiro tickets</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

</head>
<body class="d-flex flex-column min-vh-100 index-page">
  <?php include_once('controlo/controlo.php');?>
  <?php include_once('navbars/navbar.php');?>
  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section" >
      <div class="container flex-grow-1" >
        <section id="options">
          <div class="row gy-4 mt-5" >
            
            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="100">
              <a href="criarTicket.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fas fa-plus"></i></div>
                  <h4 class="title">Criar Ticket</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="200">
              <a href="estadoTicket.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fa fa-ticket-alt"></i></div>
                  <h4 class="title">Ver estado do ticket</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="300">
              <a href="criarPagamento.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fas fa-money-check-alt"></i></div>
                  <h4 class="title">Comprovativo de pagamento</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="400">
              <a href="consultarHoras.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fas fa-clock"></i></div>
                  <h4 class="title">Consultar horas de reserva</h4>
                </div>
              </a>
            </div><!--End Icon Box -->
        </section>
        </div>
      </div>

    </section><!-- /Hero Section -->
    
  </main>

  <?php include_once 'navbars/footer.php';?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  
  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>