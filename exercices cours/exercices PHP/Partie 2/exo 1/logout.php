
<?php
session_start();

$_SESSION = [];
session_destroy();
header('location=index 1.php');
exit;
}

