// Skrip kecil untuk panel admin

// Buka/tutup sidebar di layar kecil
var tombol = document.getElementById('toggleSidebar');
var sidebar = document.getElementById('sidebar');
if (tombol && sidebar) {
    tombol.addEventListener('click', function () {
        sidebar.classList.toggle('tampil');
    });
}

// Pencarian sederhana di tabel (filter baris berdasarkan kolom teks)
var kotakCari = document.querySelectorAll('.cari');
kotakCari.forEach(function (input) {
    input.addEventListener('keyup', function () {
        var kata = this.value.toLowerCase();
        var tabel = document.getElementById(this.dataset.tabel);
        if (!tabel) return;
        var baris = tabel.querySelectorAll('tbody tr');
        baris.forEach(function (tr) {
            // lewati baris "kosong"
            if (tr.querySelector('.kosong')) return;
            var teks = tr.innerText.toLowerCase();
            tr.style.display = teks.indexOf(kata) > -1 ? '' : 'none';
        });
    });
});

// Sembunyikan notifikasi otomatis setelah beberapa detik
var notif = document.querySelector('.notif');
if (notif) {
    setTimeout(function () {
        notif.style.opacity = '0';
        setTimeout(function () { notif.remove(); }, 400);
    }, 3500);
}
