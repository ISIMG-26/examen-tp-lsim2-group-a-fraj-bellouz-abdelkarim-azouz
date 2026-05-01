<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$dbname = "commerce_telephone";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>