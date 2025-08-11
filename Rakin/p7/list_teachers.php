<?php
$conn = new mysqli("localhost", "root", "bayern22", "school_db");
if ($conn->connect_error) die("Connection failed");

$result = $conn->query("SELECT * FROM teachers");

echo "<h2>Teachers List</h2><table border='1' cellpadding='5'>";
echo "<tr><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Edit</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['subject']}</td>
        <td><a href='edit_teacher.php?id={$row['id']}'>Edit</a></td>
    </tr>";
}
echo "</table>";
$conn->close();
?>
