<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once './Auth/config.php';

header('Content-Type: application/json');

try {
    $nom = $_POST['nom'] ?? '';
    $postnom = $_POST['postnom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $avenue = $_POST['avenue'] ??'';
    $departementNom = $_POST['departement'] ?? '';

    // Récupération de la commune depuis la session
    $commune = $_SESSION['admin']['Commune_affectation'] ?? '';

    if (!$nom || !$postnom || !$prenom  || !$departementNom || !$commune ) {
        throw new Exception("Tous les champs sont requis.");
    }



    // Récupérer id_Departement selon commune ET département
    $stmtDep = $bd->prepare("SELECT id_Departement FROM departement WHERE Nom_departement = :nomDept AND Commune_affectation = :commune LIMIT 1");
    $stmtDep->execute([
        ':nomDept' => $departementNom,
        ':commune' => $commune
    ]);
    $idDepartement = $stmtDep->fetchColumn();

    if (!$idDepartement) {
        throw new Exception("Département ou commune invalide ou non trouvé.");
    }

    $matricul = 'AG' . random_int(1000, 9999);
    $password = bin2hex(random_bytes(4));

    $sql = "INSERT INTO Agent (
        Matricul_Agent, password, Nom_Agent, Post_nom_Agent, Prenom_Agent, Nom_Comune ,avenue, statut, id_Departement
    ) VALUES (
        :matricul,  :password, :nom, :postnom, :prenom, :commune, :avenue, :statut, :id_departement
    )";

    $stmt = $bd->prepare($sql);
    $stmt->execute([
        ':matricul' => $matricul,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':nom' => $nom,
        ':postnom' => $postnom,
        ':prenom' => $prenom,
        ':commune' => $commune,
        ':avenue' => $avenue,
        ':statut' => "new",
        ':id_departement' => $idDepartement
    ]);
    echo json_encode([
        'success' => true,
        'message' => 'Agent enregistré avec succès ',
        'matricul' =>$matricul,
        'password' => $password
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur : ' . $e->getMessage()
    ]);
}
