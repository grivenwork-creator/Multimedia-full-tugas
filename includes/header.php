<?php
/**
 * header.php
 * Header + navbar bersama. Variabel opsional yang diset sebelum include:
 *   $judulHalaman  (string)  judul tab browser
 *   $slugAktif     (string)  slug tugas yang sedang dibuka
 *   $modeModul     (bool)    true jika halaman ini adalah modul (tampilkan tombol kembali)
 *   $cssTambahan   (array)   daftar URL CSS tambahan
 */
require_once __DIR__ . '/functions.php';

$judulHalaman = $judulHalaman ?? 'Portal Tugas Multimedia';
$slugAktif    = $slugAktif    ?? '';
$modeModul    = $modeModul    ?? false;
$cssTambahan  = $cssTambahan  ?? [];
$semuaTugas   = daftar_tugas();
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> · Portal Tugas Multimedia</title>

    <!-- Terapkan tema tersimpan sedini mungkin agar tidak berkedip -->
    <script>
        (function () {
            try {
                var t = localStorage.getItem('portal-theme');
                if (t === 'light' || t === 'dark') {
                    document.documentElement.setAttribute('data-theme', t);
                }
            } catch (err) { /* localStorage tidak tersedia */ }
        })();
    </script>

    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <?php foreach ($cssTambahan as $css): ?>
        <link rel="stylesheet" href="<?= e($css) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= $modeModul ? 'halaman-modul' : 'halaman-beranda' ?>">

<header class="navbar" id="navbar">
    <div class="navbar-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <span class="brand-logo">◈</span>
            <span class="brand-teks">Portal Multimedia</span>
        </a>

        <button class="hamburger" id="hamburger" type="button"
                aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="menuUtama">
            <span></span><span></span><span></span>
        </button>

        <nav class="menu" id="menuUtama" aria-label="Navigasi utama">
            <a class="menu-link <?= $slugAktif === '' && !$modeModul ? 'aktif' : '' ?>"
               href="<?= e(url('index.php')) ?>">Beranda</a>

            <div class="dropdown" id="dropdownTugas">
                <button class="menu-link dropdown-toggle <?= $slugAktif !== '' ? 'aktif' : '' ?>"
                        type="button" id="dropdownToggle" aria-expanded="false">
                    Tugas <span class="caret">▾</span>
                </button>
                <ul class="dropdown-menu" id="dropdownMenu">
                    <?php foreach ($semuaTugas as $t): ?>
                        <li>
                            <a class="<?= $slugAktif === $t['slug'] ? 'aktif' : '' ?>"
                               href="<?= e(url('modules/' . $t['slug'] . '/')) ?>">
                                <span class="dd-no"><?= sprintf('%02d', $t['no']) ?></span>
                                <span><?= e($t['judul']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php if ($modeModul): ?>
                <a class="btn-kembali" href="<?= e(url('index.php')) ?>">← Kembali ke Portal</a>
            <?php endif; ?>

            <button class="theme-toggle" id="themeToggle" type="button"
                    aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
                <span class="ikon-gelap">🌙</span><span class="ikon-terang">☀️</span>
            </button>
        </nav>
    </div>
</header>

<main class="konten" id="konten">
