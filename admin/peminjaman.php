<?php
require_once __DIR__ . "/../config/init.php";

// Simpan (tambah / ubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)($_POST['id_pinjam'] ?? 0);
    $idBuku    = (int)($_POST['id_buku'] ?? 0);
    $idAnggota = (int)($_POST['id_anggota'] ?? 0);
    $tgl       = $_POST['tgl_pinjam'] ?? '';

    $bk = $idBuku > 0 ? $idBuku : null;
    $ag = $idAnggota > 0 ? $idAnggota : null;
    $tg = $tgl !== '' ? $tgl : null;

    if (!$bk || !$ag || !$tg) {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Buku, anggota, dan tanggal pinjam wajib diisi.'];
    } elseif ($id > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE peminjaman SET id_buku = ?, id_anggota = ?, tgl_pinjam = ? WHERE id_pinjam = ?");
        mysqli_stmt_bind_param($stmt, "iisi", $bk, $ag, $tg, $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Peminjaman diperbarui.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO peminjaman (id_buku, id_anggota, tgl_pinjam) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iis", $bk, $ag, $tg);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Peminjaman dicatat.'];
    }
    header("Location: peminjaman.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM peminjaman WHERE id_pinjam = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Data peminjaman dihapus.'];
    header("Location: peminjaman.php");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM peminjaman WHERE id_pinjam = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$bukuList    = mysqli_query($koneksi, "SELECT id_buku, judul FROM buku ORDER BY judul ASC");
$anggotaList = mysqli_query($koneksi, "SELECT id_anggota, nama FROM anggota ORDER BY nama ASC");

$data = mysqli_query($koneksi, "
    SELECT p.*, b.judul, a.nama
    FROM peminjaman p
    LEFT JOIN buku b ON p.id_buku = b.id_buku
    LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
    ORDER BY p.id_pinjam DESC
");

$judul = "Peminjaman";
$aktif = "peminjaman";
require __DIR__ . "/partials/header.php";
?>

<?php require __DIR__ . "/partials/flash.php"; ?>

<div class="grid-form">
    <div class="panel panel-form">
        <div class="panel-kepala">
            <h3><?= $edit ? 'Ubah Peminjaman' : 'Catat Peminjaman' ?></h3>
        </div>
        <form method="post" class="form">
            <input type="hidden" name="id_pinjam" value="<?= $edit['id_pinjam'] ?? '' ?>">

            <label for="id_buku">Buku</label>
            <select name="id_buku" id="id_buku" required>
                <option value="">- Pilih Buku -</option>
                <?php while ($b = mysqli_fetch_assoc($bukuList)): ?>
                    <option value="<?= $b['id_buku'] ?>"
                        <?= ($edit && $edit['id_buku'] == $b['id_buku']) ? 'selected' : '' ?>>
                        <?= bersih($b['judul']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="id_anggota">Anggota</label>
            <select name="id_anggota" id="id_anggota" required>
                <option value="">- Pilih Anggota -</option>
                <?php while ($a = mysqli_fetch_assoc($anggotaList)): ?>
                    <option value="<?= $a['id_anggota'] ?>"
                        <?= ($edit && $edit['id_anggota'] == $a['id_anggota']) ? 'selected' : '' ?>>
                        <?= bersih($a['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="tgl_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" id="tgl_pinjam" required
                   value="<?= $edit ? htmlspecialchars($edit['tgl_pinjam']) : date('Y-m-d') ?>">

            <div class="form-aksi">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Catat' ?></button>
                <?php if ($edit): ?>
                    <a href="peminjaman.php" class="btn btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel panel-tabel">
        <div class="panel-kepala">
            <h3>Daftar Peminjaman</h3>
            <input type="text" class="cari" data-tabel="tblPinjam" placeholder="Cari judul / anggota...">
        </div>
        <div class="tabel-bungkus">
            <table class="tabel" id="tblPinjam">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Buku</th>
                        <th>Anggota</th>
                        <th width="120">Tgl Pinjam</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $r['id_pinjam'] ?></td>
                                <td><?= bersih($r['judul'] ?? '-') ?></td>
                                <td><?= bersih($r['nama'] ?? '-') ?></td>
                                <td><?= $r['tgl_pinjam'] ? date('d/m/Y', strtotime($r['tgl_pinjam'])) : '-' ?></td>
                                <td class="aksi">
                                    <a href="peminjaman.php?edit=<?= $r['id_pinjam'] ?>" class="btn-mini btn-ubah">Ubah</a>
                                    <a href="peminjaman.php?hapus=<?= $r['id_pinjam'] ?>" class="btn-mini btn-hapus"
                                       onclick="return confirm('Hapus data peminjaman ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="kosong">Belum ada peminjaman.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
