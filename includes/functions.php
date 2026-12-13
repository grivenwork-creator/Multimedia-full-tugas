
<?php
/**
 * functions.php
 * Fungsi bantu seluruh halaman dan modul Portal Multimedia.
 */

// ===== KONFIGURASI UMUM =====
if (!defined('BASE_URL')) {
    $host = $_SERVER['HTTP_HOST'] ?? '';

    if (
        strpos($host, 'railway.app') !== false ||
        strpos($host, 'up.railway.app') !== false
    ) {
        define('BASE_URL', '');
    } else {
        define('BASE_URL', '/portal-multimedia');
    }
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', ROOT_PATH . '/uploads');
}

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output HTML */
function e($teks): string
{
    return htmlspecialchars(
        (string) $teks,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/** Membuat URL */
function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Daftar 11 tugas.
 */
function daftar_tugas(): array
{
    return [
        [
            'no' => 1,
            'slug' => 'upload-aset',
            'icon' => '🗂️',
            'judul' => 'Manajemen Aset Multimedia',
            'badge' => 'Web & Database',
            'tag' => 'PHP · MySQL',
            'desc' => 'Aplikasi unggah dan pengelolaan aset gambar serta audio (JPG, PNG, MP3, WAV, OGG) untuk kebutuhan web dan game multimedia dengan pratinjau langsung.'
        ],
        [
            'no' => 2,
            'slug' => 'network-scanner',
            'icon' => '📡',
            'judul' => 'AI Network & Server Scanner',
            'badge' => 'AI & Jaringan',
            'tag' => 'PHP · cURL',
            'desc' => 'Pemindai jaringan dan server untuk menganalisis alamat IP, waktu latensi, status HTTP, software server, serta estimasi kualitas jaringan target.'
        ],
        [
            'no' => 3,
            'slug' => 'quiz-sejarah',
            'icon' => '🇮🇩',
            'judul' => 'Quiz Sejarah Indonesia',
            'badge' => 'Edukasi & Audio',
            'tag' => 'HTML · JavaScript',
            'desc' => 'Kuis interaktif pengetahuan sejarah Indonesia terdiri dari 10 soal pilihan ganda dengan penghitungan skor otomatis dan ringkasan hasil akhir.'
        ],
        [
            'no' => 4,
            'slug' => 'flashcard-tts',
            'icon' => '🔊',
            'judul' => 'Flashcard & Generator Suara AI (TTS)',
            'badge' => 'AI & Jaringan',
            'tag' => 'PHP · Audio TTS',
            'desc' => 'Aplikasi Text-to-Speech berbasis PHP untuk mengubah kartu flashcard maupun kalimat bebas berbahasa Indonesia menjadi audio narasi otomatis.'
        ],
        [
            'no' => 5,
            'slug' => 'vision-ai',
            'icon' => '👁️',
            'judul' => 'Game AI Vision Multi-Target',
            'badge' => 'AI & Jaringan',
            'tag' => 'PHP · TensorFlow.js',
            'desc' => 'Permainan deteksi objek menggunakan TensorFlow.js dan MobileNet yang memvalidasi gambar unggahan pemain terhadap misi target acak.'
        ],
        [
            'no' => 6,
            'slug' => 'catur',
            'icon' => '♟️',
            'judul' => 'Permainan Catur',
            'badge' => 'Game',
            'tag' => 'HTML · JavaScript',
            'desc' => 'Permainan papan catur berbasis web dengan pencatatan riwayat langkah, promosi bidak, antarmuka responsif, dan dukungan tema terang/gelap.'
        ],
        [
            'no' => 7,
            'slug' => 'webamp',
            'icon' => '🎵',
            'judul' => 'WebAmp (Pemutar Musik Klasik)',
            'badge' => 'Edukasi & Audio',
            'tag' => 'HTML5 · Web Audio',
            'desc' => 'Pemutar audio web bergaya Winamp klasik lengkap dengan tampilan LCD, visualisasi spektrum audio, equalizer, dan pengelola playlist lagu.'
        ],
        [
            'no' => 8,
            'slug' => 'neon-snake',
            'icon' => '🐍',
            'judul' => 'Neon Snake',
            'badge' => 'Game',
            'tag' => 'HTML5 · Canvas',
            'desc' => 'Permainan ular Neon Snake dengan visual neon, efek cahaya, kontrol arah, sistem skor, dan rekor tertinggi.'
        ],
        [
            'no' => 9,
            'slug' => 'tts-silang',
            'icon' => '✏️',
            'judul' => 'Teka-Teki Silang 25×25',
            'badge' => 'Edukasi & Audio',
            'tag' => 'HTML · JavaScript',
            'desc' => 'Teka-teki silang interaktif bergaya papan tulis dengan petunjuk mendatar & menurun, pemeriksaan jawaban, bantuan huruf, dan pengaturan zoom.'
        ],
        [
            'no' => 10,
            'slug' => 'tetris',
            'icon' => '🧱',
            'judul' => 'Tetris Saku',
            'badge' => 'Game',
            'tag' => 'HTML5 · Canvas',
            'desc' => 'Permainan Tetris bergaya konsol genggam retro dengan penghitungan skor, level, dan rekor tertinggi.'
        ],
        [
            'no' => 11,
            'slug' => 'library',
            'icon' => '📚',
            'judul' => 'Library Multimedia',
            'badge' => 'Web & Database',
            'tag' => 'PHP · MySQL',
            'desc' => 'Pustaka multimedia untuk mengunggah, mengelola, mencari, dan mempratinjau file gambar, video, dan audio dalam satu tempat.'
        ],
    ];
}

/** Kelas CSS badge */
function kelas_badge(string $kategori): string
{
    switch ($kategori) {
        case 'Edukasi & Audio':
            return 'badge-ungu';

        case 'Game':
            return 'badge-teal';

        default:
            return 'badge-biru';
    }
}

/** Format ukuran file */
function format_ukuran(int $byte): string
{
    $satuan = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    $nilai = (float) $byte;

    while ($nilai >= 1024 && $i < count($satuan) - 1) {
        $nilai /= 1024;
        $i++;
    }

    return ($i === 0
        ? (string) (int) $nilai
        : number_format($nilai, 2, ',', '.')
    ) . ' ' . $satuan[$i];
}

/** Alamat IP klien */
function ip_klien(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Nama file acak */
function nama_file_acak(string $ekstensi): string
{
    return bin2hex(random_bytes(16)) . '.' . strtolower($ekstensi);
}

/** Validasi upload */
function validasi_upload(
    array $file,
    array $diizinkan,
    int $batasByte
): array {

    $gagal = fn(string $pesan) => [
        'ok' => false,
        'pesan' => $pesan,
        'ekstensi' => '',
        'mime' => ''
    ];

    if (!isset($file['error']) || is_array($file['error'])) {
        return $gagal('Permintaan upload tidak valid.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;

        case UPLOAD_ERR_NO_FILE:
            return $gagal('Pilih file terlebih dahulu.');

        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return $gagal('Ukuran file melebihi batas server.');

        default:
            return $gagal('Terjadi kesalahan saat mengunggah file.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return $gagal('File upload tidak valid.');
    }

    if ($file['size'] > $batasByte) {
        return $gagal(
            'Ukuran file melebihi batas ' .
            format_ukuran($batasByte) . '.'
        );
    }

    $ekstensi = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!isset($diizinkan[$ekstensi])) {
        return $gagal(
            'Ekstensi file .' . $ekstensi . ' tidak diizinkan.'
        );
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($file['tmp_name']);

    if (!in_array($mime, $diizinkan[$ekstensi], true)) {
        return $gagal(
            'Jenis file tidak sesuai dengan ekstensinya (' .
            $mime . ').'
        );
    }

    return [
        'ok' => true,
        'pesan' => '',
        'ekstensi' => $ekstensi,
        'mime' => $mime
    ];
}

/** Token CSRF */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

/** Input CSRF */
function csrf_input(): string
{
    return '<input type="hidden" name="csrf" value="' .
        e(csrf_token()) . '">';
}

/** Validasi CSRF */
function csrf_valid(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}

/** Respons JSON */
function kirim_json(array $data, int $status = 200): void
{
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}
