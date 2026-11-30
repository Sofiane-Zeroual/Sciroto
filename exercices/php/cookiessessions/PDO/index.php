<?php

try {
    $pdo = new PDO('mysql:host=localhost;dbname=cours;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT id, nom, email FROM users");
    $stmt->execute();
    $tous = $stmt->fetchAll();

} catch (PDOException $e) {
    exit("Erreur : " . $e->getMessage());
}

?>

<html>

<head>
    <title>PDO Example</title>
</head>

<body>

    <h1>PDO Example</h1>

    <h2>Tous les UTILISATEURS</h2>

    <?php

    foreach ($tous as $user) {
        echo "ID: " . $user['id'] . " - Nom: " . htmlspecialchars($user['nom']) . " - Email: " . htmlspecialchars($user['email']) . "<br>";
    }

    ?>

</body>

</html>