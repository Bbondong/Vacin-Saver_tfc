<?php
require '../Auth/config.php';
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $matricule = htmlspecialchars($matricule);
    $password = htmlspecialchars($password);

    $stmt = $bd->prepare("SELECT * FROM admin_sup WHERE Matricul_admin = :matricule LIMIT 1");
    $stmt->execute(['matricule' => $matricule]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        $message = "Matricul ou mot de passe incorect";
        // Redirection avec urlencode
        header('Location: ../../Admin/index.php?error=' . urlencode($message));
    }

    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = [
            'Matricul_admin' => $admin['Matricul_admin'],
            'Nom_Admin' => $admin['Nom_Admin'],
            'Email' => $admin['Email']
        ];
       header("Location: ../../Admin/configuration.php");
        exit();
    } else {
            $message = "Matricul ou mot de passe incorect";
            // Redirection avec urlencode
            header('Location: ../../Admin/index.php?error=' . urlencode($message));
    }
} else {
    header('Location: ../../404.php');
}
