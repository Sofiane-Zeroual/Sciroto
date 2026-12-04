<?php
function updateUser($db, $nom, $prenom, $id) {
    $reponse = $db->prepare("update users set nom=?, prenom=? where id=?");
    $reponse->execute(array($nom, $prenom, $id));
    return $reponse;
}

function insertUser($db, $nom, $prenom) {
    $reponse = $db->prepare("insert into users (nom,prenom) values (?,?)");
	$reponse->execute(array($_GET["nom"], $_GET["prenom"]));
    return $reponse;
}

function selectUser($db, $id) {
    $reponse = $db->prepare("select * from users where id=?");
	$reponse->execute(array($id));
    return $reponse;
}

function getAllUsers($db) {
    $reponse = $db->prepare("select * from users ");
	$reponse->execute();
    return $reponse;
}
?>