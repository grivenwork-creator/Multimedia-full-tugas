
<?php
/**
 * index.php
 * Beranda portal: menampilkan 11 kartu tugas dalam grid.
 */
require_once __DIR__ . '/includes/functions.php';

$judulHalaman = 'Beranda';
$modeModul    = false;
$slugAktif    = '';
$semuaTugas   = daftar_tugas();

require __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">

    <p class="hero-label">
        Praktikum<br>Multimedia
    </p>

    <div class="hero-baris">
        <h1>
            <span class="baris hitam">Portal</span>
            <span class="baris gradasi-teks">Tugas!</span>
            <span class="sparkle" aria-hidden="true">✦</span>
        </h1>
    </div>

    <p class="hero-ket">
        Kumpulan <?= count($semuaTugas) ?> tugas dalam satu situs: web &amp; database, AI &amp; jaringan,
        edukasi &amp; audio, serta permainan interaktif.
    </p>

</section>

<!-- DAFTAR TUGAS -->
<section class="daftar-tugas" aria-label="Daftar tugas">

    <div class="daftar-kepala">
        <span>Index</span>
        <span><?= count($semuaTugas) ?> Tugas</span>
    </div>

    <?php foreach ($semuaTugas as $t): ?>

        <a class="baris-tugas"
           href="<?= e(url('modules/' . $t['slug'] . '/')) ?>"
           aria-label="Buka Tugas <?= sprintf('%02d', $t['no']) ?>: <?= e($t['judul']) ?>">

            <span class="bt-no">
                <?= sprintf('%02d', $t['no']) ?>
            </span>

            <h2 class="bt-judul">
                <?= e($t['judul']) ?>
            </h2>

            <div class="bt-info">

                <p class="bt-desc">
                    <?= e($t['desc']) ?>
                </p>

                <div class="bt-meta">

                    <span class="badge <?= e(kelas_badge($t['badge'])) ?>">
                        <?= e($t['badge']) ?>
                    </span>

                    <?php foreach (explode(' · ', $t['tag']) as $tg): ?>
                        <span class="tag">
                            <?= e($tg) ?>
                        </span>
                    <?php endforeach; ?>

                </div>

            </div>

            <span class="bt-panah" aria-hidden="true">
                ↗
            </span>

        </a>

    <?php endforeach; ?>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
