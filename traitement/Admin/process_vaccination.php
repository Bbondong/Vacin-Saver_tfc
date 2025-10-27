<?php
require_once '../Auth/config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['Annee'], $_POST['Periode'], $_POST['Debut_vacination'], $_POST['Fin_vacination'])) {

        $anne = htmlspecialchars($_POST['Annee']);
        $Periode = htmlspecialchars($_POST['Periode']);
        $Debut_vacination = htmlspecialchars($_POST['Debut_vacination']);
        $Fin_vacination = htmlspecialchars($_POST['Fin_vacination']);

        // Récupérer le matricule admin de la session
        $matricul_admin = $_SESSION['admin']['Matricul_admin'] ?? null;

        if (!$matricul_admin) {
            die("Erreur : aucun administrateur connecté.");
        }

        // Récupérer l'id_admin_sup correspondant dans la base
        $req = $bd->prepare("SELECT id_admin_sup FROM admin_sup WHERE Matricul_admin = ?");
        $req->execute([$matricul_admin]);
        $id_admin_sup = $req->fetchColumn();

        if (!$id_admin_sup) {
            die("Erreur : administrateur introuvable dans la base.");
        }

        // Préparer et exécuter l'insertion avec l'id_admin_sup numérique
        $sql = 'INSERT INTO annee_vacinnation (Annee, Periode, Debut_vacination, Fin_vacination, id_admin_sup) 
                VALUES (:annee, :periode, :debut, :fin, :matricule)';

        $rqt = $bd->prepare($sql);
        $rqt->execute([
            ':annee'    => $anne,
            ':periode'  => $Periode,
            ':debut'    => $Debut_vacination,
            ':fin'      => $Fin_vacination,
            ':matricule'=> $id_admin_sup
        ]);

        header("Location: ../../Admin/configuration.php?success");
        exit;
    } else {
        echo "Certains champs sont manquants.";
    }
}
?>
