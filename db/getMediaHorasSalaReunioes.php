<?php
// Este cabeçalho informa ao browser que a resposta será em JSON
header('Content-Type: application/json');

include_once('dataAccess.php');
$da = new dataAccess();

// Supondo que este método retorna um array de horas que sobraram por funcionário
$horasUsadas = $da->getHorasSalaReunios();

$maxHoras = 8;

// Converte as horas sobrando para horas utilizadas
$horasUsadas = array_map(function($horasSobrando) use ($maxHoras) {
    return $maxHoras - $horasSobrando;
}, $horasUsadas);

// Soma total de horas usadas e conta quantos registros existem
$totalUsado = array_sum($horasUsadas);
$qtdFuncionarios = count($horasUsadas);

// Evita divisão por zero
$mediaHorasUsadas = $qtdFuncionarios > 0 ? $totalUsado / $qtdFuncionarios : 0;

// Retorna como JSON
echo json_encode([
    'media' => round($mediaHorasUsadas, 2)
]);
?>
