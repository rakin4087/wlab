<?php
// $fields = ['name', 'roll', 'email', 'phone', 'dob', 'address', 'department', 'gender'];
// echo "<h2>Student Profile</h2><ul>";
// foreach ($fields as $field) {
//   if (isset($_POST[$field]) && trim($_POST[$field]) !== '') {
//     echo "<li><strong>" . ucfirst($field) . ":</strong> " . htmlspecialchars($_POST[$field]) . "</li>";
//   } else {
//     echo "<li><strong>" . ucfirst($field) . ":</strong> Not provided</li>";
//   }
// }
// echo "</ul>";

$name = $_POST['name'];
$roll = $_POST['roll'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$address = $_POST['address'];
$department = $_POST['department'];
$gender = $_POST['gender'];


//show data 
echo "<h2>Student Profile Submitted</h2>";
echo "Name: $name<br>";
echo "Roll: $roll<br>";
echo "Email: $email<br>";
echo "Phone: $phone<br>";
echo "Date of Birth: $dob<br>";
echo "Address: $address<br>";
echo "Department: $department<br>";
echo "Gender: $gender<br>";
?>
