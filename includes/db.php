<?php
/**
 * db.php
 * Koneksi database MySQL/MariaDB memakai PDO.
 * Sesuaikan konfigurasi di bawah dengan pengaturan XAMPP Anda.
 */

// ====== KONFIGURASI DATABASE ======
const DB_HOST = 'localhost';
const DB_NAME = 'portal_multimedia';
const DB_USER = 'root';   // default XAMPP
const DB_PASS = '';       // default XAMPP: kosong
const DB_CHARSET = 'utf8mb4';

/**
 * Mengembalikan satu koneksi PDO yang dipakai ulang (singleton).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $opsi = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // prepared statements asli
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opsi);
        } catch (PDOException $ex) {
            // Jangan bocorkan detail error ke pengunjung
            http_response_code(500);
            exit('Koneksi database gagal. Periksa konfigurasi di includes/db.php '
               . 'dan pastikan MySQL di XAMPP sudah berjalan serta database sudah diimpor.');
        }
    }

    return $pdo;
}
