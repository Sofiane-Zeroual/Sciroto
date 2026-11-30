<?php
try
{
    $pdo = new PDO('mysql:host=localhost;dbname=atelier_php', 'root', '');
}
catch (PDOException $e)
{
    echo "Error: " . $e->getMessage();
}