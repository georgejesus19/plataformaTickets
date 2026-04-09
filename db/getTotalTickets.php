<?php
header('Content-Type: application/json');
include_once('dataAccess.php');

$da = new dataAccess();
$total = $da->getTotalTickets();

echo json_encode([
    "total" => $total
]);
?>
