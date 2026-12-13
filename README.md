# Portal Tugas Multimedia (Tahap 1: Kerangka)

## Instalasi XAMPP
1. Salin folder `portal-multimedia` ke `C:\xampp\htdocs\` (Windows) atau `/opt/lampp/htdocs/` (Linux).
2. Buka XAMPP Control Panel, Start **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin` -> tab **Import** -> pilih `database/portal_multimedia.sql` -> **Import**.
4. Cek `includes/db.php` (default XAMPP: user `root`, password kosong).
5. Jika nama folder bukan `portal-multimedia`, ubah `BASE_URL` di `includes/functions.php`.
6. Pastikan `uploads/` dapat ditulis. Pastikan `mod_headers`/`AllowOverride All` aktif agar `.htaccess` bekerja.
7. Buka `http://localhost/portal-multimedia/`.
# Multimedia-full-tugas
