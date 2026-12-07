<?php
$config = require_once __DIR__ . "/config.php";
require_once __DIR__ . "/header.php";
?>

<h1>Accueil</h1>
<p>Base de données configurée : <?= htmlspecialchars($config["db"], ENT_QUOTES, "UTF-8") ?></p>

<?php
require_once __DIR__ . "/footer.php";
?>