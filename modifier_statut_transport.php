<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier le statut du transport</title>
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

    if (!empty($_POST['statut_transport'])) {

        $statut_transport = mysqli_real_escape_string($con, $_POST['statut_transport']);
        $jour_arrivee_reelle = mysqli_real_escape_string($con, $_POST['jour_arrivee_reelle']);

        if ($jour_arrivee_reelle == "") {
            $sql_update = "UPDATE transport
                           SET statut_transport = '$statut_transport',
                               jour_arrivee_reelle = NULL
                           WHERE n_transport = '$n_transport'
                           AND id_transporteur = '$id_transporteur'";
        } else {
            $sql_update = "UPDATE transport
                           SET statut_transport = '$statut_transport',
                               jour_arrivee_reelle = '$jour_arrivee_reelle'
                           WHERE n_transport = '$n_transport'
                           AND id_transporteur = '$id_transporteur'";
        }

        if (!mysqli_query($con, $sql_update)) {
            $message = "Erreur : " . mysqli_error($con);
        } else {

            if ($statut_transport == "termine") {

                $sql_infos = "SELECT n_animal, lieu_arrivee
                              FROM transport
                              WHERE n_transport = '$n_transport'
                              AND id_transporteur = '$id_transporteur'";

                $result_infos = mysqli_query($con, $sql_infos);
                $infos = mysqli_fetch_array($result_infos);

                if ($infos) {
                    $n_animal = $infos['n_animal'];
                    $nouveau_zoo = $infos['lieu_arrivee'];

                    $sql_update_animal = "UPDATE animal
                                          SET n_zoo = '$nouveau_zoo',
                                              statut = 'arrive'
                                          WHERE n_animal = '$n_animal'";

                    mysqli_query($con, $sql_update_animal);
                }
            }

            $message = "Statut du transport modifié avec succès.";
        }

    } else {
        $message = "Veuillez choisir un statut.";
    }
}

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
AND transport.n_transport = '$n_transport'
AND transport.id_transporteur = '$id_transporteur'
";

$result = mysqli_query($con, $sql);
$transport = mysqli_fetch_array($result);
?>

<div class="container">
    <h1>Modifier le statut du transport</h1>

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
            <p><strong>Date départ :</strong> <?php echo htmlspecialchars($transport['jour_depart']); ?></p>
            <p><strong>Date arrivée prévue :</strong> <?php echo htmlspecialchars($transport['jour_arrivee_prevue']); ?></p>
            <p><strong>Date arrivée réelle :</strong> <?php echo htmlspecialchars($transport['jour_arrivee_reelle'] ?? 'Non renseignée'); ?></p>
            <p><strong>Statut actuel :</strong> <?php echo htmlspecialchars($transport['statut_transport']); ?></p>
            <p><strong>Commentaire :</strong> <?php echo htmlspecialchars($transport['commentaire']); ?></p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?n_transport=' . $n_transport; ?>">

            <div>
                <label>Nouveau statut :</label>
                <select name="statut_transport">
                    <option value="prevu" <?php if($transport['statut_transport'] == 'prevu') echo 'selected'; ?>>Prévu</option>
                    <option value="en_cours" <?php if($transport['statut_transport'] == 'en_cours') echo 'selected'; ?>>En cours</option>
                    <option value="termine" <?php if($transport['statut_transport'] == 'termine') echo 'selected'; ?>>Terminé</option>
                    <option value="annule" <?php if($transport['statut_transport'] == 'annule') echo 'selected'; ?>>Annulé</option>
                    <option value="probleme_signale" <?php if($transport['statut_transport'] == 'probleme_signale') echo 'selected'; ?>>Problème signalé</option>
                </select>
            </div>

            <div>
                <label>Date réelle d'arrivée :</label>
                <input type="date" name="jour_arrivee_reelle" value="<?php echo htmlspecialchars($transport['jour_arrivee_reelle']); ?>">
            </div>

            <input type="submit" value="Modifier le statut">

        </form>

        <p><a href="transporteur.php">Retour à mes transports</a></p>

    <?php endif; ?>
</div>

</body>
</html>
