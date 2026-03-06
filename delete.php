<?php
// Importation du fichier de config
require 'config.php';
require_once 'Auteur.php';
$auteurObj = new Auteur;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    // On récupère l'ID
    $id = $_GET['id'];

    // On supprime l'auteur
    $auteurObj->deleteAuteur($id);
    header('Location: index.php');
    exit;

}
