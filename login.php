<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
session_start();
include("connexion.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST["login"]) && !empty($_POST["mot_de_passe"])) {

        $login = mysqli_real_escape_string($con, $_POST["login"]);
        $mot_de_passe = mysqli_real_escape_string($con, $_POST["mot_de_passe"]);

        $sql = "SELECT * FROM utilisateur 
                WHERE login = '$login' 
                AND mot_de_passe = '$mot_de_passe' 
                AND actif = 1";

        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {

            $data = mysqli_fetch_array($result);

            $_SESSION["id_utilisateur"] = $data["id_utilisateur"];
            $_SESSION["nom"]            = $data["nom"];
            $_SESSION["prenom"]         = $data["prenom"];
            $_SESSION["role"]           = $data["role"];
            $_SESSION["n_zoo"]          = $data["n_zoo"];

            if ($data["role"] == "administrateur") {
                header("Location: admin.php");
                exit();
            }

            if ($data["role"] == "gestionnaire") {
                header("Location: gestionnaire.php");
                exit();
            }

            if ($data["role"] == "transporteur") {
                header("Location: transporteur.php");
                exit();
            }

        } else {
            $message = "Login ou mot de passe incorrect.";
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<div class="container">
    <h1>Connexion à l'espace utilisateur</h1>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <div>
            <label><strong>Login :</strong></label>
            <input type="text" name="login" required>
        </div>

        <div>
            <label><strong>Mot de passe :</strong></label>
            <input type="password" name="mot_de_passe" required>
        </div>

        <input type="submit" value="Se connecter">

    </form>

    <p><a href="index.php">Continuer en visiteur</a></p>
</div>

</body>
</html>
