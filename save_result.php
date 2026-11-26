<?php
// TypeFlow - Save a finished test result
header('Content-Type: application/json');
require_once 'config.php';

$wpm = isset($_POST['wpm']) ? (int)$_POST['wpm'] : 0;
$accuracy = isset($_POST['accuracy']) ? (float)$_POST['accuracy'] : 0;
$mode = isset($_POST['mode']) ? (int)$_POST['mode'] : 60;
$correct = isset($_POST['correct_chars']) ? (int)$_POST['correct_chars'] : 0;
$total = isset($_POST['total_chars']) ? (int)$_POST['total_chars'] : 0;
$user = isset($_POST['user_name']) && $_POST['user_name'] !== '' ? trim($_POST['user_name']) : 'Hammad Khan';

if ($wpm <= 0 || $total <= 0) {
    echo json_encode(['ok' => false, 'error' => 'Nothing to save yet.']);
    exit;
}

if (!$pdo) {
    echo json_encode(['ok' => false, 'error' => 'Database not connected.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO results (user_name, mode, wpm, accuracy, correct_chars, total_chars) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user, $mode, $wpm, $accuracy, $correct, $total]);
    echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Could not save the result.']);
}
