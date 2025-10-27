<?php
session_start();
require_once '../Auth/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode([]);
    exit;
}

$me_type = 'admin';
$me_id   = $_SESSION['admin']['Matricul_admin'];

$contact_type = $_GET['contact_type'] ?? null;
$contact_id   = $_GET['contact_id'] ?? null;

if (!$contact_type || !$contact_id) {
    echo json_encode([]);
    exit;
}

$stmt = $bd->prepare("
    SELECT sender_type, sender_id, content, created_at
    FROM messages
    WHERE (sender_type = :me_type AND sender_id = :me_id AND receiver_type = :ct AND receiver_id = :cid)
       OR (sender_type = :ct AND sender_id = :cid AND receiver_type = :me_type AND receiver_id = :me_id)
    ORDER BY created_at ASC
");
$stmt->execute([
    'me_type' => $me_type,
    'me_id'   => $me_id,
    'ct'      => $contact_type,
    'cid'     => $contact_id
]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($messages);
