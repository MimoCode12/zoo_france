<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier un animal</title>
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
$n_animal = mysqli_real_escape_string($con, $_GET['n_animal']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['nom']) && !empty($_POST['age']) && !empty($_POST['sexe']) && !empty($_POST['statut']) && !empty($_POST['date_arrivee']) && !empty($_POST['n_espece']) && !empty($_POST['n_zoo'])) {

        $nom          = mysqli_real_escape_string($con, $_POST['nom']);
        $age          = mysqli_real_escape_string($con, $_POST['age']);
        $sexe         = mysqli_real_escape_string($con, $_POST['sexe']);
        $statut       = mysqli_real_escape_string($con, $_POST['statut']);
        $date_arrivee = mysqli_real_escape_string($con, $_POST['date_arrivee']);
        $n_espece     = mysqli_real_escape_string($con, $_POST['n_espece']);
        $n_zoo        = mysqli_real_escape_string($con, $_POST['n_zoo']);

        $sql_update = "UPDATE animal
                       SET nom = '$nom',
                           age = '$age',
                           sexe = '$sexe',
                           statut = '$statut',
                           date_arrivee = '$date_arrivee',
                           n_espece = '$n_espece',
                           n_zoo = '$n_zoo'
                       WHERE n_animal = '$n_animal'";

        if (!mysqli_query($con, $sql_update)) {
            $message = "Erreur : " . mysqli_error($con);
        } else {
            $message = "Animal modifié avec succès.";
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

$sql_animal = "SELECT * FROM animal WHERE n_animal = '$n_animal'";
$result_animal = mysqli_query($con, $sql_animal);
$animal = mysqli_fetch_array($result_animal);

$sql_especes = "SELECT * FROM espece ORDER BY nom_espece";
$result_especes = mysqli_query($con, $sql_especes);

$sql_zoos = "SELECT * FROM zoo ORDER BY nom";
$result_zoos = mysqli_query($con, $sql_zoos);
?>

<div class="container">
    <h1>Modifier un animal</h1>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?n_animal=' . $n_animal; ?>">

        <div>
            <label>Nom de l'animal :</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($animal['nom']); ?>" required>
        </div>

        <div>
            <div>
                <label>Âge :</label>
                <input type="number" name="age" value="<?php echo htmlspecialchars($animal['age']); ?>" required>
            </div>
            <div>
                <label>Sexe :</label>
                <select name="sexe">
                    <option value="M" <?php if ($animal['sexe'] == "M") echo "selected"; ?>>Mâle (M)</option>
                    <option value="F" <?php if ($animal['sexe'] == "F") echo "selected"; ?>>Femelle (F)</option>
                </select>
            </div>
        </div>

        <div>
            <div>
                <label>Statut :</label>
                <select name="statut">
                    <option value="present" <?php if ($animal['statut'] == "present") echo "selected"; ?>>Présent</option>
                    <option value="en_transit" <?php if ($animal['statut'] == "en_transit") echo "selected"; ?>>En transit</option>
                    <option value="arrive" <?php if ($animal['statut'] == "arrive") echo "selected"; ?>>Arrivé</option>
                    <option value="indisponible" <?php if ($animal['statut'] == "indisponible") echo "selected"; ?>>Indisponible</option>
                    <option value="decede" <?php if ($animal['statut'] == "decede") echo "selected"; ?>>Décédé</option>
                </select>
            </div>
            <div>
                <label>Date d'arrivée :</label>
                <input type="date" name="date_arrivee" value="<?php echo htmlspecialchars($animal['date_arrivee']); ?>" required>
            </div>
        </div>

        <div>
            <label>Espèce :</label>
            <select name="n_espece">
                <?php while ($row = mysqli_fetch_array($result_especes)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_espece']); ?>" <?php if ($row['n_espece'] == $animal['n_espece']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($row['nom_espece']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label>Zoo :</label>
            <select name="n_zoo">
                <?php while ($row = mysqli_fetch_array($result_zoos)): ?>
                    <option value="<?php echo htmlspecialchars($row['n_zoo']); ?>" <?php if ($row['n_zoo'] == $animal['n_zoo']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($row['nom']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <input type="submit" value="Modifier l'animal">

    </form>

    <p><a href="admin_animaux.php">Retour à la gestion des animaux</a></p>
</div>

</body>
</html>
