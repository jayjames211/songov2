<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$historyFile = "history.json";
if(!file_exists($historyFile)) { echo json_encode([]); exit; }
echo file_get_contents($historyFile);
?>
