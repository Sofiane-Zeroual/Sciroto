<?php
session_start();

if (!isset($_SESSION["pages_visitees"])) {
    $_SESSION["pages_visitees"] = 1;
} 
else {
    $_SESSION["pages_visitees"]++;
}

$theme = $_COOKIE["theme"] ?? "clair";

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Session et Cookies</title>
</head>
<body>
    <h1>Exercice Session et Cookie</h1>
    <p>Nombre de pages visitées : <?php echo $_SESSION["pages_visitees"]; ?></p>
    <p><a href="index.php">Recharger la page</a></p>
    <p><a href="logout.php">Se déconnecter</a></p>
    
    <p>Thème actuel : <?php echo $theme; ?></p>

    <a href="theme.php?choix=clair">Thème clair</a> |
    <a href="theme.php?choix=sombre">Thème sombre</a>

</body>
</html>