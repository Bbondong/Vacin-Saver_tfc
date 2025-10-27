<?php
// $user = getenv('DB_USER');
// $pass = getenv('DB_PASSWORD');
// $host = getenv('DB_HOST');
// $port = getenv('DB_PORT');
// $dbname = getenv('DB_NAME');

$user = "root";
$pass = "";
$host = "localhost";
$port = "3306";
$dbname = "vacin_saver";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $bd = new PDO($dsn, $user, $pass);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    die;
}
