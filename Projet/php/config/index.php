<?php 
include_once "header.php"
?>

<main>

<?php
$config = require __DIR__ . "/config.php";
echo $config["db"];
echo $config["site_name"];
?>


</main>

<?php
include_once "footer.php"
?>