<?php require __DIR__ . "/entete.php"; ?>

<h1>Formulaire d'inscription</h1>

<form action="index.php?cible=inscription" method="post">

    <p>
        Nom :
        <input type="text" name="nom" required>
    </p>

    <p>
        Prénom :
        <input type="text" name="prenom" required>
    </p>

    <p>
        Email :
        <input type="email" name="email" required>
    </p>

    <input type="submit" value="S'inscrire">

</form>

<?php require __DIR__ . "/pied.php"; ?>