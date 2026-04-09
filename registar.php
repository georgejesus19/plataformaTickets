<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/tooplate-gymso-style.css">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include_once('navbars/navbar2.php');?>
    <div class="container flex-grow-1" style="margin-top:7%;">
               <div class="row">
                    <div class="ml-auto mx-auto col-lg-7 col-md-8 col-12">
                        <form action="db/signup.php" method="POST" class="contact-form webform" data-aos="fade-up" data-aos-delay="400" role="form">
                            <label for="nome">Nome:</label>
                            <input type="text" class="form-control" name="name" required>

                            <label for="dataNascimento">Data de Nascimento:</label>
                            <input type="date" class="form-control" name="dataNascimento" required>

                            <label for="email">Email:</label>
                            <input type="email" class="form-control" name="email" placeholder="ex:funcionario@cm-barreiro.pt / empreendedor@gmail.com" required>

                            <label for="password">Password:</label>
                            <input type="password" class="form-control" name="pwd" required>
                            
                            <label for="codigo">Código de registo</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" required>
                            <button type="submit" class="form-control" id="submit-button" name="submit">Registar</button>
                        </form>
                    </div>
               </div>
    </div>
    <?php include_once 'navbars/footer.php';?>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
   
</body>
</html>