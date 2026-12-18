<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$catalog = [
    'ml' => [
        'Mobile Legends',
        [
            ['86 Diamonds', 20000],
            ['172 Diamonds', 39000],
            ['257 Diamonds', 58000],
            ['344 Diamonds', 77000],
        ],
    ],
    'ff' => [
        'Free Fire',
        [
            ['70 Diamonds', 10000],
            ['140 Diamonds', 19500],
            ['355 Diamonds', 48000],
            ['720 Diamonds', 95000],
        ],
    ],
    'pubg' => [
        'PUBG Mobile',
        [
            ['60 UC', 16000],
            ['325 UC', 79000],
            ['660 UC', 155000],
            ['1800 UC', 390000],
        ],
    ],
    'genshin' => [
        'Genshin Impact',
        [
            ['60 Genesis Crystal', 16000],
            ['Blessing of the Welkin Moon', 79000],
            ['300 + 30 Crystal', 79000],
        ],
    ],
];

$paymentLabels = [
    'QRIS'      => 'QRIS',
    'DANA'      => 'E-Wallet - DANA',
    'OVO'       => 'E-Wallet - OVO',
    'GoPay'     => 'E-Wallet - GoPay',
    'ShopeePay' => 'E-Wallet - ShopeePay',
    'BCA'       => 'Transfer Bank - BCA',
    'BRI'       => 'Transfer Bank - BRI',
    'BNI'       => 'Transfer Bank - BNI',
    'Mandiri'   => 'Transfer Bank - Mandiri',
];

$gameId       = $_POST['game_id'] ?? '';
$playerId     = trim($_POST['player_id'] ?? '');
$serverId     = trim($_POST['server_id'] ?? '');
$packageIndex = filter_var($_POST['package_index'] ?? null, FILTER_VALIDATE_INT);
$paymentKey   = $_POST['payment'] ?? '';

$validGame    = isset($catalog[$gameId]);
$validPackage = $validGame && $packageIndex !== false && isset($catalog[$gameId][1][$packageIndex]);
$validPayment = isset($paymentLabels[$paymentKey]);

if (!$validGame || $playerId === '' || !$validPackage || !$validPayment) {
    die('Data tidak valid. <a href="index.php">Kembali</a>');
}

[$gameName, $packages] = $catalog[$gameId];
[$packageName, $price] = $packages[$packageIndex];
$paymentMethod = $paymentLabels[$paymentKey];

$userId = (int) $_SESSION['user']['id'];
$status = 'Menunggu pembayaran';

$stmt = $conn->prepare(
    'INSERT INTO orders (user_id, game_name, player_id, server_id, package_name, price, payment_method, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
if (!$stmt) {
    die('Gagal menyiapkan pesanan: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$stmt->bind_param('issssiss', $userId, $gameName, $playerId, $serverId, $packageName, $price, $paymentMethod, $status);
if (!$stmt->execute()) {
    die('Pesanan gagal disimpan. Silakan coba lagi.');
}

$orderId = $conn->insert_id;
$stmt->close();
$_SESSION['last_order_id'] = $orderId;

$paymentConfig = require __DIR__ . '/config/payment_methods.php';

function rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$orderCode = '#NX' . str_pad((string) $orderId, 6, '0', STR_PAD_LEFT);
$ewallets  = ['DANA', 'OVO', 'GoPay', 'ShopeePay'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="success-wrap payment-result">
        <div class="success-icon">✓</div>
        <div class="eyebrow">PESANAN TERSIMPAN</div>
        <h1>Selesaikan <span>pembayaran.</span></h1>
        <p>Pesanan dibuat. Lakukan pembayaran sesuai metode di bawah, lalu tunggu admin memeriksanya.</p>

        <div class="receipt">
            <div><span>Kode pesanan</span><b><?= h($orderCode) ?></b></div>
            <div><span>Game</span><b><?= h($gameName) ?></b></div>
            <div><span>ID pemain</span><b><?= h($playerId) ?></b></div>
            <div><span>Server</span><b><?= h($serverId !== '' ? $serverId : '-') ?></b></div>
            <div><span>Nominal</span><b><?= h($packageName) ?></b></div>
            <div><span>Metode pembayaran</span><b><?= h($paymentMethod) ?></b></div>
            <div class="total"><span>Total transfer tepat</span><b><?= rupiah($price) ?></b></div>
            <div><span>Status</span><b class="status"><?= h($status) ?></b></div>
        </div>

        <section class="payment-instructions">
            <h2>Instruksi pembayaran</h2>

            <?php if ($paymentKey === 'QRIS'): ?>
                <p>Scan QRIS berikut menggunakan aplikasi bank atau e-wallet yang mendukung QRIS. Periksa nama merchant sebelum membayar.</p>
                <img class="qris-image" src="assets/images/qris-yusuf-store.webp" alt="QRIS Yusuf_store, Service">
                <p class="payment-merchant">Merchant pada QRIS: <strong>Yusuf_store, Service</strong></p>
            <?php elseif (in_array($paymentKey, $ewallets, true)): ?>
                <?php $dest = $paymentConfig['ewallet'][$paymentKey]; ?>
                <p>Transfer melalui aplikasi <?= h($dest['label']) ?> ke tujuan berikut:</p>
                <div class="payment-destination">
                    <span>Nama penerima</span><b><?= h($dest['account_name']) ?></b>
                    <span>Nomor tujuan</span><b><?= h($dest['number']) ?></b>
                </div>
            <?php else: ?>
                <?php $dest = $paymentConfig['bank'][$paymentKey]; ?>
                <p>Transfer melalui ATM, mobile banking, atau internet banking ke rekening berikut:</p>
                <div class="payment-destination">
                    <span>Bank</span><b><?= h($dest['label']) ?></b>
                    <span>Nama pemilik rekening</span><b><?= h($dest['account_name']) ?></b>
                    <span>Nomor rekening</span><b><?= h($dest['number']) ?></b>
                </div>
            <?php endif; ?>

            <div class="payment-warning">
                Pastikan jumlah pembayaran tepat <strong><?= rupiah($price) ?></strong>. Jangan membayar jika nama merchant atau nomor tujuan tidak sesuai. Simpan bukti transaksi. Pesanan baru diproses setelah admin memeriksa pembayaran secara manual.
            </div>
        </section>

        <a class="primary-btn" href="riwayat.php">Lihat Pesanan Saya <span>→</span></a>
        <a class="back-link centered" href="index.php">Kembali ke beranda</a>
    </main>
</body>
</html>