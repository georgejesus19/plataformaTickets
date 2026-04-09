<head>
    <link rel="stylesheet" href="mycss/navbar.css">
</head>

<?php
 if($_SESSION['tipoUtilizador'] == 1){
    $link = "login_empreendedor.php";
  } elseif ($_SESSION['tipoUtilizador'] == 4){
    $link = "login_externo.php";
  }
  elseif($_SESSION['tipoUtilizador'] == 3){
    $link = "login_admin.php";
  } elseif ($_SESSION['tipoUtilizador'] == 2){
    $link = "login_staff.php";
  }
?>

<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a href="<?php echo $link; ?>"><img src="images/startup_small_2.png" alt="Logo" style="height: 70px;"></a>               
            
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
            <a class="nav-link" href="<?php echo $link;?>">Início</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Operações
            </a>
            <ul class="dropdown-menu">
                 <?php
                  if($_SESSION['tipoUtilizador'] == 1){ //empreendedor
                        echo "
                        <li><a href='criarTicket.php'>Criar Ticket</a></li>
                        <li><a href='estadoTicket.php'>Estado dos tickets</a></li>
                        <li><a href='criarPagamento.php'>Submeter pagamento</a></li>
                        <li><a href='consultarHoras.php'>Consultar horas de reserva</a></li>
                        ";
                    } elseif($_SESSION['tipoUtilizador'] == 4){ //externo
                        echo "
                        <li><a href='criarTicket.php'>Criar Ticket</a></li>
                        <li><a href='estadoTicket.php'>Estado dos tickets</a></li>
                        <li><a href='consultarHoras.php'>Consultar Horas de reserva</a></li>
                        ";
                    }
                    elseif($_SESSION['tipoUtilizador'] == 3){ //admin
                      echo "
                      <li><a href='criarTicket.php'>Criar ticket</a></li>
                      <li><a href='manageTickets.php'>Gestão de tickets</a></li>
                      <li><a href='estadoTicket.php'>Estado dos tickets</a></li>
                      <li><a href='relatorioEstatisticas.php'>Relatórios e estatísticas</a></li>
                      <li><a href='managePagamentos.php'>Validação de pagamentos</a></li>
                      <li><a href='manageContratos.php'>Gestão de contratos</a></li>
                      <li><a href='manageUsers.php'>Gestão de utilizadores</a></li>
                      <li><a href='consultarTodasHoras.php'>Horas de reserva</a></li>
                      <li><a href='manageCodigoRegisto.php'>Alterar código de registo</a></li>
                      ";
                    } elseif($_SESSION['tipoUtilizador'] == 2){ //equipa interna
                      echo "
                      <li><a href='criarTicket.php'>Criar Ticket</a></li>
                      <li><a href='manageTickets.php'>Gestão de tickets</a></li>
                      <li><a href='estadoTicket.php'>Estado dos tickets</a></li>
                      <li><a href='manageContratos.php'>Gestão de contratos</a></li>
                      <li><a href='managePagamentos.php'>Validação de pagamentos</a></li>
                      <li><a href='consultarTodasHoras.php'>Horas de reserva</a></li>
                      ";
                    }
                  ?>
              <li>
                <hr class="dropdown-divider">
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="db/logout.php">Terminar Sessão</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>