<?php
try
{
    $pdo = new PDO('mysql:host=localhost;dbname=atelier_php', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e)
{
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<html>
<head>
    <title>PDO Example</title>
</head>
<body>
    <h1>PDO Example</h1>

    <?php
    $stmt = $pdo->prepare("SELECT id, nom, tel FROM user");
    $stmt->execute();
    $tous = $stmt->fetchAll();
    ?>

    <h2>Tous les UTILISATEURS</h2>

    <?php
    foreach ($tous as $user) {
        echo "ID: " . $user['id'] . " - Nom: " . $user['nom'] . " - Tel: " . $user['tel'] . "<br>";
}
    ?>

</body>
</html>