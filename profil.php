<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();

$account = $_SESSION['user'] ?? [];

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
    <title>Profil — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php#games">Top Up</a>
            <a href="riwayat.php">Pesanan Saya</a>
        </nav>
        <a class="nav-cta" href="logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">AKUN SAYA</div>
        <h1>Halo, <span><?= h($account['name'] ?? '') ?>.</span></h1>
        <p>Informasi akun NEXORA kamu.</p>

        <section class="form-card profile-card">
            <div><span>Nama</span><b><?= h($account['name'] ?? '') ?></b></div>
            <div><span>Email</span><b><?= h($account['email'] ?? '') ?></b></div>
            <div><span>Role</span><b><?= h($account['role'] ?? '') ?></b></div>
            <a class="primary-btn" href="index.php">Mulai Top Up <span>→</span></a>
        </section>
    </main>
</body>
</html>