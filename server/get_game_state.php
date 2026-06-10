<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$gameCode = $_GET['code'] ?? '';

if (empty($gameCode)) {
    echo json_encode(['success' => false, 'error' => 'Code manquant']);
    exit;
}

$filename = "games/{$gameCode}.json";

if (!file_exists($filename)) {
    echo json_encode(['success' => false, 'error' => 'Partie introuvable']);
    exit;
}

$gameData = json_decode(file_get_contents($filename), true);

$response = [
    'success' => true,
    'board' => $gameData['board'] ?? [5,5,5,5,5,5,5,5,5,5,5,5,5,5],
    'scores' => $gameData['scores'] ?? [0, 0],
    'currentTurn' => $gameData['currentTurn'] ?? 1,
    'gameActive' => $gameData['gameActive'] ?? true,
    'winner' => $gameData['winner'] ?? null,
    'lastMove' => $gameData['lastMove'] ?? null,
    'history' => $gameData['history'] ?? [],
    'joiner' => $gameData['joiner'] ?? null,
    'creator' => $gameData['creator'] ?? null,
    'northReady' => $gameData['northReady'] ?? false,
    'southReady' => $gameData['southReady'] ?? false
];

echo json_encode($response);
?>
