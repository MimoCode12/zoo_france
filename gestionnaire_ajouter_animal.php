<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un animal</title>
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

    if (!empty($_POST['nom']) && !empty($_POST['age']) && !empty($_POST['sexe']) && !empty($_POST['statut']) && !empty($_POST['date_arrivee']) && !empty($_POST['n_espece'])) {

        $nom          = mysqli_real_escape_string($con, $_POST['nom']);
        $age          = mysqli_real_escape_string($con, $_POST['age']);
        $sexe         = mysqli_real_escape_string($con, $_POST['sexe']);
        $statut       = mysqli_real_escape_string($con, $_POST['statut']);
        $date_arrivee = mysqli_real_escape_string($con, $_POST['date_arrivee']);
        $n_espece     = mysqli_real_escape_string($con, $_POST['n_espece']);

        $sql = "INSERT INTO animal (nom, age, sexe, statut, date_arrivee, n_espece, n_zoo)
                VALUES ('$nom', '$age', '$sexe', '$statut', '$date_arrivee', '$n_espece', '$n_zoo')";

        if (!mysqli_query($con, $sql)) {
            $message = "Erreur : " . mysqli_error($con);
        } else {
            $message = "Animal ajouté avec succès dans votre zoo.";
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

$sql_especes = "SELECT * FROM espece ORDER BY nom_espece";
$result_especes = mysqli_query($con, $sql_especes);

$sql_zoo = "SELECT * FROM zoo WHERE n_zoo = '$n_zoo'";
$result_zoo = mysqli_query($con, $sql_zoo);
$zoo = mysqli_fetch_array($result_zoo);
?>

<div class="container">
    <h1>Ajouter un animal dans mon zoo</h1>

    <div class="message" style="margin-bottom: 25px;">
        Zoo associé : <strong><?php echo htmlspecialchars($zoo['nom']); ?></strong>
    </div>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <div>
            <label>Nom de l'animal :</label>
            <input type="text" name="nom" required>
        </div>

        <div>
            <label>Âge :</label>
            <input type="number" name="age" required>
        </div>

        <div>
            <label>Sexe :</label>
            <select name="sexe">
                <option value="M">Mâle (M)</option>
                <option value="F">Femelle (F)</option>
            </select>
        </div>

        <div>
            <label>Statut :</label>
            <select name="statut">
                <option value="present">Présent</option>
                <option value="indisponible">Indisponible</option>
            </select>
        </div>

        <div>
            <label>Date d'arrivée :</label>
            <input type="date" name="date_arrivee" required>
        </div>

        <div>
            <label>Espèce :</label>
            <select name="n_espece">
                <?php while ($row = mysqli_fetch_array($result_especes)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_espece']); ?>">
                        <?php echo htmlspecialchars($row['nom_espece']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <input type="submit" value="Ajouter l'animal">

    </form>

    <p><a href="gestionnaire.php">Retour espace gestionnaire</a></p>
</div>

</body>
</html>
