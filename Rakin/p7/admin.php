<?php
session_start();
$conn = new mysqli("localhost", "root", "bayern22", "admin_demo");

if (isset($_POST['username']) && isset($_POST['password'])) {
    $u = $_POST['username'];
    $p = md5($_POST['password']);
    $res = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if ($res->num_rows > 0) {
        $_SESSION['user'] = $u;
    } else {
        echo "Invalid credentials<br>";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}
?>
<?php if (!isset($_SESSION['user'])): ?>
<form method="POST">
  Username: <input name="username"><br>
  Password: <input type="password" name="password"><br>
  <input type="submit" value="Login">
</form>
<?php else: ?>
<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
<p>This is the demo admin panel page.</p>
<a href="admin.php?logout=1">Logout</a>
<?php endif; ?>
