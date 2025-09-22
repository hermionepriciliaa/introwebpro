<?php
//create connection
include 'connect.php';

$sql = "DELETE from products WHERE id = $_GET[id]";

if ($conn->query($sql) === TRUE) {
    // echo "New record created successfully";
    //redirect to file read_one (view data)
    header('Location: read_all.php');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>