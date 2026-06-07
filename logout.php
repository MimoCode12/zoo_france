<?php
session_start();

// On vide le tableau de session
$_SESSION = array();

// On détruit la session
session_destroy();

header("Location: index.php");
exit();
?>
