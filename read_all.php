<?php
include 'connect.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    echo "<a href='form_input_product.php'>Add Product</a>";

    //View data using table
    echo"<table border = 'bold'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Created</th>
            <th>Action</th>
        </tr>";
    // output data of each row
    $no =1;
    while($row = $result->fetch_assoc()) {
        echo"<tr>
            <td>" .$no++ . "</td>
            <td>" .$row['name'] . "</td>
            <td>" .$row['description'] . "</td>
            <td>" .$row['price'] . "</td>
            <td>" .$row['created'] . "</td>
            <td><a href='form_edit_product.php?id=$row[id]'>Edit</a> | 
            <a href='delete.php?id=$row[id]' onclick=\"return confirm('Are you sure to dele this record?')\">Delete</a></td>
            </tr>";
        }
        echo"</table>";
    } else {
        echo "0 results - Table is empty";
        }

$conn->close();
?>