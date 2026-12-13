
<?php

session_start();

// ==========================================
// DATABASE CONFIGURATION
// ==========================================

const DB_HOST = '127.0.0.1';
const DB_NAME = 'datatugas11';
const DB_USER = 'root';
const DB_PASS = '';

// ==========================================
// UPLOAD CONFIGURATION
// ==========================================

const MAX_UPLOAD_SIZE = 100 * 1024 * 1024;

const UPLOAD_DIR = __DIR__ . '/uploads/';
const UPLOAD_URL = 'uploads/';

// ==========================================
// DATABASE CONNECTION
// ==========================================

function db(): PDO {

    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST .
           ';dbname=' . DB_NAME .
           ';charset=utf8mb4';

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

// ==========================================
// HTML ESCAPE
// ==========================================

function e(?string $value): string {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// ==========================================
// CSRF PROTECTION
// ==========================================

function csrf_token(): string {

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(csrf_token(), $token)
    ) {
        http_response_code(419);

        exit(
            'Sesi formulir berakhir. Muat ulang halaman, lalu coba lagi.'
        );
    }
}

// ==========================================
// REDIRECT
// ==========================================

function redirect_home(string $query = ''): never {

    header(
        'Location: index.php' .
        ($query !== '' ? '?' . $query : '')
    );

    exit;
}

// ==========================================
// DETECT FILE TYPE
// ==========================================

function detect_file_type(
    string $mime,
    string $extension
): string {

    if (str_starts_with($mime, 'image/')) {
        return 'image';
    }

    if (str_starts_with($mime, 'video/')) {
        return 'video';
    }

    if (str_starts_with($mime, 'audio/')) {
        return 'audio';
    }

    return 'other';
}

// ==========================================
// STORE UPLOAD
// ==========================================

function store_upload(array $file): array {

    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException(
            'Upload PHP gagal. Kode error: ' . $error
        );
    }

    // Periksa file temporary
    $tmpName = $file['tmp_name'] ?? '';

    if (
        $tmpName === '' ||
        !is_uploaded_file($tmpName)
    ) {
        throw new RuntimeException(
            'File temporary tidak valid. Periksa konfigurasi upload PHP XAMPP.'
        );
    }

    // Periksa ukuran
    $size = (int)($file['size'] ?? 0);

    if ($size <= 0) {
        throw new RuntimeException(
            'File kosong atau tidak terbaca.'
        );
    }

    if ($size > MAX_UPLOAD_SIZE) {
        throw new RuntimeException(
            'Ukuran file maksimal 100 MB.'
        );
    }

    // Periksa ekstensi
    $original = (string)($file['name'] ?? 'file');

    $extension = strtolower(
        pathinfo($original, PATHINFO_EXTENSION)
    );

    $allowed = [
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'svg', 'mp4', 'webm', 'mov',
        'mp3', 'wav', 'ogg', 'm4a',
        'pdf', 'doc', 'docx', 'ppt', 'pptx',
        'xls', 'xlsx', 'txt', 'zip'
    ];

    if (!in_array($extension, $allowed, true)) {
        throw new RuntimeException(
            'Format file belum didukung.'
        );
    }

    // Periksa MIME
    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($tmpName);

    if ($mime === false) {
        throw new RuntimeException(
            'Tipe file tidak dapat dibaca.'
        );
    }

    // Pastikan folder uploads tersedia
    if (!is_dir(UPLOAD_DIR)) {

        if (!mkdir(UPLOAD_DIR, 0775, true)) {
            throw new RuntimeException(
                'Folder uploads gagal dibuat.'
            );
        }
    }

    if (!is_writable(UPLOAD_DIR)) {
        throw new RuntimeException(
            'PHP tidak memiliki izin menulis ke folder uploads.'
        );
    }

    // Nama file unik
    $filename = bin2hex(random_bytes(12)) . '.' . $extension;

    $destination = UPLOAD_DIR . $filename;

    // Pindahkan file
    if (!move_uploaded_file($tmpName, $destination)) {

        $lastError = error_get_last();

        throw new RuntimeException(
            'Gagal memindahkan file. ' .
            ($lastError['message'] ?? 'Penyebab belum diketahui.')
        );
    }

    return [
        'path' => UPLOAD_URL . $filename,
        'filename' => $original,
        'type' => detect_file_type($mime, $extension),
    ];
}

// ==========================================
// DELETE LOCAL FILE
// ==========================================

function delete_local_file(string $path): void {

    if (!str_starts_with($path, UPLOAD_URL)) {
        return;
    }

    $filename = substr(
        $path,
        strlen(UPLOAD_URL)
    );

    if (
        $filename === '' ||
        basename($filename) !== $filename
    ) {
        return;
    }

    $target = UPLOAD_DIR . $filename;

    if (is_file($target)) {

        if (!unlink($target)) {
            error_log(
                'Gagal menghapus file: ' . $target
            );
        }
    }
}
