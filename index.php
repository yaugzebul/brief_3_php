<?php

require_once 'Auteur.php';

$auteurObj = new Auteur();
// Lister les auteurs

$auteur = $auteurObj->getAuteur();

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des auteurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Liste des auteurs</h1>
    <a href="create.php">Ajouter un nouvel auteur</a>
    <br><br>

<?php if (!empty($auteur)): ?>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Actions</th>
        </tr>

        </thead>

        <tbody>
        <?php foreach ($auteur as $a): ?>
            <tr>

                <td><?= htmlspecialchars($a['id_auteur']); ?></td>
                <td><?= htmlspecialchars($a['nom']); ?></td>
                <td><?= htmlspecialchars($a['prenom']); ?></td>
                <td><?= htmlspecialchars($a['date_naissance']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $a['id_auteur'];?>">Modifier</a>
                    |
                    <a href="delete.php?id=<?= $a['id_auteur'];?>"
                    onclick="return confirm('Voulez-vous vraiment supprimer cet auteur?');"
                    >Supprimer</a>
                </td>
            </tr>
        <?php endforeach;
        ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun auteur trouvé.</p>
<?php endif; ?>

</body>
</html>