<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$data = json_decode(file_get_contents('php://input'), true);
$historyFile = "history.json";
$history = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
array_unshift($history, $data);
if(count($history) > 50) $history = array_slice($history, 0, 50);
file_put_contents($historyFile, json_encode($history));
echo json_encode(['success' => true]);
?>
