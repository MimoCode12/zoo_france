<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transports de mon zoo</title>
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

$sql = "
SELECT transport.n_transport,
       animal.nom AS nom_animal,
       depart.nom AS zoo_depart,
       arrivee.nom AS zoo_arrivee,
       utilisateur.login AS transporteur,
       transport.jour_depart,
       transport.jour_arrivee_prevue,
       transport.jour_arrivee_reelle,
       transport.statut_transport,
       transport.commentaire
FROM transport, animal, zoo AS depart, zoo AS arrivee, utilisateur
WHERE transport.n_animal = animal.n_animal
AND transport.lieu_depart = depart.n_zoo
AND transport.lieu_arrivee = arrivee.n_zoo
AND transport.id_transporteur = utilisateur.id_utilisateur
AND (transport.lieu_depart = '$n_zoo' OR transport.lieu_arrivee = '$n_zoo')
ORDER BY transport.n_transport
";

$result = mysqli_query($con, $sql);
?>

<div class="container">
    <h1>Transports de mon zoo</h1>

    <p><a href="gestionnaire.php">Retour espace gestionnaire</a></p>

    <table>
        <tr>
            <th>N° transport</th>
            <th>Animal</th>
            <th>Zoo départ</th>
            <th>Zoo arrivée</th>
            <th>Transporteur</th>
            <th>Date départ</th>
            <th>Arrivée prévue</th>
            <th>Arrivée réelle</th>
            <th>Statut</th>
            <th>Commentaire / problème</th>
        </tr>

        <?php while ($row = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['n_transport']); ?></td>
                <td><?php echo htmlspecialchars($row['nom_animal']); ?></td>
                <td><?php echo htmlspecialchars($row['zoo_depart']); ?></td>
                <td><?php echo htmlspecialchars($row['zoo_arrivee']); ?></td>
                <td><?php echo htmlspecialchars($row['transporteur']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_depart']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_arrivee_prevue']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_arrivee_reelle']); ?></td>
                <td><?php echo htmlspecialchars($row['statut_transport']); ?></td>
                <td><?php echo htmlspecialchars($row['commentaire']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
