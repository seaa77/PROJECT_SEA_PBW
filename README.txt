MY LITTLE UNIVERSE
==================

Struktur folder:
- index.html       : struktur halaman website
- js/script.js     : interaksi JavaScript
- assets/          : tempat menyimpan foto/aset lokal (opsional)
- admin/           : halaman admin, pengelolaan article, dan helper upload
- login/           : halaman login dan proses logout

Teknologi:
- HTML5
- Bootstrap 5 melalui CDN (untuk layout dan komponen)
- Bootstrap Icons melalui CDN
- Vanilla JavaScript (untuk jam, tanggal, slider galeri, dan dark mode)

Menyiapkan halaman login:
1. Jalankan Apache dan MySQL melalui Laragon.
2. Pastikan pengaturan koneksi di koneksi.php sesuai dengan MySQL lokal.
3. Impor database.sql melalui phpMyAdmin atau klien MySQL.
4. Buat akun dengan menyimpan hash password, bukan password asli. Buat hash
   menggunakan PHP:
   php -r "echo password_hash('PasswordAnda', PASSWORD_DEFAULT), PHP_EOL;"
5. Salin hasil hash tersebut ke perintah SQL berikut, lalu jalankan:
   INSERT INTO users (username, password_hash)
   VALUES ('nama_pengguna', 'HASIL_HASH_DARI_PHP');
6. Buka login/login.php melalui server lokal, misalnya
   http://localhost/PROJECT_SEA/login/login.php.

Fitur data article:
1. Halaman index.php membaca artikel secara dinamis dari tabel article.
2. Setelah login, halaman admin/index.php?page=dashboard menampilkan dashboard.
3. Menu Article membuka admin/index.php?page=article dan menampilkan daftar artikel.
4. Tambah, edit, dan hapus artikel menggunakan modal Bootstrap.
5. Gambar yang diunggah disimpan otomatis ke folder img.
6. Format gambar yang diterima adalah JPG, PNG, dan WebP dengan ukuran maksimal 2 MB.

Catatan:
- CSS custom terpisah tidak digunakan sesuai permintaan.
- Ganti [Nama Kamu] di index.html dengan nama sendiri.
- Ganti tautan sosial media dan email di bagian footer.
- Foto profil dan foto galeri dapat diganti sesuai kebutuhan.
- Login mengambil data dari tabel users dan menggunakan prepared statement.
- Password akun harus dibuat dengan password_hash(); login memeriksanya
  menggunakan password_verify().
