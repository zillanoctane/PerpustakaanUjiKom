<?php
require_once __DIR__ . "/../config/init.php";

// Simpan (tambah / ubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id_anggota'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '') {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Nama anggota tidak boleh kosong.'];
    } elseif ($id > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE anggota SET nama = ? WHERE id_anggota = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Data anggota diperbarui.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO anggota (nama) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Anggota baru ditambahkan.'];
    }
    header("Location: anggota.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE id_anggota = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (@mysqli_stmt_execute($stmt)) {
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Anggota dihapus.'];
    } else {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Anggota masih punya data peminjaman, tidak bisa dihapus.'];
    }
    header("Location: anggota.php");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE id_anggota = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$data = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");

$judul = "Anggota";
$aktif = "anggota";
require __DIR__ . "/partials/header.php";
?>

<?php require __DIR__ . "/partials/flash.php"; ?>

<div class="grid-form">
    <div class="panel panel-form">
        <div class="panel-kepala">
            <h3><?= $edit ? 'Ubah Anggota' : 'Tambah Anggota' ?></h3>
        </div>
        <form method="post" class="form">
            <input type="hidden" name="id_anggota" value="<?= $edit['id_anggota'] ?? '' ?>">
            <label for="nama">Nama Anggota</label>
            <input type="text" name="nama" id="nama" maxlength="50" required
                   value="<?= $edit ? bersih($edit['nama']) : '' ?>">
            <div class="form-aksi">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a href="anggota.php" class="btn btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel panel-tabel">
        <div class="panel-kepala">
            <h3>Daftar Anggota</h3>
            <input type="text" class="cari" data-tabel="tblAnggota" placeholder="Cari nama...">
        </div>
        <div class="tabel-bungkus">
            <table class="tabel" id="tblAnggota">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Nama</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $r['id_anggota'] ?></td>
                                <td><?= bersih($r['nama']) ?></td>
                                <td class="aksi">
                                    <a href="anggota.php?edit=<?= $r['id_anggota'] ?>" class="btn-mini btn-ubah">Ubah</a>
                                    <a href="anggota.php?hapus=<?= $r['id_anggota'] ?>" class="btn-mini btn-hapus"
                                       onclick="return confirm('Hapus anggota ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="kosong">Belum ada anggota.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
