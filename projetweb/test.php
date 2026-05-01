<?php
$conn = new mysqli("127.0.0.1", "root", "", "ecommerce");

if ($conn->connect_error) {
    die("Erreur connexion");
} else {
    echo "Connexion OK";
}
?>