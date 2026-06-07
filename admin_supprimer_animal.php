<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer un animal</title>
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

    if (isset($_POST['confirmer'])) {

        $sql_delete = "DELETE FROM animal WHERE n_animal = '$n_animal'";

        if (!mysqli_query($con, $sql_delete)) {
            $message = "Erreur lors de la suppression : " . mysqli_error($con);
        } else {
            header("Location: admin_animaux.php");
            exit();
        }
    }
}

$sql_animal = "
SELECT animal.n_animal,
       animal.nom,
       animal.age,
       animal.sexe,
       animal.statut,
       espece.nom_espece,
       zoo.nom AS nom_zoo
FROM animal, espece, zoo
WHERE animal.n_espece = espece.n_espece
AND animal.n_zoo = zoo.n_zoo
AND animal.n_animal = '$n_animal'
";

$result_animal = mysqli_query($con, $sql_animal);
$animal = mysqli_fetch_array($result_animal);
?>

<div class="container">
    <h1>Supprimer un animal</h1>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (!$animal): ?>
        <p class="message">Animal introuvable.</p>
        <p><a href="admin_animaux.php">Retour à la liste</a></p>
    <?php else: ?>
        
        <p>Voulez-vous vraiment supprimer définitivement cet animal ?</p>

        <div class="message" style="text-align: left; padding-left: 30px;">
            <p><strong>Nom :</strong> <?php echo htmlspecialchars($animal['nom']); ?></p>
            <p><strong>Espèce :</strong> <?php echo htmlspecialchars($animal['nom_espece']); ?></p>
            <p><strong>Âge :</strong> <?php echo htmlspecialchars($animal['age']); ?> ans</p>
            <p><strong>Sexe :</strong> <?php echo htmlspecialchars($animal['sexe']); ?></p>
            <p><strong>Zoo :</strong> <?php echo htmlspecialchars($animal['nom_zoo']); ?></p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($animal['statut']); ?></p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?n_animal=' . $n_animal; ?>">
            <input type="submit" name="confirmer" value="Oui, supprimer">
        </form>

        <p><a href="admin_animaux.php">Non, retourner à la liste</a></p>

    <?php endif; ?>
</div>

</body>
</html>
