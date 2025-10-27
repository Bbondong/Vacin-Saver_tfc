<?php
session_start();
require_once '../Auth/config.php';

// Vérifier si agent ou admin connecté
if (!isset($_SESSION['agent']) && !isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

    $me_type = 'agent';
    $me_id   = $_SESSION['admin']['Matricul_Agent'];


// Récupérer les données POST
$receiver_type = $_POST['receiver_type'] ?? '';
$receiver_id   = $_POST['receiver_id'] ?? '';
$content       = trim($_POST['content'] ?? '');

if (!$receiver_type || !$receiver_id || !$content) {
    echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
    exit;
}

// Insérer le message
$stmt = $bd->prepare("INSERT INTO messages (sender_type, sender_id, receiver_type, receiver_id, content, created_at)
    VALUES (:sender_type, :sender_id, :receiver_type, :receiver_id, :content, NOW())
");
$success = $stmt->execute([
    'sender_type'   => $me_type,
    'sender_id'     => $me_id,
    'receiver_type' => $receiver_type,
    'receiver_id'   => $receiver_id,
    'content'       => $content
]);

echo json_encode(['success' => $success]);
