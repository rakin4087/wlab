<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: auth.php");
    exit;
}
?>
<h2>Welcome, <?= htmlspecialchars($_SESSION['user']) ?></h2>
<a href="welcome.php?logout=1">Logout</a>
