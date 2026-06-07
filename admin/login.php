<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

// Kalau sudah login langsung masuk dashboard
if (!empty($_SESSION['admin_login'])) {
    header("Location: index.php");
    exit;
}

// Kalau tabel user masih kosong, buatkan admin default sekali saja
// supaya bisa login pertama kali (admin / admin123).
$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM user");
$baris = mysqli_fetch_assoc($cek);
if ($baris['jml'] == 0) {
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama_user, password) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $namaDefault, $hash);
    $namaDefault = "admin";
    mysqli_stmt_execute($stmt);
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_user'] ?? '');
    $sandi = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE nama_user = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $u = mysqli_fetch_assoc($res);

    if ($u && password_verify($sandi, $u['password'])) {
        $_SESSION['admin_login'] = true;
        $_SESSION['id_user']   = $u['id_user'];
        $_SESSION['nama_user'] = $u['nama_user'];
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Nama pengguna atau kata sandi salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="halaman-login">
    <div class="kotak-login">
        <div class="kepala-login">
            <h1>Perpustakaan</h1>
            <p>Panel Admin</p>
        </div>

        <?php if ($pesan): ?>
            <div class="peringatan">&#9888; <?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <label for="nama_user">Nama Pengguna</label>
            <input type="text" name="nama_user" id="nama_user" required autofocus>

            <label for="password">Kata Sandi</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" class="btn btn-primary btn-blok">Masuk</button>
        </form>

        <p class="catatan-login">Default awal: <b>admin</b> / <b>admin123</b></p>
    </div>
</body>
</html>
