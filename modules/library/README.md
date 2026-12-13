# Library Multimedia — PHP Native + MySQL

Website manajemen aset multimedia dengan CRUD, pencarian, filter kategori, upload dan preview file.

## 1. Kebutuhan
- PHP 8.0+ (disarankan PHP 8.1+)
- MySQL / MariaDB
- Apache (XAMPP, MAMP, Laragon, atau php -S)
- Ekstensi PHP `pdo_mysql` dan `fileinfo`

## 2. Instalasi lokal
1. Ekstrak folder `library_multimedia` ke document root server lokal.
   - XAMPP macOS: biasanya `/Applications/XAMPP/xamppfiles/htdocs/`
   - MAMP: folder `htdocs` yang dikonfigurasi di MAMP.
2. Buka `config.php`, sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
3. Pastikan database `datatugas11` dan tabel `multimedia` tersedia.
4. Pastikan folder `uploads/` bisa ditulisi oleh PHP.
5. Jalankan Apache dan MySQL, lalu buka `http://localhost/library_multimedia/`.

## 3. Struktur tabel yang diharapkan
Website ini memakai tabel yang terlihat pada screenshot:
- `id`
- `title`
- `description`
- `file_path`
- `file_type`
- `uploaded_at`

Jika tabel belum ada, jalankan `database.sql` melalui phpMyAdmin. Jangan jalankan CREATE TABLE jika tabel lama sudah ada dan berisi data.

## 4. Catatan kompatibilitas
- Kategori mendukung nilai `image`, `video`, `audio`, `other`, serta ekstensi lama seperti `jpg`, `mp4`, dan `mp3`.
- Path file lama seperti `uploads/nama_file.jpg` tetap ditampilkan jika file tersebut memang tersedia di folder `uploads/` milik project.
- File baru disimpan dengan nama acak untuk menghindari bentrok nama.
- Batas upload aplikasi 100 MB; batas PHP (`upload_max_filesize` dan `post_max_size`) juga perlu minimal 100M.
- Saat menghapus aset, file fisik hanya dihapus jika path-nya berada di folder `uploads/` lokal project ini.

## 5. Keamanan dasar
Menggunakan prepared statements, escaping output, token CSRF, validasi ekstensi, dan nama file acak. Untuk penggunaan online, tambahkan autentikasi/login, pembatasan akses, HTTPS, backup, dan aturan server agar file di `uploads/` tidak dapat menjalankan script PHP.
