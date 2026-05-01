<?php
include("config.php");
session_start();

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // requête SQL
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){
        $_SESSION['user'] = $email;
        header("Location: produits.php");
        exit();
    } else {
        $error = "❌ Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🔐 Connexion Client</h2>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="login">Se connecter</button>

</form>

<p style="color:red;">
    <?php echo $error; ?>
</p>

</body>
</html>