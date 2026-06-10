<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);
$gameCode = $data['gameCode'] ?? '';
$playerName = $data['playerName'] ?? 'Joueur';

$filename = "games/{$gameCode}.json";

if (!file_exists($filename)) {
    echo json_encode(['success' => false, 'error' => 'Partie introuvable']);
    exit;
}

$gameData = json_decode(file_get_contents($filename), true);

if ($gameData['joiner'] !== null) {
    echo json_encode(['success' => false, 'error' => 'Partie deja complete']);
    exit;
}

$gameData['joiner'] = $playerName;
file_put_contents($filename, json_encode($gameData));

echo json_encode(['success' => true]);
?>
