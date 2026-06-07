<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Espace administrateur</title>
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

// Configuration de la photo selon le prénom de l'admin connecté
$nom_photo = "images/" . strtolower($_SESSION['prenom']) . ".jpeg";

// Sécurité : si la photo n'existe pas, on met un avatar par défaut
if (!file_exists($nom_photo)) {
    $nom_photo = "images/default.jpeg";
}
?>

<div class="container">
    <h1>ZOOFRANCE - Espace administrateur</h1>

    <div class="admin-profile">
        <span>Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']); ?></span>
        <img src="<?php echo $nom_photo; ?>" alt="Photo de profil">
    </div>

    <h2>Tableau de bord</h2>

    <div class="dashboard-grid">
        
        <div class="card card-green">
            <div class="card-number">
                <?php 
                    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM zoo");
                    $data = mysqli_fetch_array($res);
                    echo $data['total'];
                ?>
            </div>
            <div class="card-label">Zoos</div>
        </div>

        <div class="card card-yellow">
            <div class="card-number">
                <?php 
                    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM espece");
                    $data = mysqli_fetch_array($res);
                    echo $data['total'];
                ?>
            </div>
            <div class="card-label">Espèces</div>
        </div>

        <div class="card card-blue">
            <div class="card-number">
                <?php 
                    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM animal");
                    $data = mysqli_fetch_array($res);
                    echo $data['total'];
                ?>
            </div>
            <div class="card-label">Animaux</div>
        </div>

        <div class="card card-orange">
            <div class="card-number">
                <?php 
                    $res = mysqli_query($con, "SELECT COUNT(*) AS total FROM transport");
                    $data = mysqli_fetch_array($res);
                    echo $data['total'];
                ?>
            </div>
            <div class="card-label">Transports</div>
        </div>

    </div>

    <h2>Actions rapides</h2>

    <ul class="actions-grid">
        <li><a href="admin_animaux.php">Gérer les animaux</a></li>
        <li><a href="admin_transports.php">Voir les transports</a></li>
        <li><a href="liste_zoos.php">Voir les zoos</a></li>
        <li><a href="logout.php" class="logout">Déconnexion</a></li>
    </ul>
</div>

</body>
</html>
