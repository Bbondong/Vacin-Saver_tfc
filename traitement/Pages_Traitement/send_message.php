<?php
session_start();
require_once '../Auth/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$me_type = 'admin';
$me_id = $_SESSION['admin']['Matricul_admin'];

$receiver_type = $_POST['receiver_type'] ?? null;
$receiver_id   = $_POST['receiver_id'] ?? null;
$content       = trim($_POST['content'] ?? '');

if (!$receiver_type || !$receiver_id || $content === '') {
    echo json_encode(['success' => false, 'error' => 'Champs manquants']);
    exit;
}

$stmt = $bd->prepare("
    INSERT INTO messages (sender_type, sender_id, receiver_type, receiver_id, content, created_at)
    VALUES (:st, :sid, :rt, :rid, :content, NOW())
");
$stmt->execute([
    'st' => $me_type,
    'sid'=> $me_id,
    'rt' => $receiver_type,
    'rid'=> $receiver_id,
    'content' => $content
]);

echo json_encode(['success' => true]);
