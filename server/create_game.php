<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);
$playerName = $data['playerName'] ?? 'Joueur';

$gameCode = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ0123456789'), 0, 8);

$gameData = [
    'code' => $gameCode,
    'created' => date('Y-m-d H:i:s'),
    'creator' => $playerName,
    'joiner' => null,
    'board' => [5,5,5,5,5,5,5,5,5,5,5,5,5,5],
    'scores' => [0, 0],
    'currentTurn' => 1,
    'gameActive' => true,
    'winner' => null,
    'lastMove' => null,
    'history' => [],
    'northReady' => false,
    'southReady' => false
];

$filename = "games/{$gameCode}.json";
if (!is_dir('games')) mkdir('games', 0777, true);
file_put_contents($filename, json_encode($gameData));

echo json_encode(['success' => true, 'gameCode' => $gameCode]);
?>
