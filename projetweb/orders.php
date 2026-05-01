<?php
include("config.php");
session_start();

$user_id = $_SESSION['user_id'];

$sql = "SELECT products.name, products.price, orders.date_order
        FROM orders
        JOIN products ON products.id = orders.product_id
        WHERE orders.user_id='$user_id'";

$result = $conn->query($sql);
?>

<h1>Mes achats</h1>

<a href="produits.php">Retour</a>

<?php while($row = $result->fetch_assoc()){ ?>
<div>
    <p><?php echo $row['name']; ?></p>
    <p><?php echo $row['price']; ?> DT</p>
    <p><?php echo $row['date_order']; ?></p>
</div>
<a href="index.php"><button class="home-btn">🏠 Accueil</button></a>
<?php } ?>