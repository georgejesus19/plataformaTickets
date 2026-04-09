<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="mycss/forms.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
    <script src="js/jquery.min.js"></script>
    <style>
        html, body{
            height:920px;
            padding:0;
            margin:0;
        }
    </style>
    
</head>
<body class="d-flex flex-column min-vh-100">
    <?php
        include_once('controlo/controlo.php');
        include_once('navbars/navbar.php');
    ?>

    <div class="container-fluid flex-grow-1" style="padding:0; margin:0;">
        <div class="row">
            <div class="col-lg-6 col-md-8 col-sm-12 mx-auto" style='margin-top:2%;'>
                <h1>Novo ticket</h1>
                
                <form id="formulario" method="POST" action="db/criarTickets.php">
                    <label for="categoriaTicket" class="form-label">Categoria</label>
                    <select class="form-select mb-3" id="categoria" name="categoria" required>
                        <option value="1">Reserva de espaço</option>
                        <?php
                            if ($_SESSION['tipoUtilizador'] != 4){
                                echo "
                                <option value='2'>Apoio Técnico</option>
                                <option value='3'>Dúvidas administrativas</option>
                                <option value='4'>Outro</option>
                                ";
                            }
                        ?>
                    </select>

                    <div class="mb-3">
                        <label for="horas" id="descricao" class="form-label">Horas (máximo de 8h/mês)</label>
                        <input type="number" onchange="verificarHora()" value="0" style="display:block;" class="form-control" id="horas" name="horas" required></input>
                    </div>

                    <div class="mb-3">
                        <label for="horas" id="data" class="form-label">Data</label>
                        <input type="date" onchange="verificarData()" style="display:block;" class="form-control" id="dataCampo" name="dataCampo" required></input>
                    </div>

                    <label for="espaco" id="espaco" class="form-label">Espaço</label>
                    <select class="form-select mb-3" id="local" name="local">
                        <option value="1">Auditório da StarTup</option>
                        <option value="2">Sala de reuniões Rio Tejo</option>
                    </select>

                    <div class="mb-3">
                        <label for="descriçãoTicket" id='texto' class="form-label"></label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="entre 10 e 400 caracteres" minlength="10" maxlength="400" required></textarea>
                    </div>
                    <script src="myjs/escondeCampo.js"></script>
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="btn btn-editar">Criar</button>
                    </div>
                </form>
                        
            </div>
        </div>
    </div>
    
    <?php include_once 'navbars/footer.php';?>
    
    <script src="myjs/size_footer.js"></script>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<script>
    function verificarHora(){
        if ( $("#horas").val() < 0)
            $("#horas").val(0)
        else if ( $("#horas").val() > 8)
            $("#horas").val(8)
    }

    let hoje = new Date();
    // Formata para YYYY-MM-DD
    let dia = String(hoje.getDate()).padStart(2, '0');
    let mes = String(hoje.getMonth() + 1).padStart(2, '0'); // Janeiro = 0
    let ano = hoje.getFullYear();
    let dataFormatada = `${ano}-${mes}-${dia}`;
    
    $("#dataCampo").val(dataFormatada);

    function verificarData(){
        console.log($("#dataCampo").val())
        let d = new Date($("#dataCampo").val());
        if ( d < hoje) 
            $("#dataCampo").val(dataFormatada);
    }

</script>