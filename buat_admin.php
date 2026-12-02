<?php 
/*
Nama : Muhammad Rasyid Ridho Al Fauzi
Kelas : TI 2B
NPM : 250202051
*/
require_once "koneksi.php";

$username = "admin";
$password = "admin123";   //Ganti sesuai keinginan
$nama_lengkap = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);
if (mysqli_stmt_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . " berhasil dibuat. Sekarang HAPUS file buat_admin.php.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

?>