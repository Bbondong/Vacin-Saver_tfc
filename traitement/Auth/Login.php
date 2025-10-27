<?php

require_once 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['matricul']) && isset($_POST['password'])) {
        $login = htmlspecialchars($_POST['matricul']);
        $password = $_POST['password'];


        // Préparer et exécuter la requête pour récupérer l'admin
        $requette = $bd->prepare('SELECT * FROM admin WHERE Matricul_admin = :login');
        $requette->bindParam(':login', $login);
        $requette->execute();

        $admin = $requette->fetch(PDO::FETCH_ASSOC);


        if ($admin) {
            // Vérifie le mot de passe avec password_verify
            if (password_verify($password, $admin['password'])) {
                // Connexion réussie
                $_SESSION['admin'] = $admin;
                $_SESSION['nom']  = $admin['Nom_Admin'];
                $_SESSION['Role'] = "Admin";

                if ($admin['statut'] == "new"){
                    header('Location: ../../confirm_password/');
                }
                else{
                    header('Location: ../../Pages/');
                }
                exit;
            } else {
                $message = "Matricul ou mot de passe incorect";

                // Redirection avec urlencode
                header('Location: ../../index.php?error=' . urlencode($message));
            }
        } 
        

        // Préparer et exécuter la requête pour récupérer l'admin
        $requette = $bd->prepare('SELECT * FROM agent WHERE Matricul_Agent = :login');
        $requette->bindParam(':login', $login);
        $requette->execute();

        $agent = $requette->fetch(PDO::FETCH_ASSOC);
        // var_dump($agent);

    
        if ($agent) {
            // Vérifie le mot de passe avec password_verify
            if (password_verify($password, $agent['password'])) {
                // Connexion réussie
                $_SESSION['admin'] = $agent;
                $_SESSION['nom']  = $agent['Nom_Agent'];
                $_SESSION['Role'] = "Agent";
                if ($agent['statut'] == "new"){
                    header('Location: ../../confirm_password/');
                }
                else{
                    $statut = "connecter";
                    $matricul = $agent['Matricul_Agent'];
                    $rqt = "UPDATE agent SET  statut=:statut WHERE Matricul_Agent =:Matricul";
                    $smtp = $bd->prepare($rqt);
                    $smtp->bindParam(':statut',$statut);
                    $smtp->bindParam(':Matricul',$matricul);
                    $smtp->execute();
                    header('Location: ../../Pages_agent/');
                }
                exit;
            } else {
                $message = "Matricul ou mot de passe incorect agent";

                // Redirection avec urlencode
                header('Location: ../../index.php?error=' . urlencode($message));
            }
        }    
        else {
            $message = "Aucun utilisateur trouve !";

            // Redirection avec urlencode
            header('Location: ../../index.php?error=' . urlencode($message));
        }
    } else {
        header('Location: ../../404.php');
    }
} else {
    header('Location: ../../404.php');

    // 0#kBqOH$


    // ADM4617
}