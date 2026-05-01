<?php
$conn = new mysqli("127.0.0.1", "root", "", "commerce_telephone");

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>