<?php require __DIR__ . "/entete.php"; ?>

<h1>Liste des utilisateurs</h1>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Détail</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($utilisateurs as $user) { ?>
            <tr>
                <td><?= htmlspecialchars($user["nom"]) ?></td>
                <td><?= htmlspecialchars($user["prenom"]) ?></td>
                <td><?= htmlspecialchars($user["email"] ?? "") ?></td>
                <td><?= htmlspecialchars($user["role"] ?? "") ?></td>
                <td>
                    <a href="index.php?cible=utilisateurs&fonction=detail&id=<?= $user["id"] ?>">
                        Voir détail
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php require __DIR__ . "/pied.php"; ?>