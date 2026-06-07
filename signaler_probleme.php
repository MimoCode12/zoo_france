<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Signaler un problème</title>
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

$message = "";

$n_transport = mysqli_real_escape_string($con, $_GET['n_transport']);
$id_transporteur = $_SESSION['id_utilisateur'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['commentaire'])) {

        $commentaire = mysqli_real_escape_string($con, $_POST['commentaire']);

        $sql_update = "UPDATE transport
                       SET statut_transport = 'probleme_signale',
                           commentaire = '$commentaire'
                       WHERE n_transport = '$n_transport'
                       AND id_transporteur = '$id_transporteur'";

        if (!mysqli_query($con, $sql_update)) {
            $message = "Erreur : " . mysqli_error($con);
        } else {
            $message = "Problème signalé avec succès.";
        }

    } else {
        $message = "Veuillez écrire un commentaire.";
    }
}

$sql = "
SELECT transport.n_transport,
       animal.nom AS nom_animal,
       depart.nom AS zoo_depart,
       arrivee.nom AS zoo_arrivee,
       transport.statut_transport,
       transport.commentaire
FROM transport, animal, zoo AS depart, zoo AS arrivee
WHERE transport.n_animal = animal.n_animal
AND transport.lieu_depart = depart.n_zoo
AND transport.lieu_arrivee = arrivee.n_zoo
AND transport.n_transport = '$n_transport'
AND transport.id_transporteur = '$id_transporteur'
";

$result = mysqli_query($con, $sql);
$transport = mysqli_fetch_array($result);
?>

<div class="container">
    <h1>Signaler un problème</h1>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (!$transport): ?>
        <p class="message">Transport introuvable ou non autorisé.</p>
        <p><a href="transporteur.php">Retour</a></p>
    <?php else: ?>

        <h2>Transport n°<?php echo htmlspecialchars($transport['n_transport']); ?></h2>

        <div class="message" style="text-align: left; padding-left: 20px; margin-bottom: 25px;">
            <p><strong>Animal :</strong> <?php echo htmlspecialchars($transport['nom_animal']); ?></p>
            <p><strong>Départ :</strong> <?php echo htmlspecialchars($transport['zoo_depart']); ?></p>
            <p><strong>Arrivée :</strong> <?php echo htmlspecialchars($transport['zoo_arrivee']); ?></p>
            <p><strong>Statut actuel :</strong> <?php echo htmlspecialchars($transport['statut_transport']); ?></p>
            <p><strong>Commentaire actuel :</strong> <?php echo htmlspecialchars($transport['commentaire'] ?? 'Aucun commentaire'); ?></p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?n_transport=' . $n_transport; ?>">

            <div>
                <label>Décrire le problème :</label>
                <textarea name="commentaire" rows="5" required><?php echo htmlspecialchars($transport['commentaire']); ?></textarea>
            </div>

            <input type="submit" value="Signaler le problème">

        </form>

        <p><a href="transporteur.php">Retour à mes transports</a></p>

    <?php endif; ?>
</div>

</body>
</html>
