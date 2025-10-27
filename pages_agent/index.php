<?php
require_once '../traitement/Auth/config.php';
session_start();

$admin = $_SESSION['admin'] ;

$id_departement = $admin['id_Departement']; 

$rqt = "SELECT id_Departement ,Nom_departement from departement where id_Departement =:id_Departement ";
$requette = $bd->prepare($rqt);
$requette->bindParam(':id_Departement', $id_departement);
$requette->execute();
$agent = $requette->fetch(PDO::FETCH_ASSOC);


$nom_d = $agent['Nom_departement'];

if($nom_d === 'Vaccination'){
    header("Location: ./validation_vacination.php");
    exit;
}
if($nom_d === 'Sensibilisation'){
  header("Location: ./formulaire_enfant.php");
  exit;
}
else{
  echo 'error';
}



?>