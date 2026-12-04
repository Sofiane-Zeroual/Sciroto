<?php
function updateUser($db, $nom, $prenom, $id) {
    $reponse = $db->prepare("update users set nom=?, prenom=? where id=?");
    $reponse->execute(array($nom, $prenom, $id));
    return $reponse;
}
function insertUser($db, $nom, $prenom) {
    $reponse = $db->prepare("INSERT INTO users (nom, prenom) VALUES (?, ?)");
    $reponse->execute(array($nom, $prenom));
    return $reponse;
}
function selectUsers($db, $id) {
    $reponse = $db->prepare("SELECT * FROM users WHERE id=?");
    $reponse->execute(array($id));
    return $reponse;
}
function selectAllUsers($db) {
    $reponse = $db->prepare("SELECT * FROM users");
    $reponse->execute();
    return $reponse;
}

