<?php
session_start();

$_SESSION["visites"] = ($_SESSION["visites"] ?? 0) + 1;

$theme = $_COOKIE["theme"] ?? "clair";
if (!in_array($theme, ["clair", "sombre"], true)) {
    $theme = "clair";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sessions et Cookies</title>
    <style>
        body {
            background-color: <?= $theme === "sombre" ? "#1e293b" : "#f8fafc" ?>;
            color: <?= $theme === "sombre" ? "#f8fafc" : "#1e293b" ?>;
        }
        a {
            color: <?= $theme === "sombre" ? "#93c5fd" : "#2563eb" ?>;
        }
    </style>
</head>
<body>
    <p>Pages visitées : <?= $_SESSION["visites"] ?></p>
    <p>Thème : <?= htmlspecialchars($theme, ENT_QUOTES, "UTF-8") ?></p>

    <a href="theme.php?choix=clair">Thème clair</a>
    <a href="theme.php?choix=sombre">Thème sombre</a>
    <a href="logout.php">Se déconnecter</a>
</body>
</html>