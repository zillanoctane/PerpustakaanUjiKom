<?php
require_once __DIR__ . "/../config/init.php";

// Simpan (tambah / ubah)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id_user'] ?? 0);
    $nama  = trim($_POST['nama_user'] ?? '');
    $sandi = $_POST['password'] ?? '';

    if ($nama === '') {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Nama pengguna tidak boleh kosong.'];
    } elseif ($id > 0) {
        // Update. Kalau kolom sandi diisi, ganti; kalau kosong biarkan yang lama.
        if ($sandi !== '') {
            $hash = password_hash($sandi, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama_user = ?, password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $hash, $id);
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama_user = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        }
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Akun admin diperbarui.'];
    } else {
        if ($sandi === '') {
            $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Kata sandi wajib diisi untuk akun baru.'];
            header("Location: user.php");
            exit;
        }
        $hash = password_hash($sandi, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama_user, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nama, $hash);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Akun admin baru ditambahkan.'];
    }
    header("Location: user.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM user"))['jml'];

    if ($id === (int)$_SESSION['id_user']) {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Tidak bisa menghapus akun yang sedang dipakai.'];
    } elseif ($total <= 1) {
        $_SESSION['flash'] = ['tipe' => 'gagal', 'isi' => 'Minimal harus ada satu akun admin.'];
    } else {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM user WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['flash'] = ['tipe' => 'sukses', 'isi' => 'Akun admin dihapus.'];
    }
    header("Location: user.php");
    exit;
}

// Edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$data = mysqli_query($koneksi, "SELECT id_user, nama_user FROM user ORDER BY id_user ASC");

$judul = "Akun Admin";
$aktif = "user";
require __DIR__ . "/partials/header.php";
?>

<?php require __DIR__ . "/partials/flash.php"; ?>

<div class="grid-form">
    <div class="panel panel-form">
        <div class="panel-kepala">
            <h3><?= $edit ? 'Ubah Akun' : 'Tambah Akun' ?></h3>
        </div>
        <form method="post" class="form" autocomplete="off">
            <input type="hidden" name="id_user" value="<?= $edit['id_user'] ?? '' ?>">

            <label for="nama_user">Nama Pengguna</label>
            <input type="text" name="nama_user" id="nama_user" maxlength="50" required
                   value="<?= $edit ? bersih($edit['nama_user']) : '' ?>">

            <label for="password">Kata Sandi <?= $edit ? '(kosongkan bila tidak diubah)' : '' ?></label>
            <input type="password" name="password" id="password" <?= $edit ? '' : 'required' ?>>

            <div class="form-aksi">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a href="user.php" class="btn btn-batal">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="panel panel-tabel">
        <div class="panel-kepala">
            <h3>Daftar Akun Admin</h3>
        </div>
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Nama Pengguna</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $r['id_user'] ?></td>
                            <td>
                                <?= bersih($r['nama_user']) ?>
                                <?php if ($r['id_user'] == $_SESSION['id_user']): ?>
                                    <span class="lencana lencana-anda">Anda</span>
                                <?php endif; ?>
                            </td>
                            <td class="aksi">
                                <a href="user.php?edit=<?= $r['id_user'] ?>" class="btn-mini btn-ubah">Ubah</a>
                                <a href="user.php?hapus=<?= $r['id_user'] ?>" class="btn-mini btn-hapus"
                                   onclick="return confirm('Hapus akun ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>
