<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Recherche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start(); // Inclus pour la cohérence des sessions
include("connexion.php");

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['mot'])) {

        $mot = mysqli_real_escape_string($con, $_POST['mot']);

        $sql = "
        SELECT DISTINCT zoo.n_zoo, zoo.nom, zoo.ville, zoo.code_postal, zoo.adresse
        FROM zoo, animal, espece
        WHERE animal.n_zoo = zoo.n_zoo
        AND animal.n_espece = espece.n_espece
        AND (
            zoo.ville LIKE '%$mot%'
            OR animal.nom LIKE '%$mot%'
            OR espece.nom_espece LIKE '%$mot%'
        )
        ";

        $result = mysqli_query($con, $sql);
    }
}
?>

<div class="container">
    <h1>Rechercher</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div>
            <label>Animal, espèce ou ville :</label>
            <input type="text" name="mot" placeholder="Entrez votre recherche ici..." required>
        </div>
        <input type="submit" value="Rechercher">
    </form>

    <?php if ($result !== ""): ?>
        <h2>Résultat de la recherche</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <tr>
                    <th>Zoo</th>
                    <th>Ville</th>
                    <th>Code postal</th>
                    <th>Adresse</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = mysqli_fetch_array($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nom']); ?></td>
                        <td><?php echo htmlspecialchars($row['ville']); ?></td>
                        <td><?php echo htmlspecialchars($row['code_postal']); ?></td>
                        <td><?php echo htmlspecialchars($row['adresse']); ?></td>
                        <td>
                            <a href="fiche_zoo.php?n_zoo=<?php echo htmlspecialchars($row['n_zoo']); ?>">Voir la fiche</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="message">Aucun résultat trouvé pour votre recherche.</p>
        <?php endif; ?>

    <?php endif; ?>

    <p><a href="index.php">Retour à l'accueil</a></p>
</div>

</body>
</html>
