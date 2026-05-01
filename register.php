<?php
include("config.php");

$message = "";

if(isset($_POST['register'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(email,password) VALUES('$email','$password')";

    if($conn->query($sql)){
        $message = "✅ Compte créé avec succès";
    } else {
        $message = "❌ Email déjà utilisé";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
</head>
<body>

<h2>Créer un compte</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>
    <button name="register">S'inscrire</button>
</form>

<p><?php echo $message; ?></p>

<a href="login.php">Déjà un compte ? Se connecter</a>
<p>Pas de compte ? <a href="register.php">Créer un compte</a></p>

</body>
</html>