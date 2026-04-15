<?php
session_start();

if(!isset($_SESSION['role']) || 
   ($_SESSION['role'] != "admin" && $_SESSION['role'] != "member")){
    echo "Akses ditolak!";
    exit;
} else {
    echo "Welcome, " . $_SESSION['role'];
}
?>

<h1>Halaman B (Admin & Member)</h1>
<a href="halamanA.php">Ke Halaman A</a><br>
<a href="halamanC.php">Ke Halaman C</a><br>
<a href="logout.php">Logout</a>