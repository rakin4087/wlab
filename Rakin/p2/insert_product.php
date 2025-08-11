<?php
$conn = new mysqli("localhost", "root", "bayern22", "product_db");

if ($conn->connect_error) die("Connection failed");

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$manufacturer = $_POST['manufacturer'];
$description = $_POST['description'];

$sql = "INSERT INTO products (name, category, price, quantity, manufacturer, description)
        VALUES ('$name', '$category', '$price', '$quantity', '$manufacturer', '$description')";

if ($conn->query($sql) === TRUE) {
    header("Location: show_products.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
