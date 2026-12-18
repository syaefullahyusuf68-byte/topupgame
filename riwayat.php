<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();

$userId = (int) ($_SESSION['user']['id'] ?? 0);

$sql = 'SELECT id, game_name, player_id, package_name, price, payment_method, status, admin_note, created_at, updated_at
        FROM orders
        WHERE user_id = ?
        ORDER BY id DESC';
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Query riwayat gagal: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$stmt->bind_param('i', $userId);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">USER</span></a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a class="active" href="riwayat.php">Pesanan Saya</a>
            <a href="profil.php">Profil</a>
        </nav>
        <a class="nav-cta" href="logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">AREA PENGGUNA</div>
        <h1>Pesanan <span>saya.</span></h1>
        <p>Pantau perkembangan pesananmu. Catatan admin akan tampil di bawah status.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Game / ID</th>
                        <th>Nominal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders && $orders->num_rows > 0): ?>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <?php
                            $orderCode = '#NX' . str_pad((string) $order['id'], 6, '0', STR_PAD_LEFT);
                            $updatedAt = $order['updated_at'] ?? $order['created_at'];
                            ?>
                            <tr>
                                <td>
                                    <?= h($orderCode) ?>
                                    <small><?= h($order['created_at']) ?></small>
                                </td>
                                <td>
                                    <?= h($order['game_name']) ?>
                                    <small>ID: <?= h($order['player_id']) ?></small>
                                </td>
                                <td><?= h($order['package_name']) ?></td>
                                <td><?= rupiah($order['price']) ?></td>
                                <td><?= h($order['payment_method']) ?></td>
                                <td>
                                    <span class="status"><?= h($order['status']) ?></span>
                                    <?php if (!empty($order['admin_note'])): ?>
                                        <small>Catatan admin: <?= h($order['admin_note']) ?></small>
                                    <?php endif; ?>
                                    <small>Pembaruan: <?= h($updatedAt) ?></small>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">Kamu belum memiliki pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>