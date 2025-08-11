<?php
$conn = new mysqli("localhost", "root", "bayern22", "school_db");

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
}

$result = $conn->query("SELECT * FROM students");
echo "<h2>Student List</h2><table border=1 cellpadding=5>";
echo "<tr><th>Name</th><th>Roll</th><th>Email</th><th>Action</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['roll']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='update_student.php?id={$row['id']}'>Update</a> |
            <a href='?delete={$row['id']}' onclick='return confirm(\"Delete?\")'>Delete</a>
        </td>
    </tr>";
}
echo "</table>";
?>
