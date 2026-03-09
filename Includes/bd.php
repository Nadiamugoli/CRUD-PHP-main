<?php
try {
    $chaine = "mysql:host=localhost;dbname=ecole;charset=utf8";
    $username = "root";
    $password = "";
    $db = new PDO($chaine, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : ".$e->getMessage());
}
?>