<?php
include("config.php");
session_start();

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['email'] = $row['email'];

        header("Location: produits.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Connexion</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>
    <button name="login">Login</button>
</form>

<p style="color:red;"><?php echo $error; ?></p>

<a href="register.php">Créer un compte</a>
<a href="index.php"><button class="home-btn">🏠 Accueil</button></a>

</body>
</html>