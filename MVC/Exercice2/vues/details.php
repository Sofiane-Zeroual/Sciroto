<?php require __DIR__ . "/entete.php"; ?>

<h1>Détail de l'utilisateur</h1>

<p>Nom : <?= htmlspecialchars($user["nom"]) ?></p>

<p>Prénom : <?= htmlspecialchars($user["prenom"]) ?></p>

<p>Email : <?= htmlspecialchars($user["email"] ?? "") ?></p>

<p>Rôle : <?= htmlspecialchars($user["role"] ?? "") ?></p>

<a href="index.php?cible=utilisateurs">
    Retour à la liste des utilisateurs
</a>

<?php require __DIR__ . "/pied.php"; ?>