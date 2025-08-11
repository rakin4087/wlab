<?php
$conn = new mysqli("localhost", "root", "bayern22", "product_db");

if ($conn->connect_error) die("Connection failed");

$result = $conn->query("SELECT * FROM products");

echo "<h2>Product List</h2>";
echo "<table border='1' cellpadding='5'>
<tr><th>Name</th><th>Category</th><th>Price</th><th>Qty</th><th>Manufacturer</th><th>Description</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['price']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['manufacturer']}</td>
        <td>{$row['description']}</td>
    </tr>";
}
echo "</table>";

$conn->close();
?>
