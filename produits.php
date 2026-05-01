<?php
include("config.php");

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Téléphones</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Nos Téléphones</h1>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="add_product.php">Ajouter</a>
    </nav>
</header>

<input type="text" id="search" placeholder="Rechercher téléphone..." onkeyup="searchProduct()">

<div id="result">

<?php while($row = $result->fetch_assoc()){ ?>
    <div class="card">
        <h3>📱 <?php echo $row['name']; ?></h3>
        <p>Prix : <?php echo $row['price']; ?> DT</p>
    </div>
<?php } ?>

</div>

<script src="ajax.js"></script>
</body>
</html>