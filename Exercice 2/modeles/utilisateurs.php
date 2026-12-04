<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeUsers(): array
{
    return connexion()->query("SELECT id, nom, prenom, email, role FROM users ORDER BY nom")->fetchAll();
}

function userParId(int $id): array|false
{
    $stmt = connexion()->prepare("SELECT id, nom, prenom, email, role FROM users WHERE id = :id");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch();
}

function ajouterUtilisateur(string $nom, string $prenom, string $email): void
{
    $stmt = connexion()->prepare(
        "INSERT INTO users (nom, prenom, email, role)
        VALUES (:nom, :prenom, :email, 'user')"
    );

    $stmt->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email
    ]);
}