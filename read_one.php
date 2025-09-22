<?php
include 'connect.php';

// ----------------read only one record----------------//
// $sql = "SELECT * FROM products WHERE id = 1";
//by name
// $sql = "SELECT * FROM products WHERE name = 'keyboard'";
//by price
$sql = "SELECT * FROM products WHERE price = 150000";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

//view data
// echo "ID: " . $row['id'] . "<br>";
// echo "Name: " . $row['name'] . "<br>";
// echo " Description: " . $row['description'] . "<br>";
// echo "Price: " . $row['price'] . "<br>";
// echo "Created: " . $row['created'] . "<br>";

// echo "ID: " . $row['id'] . "Name: " . $row['name'] . " Description: " . $row['description'] . "Price: " . $row['price'] . "Created: " . $row['created'] . "<br>";
echo "<a href='form_input_product.php'>Add Product</a><br>";
echo "<table border=1>
    <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Created</th></tr>
    <tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['description'] . "</td><td>" . $row['price'] . "</td><td>" . $row['created'] . "</td></tr>
</table>";
// echo "ID: " . $row['id'] . "Name: " . $row['name'] . " Description: " . $row['description'] . "Price: " . $row['price'] . "Created: " . $row['created'] . "<br>";

//close connection
$conn->close();
?>

