<?php
session_start();
$conn = new mysqli("localhost", "root", "bayern22", "user_db");
if ($conn->connect_error) die("DB error");

$message = '';
$mode = $_GET['mode'] ?? 'login'; // mode=register or login

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($mode == 'register') {
        $u = $_POST['username'];
        $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $e = $_POST['email'];
        $n = $_POST['name'];
        $c = $_POST['contact'];
        if (!$u || !$e || !$n || !$c || !filter_var($e, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid input";
        } else {
            $res = $conn->query("SELECT * FROM users WHERE username='$u'");
            if ($res->num_rows) {
                $message = "Username taken";
            } else {
                $conn->query("INSERT INTO users (username,password,email,name,contact) VALUES ('$u','$p','$e','$n','$c')");
                $message = "Registered! You can login now.";
                $mode = 'login';
            }
        }
    } else { // login
        $u = $_POST['username'];
        $p = $_POST['password'];
        $res = $conn->query("SELECT * FROM users WHERE username='$u'");
        if ($res->num_rows == 1) {
            $user = $res->fetch_assoc();
            if (password_verify($p, $user['password'])) {
                $_SESSION['user'] = $u;
                header("Location: welcome.php");
                exit;
            } else $message = "Wrong password";
        } else $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<script>
function validate() {
    let f = document.forms[0];
    for(let i=0; i<f.length; i++){
        if(f[i].type !== 'submit' && !f[i].value.trim()){
            alert('All fields required');
            return false;
        }
    }
    let email = f.email?.value;
    if(email && !email.includes('@')){
        alert('Invalid email');
        return false;
    }
    return true;
}
</script>
</head>
<body>
<h2><?= ucfirst($mode) ?></h2>
<form method="POST" onsubmit="return validate()">
    Username: <input name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <?php if ($mode == 'register'): ?>
        Email: <input name="email"><br><br>
        Name: <input name="name"><br><br>
        Contact: <input name="contact"><br><br>
    <?php endif; ?>
    <input type="submit" value="<?= ucfirst($mode) ?>">
</form>
<p style="color:red"><?= $message ?></p>
<a href="auth.php?mode=<?= $mode == 'login' ? 'register' : 'login' ?>">
    Switch to <?= $mode == 'login' ? 'Register' : 'Login' ?>
</a>
</body>
</html>
