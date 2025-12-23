<?php
$host = 'localhost';
$db = 'lbs';
$user = 'root'; // Remplacez par votre utilisateur
$pass = ''; // Remplacez par votre mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8mb4'");
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>