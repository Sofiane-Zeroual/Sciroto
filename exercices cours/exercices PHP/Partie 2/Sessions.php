<?php
// Toujours en haut de la page, avant tout affichage
session_start();

// Exemple : stocker une donnée côté serveur (ex. compteur de visites ou prénom)
$_SESSION["prenom"] = $_SESSION["prenom"] ?? "Alice";
$_SESSION["visites"] = ($_SESSION["visites"] ?? 0) + 1;

echo "Bonjour " . htmlspecialchars($_SESSION["prenom"], ENT_QUOTES, "UTF-8") . "<br>";
echo "Nombre de visites (session) : " . (int) $_SESSION["visites"];

// À utiliser lors d'une connexion (après vérification du mot de passe) :
// session_regenerate_id(true);
// $_SESSION["user_id"] = $user["id"];

// Pour déconnecter / vider la session :
// $_SESSION = [];
// session_destroy();