<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Espace transporteur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
include("connexion.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "transporteur") {
    header("Location: login.php");
    exit();
}

$id_transporteur = $_SESSION['id_utilisateur'];

$sql = "
SELECT transport.n_transport,
       animal.nom AS nom_animal,
       depart.nom AS zoo_depart,
       arrivee.nom AS zoo_arrivee,
       transport.jour_depart,
       transport.jour_arrivee_prevue,
       transport.jour_arrivee_reelle,
       transport.statut_transport,
       transport.commentaire
FROM transport, animal, zoo AS depart, zoo AS arrivee
WHERE transport.n_animal = animal.n_animal
AND transport.lieu_depart = depart.n_zoo
AND transport.lieu_arrivee = arrivee.n_zoo
AND transport.id_transporteur = '$id_transporteur'
ORDER BY transport.n_transport
";

$result = mysqli_query($con, $sql);
?>

<div class="container">
    <h1>ZOOFRANCE - Espace transporteur</h1>

    <div class="admin-profile">
        <span>Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']); ?></span>
    </div>

    <h2>Liste des transports attribués</h2>

    <table>
        <tr>
            <th>N°</th>
            <th>Animal</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Date départ</th>
            <th>Arrivée prévue</th>
            <th>Arrivée réelle</th>
            <th>Statut</th>
            <th>Commentaire</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['n_transport']); ?></td>
                <td><?php echo htmlspecialchars($row['nom_animal']); ?></td>
                <td><?php echo htmlspecialchars($row['zoo_depart']); ?></td>
                <td><?php echo htmlspecialchars($row['zoo_arrivee']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_depart']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_arrivee_prevue']); ?></td>
                <td><?php echo htmlspecialchars($row['jour_arrivee_reelle']); ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($row['statut_transport']); ?></strong>
                </td>
                <td>
                    <small><?php echo htmlspecialchars($row['commentaire']); ?></small>
                </td>
                <td>
                    <a href="modifier_statut_transport.php?n_transport=<?php echo htmlspecialchars($row['n_transport']); ?>">Statut</a>
                    <a href="signaler_probleme.php?n_transport=<?php echo htmlspecialchars($row['n_transport']); ?>">Signaler</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="logout.php" class="logout">Déconnexion</a></p>
</div>

</body>
</html>
