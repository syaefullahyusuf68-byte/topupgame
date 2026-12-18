<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();

$games = [
    'ml' => [
        'name' => 'Mobile Legends',
        'packages' => [
            ['86 Diamonds', 20000],
            ['172 Diamonds', 39000],
            ['257 Diamonds', 58000],
            ['344 Diamonds', 77000],
        ],
    ],
    'ff' => [
        'name' => 'Free Fire',
        'packages' => [
            ['70 Diamonds', 10000],
            ['140 Diamonds', 19500],
            ['355 Diamonds', 48000],
            ['720 Diamonds', 95000],
        ],
    ],
    'pubg' => [
        'name' => 'PUBG Mobile',
        'packages' => [
            ['60 UC', 16000],
            ['325 UC', 79000],
            ['660 UC', 155000],
            ['1800 UC', 390000],
        ],
    ],
    'genshin' => [
        'name' => 'Genshin Impact',
        'packages' => [
            ['60 Genesis Crystal', 16000],
            ['Blessing of the Welkin Moon', 79000],
            ['300 + 30 Crystal', 79000],
        ],
    ],
];

$gameId = $_GET['game'] ?? $_POST['game'] ?? '';
if (!isset($games[$gameId])) {
    header('Location: index.php');
    exit;
}

$game = $games[$gameId];
$ewallets = ['DANA', 'OVO', 'GoPay', 'ShopeePay'];
$banks = ['BCA', 'BRI', 'BNI', 'Mandiri'];

function rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="riwayat.php">Cek Pesanan</a>
        </nav>
        <a class="nav-cta" href="profil.php">Akun Saya ↗</a>
    </header>

    <main class="checkout-wrap">
        <a class="back-link" href="index.php">← Kembali ke daftar game</a>
        <div class="checkout-title">
            <div class="eyebrow">FORM PEMESANAN</div>
            <h1>Top up <span><?= h($game['name']) ?>.</span></h1>
            <p>Lengkapi data akun dan pilih metode pembayaran.</p>
        </div>

        <form action="proses.php" method="post" class="checkout-form" id="orderForm">
            <input type="hidden" name="game_id" value="<?= h($gameId) ?>">

            <section class="form-card">
                <div class="form-heading">
                    <span>01</span>
                    <div>
                        <h2>Data akun game</h2>
                        <p>Pastikan data akun sudah benar.</p>
                    </div>
                </div>
                <label for="player_id">User ID / Player ID</label>
                <input id="player_id" name="player_id" type="text" required maxlength="60" placeholder="Masukkan ID pemain">

                <label for="server_id">Server / Zone ID <small>(jika diperlukan)</small></label>
                <input id="server_id" name="server_id" type="text" maxlength="40" placeholder="Masukkan server, jika ada">
            </section>

            <section class="form-card">
                <div class="form-heading">
                    <span>02</span>
                    <div>
                        <h2>Pilih nominal</h2>
                        <p>Pilih salah satu paket top up.</p>
                    </div>
                </div>
                <div class="package-grid">
                    <?php foreach ($game['packages'] as $idx => $pack): ?>
                        <label class="package-option">
                            <input
                                type="radio"
                                name="package_index"
                                value="<?= $idx ?>"
                                data-price="<?= (int) $pack[1] ?>"
                                data-label="<?= h($pack[0]) ?>"
                                required
                            >
                            <span class="package-name"><?= h($pack[0]) ?></span>
                            <b><?= rupiah($pack[1]) ?></b>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="form-card">
                <div class="form-heading">
                    <span>03</span>
                    <div>
                        <h2>Metode pembayaran</h2>
                        <p>Pilih QRIS, e-wallet, atau transfer bank.</p>
                    </div>
                </div>

                <div class="payment-method-groups">
                    <div class="payment-group">
                        <h3>▦ QRIS</h3>
                        <label class="payment-choice">
                            <input type="radio" name="payment" value="QRIS" required>
                            <span>
                                <b>QRIS</b>
                                <small>Scan menggunakan aplikasi pembayaran yang mendukung QRIS.</small>
                            </span>
                        </label>
                    </div>

                    <div class="payment-group">
                        <h3>📱 E-Wallet</h3>
                        <div class="payment-choice-grid">
                            <?php foreach ($ewallets as $method): ?>
                                <label class="payment-choice">
                                    <input type="radio" name="payment" value="<?= h($method) ?>">
                                    <span>
                                        <b><?= h($method) ?></b>
                                        <small>Pembayaran melalui e-wallet</small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="payment-group">
                        <h3>🏦 Transfer Bank</h3>
                        <div class="payment-choice-grid">
                            <?php foreach ($banks as $method): ?>
                                <label class="payment-choice">
                                    <input type="radio" name="payment" value="<?= h($method) ?>">
                                    <span>
                                        <b><?= h($method) ?></b>
                                        <small>Transfer melalui bank pilihan</small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="payment-preview" id="paymentPreview" hidden>
                    <b id="paymentPreviewTitle">Instruksi pembayaran</b>
                    <p id="paymentPreviewText">Pilih metode pembayaran untuk melihat instruksi.</p>
                </div>
            </section>

            <aside class="order-summary">
                <div><span>Game</span><b><?= h($game['name']) ?></b></div>
                <div><span>Nominal</span><b id="summaryPackage">Belum dipilih</b></div>
                <div class="total"><span>Total pembayaran</span><b id="summaryPrice">Rp0</b></div>
                <button class="primary-btn full-btn" type="submit">Buat Pesanan <span>→</span></button>
                <p class="disclaimer">Pembayaran manual: pesanan diproses setelah admin memeriksa pembayaran. Pastikan tujuan transfer benar.</p>
            </aside>
        </form>
    </main>

    <script>
        const paymentNotes = {
            QRIS: 'Setelah pesanan dibuat, QRIS Yusuf_store, Service akan ditampilkan. Scan QRIS dari perangkat atau aplikasi pembayaran lain.',
            DANA: 'Setelah pesanan dibuat, lihat nomor tujuan DANA pada instruksi pembayaran.',
            OVO: 'Setelah pesanan dibuat, lihat nomor tujuan OVO pada instruksi pembayaran.',
            GoPay: 'Setelah pesanan dibuat, lihat nomor tujuan GoPay pada instruksi pembayaran.',
            ShopeePay: 'Setelah pesanan dibuat, lihat nomor tujuan ShopeePay pada instruksi pembayaran.',
            BCA: 'Setelah pesanan dibuat, lihat nomor rekening BCA pada instruksi pembayaran.',
            BRI: 'Setelah pesanan dibuat, lihat nomor rekening BRI pada instruksi pembayaran.',
            BNI: 'Setelah pesanan dibuat, lihat nomor rekening BNI pada instruksi pembayaran.',
            Mandiri: 'Setelah pesanan dibuat, lihat nomor rekening Mandiri pada instruksi pembayaran.'
        };

        const previewBox = document.getElementById('paymentPreview');
        const previewTitle = document.getElementById('paymentPreviewTitle');
        const previewText = document.getElementById('paymentPreviewText');

        document.querySelectorAll('input[name="payment"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                const method = radio.value;
                previewTitle.textContent = `Metode: ${method}`;
                previewText.textContent = paymentNotes[method] || 'Instruksi akan ditampilkan setelah pesanan dibuat.';
                previewBox.hidden = false;
            });
        });
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>