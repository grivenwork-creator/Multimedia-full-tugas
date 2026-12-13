
<?php
session_start();

// 1. DAFTAR TARGET OBJEK GAME
$daftar_target = [
    'cat'                => 'Kucing',
    'dog'                => 'Anjing',
    'banana'             => 'Pisang',
    'sports car'         => 'Mobil Balap / Mobil',
    'coffee mug'         => 'Cangkir Kopi',
    'laptop'             => 'Laptop / Komputer',
    'acoustic guitar'    => 'Gitar',
    'cellular telephone' => 'Handphone / HP',
    'water bottle'       => 'Botol Minum'
];

// Acak target jika belum ada atau tombol ganti misi diklik
if (isset($_GET['reset']) || !isset($_SESSION['target_key'])) {
    $random_key = array_rand($daftar_target);

    $_SESSION['target_key'] = $random_key;
    $_SESSION['target_label'] = $daftar_target[$random_key];

    if (isset($_GET['reset'])) {
        header("Location: index.php");
        exit;
    }
}

$target_key = $_SESSION['target_key'];
$target_label = $_SESSION['target_label'];

$message = "";
$status = "";

// 2. VALIDASI HASIL AI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ai_label'])) {
    $detected_label = strtolower(trim($_POST['ai_label']));
    $confidence = $_POST['ai_confidence'] ?? '0';

    if (!empty($detected_label)) {
        if (
            strpos($detected_label, $target_key) !== false ||
            strpos($detected_label, explode(' ', $target_key)[0]) !== false
        ) {
            $status = "success";

            $message = "🎉 BERHASIL! AI mendeteksi '" .
                strtoupper($detected_label) .
                "' dengan keyakinan " . $confidence . "%!";

            // Acak target berikutnya setelah berhasil
            $random_key = array_rand($daftar_target);

            $_SESSION['target_key'] = $random_key;
            $_SESSION['target_label'] = $daftar_target[$random_key];

        } else {
            $status = "danger";

            $message = "❌ SALAH! Gambar terdeteksi sebagai '" .
                strtoupper($detected_label) .
                "', padahal targetnya adalah '" .
                strtoupper($target_label) . "'. Coba lagi!";
        }
    } else {
        $status = "warning";
        $message = "AI tidak menemukan objek yang dikenali pada gambar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Game AI Vision Multi-Target</title>

    <!-- Pico CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">

    <!-- TensorFlow.js dan MobileNet -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <style>
        body {
            padding: 20px;
            max-width: 650px;
            margin: auto;
        }

        .target-box {
            background: #1a2332;
            color: #e2e8f0;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            border-top: 4px solid #3b82f6;
        }

        .target-box h3 {
            color: #f1f5f9;
        }

        .target-box p,
        .target-box small {
            color: #cbd5e1;
        }

        .target-box .misi-text {
            color: #60a5fa;
        }

        .target-box code {
            background: #0f172a;
            color: #93c5fd;
        }

        #preview {
            max-height: 250px;
            display: none;
            margin: 15px auto;
            border-radius: 8px;
        }

        .result-card {
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
        }

        .result-card h4,
        .result-card p {
            color: inherit;
        }

        .success {
            background-color: #14532d;
            color: #f0fdf4;
        }

        .danger {
            background-color: #7f1d1d;
            color: #fef2f2;
        }

        .warning {
            background-color: #713f12;
            color: #fefce8;
        }

        #loading_status {
            font-weight: bold;
            color: #d97706;
            display: none;
        }

        .btn-reset {
            background-color: #374151;
            color: #ffffff;
            border: none;
            padding: 6px 12px;
            font-size: 0.85em;
            width: auto;
            margin-top: 10px;
            display: inline-block;
        }

        .btn-reset:hover {
            background-color: #4b5563;
            color: #ffffff;
        }
    </style>
</head>

<body>

<main class="container">

    <h2>🎮 Game Vision AI Multi-Target</h2>

    <p>
        <small>
            Praktikum Minggu ke-5: Client-Side AI + PHP State Management
        </small>
    </p>

    <!-- Target Misi -->
    <div class="target-box">

        <h3 style="margin-bottom: 5px;">
            Misi Saat Ini:
        </h3>

        <p class="misi-text"
            style="font-size: 1.5em; font-weight: bold; margin-bottom: 5px;">

            🎯 <?= strtoupper(htmlspecialchars($target_label)) ?>

        </p>

        <p>
            <small>
                (Keyword AI:
                <code><?= htmlspecialchars($target_key) ?></code>)
            </small>
        </p>

        <a href="index.php?reset=1"
            class="btn-reset"
            role="button">

            🔀 Ganti Misi Acak

        </a>

    </div>

    <!-- Form Upload -->
    <form id="game_form" action="" method="POST">

        <label for="image_input">
            Unggah Foto Objek Target:
        </label>

        <input
            type="file"
            id="image_input"
            accept="image/*"
            onchange="processImage(event)"
            required
        >

        <img
            id="preview"
            src="#"
            alt="Preview"
        >

        <p id="loading_status">
            ⌛ AI sedang membaca gambar...
        </p>

        <input
            type="hidden"
            name="ai_label"
            id="ai_label"
        >

        <input
            type="hidden"
            name="ai_confidence"
            id="ai_confidence"
        >

        <button
            type="submit"
            id="submit_btn"
            disabled>

            Periksa dengan AI 🚀

        </button>

    </form>

    <!-- Hasil Evaluasi -->
    <?php if (!empty($message)): ?>

        <div class="result-card <?= htmlspecialchars($status) ?>">

            <h4>Hasil Evaluasi:</h4>

            <p>
                <?= htmlspecialchars($message) ?>
            </p>

        </div>

    <?php endif; ?>

</main>

<script>
    let model = null;
    let pendingClassify = false;

    const preview = document.getElementById('preview');
    const loading = document.getElementById('loading_status');
    const submitBtn = document.getElementById('submit_btn');

    function showStatus(text) {
        loading.textContent = text;
        loading.style.display = 'block';
    }

    function hideStatus() {
        loading.style.display = 'none';
    }

    // Memuat model AI
    async function loadModel() {
        try {
            showStatus("⌛ Memuat model AI, mohon tunggu...");

            model = await mobilenet.load();

            console.log("Model AI MobileNet Siap!");

            hideStatus();

            if (pendingClassify) {
                pendingClassify = false;
                classifyImage();
            }

        } catch (err) {
            console.error("Gagal memuat model:", err);

            showStatus(
                "❌ Model AI gagal dimuat. Periksa koneksi internet lalu refresh halaman."
            );
        }
    }

    loadModel();

    // Klasifikasi gambar
    async function classifyImage() {
        showStatus("⌛ AI sedang membaca gambar...");

        try {
            const predictions = await model.classify(preview);

            hideStatus();

            if (predictions.length > 0) {
                const topPrediction = predictions[0];

                document.getElementById('ai_label').value =
                    topPrediction.className;

                document.getElementById('ai_confidence').value =
                    Math.round(topPrediction.probability * 100);

                submitBtn.disabled = false;

            } else {
                showStatus(
                    "AI tidak mengenali objek pada gambar ini."
                );
            }

        } catch (err) {
            console.error("Gagal membaca gambar:", err);

            showStatus(
                "❌ Gagal membaca gambar. Coba foto lain."
            );
        }
    }

    // Memproses foto yang dipilih
    function processImage(event) {
        const file = event.target.files[0];

        if (!file) return;

        submitBtn.disabled = true;

        document.getElementById('ai_label').value = '';
        document.getElementById('ai_confidence').value = '';

        preview.onload = () => {
            if (model) {
                classifyImage();
            } else {
                pendingClassify = true;

                showStatus(
                    "⌛ Model AI masih dimuat, foto akan diproses otomatis..."
                );
            }
        };

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
</script>

</body>
</html>
