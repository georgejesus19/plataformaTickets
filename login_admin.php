<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>StartUp Barreiro tickets</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- <link href="assets/vendor/aos/aos.css" rel="stylesheet">  -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet"> 
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet"> 
  <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">


  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>
<body class="index-page d-flex flex-column min-vh-100">
  <?php include_once('controlo/controlo.php');?>
  <?php include_once('navbars/navbar.php');?>
  
  <main class="main flex-grow-1">
    <!-- Hero Section -->
    <section id="hero" class="hero section ">
      <div class="container">
        
          <div class="row gy-4 justify-content-center">
            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="100">
              <a href="manageUsers.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fa fa-users"></i></div>
                  <h4 class="title">Gerir Utilizadores</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="200">
              <a href="relatorioEstatisticas.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fa fa-chart-bar"></i></div>
                  <h4 class="title">Relatórios e estatísticas</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="300">
              <a href="manageTickets.php" style="color:white;">
                <div class="icon-box">
                  <div class="icon"><i class="fa fa-ticket-alt"></i></div>
                  <h4 class="title">Gestão de tickets</h4>
                </div>
              </a>
            </div><!--End Icon Box -->

            <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="400">
              <a href="manageCodigoRegisto.php" style="color:white;">
              <div class="icon-box">
                <div class="icon"><i class="fas fa-key"></i></div>
                <h4 class="title">Alterar código de registo</h4>
              </div>
              </a>
            </div><!--End Icon Box -->
          </div>
        
      </div>

    </section><!-- /Hero Section -->
  </main>

  <?php include_once 'navbars/footer.php';?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="assets/vendor/aos/aos.js"></script> -->
  
  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>