<?php
session_start();
require_once '../traitement/Auth/config.php';

header('Content-Type: application/json');

if(!isset($_GET['matricule'])) {
    echo json_encode(['success'=>false, 'error'=>'Matricule manquant']);
    exit;
}

$matricule = strtoupper(trim($_GET['matricule']));

try {
    $stmt = $bd->prepare("SELECT Nom_Agent, Prenom_Agent FROM agent WHERE Matricul_Agent = :matricule");
    $stmt->bindParam(':matricule', $matricule);
    $stmt->execute();
    $agent = $stmt->fetch(PDO::FETCH_ASSOC);
    if($agent) {
        echo json_encode(['success'=>true, 'nom'=>$agent['Nom_Agent'], 'prenom'=>$agent['Prenom_Agent']]);
    } else {
        echo json_encode(['success'=>false]);
    }
} catch(PDOException $e) {
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
