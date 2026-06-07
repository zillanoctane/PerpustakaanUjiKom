<?php
// Tampilkan notifikasi sekali jalan (flash message)
if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash'];
    $kelas = $f['tipe'] === 'sukses' ? 'notif-sukses' : 'notif-gagal';
    echo '<div class="notif ' . $kelas . '">' . htmlspecialchars($f['isi']) . '</div>';
    unset($_SESSION['flash']);
}
?>
