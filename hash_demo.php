<?php 
/*
Nama : Muhammad Rasyid Ridho Al Fauzi
Kelas : TI 2B
NPM : 250202051
*/
$password = "rahasia123";

$hash1 = password_hash($password, PASSWORD_DEFAULT);
$hash2 = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . htmlspecialchars($password) . "<br>";
echo "Hash 1: " . htmlspecialchars($hash1) . "<br>";
echo "Hash 2: " . htmlspecialchars($hash2) . "<br>";
echo "Panjang Hash : " . strlen($hash1) . " karakter<br>";
echo "Panjang Hash 2: " . strlen($hash2) . " karakter<br>";

echo "Verifikasi 'rahasia123': ";
echo password_verify($password, $hash1) ? "Valid" : "Tidak valid";

echo "<br>Verifikasi 'salah': ";
echo password_verify("salah", $hash1) ? "Valid" : "Tidak valid";


?>