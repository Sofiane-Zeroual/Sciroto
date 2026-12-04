
<?php
session_start();

$_SESSION = [];
session_destroy();

header("Location: index 1.php");
exit();
?>
