<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>StartUp Barreiro tickets</title>
    <link href="bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="mycss/manage.css" rel="stylesheet">
    <link href="mycss/navbar.css" rel="stylesheet">
    <link rel="icon" type="images/x-icon" href="images/favicon-StartUp2.png">
</head>

<body class="d-flex flex-column min-vh-100">
    <?php include_once('navbars/navbar.php'); ?>
    <?php include_once('controlo/controlo.php'); ?>
    <div class="container-fluid flex-grow-1" style="padding:0; margin:0;">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-10 offset-1" style='margin-top:2%;'>
                <?php
                include_once('db/dataAccess.php');
                include_once('traducoes/meses.php');
                $da = new dataAccess();
                $res = $da->getPagamentos();
                if (mysqli_num_rows($res) == 0) {
                    ?>
                    <div style="margin-top:10%; margin-bottom:10%">
                        <h1>Não existem comprovativos</h1>
                    </div>
                    <?php
                } else {
                    ?>
                    <h1>Gestão de pagamentos</h1>

                    <div class="table-responsive">
                        <table class="minha-tabela">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Empreendedor</th>
                                    <th scope="col">Tipo Contrato</th>
                                    <th scope="col">Valor (€)</th>
                                    <th scope="col">Mês</th>
                                    <th scope="col">Data/Hora</th>
                                    <th scope="col">Comprovativo</th>
                                    <th scope="col">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!$res) {
                                    echo "<tr><td colspan='7'>Nenhum pagamento encontrado.</td></tr>";
                                } else {
                                    while ($row = mysqli_fetch_object($res)) {
                                        if (!empty($row->comprovativo_pdf)) {
                                            $comprovativoEntregue = "<a href='{$row->comprovativo_pdf}' target='_blank'>Ver comprovativo</a>";
                                        } else {
                                            $comprovativoEntregue = "Não entregue";
                                        }

                                        $mesIngles = $row->mes;
                                        $mesPortugues = $meses[$mesIngles];

                                        echo "<tr>
                                                <td>{$row->utilizador}</td>
                                                <td>{$row->tipoContrato}</td>
                                                <td>{$row->mensalidade} €</td>
                                                <td>{$mesPortugues}</td>
                                                <td>{$row->datahora}</td>
                                                <td>{$comprovativoEntregue}</td>
                                                <td>
                                                    <select onchange='atualizarEstadoPagamento(" . $row->id . ", this)'>
                                                        <option value='pendente'" . ($row->estado == 'pendente' ? ' selected' : '') . ">pendente</option>
                                                        <option value='válido'" . ($row->estado == 'válido' ? ' selected' : '') . ">válido</option>
                                                        <option value='inválido'" . ($row->estado == 'inválido' ? ' selected' : '') . ">inválido</option>
                                                    </select>
                                                </td>  
                                        </tr>
                                        ";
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

    <?php include_once 'navbars/footer.php'; ?>
    <script src="myjs/editEstadoPagamento.js"></script>
    <script src="bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>