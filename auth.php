<?php 
/*
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051

*/
echo $_SESSION["user_id"];

if(session_status() !== PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>