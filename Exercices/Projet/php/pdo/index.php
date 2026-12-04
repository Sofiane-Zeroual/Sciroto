<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];

    $sql = "INSERT INTO users (nom, email)
            VALUES (:nom, :email)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nom" => $nom,
        ":email" => $email
    ]);
}
?>

<?php include "header.php"; ?>

<h2>Inscription</h2>

<form method="POST">

    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required>

    <br><br>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

    <br><br>

    <button type="submit">S'inscrire</button>

</form>

<h2>Liste des utilisateurs</h2>

<?php

$users = $pdo->query("SELECT * FROM users");

while ($user = $users->fetch(PDO::FETCH_ASSOC)) {

    echo "<p>";
    echo $user["id"] . " - ";
    echo htmlspecialchars($user["nom"]) . " - ";
    echo htmlspecialchars($user["email"]);
    echo "</p>";
}
?>



<?php include "footer.php"; ?>