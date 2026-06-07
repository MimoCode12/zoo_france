<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des zoos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start(); // Ajouté pour la cohérence globale des sessions du projet
include("connexion.php");

$sql = "SELECT * FROM zoo";
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <h1>Liste des zoos</h1>

    <table>
        <tr>
            <th>Numéro</th>
            <th>Nom</th>
            <th>Ville</th>
            <th>Code postal</th>
            <th>Adresse</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['n_zoo']); ?></td>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['ville']); ?></td>
                <td><?php echo htmlspecialchars($row['code_postal']); ?></td>
                <td><?php echo htmlspecialchars($row['adresse']); ?></td>
                <td>
                    <a href="fiche_zoo.php?n_zoo=<?php echo htmlspecialchars($row['n_zoo']); ?>">Voir la fiche</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="index.php">Retour à l'accueil</a></p>
</div>

</body>
</html>
