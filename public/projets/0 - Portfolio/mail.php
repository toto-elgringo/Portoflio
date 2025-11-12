<?php 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = htmlspecialchars(trim(($_POST["name"])));
    $email = htmlspecialchars(trim(($_POST["email"])));
    $objet = htmlspecialchars(trim(($_POST["objet"])));
    $message = htmlspecialchars(trim(($_POST["message"])));

    $retour =  mail("totoandre2507@gmail.com", $objet, "From: " . $name . "\r\n" . "\r\n" . $message, $email); 

    header ("Location: index.php");
    exit;
    
}



?>