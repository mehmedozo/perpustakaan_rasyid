<?php 
/* 
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051
*/

session_start();

require_once "koneksi.php";
require_once "auth.php";

$status = isset($_GET["status"]) ? (string) $_GET["status"] : "";

$sql = "SELECT * FROM anggota ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #819C07; }
        .alert-berhasil { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; margin-bottom: 15px; }
        table { border-collapse: collapse; margin-top: 12px; width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 14px; text-align: left; }
        th { background: #819C07; color: #ffff; }
        .btn-hapus { background: none; text-decoration: none; color: #F40B0B; cursor: pointer; padding: 0; font-size: 16px; }
        .btn-edit { background: none; text-decoration: none; color: #0B59F4; cursor: pointer; padding: 0; font-size: 16px; }
        .nav { margin-bottom: 20px; }
        .nav a { color: #000; font-weight: bold;}
    </style>
</head>
<body>
  <div class="nav">
    <a href="lihat_data_anggota.php">Daftar Anggota</a> |
    <a href="form_anggota.php">Pendaftaran Anggota Baru</a>
    <form action="logout.php" method="post" style="display: inline;" 
        onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
        <button type="submit">Logout</button>
    </form>

  </div>

    <h1>Data Anggota Perpustakaan</h1>

    

    <?php if($status === "hapus_berhasil") { ?>
        <div class="alert alert-berhasil">Data berhasil dihapus</div>
    <?php } elseif ($status === "hapus_gagal") { ?>
        <div class="alert alert-gagal">Gagal enghapus data</div>
    <?php } elseif ($status === "update_berhasil") { ?>
        <div class="alert alert-berhasil">Data berhasil diperbarui</div>
    <?php } ?>

    <?php if(!$hasil || mysqli_num_rows($hasil) === 0) { ?>
        <p>Tidak ada data anggota</p>
    <?php } ?>
    <table>
        <tr>
            <th>No</th>
            <th>No Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($baris["no_anggota"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?= htmlspecialchars($baris["nama_lengkap"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?= htmlspecialchars($baris["email"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?= htmlspecialchars($baris["no_hp"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?= htmlspecialchars($baris["jenis_anggota"], ENT_QUOTES, "UTF-8"); ?></td>
            <td><?= htmlspecialchars($baris["alamat"], ENT_QUOTES, "UTF-8"); ?></td>
            
            <td>
                <a href="edit_anggota.php?id=<?= $baris["id"]; ?>" class="btn-edit">Edit</a> |                 
                <a href="hapus_anggota.php?id=<?= $baris["id"]; ?>" class="btn-hapus" 
            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>            
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>