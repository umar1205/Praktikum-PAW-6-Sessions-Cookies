<?php
session_start();
echo "Welcome, " . $_SESSION['role'];

?>

<h1>Halaman C (Public)</h1>
<a href="login.php">Login</a>