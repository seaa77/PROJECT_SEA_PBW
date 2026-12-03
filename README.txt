MY LITTLE UNIVERSE
==================

Struktur folder:
- index.html       : struktur halaman website
- js/script.js    : interaksi JavaScript
- assets/          : tempat menyimpan foto/aset lokal (opsional)

Teknologi:
- HTML5
- Bootstrap 5 melalui CDN (untuk layout dan komponen)
- Bootstrap Icons melalui CDN
- Vanilla JavaScript (untuk jam, tanggal, slider galeri, dan dark mode)

Cara menjalankan website:
1. Ekstrak ZIP.
2. Buka index.html di browser.
3. Pastikan internet aktif karena Bootstrap, Bootstrap Icons, Google Fonts,
   dan foto contoh dimuat melalui CDN/URL eksternal.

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
6. Buka login.php melalui server lokal, misalnya
   http://localhost/PROJECT_SEA/login.php.

Catatan:
- CSS custom terpisah tidak digunakan sesuai permintaan.
- Ganti [Nama Kamu] di index.html dengan nama sendiri.
- Ganti tautan sosial media dan email di bagian footer.
- Foto profil dan foto galeri dapat diganti sesuai kebutuhan.
- Login mengambil data dari tabel users dan menggunakan prepared statement.
- Password akun harus dibuat dengan password_hash(); login memeriksanya
  menggunakan password_verify().
