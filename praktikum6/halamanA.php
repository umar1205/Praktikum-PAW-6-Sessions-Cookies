<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    echo "Akses ditolak!";
    exit;
} else {
    echo "Welcome, " . $_SESSION['role'];
}
?>

<h1>Halaman A (Admin Only)</h1>
<a href="halamanB.php">Ke Halaman B</a><br>
<a href="halamanC.php">Ke Halaman C</a><br>
<a href="logout.php">Logout</a>