<?php
header('Content-Type: application/json');
include_once('dataAccess.php');

$da = new dataAccess();
$result = $da->getTotalReservas();

$dados = [];
if ($result && $result->num_rows > 0) {
    $dados = $result->fetch_assoc(); // pega nome e total
}

echo json_encode($dados);
