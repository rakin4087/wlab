<?php
$conn = new mysqli("localhost", "root", "bayern22", "school_db");
if ($conn->connect_error) die("Connection failed");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM teachers WHERE id=$id");
$teacher = $result->fetch_assoc();
?>
<h2>Edit Teacher</h2>
<form method="POST" action="update_teacher.php">
    <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $teacher['name']; ?>"><br><br>
    Email: <input type="text" name="email" value="<?php echo $teacher['email']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $teacher['phone']; ?>"><br><br>
    Subject: <input type="text" name="subject" value="<?php echo $teacher['subject']; ?>"><br><br>
    Department: <input type="text" name="department" value="<?php echo $teacher['department']; ?>"><br><br>
    Address: <input type="text" name="address" value="<?php echo $teacher['address']; ?>"><br><br>
    Salary: <input type="text" name="salary" value="<?php echo $teacher['salary']; ?>"><br><br>
    Joining Date: <input type="date" name="joining_date" value="<?php echo $teacher['joining_date']; ?>"><br><br>
    <input type="submit" value="Update">
</form>
