
<?php
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUrl = trim($_POST['url'] ?? '');

    if (!preg_match('~^https?://~i', $targetUrl)) {
        $targetUrl = 'https://' . $targetUrl;
    }

    $parsedUrl = parse_url($targetUrl);
    $domain = $parsedUrl['host'] ?? '';
    $scheme = strtolower($parsedUrl['scheme'] ?? '');

    // Validasi URL
    if (
        !$domain ||
        !in_array($scheme, ['http', 'https'], true) ||
        filter_var($domain, FILTER_VALIDATE_IP) ||
        !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
    ) {
        $error = "Domain tidak valid. Masukkan domain publik yang benar.";
    } else {
        // Resolusi DNS
        $ip = gethostbyname($domain);

        if ($ip === $domain || !filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        )) {
            $error = "Domain tidak dapat di-resolve ke IP publik.";
        } else {
            // 1. Pengukuran latensi koneksi
            $port = ($scheme === 'https') ? 443 : 80;
            $startTime = microtime(true);

            $connection = @fsockopen(
                $domain,
                $port,
                $errno,
                $errstr,
                3
            );

            $latency = -1;

            if ($connection) {
                $latency = round(
                    (microtime(true) - $startTime) * 1000,
                    2
                );
                fclose($connection);
            }

            // 2. Pemeriksaan HTTP header
            $serverSoftware = 'Unknown / Hidden';
            $httpCode = 0;
            $curlError = null;

            if (!function_exists('curl_init')) {
                $error = "Ekstensi cURL belum aktif di PHP XAMPP.";
            } else {
                $ch = curl_init($targetUrl);

                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HEADER => true,
                    CURLOPT_NOBODY => true,
                    CURLOPT_TIMEOUT => 5,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_FOLLOWLOCATION => false,
                    CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                    CURLOPT_USERAGENT => 'NetworkScanner/1.0'
                ]);

                $headersResponse = curl_exec($ch);
                $curlInfo = curl_getinfo($ch);

                if ($headersResponse === false) {
                    $curlError = curl_error($ch);
                }

                $httpCode = $curlInfo['http_code'] ?? 0;
                curl_close($ch);

                if ($headersResponse !== false) {
                    if (preg_match(
                        '/^Server:\s*(.+)$/im',
                        $headersResponse,
                        $matches
                    )) {
                        $serverSoftware = trim($matches[1]);
                    }
                }

                // 3. Analisis rule-based
                $aiScore = 100;
                $networkQuality = 'Excellent';
                $predictedHardware = 'Standard Cloud Instance (Estimated)';

                if ($latency === -1 || $latency > 300) {
                    $aiScore = 40;
                    $networkQuality = 'Poor / High Latency';
                } elseif ($latency > 150) {
                    $aiScore = 70;
                    $networkQuality = 'Moderate / Average';
                } elseif ($latency > 90) {
                    $aiScore = 85;
                    $networkQuality = 'Good';
                }

                if (stripos($serverSoftware, 'cloudflare') !== false) {
                    $predictedHardware = 'Edge CDN Network (Distributed Proxy)';
                } elseif (
                    stripos($serverSoftware, 'nginx') !== false &&
                    $latency >= 0 &&
                    $latency < 90
                ) {
                    $predictedHardware = 'Possible High-Performance Web Server';
                }

                if ($httpCode >= 400) {
                    $aiScore = min($aiScore, 30);
                    $predictedHardware = 'Server Restricted / HTTP Error';
                }

                if ($curlError) {
                    $serverSoftware = 'Unavailable';
                }

                $result = [
                    'domain' => $domain,
                    'ip' => $ip,
                    'latency' => $latency,
                    'http_code' => $httpCode,
                    'server_software' => $serverSoftware,
                    'ai_score' => $aiScore,
                    'network_quality' => $networkQuality,
                    'predicted_hardware' => $predictedHardware
                ];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Web Network & Server Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 text-slate-100 min-h-screen p-6">

<div class="max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold mb-2 text-indigo-400">
        AI Network & Server Scanner
    </h1>

    <p class="text-slate-400 mb-6">
        Praktikum Jaringan Cerdas Multimedia:
        Deteksi Jaringan & Hardware Server Target via PHP.
    </p>

    <!-- Form Input -->
    <form method="POST"
        class="bg-slate-800 p-6 rounded-xl shadow-lg mb-6 flex flex-col sm:flex-row gap-3">

        <input
            type="text"
            name="url"
            placeholder="Contoh: github.com atau google.com"
            value="<?= htmlspecialchars($_POST['url'] ?? '', ENT_QUOTES) ?>"
            required
            class="flex-1 min-w-0 bg-slate-900 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-indigo-500"
        >

        <button
            type="submit"
            class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-lg font-semibold transition">
            Scan Target
        </button>
    </form>

    <!-- Pesan Error -->
    <?php if ($error): ?>
        <div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-lg mb-6">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Hasil Analisis -->
    <?php if ($result): ?>

        <div class="bg-slate-800 rounded-xl p-6 shadow-lg space-y-6">

            <div class="border-b border-slate-700 pb-4">

                <h2 class="text-xl font-semibold text-emerald-400">
                    Hasil Analisis untuk:
                    <?= htmlspecialchars($result['domain']) ?>
                </h2>

                <span class="text-xs text-slate-400">
                    IP Server: <?= htmlspecialchars($result['ip']) ?>
                    | HTTP Status: <?= $result['http_code'] ?>
                </span>

            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                    <span class="text-sm text-slate-400">
                        Latensi Jaringan
                    </span>

                    <p class="text-2xl font-bold text-indigo-300">
                        <?= $result['latency'] === -1
                            ? 'Timeout'
                            : $result['latency'] . ' ms' ?>
                    </p>
                </div>

                <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                    <span class="text-sm text-slate-400">
                        Kualitas Jaringan (AI)
                    </span>

                    <p class="text-lg font-bold text-amber-300">
                        <?= htmlspecialchars($result['network_quality']) ?>
                    </p>
                </div>

                <div class="bg-slate-900 p-4 rounded-lg border border-slate-700">
                    <span class="text-sm text-slate-400">
                        Skor Kesehatan
                    </span>

                    <p class="text-2xl font-bold text-emerald-400">
                        <?= $result['ai_score'] ?> / 100
                    </p>
                </div>

            </div>

            <!-- Informasi Server -->
            <div class="bg-slate-900 p-4 rounded-lg border border-slate-700 space-y-2">

                <h3 class="font-semibold text-indigo-300">
                    Estimasi Server & Hardware (Rule-Based AI):
                </h3>

                <p class="text-sm text-slate-300">
                    <strong class="text-white">
                        Web Server Signature:
                    </strong>

                    <?= htmlspecialchars($result['server_software']) ?>
                </p>

                <p class="text-sm text-slate-300">
                    <strong class="text-white">
                        Prediksi Kapasitas Hardware:
                    </strong>

                    <?= htmlspecialchars($result['predicted_hardware']) ?>
                </p>

            </div>

            <p class="text-xs text-slate-500">
                Catatan: Prediksi hardware merupakan estimasi berbasis aturan,
                bukan pembacaan spesifikasi hardware server secara langsung.
            </p>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
