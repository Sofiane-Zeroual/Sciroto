<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/usersutilisateurs.php";

$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $utilisateurs = listeUsers();
        $titre = "Liste des utilisateurs";
        require __DIR__ . "/../vues/liste.php";
        break;

    case "detail":
        $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $user = $id === false ? false : userParId($id);

        if ($user === false) {
            http_response_code(404);
            $titre = "Utilisateur introuvable";
            $message = "Cet utilisateur n'existe pas.";
            require __DIR__ . "/../vues/erreur.php";
            break;
        }

        $titre = $user["nom"];
        require __DIR__ . "/../vues/details.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}