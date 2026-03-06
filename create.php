<?php
// Importation du fichier de config
require_once 'Auteur.php';
$auteurObj = new Auteur();


if($_SERVER['REQUEST_METHOD'] === "POST") {
    $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
    $prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $date_naissance = isset($_POST['date_naissance']) ? $_POST['date_naissance'] : '';
    $error = [];

    // Si le nom est manquant, message d'erreur
    if (empty($nom)){
        $error[] ="Le nom est manquant";
    }

    // Si le prénom est manquant, message d'erreur
    if (empty($prenom)){
        $error[] = "le prénom est manquant";
    }

    // Si la date de naissance est manquante, message d'erreur
    if (empty($date_naissance)){
        $error[] = "La date de naissance est manquante";
    }
    if (empty($error)){

        $auteurObj->createAuteur($nom, $prenom, $date_naissance);
        header('Location: index.php');
        exit;
    }
}



?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ajouter un auteur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter un auteur</h1>
    <form action="" method="post">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" required>

        <label for="date_naissance">Date de naissance :</label>
        <input type="number" name="date_naissance" required>

        <button type="submit">Ajouter</button>
    </form>
    <br>
    <a href="index.php">Retour à la liste</a>
</body>
</html>