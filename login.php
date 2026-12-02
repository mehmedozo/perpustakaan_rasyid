<?php 
/**
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B 
NPM     : 250202051
 */

session_start();

if(isset($_SESSION["user_id"])) {
    header("Location: lihat_data_anggota.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Username</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #819C07; }
        label { display: block; margin-top: 12px; }
        input { padding: 6px; width: 260px; }
        button { margin-top: 16px; padding: 8px 16px; 
        background-color: #819C07; color: #fff; 
        border: none; cursor: pointer; }
        .sukses { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Login</h1>
    
    <?php if ($error !== "") { ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php } elseif ($status === "logout") { ?>
    <p class="sukses">Anda telah berhasil logout</p>
    <?php } elseif ($status === "harus_login") { ?>
    <p class="sukses">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <form action="proses_login.php" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" maxlength="50" name="username" autofocus>
        <br><br>
        <label for="password">Password</label>
        <input type="password" id="password" maxlength="100" name="password">
        <br><br>
        <button type="submit" name="login" >Login</button>
    </form>
</body>
</html>
