<!DOCTYPE HTML>
<html>
	<head>
		<title>Liste des utilisateurs</title>
	</head>
	<body>


<h1>Exemple simple de site en PHP</h1>


<?php
require_once("model/connexion.php");
require_once("model/functions.php");


if(isset($_GET["action"]) && $_GET["action"]=="save") {
	if(isset($_GET["id"]) &&  $_GET["id"]!=null) {
		$reponse = updateUser($db, $_GET["nom"], $_GET["prenom"], $_GET["id"]);
		
	} else {
		$reponse = insertUser($db, $_GET["nom"], $_GET["prenom"]);
		
	}
}


if(isset($_GET["action"]) && ($_GET["action"]=="ajouter" || $_GET["action"]=="modifier")) {
	$nom = "";
	$prenom = "";
	$id = "";
	
	if($_GET["action"]=="modifier") {
		$reponse = selectUser($db, $_GET["id"]);
		$user = $reponse->fetch();
		$nom = $user["nom"];
		$prenom = $user["prenom"];
		$id = $user["id"];
	}

	
	?>	
	
	<?php require_once("vues/edit.php"); ?>

<?php	
}
else { 
	$reponse = selectAllUsers($db);



?>

<?php require_once("vues/liste.php"); ?>

<?php } ?>	
	</body>
</html>


