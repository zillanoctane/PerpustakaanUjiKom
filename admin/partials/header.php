<?php
// $judul dan $aktif diisi dari masing-masing halaman sebelum include ini
$judul = $judul ?? 'Admin';
$aktif = $aktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layar">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="merek">
            <span class="merek-judul">Perpustakaan</span>
            <span class="merek-sub">Panel Admin</span>
        </div>
        <nav class="menu">
            <a href="index.php" class="<?= $aktif == 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
            <a href="kategori.php" class="<?= $aktif == 'kategori' ? 'aktif' : '' ?>">Kategori Buku</a>
            <a href="buku.php" class="<?= $aktif == 'buku' ? 'aktif' : '' ?>">Data Buku</a>
            <a href="anggota.php" class="<?= $aktif == 'anggota' ? 'aktif' : '' ?>">Anggota</a>
            <a href="peminjaman.php" class="<?= $aktif == 'peminjaman' ? 'aktif' : '' ?>">Peminjaman</a>
            <a href="user.php" class="<?= $aktif == 'user' ? 'aktif' : '' ?>">Akun Admin</a>
        </nav>
    </aside>

    <!-- Bagian kanan -->
    <div class="isi">
        <header class="topbar">
            <button class="tombol-menu" id="toggleSidebar" aria-label="Menu">&#9776;</button>
            <h2 class="topbar-judul"><?= htmlspecialchars($judul) ?></h2>
            <div class="topbar-kanan">
                <span class="nama-admin">Halo, <?= htmlspecialchars($_SESSION['nama_user'] ?? 'Admin') ?></span>
                <a href="logout.php" class="btn btn-keluar" onclick="return confirm('Keluar dari panel admin?')">Keluar</a>
            </div>
        </header>

        <main class="konten">
