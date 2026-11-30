
<?php
session_start();

if (!isset($_SESSION['visites']))
{
    $_SESSION['visites'] = 0;
}
else
{
    $_SESSION['visites']++;
}

$theme = $_COOKIE['theme'] ?? 'clair';

$fond = ($theme === 'sombre') ? '#333' : '#fff';
$texte = ($theme === 'sombre') ? '#fff' : '#000';
?>

<html>
<head>
    <title>Session</title>
</head>

<body style="background-color: <?php echo $fond; ?>;
             color: <?php echo $texte; ?>;">

    <h1>Session</h1>

    <p>Nombre de visites : <?php echo $_SESSION['visites']; ?></p>

    <p><a href="index 1.php">Recharger la page</a></p>

    <p><a href="logout.php">Se déconnecter</a></p>

    <p>
        <a href="theme.php?choix=clair">Thème clair</a>
        |
        <a href="theme.php?choix=sombre">Thème sombre</a>
    </p>

</body>
</html>
