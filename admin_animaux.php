<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des animaux</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
include("connexion.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "administrateur") {
    header("Location: login.php");
    exit();
}

$sql = "
SELECT animal.n_animal,
       animal.nom,
       animal.age,
       animal.sexe,
       animal.statut,
       animal.date_arrivee,
       espece.nom_espece,
       zoo.nom AS nom_zoo
FROM animal, espece, zoo
WHERE animal.n_espece = espece.n_espece
AND animal.n_zoo = zoo.n_zoo
ORDER BY animal.n_animal
";

$result = mysqli_query($con, $sql);
?>

<div class="container">
    <h1>Gestion des animaux</h1>

    <div class="action-bar">
        <p><a href="admin.php">Retour espace admin</a></p>
        <p><a href="admin_ajouter_animal.php" class="btn-add">Ajouter un animal</a></p>
    </div>

    <table>
        <tr>
            <th>N°</th>
            <th>Nom</th>
            <th>Espèce</th>
            <th>Âge</th>
            <th>Sexe</th>
            <th>Zoo</th>
            <th>Statut</th>
            <th>Date arrivée</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['n_animal']); ?></td>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['nom_espece']); ?></td>
                <td><?php echo htmlspecialchars($row['age']); ?></td>
                <td><?php echo htmlspecialchars($row['sexe']); ?></td>
                <td><?php echo htmlspecialchars($row['nom_zoo']); ?></td>
                <td><?php echo htmlspecialchars($row['statut']); ?></td>
                <td><?php echo htmlspecialchars($row['date_arrivee']); ?></td>
                <td class="table-actions">
                    <a href="admin_modifier_animal.php?n_animal=<?php echo $row['n_animal']; ?>" class="btn-mod">Mod</a>
                    <a href="admin_supprimer_animal.php?n_animal=<?php echo $row['n_animal']; ?>" class="btn-sup">Sup</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
