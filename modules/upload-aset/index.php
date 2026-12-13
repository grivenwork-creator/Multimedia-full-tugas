
<?php
require_once __DIR__ . '/Koneksi.php';

$pesan = '';
$status = '';

$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// HAPUS ASET
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['hapus'];

    $stmt = $pdo->prepare("SELECT file_name FROM assets WHERE id = ?");
    $stmt->execute([$id]);
    $asset = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($asset) {
        $path = $uploadDir . basename($asset['file_name']);

        if (is_file($path)) {
            unlink($path);
        }

        $stmt = $pdo->prepare("DELETE FROM assets WHERE id = ?");
        $stmt->execute([$id]);

        $pesan = "Aset berhasil dihapus!";
        $status = "success";
    }
}

// UPLOAD ASET
if (isset($_POST['upload'])) {

    $title = trim($_POST['title'] ?? '');

    if ($title === '') {
        $pesan = "Judul aset wajib diisi!";
        $status = "error";

    } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $pesan = "Silakan pilih file terlebih dahulu!";
        $status = "error";

    } else {

        $file = $_FILES['file'];
        $maxSize = 50 * 1024 * 1024;

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'audio/mpeg' => 'mp3',
            'audio/wav' => 'wav',
            'audio/ogg' => 'ogg',
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            'application/pdf' => 'pdf'
        ];

        if ($file['size'] > $maxSize) {
            $pesan = "Ukuran maksimal file adalah 50 MB!";
            $status = "error";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $pesan = "Format file tidak didukung!";
                $status = "error";

            } else {

                $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                $destination = $uploadDir . $fileName;

                if (move_uploaded_file($file['tmp_name'], $destination)) {

                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO assets
                            (title, file_name, file_type, file_size)
                            VALUES (?, ?, ?, ?)
                        ");

                        $stmt->execute([
                            $title,
                            $fileName,
                            $mime,
                            $file['size']
                        ]);

                        $pesan = "Aset berhasil diunggah!";
                        $status = "success";

                    } catch (PDOException $e) {
                        unlink($destination);
                        $pesan = "Gagal menyimpan data aset!";
                        $status = "error";
                    }

                } else {
                    $pesan = "Gagal mengunggah file!";
                    $status = "error";
                }
            }
        }
    }
}

// AMBIL DAFTAR ASET
$stmt = $pdo->query("SELECT * FROM assets ORDER BY id DESC");
$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

function ukuranFile($bytes) {
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . ' MB';
    }

    return round($bytes / 1024, 2) . ' KB';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Multimedia Asset Manager</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 40px 20px;
    font-family: Arial, sans-serif;
    background: #f1f1f8;
}

.container {
    max-width: 1150px;
    margin: auto;
    background: white;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

h1 {
    font-size: 30px;
    margin-top: 15px;
    margin-bottom: 25px;
}

h2 {
    font-size: 23px;
    margin-top: 40px;
    margin-bottom: 25px;
}

label {
    font-size: 18px;
    font-weight: bold;
}

input[type="text"] {
    width: 100%;
    padding: 13px;
    margin-top: 10px;
    margin-bottom: 20px;
    border: 1px solid #aaa;
    border-radius: 3px;
    font-size: 16px;
}

input[type="file"] {
    margin-top: 18px;
    margin-bottom: 25px;
    font-size: 16px;
}

button {
    border: none;
    background: #087bfa;
    color: white;
    padding: 13px 22px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #005bc4;
}

hr {
    margin-top: 40px;
    border: none;
    border-top: 1px solid #ccc;
}

.alert {
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.success {
    background: #d4edda;
    color: #155724;
}

.error {
    background: #f8d7da;
    color: #721c24;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #087bfa;
    color: white;
    padding: 14px;
    text-align: left;
    font-size: 17px;
}

td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.preview {
    width: 120px;
    max-height: 100px;
    object-fit: contain;
}

audio {
    width: 160px;
}

.hapus {
    background: #dc3545;
    padding: 9px 13px;
}

.hapus:hover {
    background: #a71d2a;
}

@media(max-width: 700px) {
    .container {
        padding: 15px;
        overflow-x: auto;
    }

    table {
        min-width: 750px;
    }

    h1 {
        font-size: 23px;
    }
}

</style>
</head>

<body>

<div class="container">

    <h1>Upload Aset Game & Web Multimedia</h1>

    <?php if ($pesan): ?>
        <div class="alert <?= $status ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM UPLOAD -->

    <form method="POST" enctype="multipart/form-data">

        <label>Judul / Nama Aset:</label>

        <input
            type="text"
            name="title"
            placeholder="Contoh: Background Musik / Karakter Sprite"
            required
        >

        <label>Pilih File (Gambar/Audio/Video):</label>
        <br>

        <input
            type="file"
            name="file"
            accept="image/*,audio/*,video/*,.pdf"
            required
        >

        <br>

        <button type="submit" name="upload">
            Upload Aset
        </button>

    </form>

    <hr>

    <!-- DAFTAR ASET -->

    <h2>Daftar Aset Tersimpan di Server</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Preview / Media</th>
                <th>Judul</th>
                <th>Tipe</th>
                <th>Ukuran</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($assets) > 0): ?>

            <?php $no = 1; ?>

            <?php foreach ($assets as $asset): ?>

                <?php
                $url = 'uploads/' . rawurlencode($asset['file_name']);
                $type = $asset['file_type'];
                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>

                        <?php if (str_starts_with($type, 'image/')): ?>

                            <img
                                src="<?= htmlspecialchars($url) ?>"
                                class="preview"
                                alt="Preview"
                            >

                        <?php elseif (str_starts_with($type, 'audio/')): ?>

                            <audio controls>
                                <source src="<?= htmlspecialchars($url) ?>">
                            </audio>

                        <?php elseif (str_starts_with($type, 'video/')): ?>

                            <video
                                src="<?= htmlspecialchars($url) ?>"
                                class="preview"
                                controls
                            ></video>

                        <?php else: ?>

                            <a href="<?= htmlspecialchars($url) ?>" target="_blank">
                                Lihat PDF
                            </a>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= htmlspecialchars($asset['title']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($type) ?>
                    </td>

                    <td>
                        <?= ukuranFile($asset['file_size']) ?>
                    </td>

                    <td>

                        <form method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus aset ini?')">

                            <button
                                type="submit"
                                name="hapus"
                                value="<?= (int)$asset['id'] ?>"
                                class="hapus"
                            >
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6">
                    Belum ada aset yang diunggah.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>
