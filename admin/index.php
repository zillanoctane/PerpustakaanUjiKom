<?php
require_once __DIR__ . "/../config/init.php";

// Ambil angka ringkasan
function hitung($koneksi, $tabel)
{
    $q = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM `$tabel`");
    $b = mysqli_fetch_assoc($q);
    return $b['jml'];
}

$jmlBuku       = hitung($koneksi, "buku");
$jmlAnggota    = hitung($koneksi, "anggota");
$jmlKategori   = hitung($koneksi, "kategori_buku");
$jmlPeminjaman = hitung($koneksi, "peminjaman");

// 5 peminjaman terakhir
$pinjamTerakhir = mysqli_query($koneksi, "
    SELECT p.id_pinjam, b.judul, a.nama, p.tgl_pinjam
    FROM peminjaman p
    LEFT JOIN buku b ON p.id_buku = b.id_buku
    LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
    ORDER BY p.id_pinjam DESC
    LIMIT 5
");

$judul = "Dashboard";
$aktif = "dashboard";
require __DIR__ . "/partials/header.php";
?>

<div class="kartu-ringkasan">
    <div class="kartu kartu-biru">
        <span class="kartu-angka"><?= $jmlBuku ?></span>
        <span class="kartu-label">Total Buku</span>
    </div>
    <div class="kartu kartu-hijau">
        <span class="kartu-angka"><?= $jmlAnggota ?></span>
        <span class="kartu-label">Anggota</span>
    </div>
    <div class="kartu kartu-oranye">
        <span class="kartu-angka"><?= $jmlKategori ?></span>
        <span class="kartu-label">Kategori</span>
    </div>
    <div class="kartu kartu-ungu">
        <span class="kartu-angka"><?= $jmlPeminjaman ?></span>
        <span class="kartu-label">Peminjaman</span>
    </div>
</div>

<div class="panel">
    <div class="panel-kepala">
        <h3>Peminjaman Terakhir</h3>
        <a href="peminjaman.php" class="tautan-kecil">Lihat semua</a>
    </div>
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Buku</th>
                    <th>Anggota</th>
                    <th>Tanggal Pinjam</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($pinjamTerakhir) > 0): ?>
                    <?php $no = 1; while ($r = mysqli_fetch_assoc($pinjamTerakhir)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= bersih($r['judul'] ?? '-') ?></td>
                            <td><?= bersih($r['nama'] ?? '-') ?></td>
                            <td><?= $r['tgl_pinjam'] ? date('d/m/Y', strtotime($r['tgl_pinjam'])) : '-' ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="kosong">Belum ada data peminjaman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
