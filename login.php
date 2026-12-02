<?php 
/**
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B 
NPM     : 250202051
 */
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Username</title>
</head>
<body>
    <form action="proses_login.php" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" maxlength="50" name="username" required autofocus>
        <br><br>
        <label for="password">Password</label>
        <input type="password" id="password" maxlength="100" name="password" required>
        <br><br>
        <button type="submit" name="login" >Login</button>
    </form>
</body>
</html>
