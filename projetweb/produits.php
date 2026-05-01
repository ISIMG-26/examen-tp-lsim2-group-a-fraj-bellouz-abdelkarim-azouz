<?php
include("config.php");

$result = $conn->query("SELECT * FROM products");
?>

<h1>📱 Téléphones disponibles</h1>
<a href="index.php"><button class="home-btn">🏠 Accueil</button></a><br>

<div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">

<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">

    <img src="<?php echo $row['image']; ?> " width="150" height="150">

    <h3><?php echo $row['name']; ?></h3>

    <p class="price"><?php echo $row['price']; ?> DT</p>

    <form method="POST" action="buy.php">
        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
        <button>🛒 Acheter</button>
    </form>
   

</div>

<?php }

?>


</div>