<!DOCTYPE html>
<html lang="en">
<head>

     <title>StartUp Barreiro tickets</title>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="">
     <meta name="keywords" content="">
     <meta name="author" content="">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="css/font-awesome.min.css">-->
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">

     <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/tooplate-gymso-style.css">

</head>
<body data-spy="scroll" data-target="#navbarNav" data-offset="50" id="home">
    <?php include_once('navbars/nav.php');?>
     <!--
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">

            <h2 class="logo d-flex align-items-center me-auto" style="color:white;"><strong>
                <img src="images/startup.webp" alt="Logo" style="height: 50px;">
                StartUp Barreiro</strong>
            </h2>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-lg-auto">
                    <li class="nav-item">
                        <a href="#home" class="nav-link smoothScroll">Início</a>
                    </li>

                    <li class="nav-item">
                        <a href="#about" class="nav-link smoothScroll">Sobre Nós</a>
                    </li>

                    <li class="nav-item">
                        <a href="login.php" class="nav-link smoothScroll">Iniciar Sessão</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
    -->


     <!-- HERO -->
     <section class="hero d-flex flex-column justify-content-center align-items-center">

            <div class="bg-overlay" style="background-color:black;"></div>
               <div class="container">
                    <div class="row">

                         <div class="col-lg-8 col-md-10 mx-auto col-12">
                              <div class="hero-text mt-5 text-center">

                                    <h6 data-aos="fade-up" data-aos-delay="300">Uma forma eficaz de auxiliar</h6>

                                    <h1 class="text-white" data-aos="fade-up" data-aos-delay="500">Gestão de Tickets</h1>
                                    
                                    <a href="https://www.aesa.edu.pt/edu/index.php/escolas/essa">Desenvolvido por <strong>Escola Secundária De Santo André</strong></a><br><br>

                                    <a href="#feature" class="btn custom-btn mt-3" style="color:white;" data-aos="fade-up" data-aos-delay="600">Iniciar</a>

                                    <a href="#about" class="btn custom-btn bordered mt-3" style="background:transparent; border-color:#f13a11;" data-aos="fade-up" data-aos-delay="700">Saiba mais</a>  
                              </div>
                         </div>

                    </div>
               </div>
     </section>

     <section class="feature" id="feature">
        <div class="container">
            <div class="row">

                <div class="d-flex flex-column justify-content-center ml-lg-auto mr-lg-5 col-lg-5 col-md-6 col-12">
                    <h2 class="mb-3 text-white" data-aos="fade-up">Tem dificuldades ou deseja reservar espaços nas nossas instalações?</h2>

                    <h6 class="mb-4 text-white" data-aos="fade-up">Criei o seu ticket e resolva de uma forma fácil e eficaz. Estamos aqui para atender as suas necessidades. Está a um clique de distância</h6>

                </div>

                <div class="mr-lg-auto mt-3 col-lg-4 col-md-6 col-12">
                     <div class="about-working-hours">
                          <div>

                                <h2 class="mb-4 text-white" data-aos="fade-up" data-aos-delay="500">Horário de funcionamento da Startup</h2>

                               <strong class="mt-3 d-block" data-aos="fade-up" data-aos-delay="700">Segunda - Sábado</strong>

                               </div>
                          </div>
                     </div>
                </div>

            </div>
        </div>
    </section>


     <!-- ABOUT -->
     <section class="about section" id="about">
               <div class="container">
                    <div class="row">
                            <div class="mt-lg-5 mb-lg-0 mb-4 col-lg-5 col-md-10 mx-auto col-12">
                                <p style="color:black;" data-aos="fade-up" data-aos-delay="400">A StartUp Barreiro é a incubadora de negócios do Município do Barreiro, com enfoque nas áreas da Cultura, Criatividade e 
                                    Sustentabilidade. Tem como missão contribuir para o desenvolvimento e competitividade do Município e potenciar a economia e a cultura empreendedoras da região.
                                </p>
                            </div>

                            <div class="ml-lg-auto col-lg-6 col-md-6 col-12" data-aos="fade-up" data-aos-delay="700">
                                <div class="team-thumb">
                                    <img src="images/startup.webp" class="img-fluid">

                                    <div class="team-info d-flex flex-column"></div>
                                </div>
                            </div>

                    </div>
               </div>
     </section>
 
     <?php include_once 'navbars/footer.php';?>

     <!-- SCRIPTS -->
     <script src="js/jquery.min.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
     <script src="js/aos.js"></script>
     <script src="myjs/scroll.js"></script>
     <!--<script src="js/smoothscroll.js"></script> -->
     <script src="js/custom.js"></script>
</body>
</html>