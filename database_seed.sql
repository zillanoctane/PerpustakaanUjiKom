-- ============================================================
-- Data contoh untuk database `perpustakaan`
-- Import lewat phpMyAdmin SETELAH struktur tabel (perpustakaan.sql) dibuat.
-- ============================================================

USE `perpustakaan`;

-- Akun admin awal (nama: admin, sandi: admin123)
INSERT INTO `user` (`nama_user`, `password`) VALUES
('admin', '$2y$10$yZ64tidNPwUHPsOd1T30EO2K50aNKiDAujo2wJEAqZ/o1GNe8ROiO');

-- Kategori buku
INSERT INTO `kategori_buku` (`kategori`) VALUES
('Novel'),
('Pelajaran'),
('Komik'),
('Sejarah'),
('Teknologi');

-- Buku
INSERT INTO `buku` (`id_kategori`, `judul`) VALUES
(1, 'Laskar Pelangi'),
(1, 'Bumi Manusia'),
(2, 'Matematika SMA Kelas X'),
(3, 'One Piece Vol. 1'),
(4, 'Sejarah Indonesia Modern'),
(5, 'Belajar Pemrograman PHP'),
(1, 'Negeri 5 Menara'),
(5, 'Dasar Jaringan Komputer');

-- Anggota
INSERT INTO `anggota` (`nama`) VALUES
('Budi Santoso'),
('Siti Aminah'),
('Rian Hidayat'),
('Dewi Lestari'),
('Agus Salim');

-- Peminjaman
INSERT INTO `peminjaman` (`id_buku`, `id_anggota`, `tgl_pinjam`) VALUES
(1, 1, '2026-05-20'),
(3, 2, '2026-05-22'),
(6, 3, '2026-06-01'),
(2, 4, '2026-06-03'),
(8, 1, '2026-06-05');
