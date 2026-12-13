
<?php

require __DIR__ . '/config.php';

// ==========================================
// DATABASE & DATA
// ==========================================

try {
    $pdo = db();

    $q = trim((string)($_GET['q'] ?? ''));
    $filter = (string)($_GET['type'] ?? 'all');

    $allowedFilters = ['all', 'image', 'video', 'audio', 'other'];

    if (!in_array($filter, $allowedFilters, true)) {
        $filter = 'all';
    }

    $sql = "SELECT * FROM multimedia WHERE 1=1";
    $params = [];

    if ($q !== '') {
        $sql .= " AND (title LIKE :q1 OR description LIKE :q2)";
        $params['q1'] = '%' . $q . '%';
        $params['q2'] = '%' . $q . '%';
    }

    if ($filter !== 'all') {
        $sql .= " AND LOWER(file_type) IN (:type, :legacy)";

        $legacy = [
            'image' => 'jpg',
            'video' => 'mp4',
            'audio' => 'mp3',
            'other' => 'pdf'
        ][$filter];

        $params['type'] = $filter;
        $params['legacy'] = $legacy;
    }

    $sql .= " ORDER BY uploaded_at DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $items = $stmt->fetchAll();

    $countStmt = $pdo->query(
        "SELECT COUNT(*) FROM multimedia"
    );

    $total = (int)$countStmt->fetchColumn();

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

} catch (Throwable $e) {

    http_response_code(500);

    echo '<h2>Terjadi kesalahan aplikasi</h2>';

    echo '<pre>' . htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    ) . '</pre>';

    exit;
}

// ==========================================
// HELPER FUNCTIONS
// ==========================================

function item_kind(array $item): string {

    $type = strtolower(
        (string)($item['file_type'] ?? '')
    );

    if (in_array($type, [
        'image', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'
    ], true)) {
        return 'image';
    }

    if (in_array($type, [
        'video', 'mp4', 'webm', 'mov'
    ], true)) {
        return 'video';
    }

    if (in_array($type, [
        'audio', 'mp3', 'wav', 'ogg', 'm4a'
    ], true)) {
        return 'audio';
    }

    return 'other';
}

function file_url(string $path): string {

    $path = trim($path);

    if ($path === '') {
        return '';
    }

    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }

    // Pastikan alamat file dimulai dari folder project
    return $path;
}

?>
<!doctype html>
<html lang="id">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Library Multimedia</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="ambient ambient-one"></div>
<div class="ambient ambient-two"></div>

<main class="shell">

<header class="topbar">

    <a class="brand" href="index.php" aria-label="Library Multimedia">

        <span class="brand-mark">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M8 5.8v12.4L18 12 8 5.8Z" fill="currentColor"/>
            </svg>
        </span>

        <span>
            <small>WORKSPACE / ASSET MANAGEMENT</small>
            <strong>Library<span> Multimedia</span></strong>
        </span>

    </a>

    <div class="top-actions">
        <span class="status"><i></i> Local workspace</span>
        <button class="avatar" type="button" title="Library Multimedia">LM</button>
    </div>

</header>


<section class="hero">

    <div class="hero-copy">

        <div class="eyebrow">
            <span class="eyebrow-line"></span>
            MEDIA ASSET MANAGEMENT
        </div>

        <h1>
            Semua aset kreatif,<br>
            <em>dalam satu ruang.</em>
        </h1>

        <p>
            Kelola, temukan, dan akses seluruh file gambar,
            video, audio, serta dokumen dengan lebih mudah.
        </p>

        <div class="hero-meta">
            <span><b><?= number_format($total) ?></b> aset tersimpan</span>
            <span class="meta-dot"></span>
            <span>Terorganisir untuk workflow kamu</span>
        </div>

    </div>

    <div class="hero-art" aria-hidden="true">

        <div class="art-orbit orbit-a"></div>
        <div class="art-orbit orbit-b"></div>

        <div class="art-card card-back">
            <span class="mini-icon purple">♫</span>
            <i></i><i></i><i></i>
        </div>

        <div class="art-card card-mid">
            <span class="mini-icon blue">▶</span>
            <i></i><i></i>
        </div>

        <div class="art-card card-front">
            <div class="art-image"><span>✦</span></div>
            <div class="art-lines"><i></i><i></i></div>
            <b>Creative library</b>
            <small>All your assets, together.</small>
        </div>

        <div class="floating-chip">
            <span>✦</span> Your creative space
        </div>

    </div>

    <button class="primary-btn hero-upload" onclick="openModal('create')">
        <span>＋</span> Upload aset baru
    </button>

</section>


<?php if ($flash): ?>

<div class="toast <?= e($flash['type'] ?? 'success') ?>">
    <?= e($flash['message'] ?? '') ?>
</div>

<?php endif; ?>


<section class="library-section">

    <div class="section-heading">

        <div>
            <div class="eyebrow muted">YOUR COLLECTION</div>
            <h2>Library <span>aset</span></h2>
        </div>

        <div class="collection-count">
            <?= count($items) ?>
            <span>file ditemukan</span>
        </div>

    </div>


    <form class="toolbar" method="get" action="index.php">

        <label class="search-box">

            <svg viewBox="0 0 24 24" fill="none">
                <circle cx="10.8" cy="10.8" r="6.8"
                    stroke="currentColor" stroke-width="1.7"/>
                <path d="m16 16 4.2 4.2"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"/>
            </svg>

            <input
                type="search"
                name="q"
                value="<?= e($q) ?>"
                placeholder="Cari judul, deskripsi, atau nama aset..."
            >

            <kbd>⌘ K</kbd>

        </label>

        <input type="hidden" name="type" value="<?= e($filter) ?>">

        <button class="search-submit" type="submit">Cari</button>

    </form>


    <nav class="filters" aria-label="Filter tipe file">

        <?php foreach ([
            'all' => 'Semua',
            'image' => 'Gambar',
            'video' => 'Video',
            'audio' => 'Audio',
            'other' => 'Lainnya'
        ] as $key => $label): ?>

        <a
            class="filter <?= $filter === $key ? 'active' : '' ?>"
            href="?<?= http_build_query(['q' => $q, 'type' => $key]) ?>"
        >

            <?php if ($key === 'all'): ?>
                <span class="filter-symbol">▦</span>
            <?php elseif ($key === 'image'): ?>
                <span class="filter-symbol">▧</span>
            <?php elseif ($key === 'video'): ?>
                <span class="filter-symbol">▷</span>
            <?php elseif ($key === 'audio'): ?>
                <span class="filter-symbol">♫</span>
            <?php else: ?>
                <span class="filter-symbol">▤</span>
            <?php endif; ?>

            <?= $label ?>

        </a>

        <?php endforeach; ?>

        <span class="filter-spacer"></span>
        <span class="sort-label">Terbaru <span>⌄</span></span>

    </nav>


    <?php if (!$items): ?>

    <div class="empty-state">

        <div class="empty-icon">▧</div>

        <h3>Belum ada aset di sini</h3>

        <p>
            Coba ubah kata pencarian atau unggah file multimedia pertamamu.
        </p>

        <button class="primary-btn" onclick="openModal('create')">
            ＋ Upload aset
        </button>

    </div>

    <?php else: ?>

    <div class="asset-grid">

        <?php foreach ($items as $item):

            $kind = item_kind($item);

            // PENTING: Database menggunakan filepath
            $path = (string)($item['filepath'] ?? '');

            $url = file_url($path);

            $ext = strtoupper(
                pathinfo(
                    parse_url($path, PHP_URL_PATH) ?: $path,
                    PATHINFO_EXTENSION
                ) ?: (string)$item['file_type']
            );

            $date = !empty($item['uploaded_at'])
                ? date('d M Y · H:i', strtotime((string)$item['uploaded_at']))
                : 'Tanggal tidak tersedia';

        ?>

        <article class="asset-card">

            <div class="asset-preview">

                <?php if ($kind === 'image'): ?>

                    <?php if ($url !== ''): ?>

                    <img
                        src="<?= e($url) ?>"
                        alt="<?= e($item['title']) ?>"
                        loading="lazy"
                        onerror="this.parentElement.classList.add('preview-failed');this.style.display='none'"
                    >

                    <?php else: ?>

                    <div class="document-art">
                        <span>IMAGE</span>
                        <small>FILE NOT FOUND</small>
                    </div>

                    <?php endif; ?>

                <?php elseif ($kind === 'video'): ?>

                    <?php if ($url !== ''): ?>
                    <video src="<?= e($url) ?>" muted preload="metadata"></video>
                    <?php endif; ?>

                    <span class="play-overlay">▶</span>

                <?php elseif ($kind === 'audio'): ?>

                    <div class="audio-art">
                        <span>♫</span>
                        <div class="wave">
                            <i></i><i></i><i></i><i></i><i></i>
                            <i></i><i></i><i></i><i></i><i></i><i></i>
                        </div>
                    </div>

                <?php else: ?>

                    <div class="document-art">
                        <span><?= e($ext ?: 'FILE') ?></span>
                        <small>DOCUMENT</small>
                    </div>

                <?php endif; ?>


                <span class="file-badge"><?= e($ext ?: 'FILE') ?></span>

                <button
                    class="more-btn"
                    type="button"
                    aria-label="Aksi aset"
                    onclick="toggleMenu(this)"
                >
                    •••
                </button>


                <div class="card-menu">

                    <button
                        type="button"
                        onclick="editItem(
                            <?= (int)$item['id'] ?>,
                            <?= htmlspecialchars(
                                json_encode(
                                    $item,
                                    JSON_HEX_APOS |
                                    JSON_HEX_QUOT |
                                    JSON_HEX_TAG |
                                    JSON_HEX_AMP
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        )"
                    >
                        Edit detail
                    </button>

                    <?php if ($url !== ''): ?>
                    <a
                        href="<?= e($url) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Buka file
                    </a>
                    <?php endif; ?>

                    <button
                        class="danger-text"
                        type="button"
                        onclick="confirmDelete(
                            <?= (int)$item['id'] ?>,
                            <?= htmlspecialchars(
                                json_encode(
                                    (string)$item['title'],
                                    JSON_HEX_APOS |
                                    JSON_HEX_QUOT |
                                    JSON_HEX_TAG |
                                    JSON_HEX_AMP
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        )"
                    >
                        Hapus aset
                    </button>

                </div>

            </div>


            <div class="asset-info">

                <div class="asset-title-row">

                    <h3><?= e($item['title']) ?></h3>

                    <span class="kind-dot <?= e($kind) ?>"></span>

                </div>

                <p class="asset-description">
                    <?= e($item['description'] ?: 'Belum ada deskripsi untuk aset ini.') ?>
                </p>

                <div class="asset-footer">

                    <span class="uploaded">
                        <span class="clock">◷</span>
                        <?= e($date) ?>
                    </span>

                    <div class="quick-actions">

                        <button
                            type="button"
                            onclick="editItem(
                                <?= (int)$item['id'] ?>,
                                <?= htmlspecialchars(
                                    json_encode(
                                        $item,
                                        JSON_HEX_APOS |
                                        JSON_HEX_QUOT |
                                        JSON_HEX_TAG |
                                        JSON_HEX_AMP
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            )"
                        >
                            Edit
                        </button>

                        <?php if ($url !== ''): ?>
                        <a
                            href="<?= e($url) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Buka ↗
                        </a>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

    <?php endif; ?>

</section>


<footer>

    <span class="footer-brand">LM<span>·</span></span>

    <span>LIBRARY MULTIMEDIA</span>

    <span class="footer-copy">
        A little more organized. A lot more creative.
    </span>

</footer>

</main>


<div class="modal-backdrop" id="assetModal" aria-hidden="true">

    <section
        class="modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        <div class="modal-head">

            <div>
                <div class="eyebrow muted">ASSET DETAILS</div>
                <h2 id="modalTitle">Upload aset baru</h2>
            </div>

            <button
                class="close-btn"
                type="button"
                onclick="closeModal()"
            >
                ×
            </button>

        </div>


        <form
            action="save.php"
            method="post"
            enctype="multipart/form-data"
            id="assetForm"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <input type="hidden" name="id" id="assetId">


            <label class="field-label">

                Judul aset <span>*</span>

                <input
                    type="text"
                    name="title"
                    id="assetTitle"
                    maxlength="150"
                    required
                    placeholder="Contoh: Campaign Summer 2026"
                >

            </label>


            <label class="field-label">

                Deskripsi <small>OPSIONAL</small>

                <textarea
                    name="description"
                    id="assetDescription"
                    rows="3"
                    maxlength="1000"
                    placeholder="Tambahkan konteks atau catatan singkat tentang file ini..."
                ></textarea>

            </label>


            <div class="field-label">
                File multimedia <span id="fileRequired">*</span>
            </div>


            <label class="dropzone" id="dropzone">

                <input
                    type="file"
                    name="media_file"
                    id="mediaFile"
                    accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip"
                >

                <span class="upload-cloud">↑</span>

                <strong id="dropTitle">
                    Pilih file atau tarik ke sini
                </strong>

                <small id="dropHint">
                    Gambar, video, audio, atau dokumen · Maks. 100 MB
                </small>

            </label>


            <div class="modal-note">
                Format file umum didukung.
                File disimpan di folder <code>uploads/</code>.
            </div>


            <div class="modal-actions">

                <button
                    class="secondary-btn"
                    type="button"
                    onclick="closeModal()"
                >
                    Batal
                </button>

                <button
                    class="primary-btn"
                    type="submit"
                    id="saveButton"
                >
                    Simpan aset <span>↗</span>
                </button>

            </div>

        </form>

    </section>

</div>


<form id="deleteForm" action="delete.php" method="post" hidden>

    <input
        type="hidden"
        name="csrf_token"
        value="<?= e(csrf_token()) ?>"
    >

    <input type="hidden" name="id" id="deleteId">

</form>


<script src="assets/app.js"></script>

</body>
</html>
