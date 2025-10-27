<?php
session_start();
require '../Auth/config.php'; // <-- vérifie que ce fichier initialise bien $bd (PDO)
$admin = $_SESSION['admin'] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération / nettoyage des champs
    $nbGarcons    = isset($_POST['nbGarcons']) ? intval($_POST['nbGarcons']) : 0;
    $nbFilles     = isset($_POST['nbFilles'])  ? intval($_POST['nbFilles'])  : 0;
    $tutorName    = trim($_POST['tutorName']    ?? '');
    $tutorPhone   = trim($_POST['tutorPhone']   ?? '');
    $avenue       = trim($_POST['avenue']       ?? '');
    $quartier     = trim($_POST['quartier']     ?? '');
    $avenueNumber = trim($_POST['avenueNumber'] ?? '');
    $statut       = "En attente";
    $matricul     = $admin['Matricul_Agent'] ?? null;

    // Validation basique
    $errors = [];
    if ($nbGarcons < 0) $errors[] = "Nombre de garçons invalide";
    if ($nbFilles < 0)  $errors[] = "Nombre de filles invalide";
    if ($tutorName === '') $errors[] = "Nom du tuteur requis";
    if ($tutorPhone === '') $errors[] = "Téléphone du tuteur requis";
    if ($avenue === '') $errors[] = "Avenue requise";
    if ($quartier === '') $errors[] = "Quartier requis";
    if ($avenueNumber === '') $errors[] = "Numéro d'avenue requis";
    if ($matricul === null) $errors[] = "Agent non authentifié";

    if (!empty($errors)) {
        $msg = urlencode(implode(' | ', $errors));
        header("Location: ../../pages_agent/formulaire_enfant.php?error=$msg");
        exit;
    }

    try {
        // Requête CORRECTE : colonnes <=> placeholders alignés
        $sql = "INSERT INTO enfants 
            (nbGarcons, nbFilles, Identite_tuteurs, Numero_tel_tuteurs, Avenue, Quartier, Numero_Avenue, Statut_information, Matricul_Agent)
            VALUES 
            (:nbGarcons, :nbFilles, :identite_tuteurs, :numero_tel_tuteurs, :avenue, :quartier, :numero_avenue, :statut, :matricul)";

        $stmt = $bd->prepare($sql);

        // Liaison des valeurs avec types
        $stmt->bindValue(':nbGarcons', $nbGarcons, PDO::PARAM_INT);
        $stmt->bindValue(':nbFilles', $nbFilles, PDO::PARAM_INT);
        $stmt->bindValue(':identite_tuteurs', $tutorName, PDO::PARAM_STR);
        $stmt->bindValue(':numero_tel_tuteurs', $tutorPhone, PDO::PARAM_STR);
        $stmt->bindValue(':avenue', $avenue, PDO::PARAM_STR);
        $stmt->bindValue(':quartier', $quartier, PDO::PARAM_STR);
        $stmt->bindValue(':numero_avenue', $avenueNumber, PDO::PARAM_STR);
        $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
        $stmt->bindValue(':matricul', $matricul, PDO::PARAM_STR);

        if ($stmt->execute()) {
            $message = urlencode("Enregistrement effectué avec succès");
            header("Location: ../../pages_agent/formulaire_enfant.php?success=$message");
            exit;
        } else {
            $err = $stmt->errorInfo();
            $message = urlencode("Erreur SQL : " . ($err[2] ?? 'inconnue'));
            header("Location: ../../pages_agent/formulaire_enfant.php?error=$message");
            exit;
        }
    } catch (PDOException $e) {
        // En dev tu peux afficher $e->getMessage(); en prod mieux de logger
        $message = urlencode("Exception PDO : " . $e->getMessage());
        header("Location: ../../pages_agent/formulaire_enfant.php?error=$message");
        exit;
    }
}
?>
