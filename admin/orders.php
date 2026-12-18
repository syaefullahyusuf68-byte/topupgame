<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$orderStatuses = [
    'Menunggu pembayaran',
    'Pembayaran diverifikasi',
    'Diproses',
    'Selesai',
    'Dibatalkan',
];

if (empty($_SESSION['csrf_orders'])) {
    $_SESSION['csrf_orders'] = bin2hex(random_bytes(32));
}

$flashSuccess = '';
$flashError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_orders'], $token)) {
        $flashError = 'Sesi formulir tidak valid. Muat ulang halaman.';
    } else {
        $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
        $newStatus = $_POST['status'] ?? '';
        $adminNote = trim($_POST['admin_note'] ?? '');

        if (!$orderId || !in_array($newStatus, $orderStatuses, true) || mb_strlen($adminNote) > 500) {
            $flashError = 'Data perubahan pesanan tidak valid.';
        } else {
            $checkStmt = $conn->prepare('SELECT id FROM orders WHERE id = ? LIMIT 1');
            $checkStmt->bind_param('i', $orderId);
            $checkStmt->execute();
            $orderExists = $checkStmt->get_result()->num_rows === 1;
            $checkStmt->close();

            if (!$orderExists) {
                $flashError = 'Pesanan tidak ditemukan.';
            } else {
                $updateStmt = $conn->prepare(
                    'UPDATE orders SET status = ?, admin_note = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?'
                );
                if (!$updateStmt) {
                    $flashError = 'Kolom proses pesanan belum tersedia. Jalankan database/order_processing_migration.sql terlebih dahulu.';
                } else {
                    $updateStmt->bind_param('ssi', $newStatus, $adminNote, $orderId);
                    if ($updateStmt->execute()) {
                        $code = '#NX' . str_pad((string) $orderId, 6, '0', STR_PAD_LEFT);
                        $flashSuccess = "Pesanan {$code} berhasil diperbarui.";
                    } else {
                        $flashError = 'Gagal menyimpan perubahan pesanan.';
                    }
                    $updateStmt->close();
                }
            }
        }
    }
}

$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$conditions = [];
$bindValues = [];
$bindTypes = '';

if ($search !== '') {
    $conditions[] = '(CAST(o.id AS CHAR) LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR o.game_name LIKE ? OR o.player_id LIKE ?)';
    $pattern = '%' . $search . '%';
    for ($i = 0; $i < 5; $i++) {
        $bindValues[] = $pattern;
        $bindTypes .= 's';
    }
}

if ($statusFilter !== '' && in_array($statusFilter, $orderStatuses, true)) {
    $conditions[] = 'o.status = ?';
    $bindValues[] = $statusFilter;
    $bindTypes .= 's';
}

$query = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email
          FROM orders o
          LEFT JOIN users u ON u.id = o.user_id';

if ($conditions) {
    $query .= ' WHERE ' . implode(' AND ', $conditions);
}
$query .= ' ORDER BY o.id DESC';

$listStmt = $conn->prepare($query);
if (!$listStmt) {
    die('Query pesanan gagal: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
if ($bindValues) {
    $listStmt->bind_param($bindTypes, ...$bindValues);
}
$listStmt->execute();
$orders = $listStmt->get_result();

$statusTotals = [];
$countRes = $conn->query('SELECT status, COUNT(*) AS total FROM orders GROUP BY status');
while ($countRes && ($row = $countRes->fetch_assoc())) {
    $statusTotals[$row['status']] = (int) $row['total'];
}

function esc($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proses Pesanan — NEXORA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">ADMIN</span></a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a class="active" href="orders.php">Proses Pesanan</a>
            <a href="users.php">Pengguna</a>
            <a href="../index.php">Website</a>
        </nav>
        <a class="nav-cta" href="../logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">ADMIN CONTROL PANEL</div>
        <h1>Proses <span>pesanan.</span></h1>
        <p>Kelola pesanan pelanggan dari pembayaran hingga selesai.</p>

        <?php if ($flashSuccess !== ''): ?>
            <div class="success-message"><?= esc($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError !== ''): ?>
            <div class="order-error"><?= esc($flashError) ?></div>
        <?php endif; ?>

        <div class="order-status-cards">
            <?php foreach ($orderStatuses as $status): ?>
                <a class="order-status-card" href="orders.php?status=<?= urlencode($status) ?>">
                    <span><?= esc($status) ?></span>
                    <b><?= $statusTotals[$status] ?? 0 ?></b>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="get" class="order-filter">
            <input type="search" name="q" value="<?= esc($search) ?>" placeholder="Cari kode, pelanggan, game, atau ID pemain">
            <select name="status">
                <option value="">Semua status</option>
                <?php foreach ($orderStatuses as $status): ?>
                    <option value="<?= esc($status) ?>" <?= $statusFilter === $status ? 'selected' : '' ?>>
                        <?= esc($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari</button>
            <a href="orders.php">Reset</a>
        </form>

        <div class="table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Detail top up</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Kelola proses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders && $orders->num_rows > 0): ?>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <?php $orderCode = '#NX' . str_pad((string) $order['id'], 6, '0', STR_PAD_LEFT); ?>
                            <tr>
                                <td>
                                    <b><?= esc($orderCode) ?></b>
                                    <small><?= esc($order['created_at']) ?></small>
                                </td>
                                <td>
                                    <?= esc($order['customer_name'] ?? 'Akun lama') ?>
                                    <small><?= esc($order['customer_email'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?= esc($order['game_name']) ?>
                                    <small>ID pemain: <?= esc($order['player_id']) ?></small>
                                    <small><?= esc($order['package_name']) ?></small>
                                </td>
                                <td>
                                    <?= esc($order['payment_method']) ?>
                                    <small>Periksa pembayaran melalui kanal resmi.</small>
                                </td>
                                <td><b><?= format_rupiah($order['price']) ?></b></td>
                                <td>
                                    <form method="post" class="order-process-form">
                                        <input type="hidden" name="csrf_token" value="<?= esc($_SESSION['csrf_orders']) ?>">
                                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">

                                        <label>Status pesanan</label>
                                        <select name="status" required>
                                            <?php foreach ($orderStatuses as $status): ?>
                                                <option value="<?= esc($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                    <?= esc($status) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <label>Catatan admin untuk user</label>
                                        <textarea name="admin_note" rows="2" maxlength="500" placeholder="Tulis catatan (opsional)"><?= esc($order['admin_note'] ?? '') ?></textarea>

                                        <button type="submit">Simpan Perubahan</button>
                                        <small>Status saat ini: <?= esc($order['status']) ?></small>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-data">Belum ada pesanan yang cocok.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="order-admin-hint">Pilih “Pembayaran diverifikasi” hanya setelah pembayaran benar-benar diperiksa. Website ini masih menggunakan simulasi dan belum terhubung ke payment gateway.</p>
    </main>
</body>
</html>