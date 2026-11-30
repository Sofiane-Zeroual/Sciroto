<?php
require_once __DIR__ . "/db.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nom === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Nom ou adresse e-mail invalide.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
        $stmt->execute([
            "nom"   => $nom,
            "email" => $email,
        ]);
    }
}

$utilisateurs = $pdo->query("SELECT id, nom, email FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice #3 - Utilisateurs</title>
</head>
<body>
    <h1>Inscription utilisateur</h1>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Nom : <input type="text" name="nom"></label><br>
        <label>E-mail : <input type="text" name="email"></label><br>
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des utilisateurs</h2>
    <ul>
        <?php foreach ($utilisateurs as $u): ?>
            <li>
                <?= htmlspecialchars($u["nom"], ENT_QUOTES, "UTF-8") ?> —
                <?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>