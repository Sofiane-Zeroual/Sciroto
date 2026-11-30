// login.php (après vérification du mot de passe)
session_start();
session_regenerate_id(true);
$_SESSION["user_id"] = $user["id"];