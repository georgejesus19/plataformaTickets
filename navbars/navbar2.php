<!-- Utilizada no login.php e no registar.php -->
<head>
    <link rel="stylesheet" href="mycss/navbar.css">
</heade>
<nav class="navbar bg-body-tertiary fixed-top">
  <div class="container-fluid">
    <!--<h2 class="logo d-flex align-items-center me-auto" style="color:white;"><strong>
                <img src="images/startup.webp" alt="Logo" style="height: 50px;">
                StartUp Barreiro</strong>
            </h2>-->
    <a href='index.php'><img src="images/startup_small_2.png" alt="Logo" style="height: 70px;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link " href="index.php#home">Início</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#about">Sobre nós</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Iniciar Sessão</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>