<?php
require_once __DIR__ . "/../config/init.php";

// Simpan (tambah / ubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id_kategori'] ?? 0);
    $nama = trim($_POST['kategori'] ?? '');

    if ($nama === '') {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Nama kategori tidak boleh kosong.'];
    } elseif ($id > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE kategori_buku SET kategori = ? WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Kategori berhasil diperbarui.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori_buku (kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Kategori baru ditambahkan.'];
    }
    header("Location: kategori.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori_buku WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (@mysqli_stmt_execute($stmt)) {
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Kategori dihapus.'];
    } else {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Kategori dipakai oleh data buku, tidak bisa dihapus.'];
    }
    header("Location: kategori.php");
    exit;
}

// Data untuk form edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM kategori_buku WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$data = mysqli_query($koneksi, "SELECT * FROM kategori_buku ORDER BY id_kategori DESC");

$judul = "Kategori Buku";
$aktif = "kategori";
require __DIR__ . "/partials/header.php";
?>

<?php require __DIR__ . "/partials/flash.php"; ?>

<div class="grid-form">
    <div class="panel panel-form">
        <div class="panel-kepala">
            <h3><?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?></h3>
        </div>
        <form method="post" class="form">
            <input type="hidden" name="id_kategori" value="<?= $edit['id_kategori'] ?? '' ?>">
            <label for="kategori">Nama Kategori</label>
            <input type="text" name="kategori" id="kategori" maxlength="50" required
                   value="<?= $edit ? bersih($edit['kategori']) : '' ?>">
            <div class="form-aksi">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a href="kategori.php" class="btn btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel panel-tabel">
        <div class="panel-kepala">
            <h3>Daftar Kategori</h3>
            <input type="text" class="cari" data-tabel="tblKategori" placeholder="Cari kategori...">
        </div>
        <div class="tabel-bungkus">
            <table class="tabel" id="tblKategori">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Kategori</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $r['id_kategori'] ?></td>
                                <td><?= bersih($r['kategori']) ?></td>
                                <td class="aksi">
                                    <a href="kategori.php?edit=<?= $r['id_kategori'] ?>" class="btn-mini btn-ubah">Ubah</a>
                                    <a href="kategori.php?hapus=<?= $r['id_kategori'] ?>" class="btn-mini btn-hapus"
                                       onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="kosong">Belum ada kategori.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
