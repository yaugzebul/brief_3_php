<?php
/*
 * Classe Database
 * Pour se connecter à la BDD
 * Simplification de l'utilisation de PDO
 * Bien gérer les ressources (pattern Singleton)
 */
class Database
{
    // Propriété privée : instance unique de la connexion à la BDD
    private static $instance = null;

    // Propriété privée pour PDO
    private $pdo;

    // Constructeur privé (il ne peut être appelé qu'une seule fois
    private function __construct()
    {
        // Informations de connexion à la bdd
        $host = "localhost";// sans le port
        $dbname = "bibliotheque";
        $user = "root";
        $password = "";

        try {
            // Création d'une instance PDO (PHP Data Object)
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
            // Configuration de PDO en cas d'exception
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
// En cas d'erreur
            die("Erreur de connexion : " . $e->getMessage());
    }
    }
    public static function getInstance(){
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    public function getConnection(){
        // retourne l'objet pdo
        // Dans le but de pouvoir faire des requêtes
        return $this->pdo;
    }
}

// Exemple pour appeler cette classe
// $pdo = Database::getInstance()->getConnection();