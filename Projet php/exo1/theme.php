<?php
$choix = $_GET['choix'] ?? 'clair'; 
if ($choix !== 'clair' && $choix !== 'sombre') {
    $choix = 'clair';
}

setcookie("theme", $choix, [
"expires" => time() + 3600 * 24 * 30, // 30 jours
"path" => "/",
"secure" => false, // uniquement en HTTPS
"httponly" => true, // inaccessible en JavaScript
"samesite" => "Lax"
]);
header('Location: index.php');
exit;
?>