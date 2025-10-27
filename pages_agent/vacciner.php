<?php
session_start();
require_once '../traitement/Auth/config.php';

header('Content-Type: application/json');

// Vérifier la session
if (!isset($_SESSION['admin']['avenue'], $_SESSION['admin']['Matricul_Agent'])) {
    echo json_encode(['success'=>false,'message'=>'Session mal configurée']);
    exit;
}

$avenue_session = $_SESSION['admin']['avenue'];
$matricule_agent = $_SESSION['admin']['Matricul_Agent'];

// Vérifier POST
if (!isset($_POST['idInformation'], $_POST['nbVaccins'])) {
    echo json_encode(['success'=>false,'message'=>'Données manquantes']);
    exit;
}

$id_information = (int)$_POST['idInformation'];
$nbVaccins = (int)$_POST['nbVaccins'];

try {
    // Récupérer l'enfant et vérifier l'avenue
    $stmt = $bd->prepare("SELECT nbGarcons, nbFilles, Avenue FROM enfants WHERE id_Information = :id_info LIMIT 1");
    $stmt->bindParam(':id_info', $id_information, PDO::PARAM_INT);
    $stmt->execute();
    $enfant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$enfant) {
        echo json_encode(['success'=>false,'message'=>'Parent non trouvé']);
        exit;
    }

    if ($enfant['Avenue'] !== $avenue_session) {
        echo json_encode(['success'=>false,'message'=>'Vous n’êtes pas autorisé à vacciner cet enfant']);
        exit;
    }

    $totalChildren = (int)$enfant['nbGarcons'] + (int)$enfant['nbFilles'];

    // Vérifier combien d’enfants ont déjà été vaccinés
    $stmt2 = $bd->prepare("SELECT SUM(total_vaccines) as total_vaccines FROM vaccination WHERE id_information = :id_info");
    $stmt2->bindParam(':id_info', $id_information, PDO::PARAM_INT);
    $stmt2->execute();
    $alreadyVaccinated = (int)$stmt2->fetchColumn();

    $remaining = $totalChildren - $alreadyVaccinated;

    if ($nbVaccins > $remaining) {
        echo json_encode(['success'=>false,'message'=>"Nombre de vaccins trop élevé. Restant : $remaining"]);
        exit;
    }

    // Insérer la vaccination
    $stmt3 = $bd->prepare("INSERT INTO vaccination (id_information, matricule_agent, nbGarcons, nbFilles, vaccination_date, total_vaccines) 
                           VALUES (:id_info, :matricule, :nbGarcons, :nbFilles, NOW(), :total_vaccines)");
    $stmt3->bindParam(':id_info', $id_information);
    $stmt3->bindParam(':matricule', $matricule_agent);
    $stmt3->bindParam(':nbGarcons', $enfant['nbGarcons']);
    $stmt3->bindParam(':nbFilles', $enfant['nbFilles']);
    $stmt3->bindParam(':total_vaccines', $nbVaccins);
    $stmt3->execute();

    echo json_encode([
        'success'=>true,
        'message'=>"Vaccination enregistrée ($nbVaccins enfant(s))",
        'remaining' => $remaining - $nbVaccins
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success'=>false,
        'message'=>'Erreur SQL : '.$e->getMessage()
    ]);
}
?>
