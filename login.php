<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/tooplate-gymso-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include_once('navbars/navbar2.php');?>
    <div class="container flex-grow-1" style="margin-top:10%;">
            <div class="row">
                <div class="ml-auto mx-auto col-lg-7 col-md-8 col-12">
                    <form action="db/signin.php" method="POST" class="contact-form webform" data-aos="fade-up" data-aos-delay="400" role="form">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="ex: devJunior@gmail.com">

                        <label for="password">Password:</label>
                        <input type="password" class="form-control" name="pwd">
                        <button type="submit" class="form-control" id="submit-button" name="submit">Iniciar Sessão</button>
                        <p style="text-align:center;">Ainda não tem uma conta? <a href="registar.php">Criar conta</a></p>
                    </form>
            </div>
        </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
     <script src="js/jquery.min.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
     <script src="js/aos.js"></script>
     <script src="js/custom.js"></script>
</body>
</html>