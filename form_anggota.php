<?php 
/* 
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051
*/

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Anggota Perpustakaan</title>
    <style>
        body{ font-family: sans-serif; margin: 40px auto; max-width: 600px; }
        h1 { color: #819C07; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="email"], select, textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 16px; padding: 8px 20px; background-color: #819C07; color: #ffffff; border: none; border-radius: 4px; cursor: pointer; }
        .sukses { background-color: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 10px; }
        .nav { margin-bottom: 20px; }
        .nav a { color: #000; font-weight: bold;}
    </style>
</head>
<body>
    <div class="nav">
        <a href="lihat_data_anggota.php">Daftar Anggota</a> |
        <a href="form_anggota.php">Pendaftaran Anggota Baru</a>
    </div>
    <h1>Pendaftaran Anggota Perpustakaan</h1>
    
    <?php if($status === "sukses") { ?>
        <p class="sukses">Data Pendaftaran berhasil disimpan</p>
    <?php } ?>

    <form action="proses_anggota.php" method="post">
        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" maxlength="15" required>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" required>

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" maxlength="13" required>

        <label for="jenis_anggota">Pilih Jenis Anggota</label>
        <select name="jenis_anggota" id="jenis_anggota" required>
            <option value="">--Pilih Jenis Anggota--</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" rows="4" required></textarea><br>

        <button type="submit">Daftar</button>
    </form>
</body>
</html>