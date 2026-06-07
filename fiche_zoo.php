<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fiche zoo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start(); // Optionnel mais recommandé pour garder la cohérence du projet
include("connexion.php");

$n_zoo = mysqli_real_escape_string($con, $_GET['n_zoo']);

$sql_zoo = "SELECT * FROM zoo WHERE n_zoo = '$n_zoo'";
$result_zoo = mysqli_query($con, $sql_zoo);
$zoo = mysqli_fetch_array($result_zoo);

$sql_animaux = "
SELECT animal.nom, animal.age, animal.sexe, animal.statut, espece.nom_espece
FROM animal, espece
WHERE animal.n_espece = espece.n_espece
AND animal.n_zoo = '$n_zoo'
";

$result_animaux = mysqli_query($con, $sql_animaux);
?>

<div class="container">
    <h1>Fiche du zoo</h1>

    <h2><?php echo htmlspecialchars($zoo['nom']); ?></h2>

    <div class="message" style="text-align: left; padding-left: 20px;">
        <p><strong>Ville :</strong> <?php echo htmlspecialchars($zoo['ville']); ?></p>
        <p><strong>Code postal :</strong> <?php echo htmlspecialchars($zoo['code_postal']); ?></p>
        <p><strong>Adresse :</strong> <?php echo htmlspecialchars($zoo['adresse']); ?></p>
    </div>

    <h2>Animaux présents dans ce zoo</h2>

    <table>
        <tr>
            <th>Nom animal</th>
            <th>Espèce</th>
            <th>Âge</th>
            <th>Sexe</th>
            <th>Statut</th>
        </tr>

        <?php while ($row = mysqli_fetch_array($result_animaux)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['nom_espece']); ?></td>
                <td><?php echo htmlspecialchars($row['age']); ?></td>
                <td><?php echo htmlspecialchars($row['sexe']); ?></td>
                <td><?php echo htmlspecialchars($row['statut']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="liste_zoos.php">Retour à la liste des zoos</a></p>
</div>

</body>
</html>
