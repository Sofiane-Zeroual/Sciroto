<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/utilisateurs.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nom !== "" && $prenom !== ""
        && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        ajouterUtilisateur($nom, $prenom, $email);

        header("Location: index.php?cible=utilisateurs");
        exit;
    }
}

$titre = "Inscription";
require __DIR__ . "/../vues/inscription.php";