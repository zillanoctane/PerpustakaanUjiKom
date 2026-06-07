<?php
require_once __DIR__ . "/../config/init.php";

// Simpan (tambah / ubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id_buku'] ?? 0);
    $judulBuku = trim($_POST['judul'] ?? '');
    $kategori  = (int)($_POST['id_kategori'] ?? 0);
    $idKat = $kategori > 0 ? $kategori : null;

    if ($judulBuku === '') {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Judul buku tidak boleh kosong.'];
    } elseif ($id > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul = ?, id_kategori = ? WHERE id_buku = ?");
        mysqli_stmt_bind_param($stmt, "sii", $judulBuku, $idKat, $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Data buku diperbarui.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO buku (judul, id_kategori) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "si", $judulBuku, $idKat);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Buku baru ditambahkan.'];
    }
    header("Location: buku.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (@mysqli_stmt_execute($stmt)) {
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Buku dihapus.'];
    } else {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Buku masih terkait data peminjaman, tidak bisa dihapus.'];
    }
    header("Location: buku.php");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$kategoriList = mysqli_query($koneksi, "SELECT * FROM kategori_buku ORDER BY kategori ASC");

$data = mysqli_query($koneksi, "
    SELECT b.*, k.kategori
    FROM buku b
    LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori
    ORDER BY b.id_buku DESC
");

$judul = "Data Buku";
$aktif = "buku";
require __DIR__ . "/partials/header.php";
?>

<?php require __DIR__ . "/partials/flash.php"; ?>

<div class="grid-form">
    <div class="panel panel-form">
        <div class="panel-kepala">
            <h3><?= $edit ? 'Ubah Buku' : 'Tambah Buku' ?></h3>
        </div>
        <form method="post" class="form">
            <input type="hidden" name="id_buku" value="<?= $edit['id_buku'] ?? '' ?>">

            <label for="judul">Judul Buku</label>
            <input type="text" name="judul" id="judul" maxlength="100" required
                   value="<?= $edit ? bersih($edit['judul']) : '' ?>">

            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" id="id_kategori">
                <option value="">- Tanpa Kategori -</option>
                <?php while ($k = mysqli_fetch_assoc($kategoriList)): ?>
                    <option value="<?= $k['id_kategori'] ?>"
                        <?= ($edit && $edit['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
                        <?= bersih($k['kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <div class="form-aksi">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a href="buku.php" class="btn btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel panel-tabel">
        <div class="panel-kepala">
            <h3>Daftar Buku</h3>
            <input type="text" class="cari" data-tabel="tblBuku" placeholder="Cari judul...">
        </div>
        <div class="tabel-bungkus">
            <table class="tabel" id="tblBuku">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $r['id_buku'] ?></td>
                                <td><?= bersih($r['judul']) ?></td>
                                <td>
                                    <?php if ($r['kategori']): ?>
                                        <span class="lencana"><?= bersih($r['kategori']) ?></span>
                                    <?php else: ?>
                                        <span class="redup">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="aksi">
                                    <a href="buku.php?edit=<?= $r['id_buku'] ?>" class="btn-mini btn-ubah">Ubah</a>
                                    <a href="buku.php?hapus=<?= $r['id_buku'] ?>" class="btn-mini btn-hapus"
                                       onclick="return confirm('Hapus buku ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="kosong">Belum ada buku.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
