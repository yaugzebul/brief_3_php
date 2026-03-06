<?php

// Informations de connexion à la bdd
$host = "localhost";// sans le port
$dbname = "bibliotheque";
$user = "root";
$password = "";

try {
    // Création d'une instance PDO (PHP Data Object)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Configuration de PDO en cas d'exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
// En cas d'erreur
    die("Erreur de connexion : " . $e->getMessage());
}