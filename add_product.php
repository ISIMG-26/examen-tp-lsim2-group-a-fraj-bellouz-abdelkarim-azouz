<?php
include("config.php");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO products(name,price) VALUES('$name','$price')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter téléphone</title>
</head>
<body>

<h2>Ajouter un téléphone</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Nom téléphone"><br>
    <input type="number" name="price" placeholder="Prix"><br>
    <button name="add">Ajouter</button>
</form>

</body>
</html>