<?php 
/*
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051

*/
echo $_SESSION["username"];

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php?status=harus_login");
    exit;
}

?>