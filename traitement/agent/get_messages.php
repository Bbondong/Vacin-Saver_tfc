<?php
session_start();
require_once '../Auth/config.php';

// Vérifier si agent ou admin connecté
if (!isset($_SESSION['agent']) && !isset($_SESSION['admin'])) {
    echo json_encode([]);
    exit;
}


    $me_type = 'agent';
    $me_id   = $_SESSION['admin']['Matricul_Agent'];


// Récupérer les paramètres GET
$contact_type = $_GET['contact_type'] ?? '';
$contact_id   = $_GET['contact_id'] ?? '';

if (!$contact_type || !$contact_id) {
    echo json_encode([]);
    exit;
}

// Récupérer les messages entre l’utilisateur connecté et le contact
$stmt = $bd->prepare("SELECT *
    FROM messages
    WHERE 
      (sender_type = :me_type AND sender_id = :me_id AND receiver_type = :contact_type AND receiver_id = :contact_id)
      OR
      (sender_type = :contact_type AND sender_id = :contact_id AND receiver_type = :me_type AND receiver_id = :me_id)
    ORDER BY created_at ASC
");
$stmt->execute([
    'me_type'      => $me_type,
    'me_id'        => $me_id,
    'contact_type' => $contact_type,
    'contact_id'   => $contact_id
]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($messages);
