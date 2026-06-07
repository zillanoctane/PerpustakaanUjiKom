<?php
// Dipanggil di setiap halaman admin.
// Mulai session lalu pastikan sudah login, kalau belum tendang ke login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/koneksi.php";

if (empty($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

// Pembersih input biar aman ditampilkan di HTML
function bersih($teks)
{
    return htmlspecialchars(trim($teks), ENT_QUOTES, 'UTF-8');
}
