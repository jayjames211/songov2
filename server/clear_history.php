<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$historyFile = "history.json";
if(file_exists($historyFile)) unlink($historyFile);
echo json_encode(['success' => true]);
?>
