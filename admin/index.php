<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$orderSummary = $conn->query(
    "SELECT COUNT(*) AS total_orders, COALESCE(SUM(price), 0) AS revenue FROM orders"
)->fetch_assoc();

$userCount = (int) $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
)->fetch_assoc()['total'];

$pendingCount = (int) $conn->query(
    "SELECT COUNT(*) AS total FROM orders WHERE status = 'Menunggu pembayaran'"
)->fetch_assoc()['total'];

$latestOrders = $conn->query(
    'SELECT o.*, u.name AS customer_name
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     ORDER BY o.id DESC
     LIMIT 8'
);

function format_rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

$adminName = htmlspecialchars($_SESSION['user']['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — NEXORA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">ADMIN</span></a>
        <nav>
            <a class="active" href="index.php">Dashboard</a>
            <a href="orders.php">Proses Pesanan</a>
            <a href="users.php">Pengguna</a>
            <a href="../index.php">Website</a>
        </nav>
        <a class="nav-cta" href="../logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">ADMIN CONTROL PANEL</div>
        <h1>Dashboard <span>Admin.</span></h1>
        <p>Halo <?= $adminName ?>. Kelola aktivitas NEXORA dari panel administrator.</p>

        <div class="role-stats admin-stats">
            <div><span>Total transaksi</span><b><?= (int) $orderSummary['total_orders'] ?></b></div>
            <div><span>Akumulasi nilai pesanan</span><b><?= format_rupiah($orderSummary['revenue']) ?></b></div>
            <div><span>Total pengguna</span><b><?= $userCount ?></b></div>
            <div><span>Menunggu pembayaran</span><b><?= $pendingCount ?></b></div>
        </div>

        <div class="admin-actions">
            <a href="orders.php">📦 Proses Pesanan <span>→</span></a>
            <a href="users.php">👥 Kelola Pengguna <span>→</span></a>
            <a href="../index.php#games">🎮 Lihat Katalog <span>→</span></a>
        </div>

        <h2 class="subheading">Transaksi terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Game</th>
                        <th>Nominal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($latestOrders && $latestOrders->num_rows > 0): ?>
                        <?php while ($row = $latestOrders->fetch_assoc()): ?>
                            <?php $orderCode = '#NX' . str_pad((string) $row['id'], 6, '0', STR_PAD_LEFT); ?>
                            <tr>
                                <td><?= htmlspecialchars($orderCode, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['customer_name'] ?? 'Akun lama', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['game_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['package_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= format_rupiah($row['price']) ?></td>
                                <td><span class="status"><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">Belum ada transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>