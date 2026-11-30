<?php

session_start();

$_SESSION["prenom"] = $_SESSION["prenom"] ?? "Alice";
$_SESSION["visites"] = ($_SESSION["visites"] ?? 0) + 1;

echo "Bonjour " . htmlspecialchars($_SESSION["prenom"], ENT_QUOTES, "UTF-8") . "<br>";
echo "Nombre de visites (session) : " . (int) $_SESSION["visites"];

?>
