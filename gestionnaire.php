<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Espace gestionnaire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
include("connexion.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "gestionnaire") {
    header("Location: login.php");
    exit();
}

$n_zoo = $_SESSION['n_zoo'];

$sql_zoo = "SELECT * FROM zoo WHERE n_zoo = '$n_zoo'";
$result_zoo = mysqli_query($con, $sql_zoo);
$zoo = mysqli_fetch_array($result_zoo);

$sql_nb_animaux = "SELECT COUNT(*) AS total FROM animal WHERE n_zoo = '$n_zoo'";
$result_nb_animaux = mysqli_query($con, $sql_nb_animaux);
$nb_animaux = mysqli_fetch_array($result_nb_animaux);

$sql_nb_especes = "SELECT COUNT(DISTINCT n_espece) AS total FROM animal WHERE n_zoo = '$n_zoo'";
$result_nb_especes = mysqli_query($con, $sql_nb_especes);
$nb_especes = mysqli_fetch_array($result_nb_especes);

$sql_animaux = "
SELECT animal.n_animal,
       animal.nom,
       animal.age,
       animal.sexe,
       animal.statut,
       espece.nom_espece
FROM animal, espece
WHERE animal.n_espece = espece.n_espece
AND animal.n_zoo = '$n_zoo'
ORDER BY animal.nom
";

$result_animaux = mysqli_query($con, $sql_animaux);
?>

<div class="container">
    <h1>ZOOFRANCE - Espace gestionnaire</h1>

    <div class="admin-profile">
        <span>Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']); ?></span>
    </div>

    <h2>Tableau de bord : <?php echo htmlspecialchars($zoo['nom']); ?></h2>

    <div class="dashboard-grid">
        <div class="card card-blue">
            <div class="card-number"><?php echo htmlspecialchars($nb_animaux['total']); ?></div>
            <div class="card-label">Animaux</div>
        </div>
        <div class="card card-yellow">
            <div class="card-number"><?php echo htmlspecialchars($nb_especes['total']); ?></div>
            <div class="card-label">Espèces</div>
        </div>
    </div>

    <h2>Animaux du zoo</h2>

    <table>
        <tr>
            <th>Nom</th>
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

    <h2>Actions</h2>

    <ul class="actions-grid">
        <li><a href="gestionnaire_ajouter_animal.php">Ajouter un animal</a></li>
        <li><a href="gestionnaire_demande_transport.php">Demander un transport</a></li>
        <li><a href="gestionnaire_transports.php">Voir les transports</a></li>
        <li><a href="logout.php" class="logout">Déconnexion</a></li>
    </ul>
</div>

</body>
</html>
