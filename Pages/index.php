<?php

session_start();
if (!isset($_SESSION['admin']) || isset($_SESSION['Role']) !='Admin') {
    // L'utilisateur n'est pas connecté
    header('Location: ../index.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <style>
        .Conteneur_app{
            overflow-y: hidden !important ;
        }
        
    </style>
    <?php include '../src/header.php' ;?>
    <!-- App -->
        <div class="Conteneur_app">
    <?php
        include '../src/histogramm.php';
    ?>
        </div>
    </div>
</section>
</body>
</html>