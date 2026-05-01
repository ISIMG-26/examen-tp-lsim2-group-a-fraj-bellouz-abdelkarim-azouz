<?php
include("config.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['product_id'])){
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];

    $sql = "INSERT INTO orders(user_id, product_id)
            VALUES('$user_id','$product_id')";

    if($conn->query($sql)){
        echo "Achat réussi <br><a href='produits.php'>Retour</a>";
    } else {
        echo "Erreur";
    }
    <a href="index.php"><button class="home-btn">🏠 Accueil</button></a>
}
?>