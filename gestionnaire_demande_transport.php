<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demander un transport</title>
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

$message = "";
$n_zoo = $_SESSION['n_zoo'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['n_animal']) && !empty($_POST['lieu_arrivee']) && !empty($_POST['id_transporteur']) && !empty($_POST['jour_depart']) && !empty($_POST['jour_arrivee_prevue'])) {

        $n_animal            = mysqli_real_escape_string($con, $_POST['n_animal']);
        $lieu_arrivee        = mysqli_real_escape_string($con, $_POST['lieu_arrivee']);
        $id_transporteur     = mysqli_real_escape_string($con, $_POST['id_transporteur']);
        $jour_depart         = mysqli_real_escape_string($con, $_POST['jour_depart']);
        $jour_arrivee_prevue = mysqli_real_escape_string($con, $_POST['jour_arrivee_prevue']);
        $commentaire         = mysqli_real_escape_string($con, $_POST['commentaire']);

        $sql_verif = "SELECT * FROM animal
                      WHERE n_animal = '$n_animal'
                      AND n_zoo = '$n_zoo'";

        $result_verif = mysqli_query($con, $sql_verif);

        if (mysqli_num_rows($result_verif) > 0) {

            $sql_insert = "INSERT INTO transport
            (n_animal, lieu_depart, lieu_arrivee, id_transporteur, jour_depart, jour_arrivee_prevue, jour_arrivee_reelle, statut_transport, commentaire)
            VALUES
            ('$n_animal', '$n_zoo', '$lieu_arrivee', '$id_transporteur', '$jour_depart', '$jour_arrivee_prevue', NULL, 'prevu', '$commentaire')";

            if (!mysqli_query($con, $sql_insert)) {
                $message = "Erreur : " . mysqli_error($con);
            } else {
                $sql_update = "UPDATE animal
                               SET statut = 'en_transit'
                               WHERE n_animal = '$n_animal'";

                mysqli_query($con, $sql_update);

                $message = "Demande de transport enregistrée avec succès.";
            }

        } else {
            $message = "Erreur : cet animal n'appartient pas à votre zoo.";
        }

    } else {
        $message = "Veuillez remplir les champs obligatoires.";
    }
}

$sql_animaux = "
SELECT animal.n_animal, animal.nom, espece.nom_espece
FROM animal, espece
WHERE animal.n_espece = espece.n_espece
AND animal.n_zoo = '$n_zoo'
AND animal.statut = 'present'
ORDER BY animal.nom
";
$result_animaux = mysqli_query($con, $sql_animaux);

$sql_zoos = "
SELECT *
FROM zoo
WHERE n_zoo <> '$n_zoo'
ORDER BY nom
";
$result_zoos = mysqli_query($con, $sql_zoos);

$sql_transporteurs = "
SELECT *
FROM utilisateur
WHERE role = 'transporteur'
AND actif = 1
ORDER BY nom
";
$result_transporteurs = mysqli_query($con, $sql_transporteurs);

$sql_zoo = "SELECT * FROM zoo WHERE n_zoo = '$n_zoo'";
$result_zoo = mysqli_query($con, $sql_zoo);
$zoo = mysqli_fetch_array($result_zoo);
?>

<div class="container">
    <h1>Demander un transport</h1>

    <div class="message" style="margin-bottom: 25px;">
        Zoo de départ : <strong><?php echo htmlspecialchars($zoo['nom']); ?></strong>
    </div>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <div>
            <label>Animal à transporter :</label>
            <select name="n_animal" required>
                <?php while ($row = mysqli_fetch_array($result_animaux)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_animal']); ?>">
                        <?php echo htmlspecialchars($row['nom'] . " - " . $row['nom_espece']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label>Zoo d'arrivée :</label>
            <select name="lieu_arrivee" required>
                <?php while ($row = mysqli_fetch_array($result_zoos)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_zoo']); ?>">
                        <?php echo htmlspecialchars($row['nom'] . " - " . $row['ville']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label>Transporteur :</label>
            <select name="id_transporteur" required>
                <?php while ($row = mysqli_fetch_array($result_transporteurs)): ?>
                    <option value="<?php echo htmlspecialchars($row['id_utilisateur']); ?>">
                        <?php echo htmlspecialchars($row['prenom'] . " " . $row['nom'] . " (" . $row['login'] . ")"); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label>Date de départ :</label>
            <input type="date" name="jour_depart" required>
        </div>

        <div>
            <label>Date d'arrivée prévue :</label>
            <input type="date" name="jour_arrivee_prevue" required>
        </div>

        <div>
            <label>Commentaire :</label>
            <textarea name="commentaire" rows="4"></textarea>
        </div>

        <input type="submit" value="Demander le transport">

    </form>

    <p><a href="gestionnaire.php">Retour espace gestionnaire</a></p>
</div>

</body>
</html>
