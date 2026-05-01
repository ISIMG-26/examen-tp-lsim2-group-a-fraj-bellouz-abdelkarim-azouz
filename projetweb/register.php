<?php
include("config.php");

$msg = "";

if(isset($_POST['register'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(email,password) VALUES('$email','$password')";

    if($conn->query($sql)){
        $msg = "Compte créé";
    } else {
        $msg = "Erreur (email déjà utilisé)";
    }
}
?>

<h2>Inscription</h2>

<form method="POST">
    <input type="email" name="email" required><br><br>
    <input type="password" name="password" required><br><br>
    <button name="register">S'inscrire</button>
</form>
<a href="index.php"><button class="home-btn">🏠 Accueil</button></a>

<p><?php echo $msg; ?></p>