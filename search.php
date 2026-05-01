<?php
include("config.php");

$q = $_GET['query'];

$result = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%'");

while($row = $result->fetch_assoc()){
    echo "<div class='card'>
            <h3>📱 {$row['name']}</h3>
            <p>{$row['price']} DT</p>
          </div>";
}
?>