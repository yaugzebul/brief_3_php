<?php
// Importation du fichier de config
require 'config.php';
require_once 'Auteur.php';
$auteurObj = new Auteur;

if(!isset($_GET['id'])){
    header("location: index.php");
    exit();
}

$auteur = $auteurObj->getAuteurById($_GET['id']);


// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];

    // Mettre à jour l'auteur
    $auteurObj->updateAuteur($id, $nom, $prenom, $date_naissance);
    header("Location: index.php");
    exit();
}



?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Modifier un auteur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Modifier un auteur</h1>
    <form action="" method="post">

        <input type="hidden" name="id" value="<?= $auteur['id_auteur'] ?>">

        <label for="nom">Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($auteur['nom']) ?>" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($auteur['prenom']) ?>" required>

        <label for="date_naissance">Date de naissance :</label>
        <input type="text" name="date_naissance" value="<?= htmlspecialchars($auteur['date_naissance']) ?>" required>

        <button type="submit">Modifier</button>
    </form>
    <br>
    <a href="index.php">Retour à la liste</a>
</body>
</html>