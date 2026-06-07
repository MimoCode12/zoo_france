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

if (!isset($_SESSION['role']) || $_SESSION['role'] != "administrateur") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['nom']) && !empty($_POST['age']) && !empty($_POST['sexe']) && !empty($_POST['statut']) && !empty($_POST['date_arrivee']) && !empty($_POST['n_espece']) && !empty($_POST['n_zoo'])) {

        $nom          = mysqli_real_escape_string($con, $_POST['nom']);
        $age          = mysqli_real_escape_string($con, $_POST['age']);
        $sexe         = mysqli_real_escape_string($con, $_POST['sexe']);
        $statut       = mysqli_real_escape_string($con, $_POST['statut']);
        $date_arrivee = mysqli_real_escape_string($con, $_POST['date_arrivee']);
        $n_espece     = mysqli_real_escape_string($con, $_POST['n_espece']);
        $n_zoo        = mysqli_real_escape_string($con, $_POST['n_zoo']);

        $sql = "INSERT INTO animal (nom, age, sexe, statut, date_arrivee, n_espece, n_zoo)
                VALUES ('$nom', '$age', '$sexe', '$statut', '$date_arrivee', '$n_espece', '$n_zoo')";

        if (!mysqli_query($con, $sql)) {
            $message = "Erreur : " . mysqli_error($con);
        } else {
            $message = "Animal ajouté avec succès.";
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

$sql_especes = "SELECT * FROM espece ORDER BY nom_espece";
$result_especes = mysqli_query($con, $sql_especes);

$sql_zoos = "SELECT * FROM zoo ORDER BY nom";
$result_zoos = mysqli_query($con, $sql_zoos);
?>

<div class="container">
    <h1>Ajouter un animal</h1>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <div>
            <label>Nom de l'animal :</label>
            <input type="text" name="nom" required>
        </div>

        <div>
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
        </div>

        <div>
            <div>
                <label>Statut :</label>
                <select name="statut">
                    <option value="present">Présent</option>
                    <option value="en_transit">En transit</option>
                    <option value="arrive">Arrivé</option>
                    <option value="indisponible">Indisponible</option>
                    <option value="decede">Décédé</option>
                </select>
            </div>
            <div>
                <label>Date d'arrivée :</label>
                <input type="date" name="date_arrivee" required>
            </div>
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

        <div>
            <label>Zoo :</label>
            <select name="n_zoo">
                <?php while ($row = mysqli_fetch_array($result_zoos)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_zoo']); ?>">
                        <?php echo htmlspecialchars($row['nom']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <input type="submit" value="Ajouter l'animal">

    </form>

    <p><a href="admin_animaux.php">Retour à la gestion des animaux</a></p>
</div>

</body>
</html>
