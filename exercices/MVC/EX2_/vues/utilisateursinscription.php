<?php require __DIR__ . "/entete.php"; ?>

<h1>Inscription</h1>

<form action="index.php?cible=utilisateurs&fonction=save" method="post">
    Nom : <input type="text" name="nom" required>
    <br><br>
    Prénom : <input type="text" name="prenom" required>
    <br><br>
    Email : <input type="email" name="email" required>
    <br><br>
    <input type="submit" value="Inscrire">
</form>

<?php require __DIR__ . "/pied.php"; ?>