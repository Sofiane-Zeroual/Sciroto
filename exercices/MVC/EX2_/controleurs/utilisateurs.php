<?php
require_once __DIR__ . "/../modeles/utilisateurs.php";

$fonction = $_GET["fonction"] ?? "liste";

if ($fonction == "liste") {
    $utilisateurs = listeUtilisateurs();
    $titre = "Liste des utilisateurs";
    require __DIR__ . "/../vues/utilisateursliste.php";
}

elseif ($fonction == "inscription") {
    $titre = "Inscription";
    require __DIR__ . "/../vues/utilisateursinscription.php";
}

elseif ($fonction == "save") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nom != "" && $prenom != "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        insertUser($nom, $prenom, $email);
        header("Location: index.php?cible=utilisateurs&fonction=liste");
        exit;
    } else {
        $titre = "Erreur";
        $message = "Veuillez vérifier les champs.";
        require __DIR__ . "/../vues/erreur.php";
    }
}