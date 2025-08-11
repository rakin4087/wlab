<?php
$conn = new mysqli("localhost", "root", "bayern22", "school_db");
if ($conn->connect_error) die("Connection failed");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$department = $_POST['department'];
$address = $_POST['address'];
$salary = $_POST['salary'];
$joining_date = $_POST['joining_date'];

$sql = "UPDATE teachers SET 
    name='$name',
    email='$email',
    phone='$phone',
    subject='$subject',
    department='$department',
    address='$address',
    salary='$salary',
    joining_date='$joining_date'
    WHERE id=$id";

if ($conn->query($sql)) {
    echo "Teacher updated successfully. <a href='list_teachers.php'>Back to list</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
