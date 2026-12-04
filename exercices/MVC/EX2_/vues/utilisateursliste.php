<?php require __DIR__ . "/entete.php"; ?>

<h1>Liste des utilisateurs</h1>

<ul>
    <?php foreach ($utilisateurs as $user): ?>
        <li>
            <?= htmlspecialchars($user["nom"]) ?>
            <?= htmlspecialchars($user["prenom"]) ?>
        </li>
    <?php endforeach; ?>
</ul>

<a href="index.php?cible=utilisateurs&fonction=inscription">
    Ajouter un utilisateur
</a>

<?php require __DIR__ . "/pied.php"; ?>