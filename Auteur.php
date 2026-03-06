<?php

require 'Database.php';
class Auteur
{
    // Propriété privée
    private PDO $pdo;

    public function __construct()
    {
        // Retourne l'instance de la bdd
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Liste des auteurs
    // @return array Tableau associatif contenant la liste des auteurs
    public function getAuteur(){
        // Execution de la requête
        $stmt = $this->pdo->query("SELECT * from auteur");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createAuteur($nom, $prenom, $date_naissance){
        $stmt = $this->pdo->prepare("INSERT INTO auteur (nom, prenom, date_naissance) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prenom, $date_naissance]);
    }

    public function deleteAuteur($id){
        $stmt = $this->pdo->prepare("DELETE FROM auteur WHERE id_auteur = ?");
        $stmt->execute([$id]);
    }

    public function getAuteurById($id){
        $stmt = $this->pdo->prepare("SELECT * FROM auteur WHERE id_auteur = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateAuteur($id, $nom, $prenom, $date_naissance){
        $stmt = $this->pdo->prepare("UPDATE auteur SET nom = ?, prenom = ?, date_naissance = ? WHERE id_auteur = ?");
        $stmt->execute([$nom, $prenom, $date_naissance, $id]);
    }
}