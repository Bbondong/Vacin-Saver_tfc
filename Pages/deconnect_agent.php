<?php
session_start();
require_once '../traitement/Auth/config.php';

header('Content-Type: application/json');

if(!isset($_POST['matricule'])) {
    echo json_encode(['success'=>false, 'error'=>'Matricule manquant']);
    exit;
}

$matricule = strtoupper(trim($_POST['matricule']));

try {
    $stmt = $bd->prepare("UPDATE agent SET statut='deconnecter' WHERE Matricul_Agent=:matricule");
    $stmt->bindParam(':matricule', $matricule);
    $stmt->execute();

    if($stmt->rowCount() > 0) {
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false, 'error'=>'Agent non trouvé']);
    }
} catch(PDOException $e) {
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
