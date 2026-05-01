<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Commerce Téléphone</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>📱 Commerce Téléphone</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="produits.php">Téléphones</a>

        <?php if(isset($_SESSION['user_id'])){ ?>
            <a href="orders.php">Mes achats</a>
            <a href="logout.php">Déconnexion</a>
        <?php } else { ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        <?php } ?>
    </nav>
</header>

<section style="padding:40px; text-align:center;">
    <h2>Bienvenue dans notre boutique de téléphones 📱</h2>
    <p>Découvrez les meilleurs smartphones au meilleur prix.</p>

    <a href="produits.php">
        <button style="padding:10px 20px; font-size:16px;">
            Voir les produits
        </button>
    </a>
</section>

<section style="display:flex; justify-content:center; gap:20px;">

    <div style="background:white; padding:20px; width:200px;">
        <h3>📱 Qualité</h3>
        <p>Produits originaux</p>
    </div>

    <div style="background:white; padding:20px; width:200px;">
        <h3>💰 Prix</h3>
        <p>Meilleurs tarifs</p>
    </div>

    <div style="background:white; padding:20px; width:200px;">
        <h3>🚚 Livraison</h3>
        <p>Rapide et sécurisée</p>
    </div>

</section>

<footer style="margin-top:50px; padding:20px; background:#333; color:white;">
    <p>© 2026 Commerce Téléphone - Projet TP</p>
</footer>

</body>
</html>