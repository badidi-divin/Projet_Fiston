<?php
// Informations de connexion
$host = 'localhost';           // ou l'adresse IP de votre serveur
$dbname = 'fiston';    // remplacez par le nom de votre base de données
$user = 'root';     // remplacez par votre nom d'utilisateur MySQL
$pass = '';        // remplacez par votre mot de passe MySQL
$charset = 'utf8mb4';

// Source de données (DSN)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    // echo "Connexion réussie !"; // Décommentez pour test
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

