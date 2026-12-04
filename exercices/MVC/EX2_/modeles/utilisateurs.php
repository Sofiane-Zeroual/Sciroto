<?php
require_once __DIR__ . "/connexion.php";

function listeUtilisateurs() {
    return connexion()->query("SELECT * FROM utilisateurs")->fetchAll();
}

function insertUser($nom, $prenom, $email) {
    $stmt = connexion()->prepare("INSERT INTO utilisateurs (nom, prenom, email) VALUES (?, ?, ?)");
    $stmt->execute(array($nom, $prenom, $email));
}