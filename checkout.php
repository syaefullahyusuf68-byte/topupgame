<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();
$catalog = [
 'ml'=>['name'=>'Mobile Legends','packages'=>[['86 Diamonds',20000],['172 Diamonds',39000],['257 Diamonds',58000],['344 Diamonds',77000]]],
 'ff'=>['name'=>'Free Fire','packages'=>[['70 Diamonds',10000],['140 Diamonds',19500],['355 Diamonds',48000],['720 Diamonds',95000]]],
 'pubg'=>['name'=>'PUBG Mobile','packages'=>[['60 UC',16000],['325 UC',79000],['660 UC',155000],['1800 UC',390000]]],
 'genshin'=>['name'=>'Genshin Impact','packages'=>[['60 Genesis Crystal',16000],['Blessing of the Welkin Moon',79000],['300 + 30 Crystal',79000]]]
];
$id = $_GET['game'] ?? $_POST['game'] ?? '';
if (!isset($catalog[$id])) { header('Location: index.php'); exit; }
$game = $catalog[$id];
function rupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
$paymentOptions = [
 'QRIS' => 'QRIS',
 'DANA' => 'E-Wallet - DANA',
 'OVO' => 'E-Wallet - OVO',
 'GoPay' => 'E-Wallet - GoPay',
 'ShopeePay' => 'E-Wallet - ShopeePay',
 'BCA' => 'Transfer Bank - BCA',
 'BRI' => 'Transfer Bank - BRI',
 'BNI' => 'Transfer Bank - BNI',
 'Mandiri' => 'Transfer Bank - Mandiri'
];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Checkout — NEXORA</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header class="navbar"><a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a><nav><a href="index.php">Beranda</a><a href="riwayat.php">Cek Pesanan</a></nav><a class="nav-cta" href="profil.php">Akun Saya ↗</a></header>
<main class="checkout-wrap"><a class="back-link" href="index.php">← Kembali ke daftar game</a><div class="checkout-title"><div class="eyebrow">FORM PEMESANAN</div><h1>Top up <span><?= htmlspecialchars($game['name']) ?>.</span></h1><p>Lengkapi data akun dan pilih metode pembayaran.</p></div>
<form action="proses.php" method="post" class="checkout-form" id="orderForm">
<input type="hidden" name="game_id" value="<?= htmlspecialchars($id) ?>">
<section class="form-card"><div class="form-heading"><span>01</span><div><h2>Data akun game</h2><p>Pastikan data akun sudah benar.</p></div></div>
<label for="player_id">User ID / Player ID</label><input id="player_id" name="player_id" type="text" required maxlength="60" placeholder="Masukkan ID pemain">
<label for="server_id">Server / Zone ID <small>(jika diperlukan)</small></label><input id="server_id" name="server_id" type="text" maxlength="40" placeholder="Masukkan server, jika ada">
</section>
<section class="form-card"><div class="form-heading"><span>02</span><div><h2>Pilih nominal</h2><p>Pilih salah satu paket top up.</p></div></div>
<div class="package-grid"><?php foreach($game['packages'] as $i=>$pack): ?><label class="package-option"><input type="radio" name="package_index" value="<?= $i ?>" data-price="<?= $pack[1] ?>" data-label="<?= htmlspecialchars($pack[0]) ?>" required><span class="package-name"><?= htmlspecialchars($pack[0]) ?></span><b><?= rupiah($pack[1]) ?></b></label><?php endforeach; ?></div>
</section>
<section class="form-card"><div class="form-heading"><span>03</span><div><h2>Metode pembayaran</h2><p>Pilih QRIS, e-wallet, atau transfer bank.</p></div></div>
<div class="payment-method-groups">
<div class="payment-group"><h3>▦ QRIS</h3><label class="payment-choice"><input type="radio" name="payment" value="QRIS" required><span><b>QRIS</b><small>Scan menggunakan aplikasi pembayaran yang mendukung QRIS.</small></span></label></div>
<div class="payment-group"><h3>📱 E-Wallet</h3><div class="payment-choice-grid"><?php foreach(['DANA','OVO','GoPay','ShopeePay'] as $method): ?><label class="payment-choice"><input type="radio" name="payment" value="<?= htmlspecialchars($method) ?>"><span><b><?= htmlspecialchars($method) ?></b><small>Pembayaran melalui e-wallet</small></span></label><?php endforeach; ?></div></div>
<div class="payment-group"><h3>🏦 Transfer Bank</h3><div class="payment-choice-grid"><?php foreach(['BCA','BRI','BNI','Mandiri'] as $method): ?><label class="payment-choice"><input type="radio" name="payment" value="<?= htmlspecialchars($method) ?>"><span><b><?= htmlspecialchars($method) ?></b><small>Transfer melalui bank pilihan</small></span></label><?php endforeach; ?></div></div>
</div>
<div class="payment-preview" id="paymentPreview" hidden><b id="paymentPreviewTitle">Instruksi pembayaran</b><p id="paymentPreviewText">Pilih metode pembayaran untuk melihat instruksi.</p></div>
</section>
<aside class="order-summary"><div><span>Game</span><b><?= htmlspecialchars($game['name']) ?></b></div><div><span>Nominal</span><b id="summaryPackage">Belum dipilih</b></div><div class="total"><span>Total pembayaran</span><b id="summaryPrice">Rp0</b></div><button class="primary-btn full-btn" type="submit">Buat Pesanan <span>→</span></button><p class="disclaimer">Pembayaran manual: pesanan diproses setelah admin memeriksa pembayaran. Pastikan tujuan transfer benar.</p></aside>
</form></main>
<script>
const paymentInfo = {
 'QRIS':'Setelah pesanan dibuat, QRIS Yusuf_store, Service akan ditampilkan. Scan QRIS dari perangkat atau aplikasi pembayaran lain.',
 'DANA':'Setelah pesanan dibuat, lihat nomor tujuan DANA pada instruksi pembayaran.',
 'OVO':'Setelah pesanan dibuat, lihat nomor tujuan OVO pada instruksi pembayaran.',
 'GoPay':'Setelah pesanan dibuat, lihat nomor tujuan GoPay pada instruksi pembayaran.',
 'ShopeePay':'Setelah pesanan dibuat, lihat nomor tujuan ShopeePay pada instruksi pembayaran.',
 'BCA':'Setelah pesanan dibuat, lihat nomor rekening BCA pada instruksi pembayaran.',
 'BRI':'Setelah pesanan dibuat, lihat nomor rekening BRI pada instruksi pembayaran.',
 'BNI':'Setelah pesanan dibuat, lihat nomor rekening BNI pada instruksi pembayaran.',
 'Mandiri':'Setelah pesanan dibuat, lihat nomor rekening Mandiri pada instruksi pembayaran.'
};
document.querySelectorAll('input[name="payment"]').forEach(el=>el.addEventListener('change',()=>{
 const preview=document.getElementById('paymentPreview');
 document.getElementById('paymentPreviewTitle').textContent='Metode: '+el.value;
 document.getElementById('paymentPreviewText').textContent=paymentInfo[el.value]||'Instruksi akan ditampilkan setelah pesanan dibuat.';
 preview.hidden=false;
}));
</script>
<script src="assets/js/script.js"></script></body></html>