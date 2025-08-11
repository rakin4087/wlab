<?php
$conn = new mysqli("localhost", "root", "bayern22", "school_db");
$id = (int)$_GET['id'];

if ($_POST) {
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $email = $_POST['email'];
    $conn->query("UPDATE students SET name='$name', roll='$roll', email='$email' WHERE id=$id");
    header("Location: list_students.php");
    exit;
}

$row = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
?>
<form method="POST">
    Name: <input name="name" value="<?php echo $row['name']; ?>"><br>
    Roll: <input name="roll" value="<?php echo $row['roll']; ?>"><br>
    Email: <input name="email" value="<?php echo $row['email']; ?>"><br>
    <input type="submit" value="Update">
</form>
