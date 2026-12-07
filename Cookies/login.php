<?php
session_start();

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mdp"] ?? "";

    if ($email === "elia@example.com" && $mdp === "1234") {
        session_regenerate_id(true);
        $_SESSION["user_id"] = 1;
        $_SESSION["email"] = $email;

        header("Location: index.php");
        exit;
    } else {
        $erreur = "Identifiants incorrects";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>
    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label for="email">E-mail :</label>
        <input type="email" id="email" name="email" required>

        <label for="mdp">Mot de passe :</label>
        <input type="password" id="mdp" name="mdp" required>

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>