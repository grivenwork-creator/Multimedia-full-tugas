
<?php
/**
 * functions.php
 * Fungsi bantu seluruh halaman dan modul Portal Multimedia.
 */

// ===== KONFIGURASI UMUM =====

if (!defined('BASE_URL')) {
    $baseUrlEnv = getenv('APP_BASE_URL');

    if ($baseUrlEnv !== false) {
        define('BASE_URL', rtrim($baseUrlEnv, '/'));
    } else {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $isLocal = in_array(
            strtolower(explode(':', $host)[0]),
            ['localhost', '127.0.0.1']
        );

        define(
            'BASE_URL',
            $isLocal ? '/portal-multimedia' : ''
        );
    }
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', ROOT_PATH . '/uploads');
}
