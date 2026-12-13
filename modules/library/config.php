
<?php

session_start();

// ==========================================
// DATABASE CONFIGURATION
// ==========================================

define('DB_HOST', getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: '127.0.0.1');

define('DB_PORT', getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: '3306');

define(
    'DB_NAME',
    getenv('MYSQL_DATABASE')
    ?: getenv('MYSQLDATABASE')
    ?: getenv('DB_NAME')
    ?: 'datatugas11'
);

define('DB_USER', getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root');

define('DB_PASS', getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') ?: '');

// ==========================================
// UPLOAD CONFIGURATION
// ==========================================

const MAX_UPLOAD_SIZE = 100 * 1024 * 1024;

const UPLOAD_DIR = __DIR__ . '/uploads/';
const UPLOAD_URL = 'uploads/';

// ==========================================
// DATABASE CONNECTION
// ==========================================

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST .
           ';port=' . DB_PORT .
           ';dbname=' . DB_NAME .
           ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $ex) {
        error_log('Library database error: ' . $ex->getMessage());

        http_response_code(500);
        exit('Koneksi database Library gagal. Periksa konfigurasi Railway.');
    }

    return $pdo;
}
