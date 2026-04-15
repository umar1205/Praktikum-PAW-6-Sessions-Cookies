<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){
        $_SESSION['role'] = "admin";
        header("Location: halamanA.php");
    } else if($username == "member" && $password == "member123"){
        $_SESSION['role'] = "member";
        header("Location: halamanB.php");
    } else if($username == "public" && $password == "public123") {
        $_SESSION['role'] = "public";
        header("Location: halamanC.php");
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>

<form method="post">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" name="login">Login</button>
</form>

</body>
</html>