
<?php

/**
 * Database connection
 * Mendukung XAMPP lokal dan Railway production.
 */

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        // Database configuration
        $host = getenv('DB_HOST')
            ?: (getenv('MYSQLHOST') ?: '127.0.0.1');

        $port = getenv('DB_PORT')
            ?: (getenv('MYSQLPORT') ?: '3306');

        $name = getenv('DB_NAME')
            ?: (getenv('MYSQL_DATABASE')
            ?: (getenv('MYSQLDATABASE') ?: 'portal_multimedia'));

        $user = getenv('DB_USER')
            ?: (getenv('MYSQLUSER') ?: 'root');

        $pass = getenv('DB_PASS')
            ?: (getenv('MYSQLPASSWORD') ?: '');

        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {

            $pdo = new PDO($dsn, $user, $pass, $options);

        } catch (PDOException $ex) {

            error_log('Database connection failed: ' . $ex->getMessage());

            http_response_code(500);

            exit('Koneksi database gagal. Silakan periksa konfigurasi server.');
        }
    }

    return $pdo;
}
