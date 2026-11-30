<?php

$dsn = "mysql:host=localhost;dbname=cours;charset=utf8mb4";
$username = "root"; // à remplacer par un utilisateur dédié en pratique
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Exemple de requête préparée SELECT
    $email = "test@exemple.com";
    $stmt = $pdo->prepare("SELECT id, nom FROM users WHERE email = :email");
    $stmt->execute(["email" => $email]);
    $user = $stmt->fetch();

    // Exemple de requête préparée INSERT
    // $stmtInsert = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
    // $stmtInsert->execute(["nom" => "Nom", "email" => "email@exemple.com"]);
    // $nouvelId = $pdo->lastInsertId();

    echo "Connexion PDO réussie.";

} catch (PDOException $e) {
    error_log("Erreur SQL : " . $e->getMessage());
    exit("Une erreur est survenue, réessayez plus tard.");
}

?>