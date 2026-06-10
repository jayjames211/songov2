<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);
$gameCode = $data['gameCode'] ?? '';
$playerName = $data['playerName'] ?? '';
$pitIndex = $data['pitIndex'] ?? -1;

$filename = "games/{$gameCode}.json";

if (!file_exists($filename)) {
    echo json_encode(['success' => false, 'error' => 'Partie introuvable']);
    exit;
}

$gameData = json_decode(file_get_contents($filename), true);
$playerRole = ($playerName == $gameData['creator']) ? 'creator' : 'joiner';
$expectedTurn = ($playerRole == 'creator') ? 0 : 1;

if ($gameData['currentTurn'] != $expectedTurn) {
    echo json_encode(['success' => false, 'error' => 'Ce n\'est pas votre tour']);
    exit;
}

if (!$gameData['gameActive']) {
    echo json_encode(['success' => false, 'error' => 'Partie terminee']);
    exit;
}

$board = $gameData['board'];
$seeds = $board[$pitIndex];

if ($seeds == 0) {
    echo json_encode(['success' => false, 'error' => 'Case vide']);
    exit;
}

$board[$pitIndex] = 0;
$pos = $pitIndex;
$remaining = $seeds;

while ($remaining > 0) {
    $pos = ($pos + 1) % 14;
    $board[$pos]++;
    $remaining--;
}

$lastPit = $pos;
$currentPlayer = $expectedTurn;
$capturedPits = [];

if ($currentPlayer == 0 && $lastPit >= 7 && $lastPit <= 13 && $lastPit != 7) {
    $val = $board[$lastPit];
    if ($val >= 2 && $val <= 4) {
        $capturedPits[] = $lastPit;
        $prev = $lastPit - 1;
        while ($prev >= 7 && $board[$prev] >= 2 && $board[$prev] <= 4) {
            $capturedPits[] = $prev;
            $prev--;
        }
    }
} elseif ($currentPlayer == 1 && $lastPit >= 0 && $lastPit <= 6 && $lastPit != 6) {
    $val = $board[$lastPit];
    if ($val >= 2 && $val <= 4) {
        $capturedPits[] = $lastPit;
        $prev = $lastPit - 1;
        while ($prev >= 0 && $board[$prev] >= 2 && $board[$prev] <= 4) {
            $capturedPits[] = $prev;
            $prev--;
        }
    }
}

$totalCaptured = 0;
foreach ($capturedPits as $cp) {
    $totalCaptured += $board[$cp];
    $board[$cp] = 0;
}

$scores = $gameData['scores'];
$scores[$currentPlayer] += $totalCaptured;

if ($totalCaptured > 0) {
    $historyEntry = [
        'time' => date('H:i:s'),
        'player' => $playerName,
        'seeds' => $totalCaptured,
        'pits' => implode(',', $capturedPits)
    ];
    $gameData['history'][] = $historyEntry;
}

$totalRemaining = array_sum($board);
$gameActive = $gameData['gameActive'];

if ($scores[0] >= 40) {
    $gameActive = false;
    $winner = 'NORD';
} elseif ($scores[1] >= 40) {
    $gameActive = false;
    $winner = 'SUD';
} elseif ($totalRemaining < 10) {
    $scores[0] += array_sum(array_slice($board, 0, 7));
    $scores[1] += array_sum(array_slice($board, 7, 7));
    $gameActive = false;
    $winner = ($scores[0] > $scores[1]) ? 'NORD' : (($scores[1] > $scores[0]) ? 'SUD' : 'NUL');
}

$gameData['board'] = $board;
$gameData['scores'] = $scores;
$gameData['currentTurn'] = 1 - $currentPlayer;
$gameData['gameActive'] = $gameActive;
$gameData['winner'] = $winner ?? null;
$gameData['lastMove'] = ['player' => $playerName, 'pit' => $pitIndex, 'captured' => $totalCaptured];

file_put_contents($filename, json_encode($gameData));

echo json_encode(['success' => true, 'captured' => $totalCaptured]);
?>
