<?php
/**
 * footer.php
 * Footer bersama + pemuatan JavaScript utama.
 * Variabel opsional: $jsTambahan (array URL JS tambahan)
 */
$jsTambahan = $jsTambahan ?? [];
?>
</main>

<footer class="footer">
    <div class="footer-inner">
        <span>Fadhil Rizky · Portal Tugas Multimedia</span>
        <span>Praktikum Multimedia</span>
    </div>
</footer>

<script src="<?= e(url('assets/js/main.js')) ?>"></script>
<?php foreach ($jsTambahan as $js): ?>
    <script src="<?= e($js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
