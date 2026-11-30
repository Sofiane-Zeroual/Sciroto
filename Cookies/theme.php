<?php
$choix = $_GET["choix"] ?? "clair";

if (in_array($choix, ["clair", "sombre"], true)) {
    setcookie("theme", $choix, [
        "expires"  => time() + 3600 * 24 * 30,
        "path"     => "/",
        "secure"   => isset($_SERVER["HTTPS"]),
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

header("Location: index.php");
exit;