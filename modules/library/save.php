
<?php

require __DIR__ . '/config.php';

// ==========================================
// VALIDASI REQUEST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_home();
}

verify_csrf();

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
) ?: 0;

$title = trim((string)($_POST['title'] ?? ''));

$description = trim(
    (string)($_POST['description'] ?? '')
);

$newUpload = null;

// ==========================================
// VALIDASI JUDUL
// ==========================================

if ($title === '') {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Judul aset wajib diisi.'
    ];

    redirect_home();
}

// ==========================================
// PROSES PENYIMPANAN
// ==========================================

try {

    $pdo = db();

    // Periksa data lama
    $existing = null;

    if ($id > 0) {

        $stmt = $pdo->prepare(
            'SELECT * FROM multimedia WHERE id = ?'
        );

        $stmt->execute([$id]);

        $existing = $stmt->fetch();

        if (!$existing) {
            throw new RuntimeException(
                'Data aset tidak ditemukan.'
            );
        }
    }

    // ======================================
    // VALIDASI FILE UPLOAD
    // ======================================

    $fileError = $_FILES['media_file']['error']
        ?? UPLOAD_ERR_NO_FILE;

    if ($fileError !== UPLOAD_ERR_NO_FILE) {

        switch ($fileError) {

            case UPLOAD_ERR_OK:
                break;

            case UPLOAD_ERR_INI_SIZE:
                throw new RuntimeException(
                    'Ukuran file melebihi batas upload_max_filesize PHP.'
                );

            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException(
                    'Ukuran file melebihi batas formulir.'
                );

            case UPLOAD_ERR_PARTIAL:
                throw new RuntimeException(
                    'File hanya berhasil diunggah sebagian.'
                );

            case UPLOAD_ERR_NO_TMP_DIR:
                throw new RuntimeException(
                    'Folder temporary upload PHP tidak ditemukan.'
                );

            case UPLOAD_ERR_CANT_WRITE:
                throw new RuntimeException(
                    'PHP tidak dapat menulis file ke penyimpanan.'
                );

            case UPLOAD_ERR_EXTENSION:
                throw new RuntimeException(
                    'Upload dihentikan oleh ekstensi PHP.'
                );

            default:
                throw new RuntimeException(
                    'Kesalahan upload. Kode: ' . $fileError
                );
        }

        $newUpload = store_upload(
            $_FILES['media_file']
        );

    } elseif (!$existing) {

        throw new RuntimeException(
            'Pilih file yang ingin diunggah.'
        );
    }

    // ======================================
    // EDIT ASET
    // ======================================

    if ($existing) {

        $path = $newUpload['path']
            ?? $existing['filepath'];

        $filename = $newUpload['filename']
            ?? $existing['filename'];

        $type = $newUpload['type']
            ?? $existing['file_type'];

        $stmt = $pdo->prepare(
            'UPDATE multimedia
             SET title = ?,
                 description = ?,
                 filename = ?,
                 filepath = ?,
                 file_type = ?
             WHERE id = ?'
        );

        $stmt->execute([
            $title,
            $description,
            $filename,
            $path,
            $type,
            $id
        ]);

        // Hapus file lama setelah update berhasil
        if ($newUpload) {

            delete_local_file(
                (string)$existing['filepath']
            );
        }

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Detail aset berhasil diperbarui.'
        ];

    } else {

        // ==================================
        // TAMBAH ASET BARU
        // ==================================

        if (!$newUpload) {
            throw new RuntimeException(
                'File upload tidak ditemukan.'
            );
        }

        $stmt = $pdo->prepare(
            'INSERT INTO multimedia
            (
                title,
                description,
                filename,
                filepath,
                file_type,
                uploaded_at
            )
            VALUES (?, ?, ?, ?, ?, NOW())'
        );

        $stmt->execute([
            $title,
            $description,
            $newUpload['filename'],
            $newUpload['path'],
            $newUpload['type']
        ]);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'File multimedia berhasil diunggah.'
        ];
    }

} catch (Throwable $e) {

    // Bersihkan file baru jika proses gagal
    if (
        is_array($newUpload) &&
        isset($newUpload['path'])
    ) {
        delete_local_file(
            $newUpload['path']
        );
    }

    error_log(
        'Library Multimedia Error: ' . $e->getMessage()
    );

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Gagal menyimpan aset: ' . $e->getMessage()
    ];
}

// ==========================================
// KEMBALI KE HALAMAN UTAMA
// ==========================================

redirect_home();
