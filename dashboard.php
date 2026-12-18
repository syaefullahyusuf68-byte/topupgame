<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();

$uid = (int) ($_SESSION['user']['id'] ?? 0);

$summaryStmt = $conn->prepare(
    'SELECT COUNT(*) AS total, COALESCE(SUM(price), 0) AS spending FROM orders WHERE user_id = ?'
);
$summaryStmt->bind_param('i', $uid);
$summaryStmt->execute();
$summary = $summaryStmt->get_result()->fetch_assoc();
$summaryStmt->close();

$recentStmt = $conn->prepare(
    'SELECT id, game_name, package_name, price, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 5'
);
$recentStmt->bind_param('i', $uid);
$recentStmt->execute();
$recentOrders = $recentStmt->get_result();
$recentStmt->close();

function rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$userName = h($_SESSION['user']['name'] ?? 'Pengguna');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">USER</span></a>
        <nav>
            <a class="active" href="dashboard.php">Dashboard</a>
            <a href="index.php#games">Top Up</a>
            <a href="riwayat.php">Pesanan Saya</a>
            <a href="profil.php">Profil</a>
        </nav>
        <a class="nav-cta" href="logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">USER DASHBOARD</div>
        <h1>Halo, <span><?= $userName ?>.</span></h1>
        <p>Selamat datang di area pengguna NEXORA. Kelola top up dan pantau pesananmu di sini.</p>

        <div class="role-stats">
            <div><span>Total pesanan</span><b><?= (int) ($summary['total'] ?? 0) ?></b></div>
            <div><span>Total transaksi</span><b><?= rupiah($summary['spending'] ?? 0) ?></b></div>
            <div><span>Akun</span><b>User</b></div>
        </div>

        <div class="user-actions">
            <a class="primary-btn" href="index.php#games">Mulai Top Up <span>→</span></a>
            <a class="secondary-btn" href="riwayat.php">Lihat Semua Pesanan ↗</a>
            <a class="secondary-btn" href="profil.php">Pengaturan Profil ↗</a>
        </div>

        <h2 class="subheading">Pesanan terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Game</th>
                        <th>Nominal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentOrders && $recentOrders->num_rows > 0): ?>
                        <?php while ($order = $recentOrders->fetch_assoc()): ?>
                            <?php $orderCode = '#NX' . str_pad((string) $order['id'], 6, '0', STR_PAD_LEFT); ?>
                            <tr>
                                <td>
                                    <?= h($orderCode) ?>
                                    <small><?= h($order['created_at']) ?></small>
                                </td>
                                <td><?= h($order['game_name']) ?></td>
                                <td><?= h($order['package_name']) ?></td>
                                <td><?= rupiah($order['price']) ?></td>
                                <td><span class="status"><?= h($order['status']) ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-data">Belum ada pesanan. Yuk, pilih game favoritmu.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>