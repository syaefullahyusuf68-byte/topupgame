<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$allowed = ['Menunggu pembayaran','Pembayaran diverifikasi','Diproses','Selesai','Dibatalkan'];
if (empty($_SESSION['csrf_orders'])) $_SESSION['csrf_orders'] = bin2hex(random_bytes(32));
$message = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_orders'], $_POST['csrf_token'] ?? '')) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman.';
    } else {
        $id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        $note = trim($_POST['admin_note'] ?? '');
        if (!$id || !in_array($status, $allowed, true) || mb_strlen($note) > 500) {
            $error = 'Data perubahan pesanan tidak valid.';
        } else {
            $check = $conn->prepare('SELECT id FROM orders WHERE id=? LIMIT 1');
            $check->bind_param('i', $id);
            $check->execute();
            $exists = $check->get_result()->num_rows === 1;
            $check->close();
            if (!$exists) {
                $error = 'Pesanan tidak ditemukan.';
            } else {
                $up = $conn->prepare('UPDATE orders SET status=?, admin_note=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
                if (!$up) {
                    $error = 'Kolom proses pesanan belum tersedia. Jalankan database/order_processing_migration.sql terlebih dahulu.';
                } else {
                    $up->bind_param('ssi', $status, $note, $id);
                    if ($up->execute()) $message = 'Pesanan #NX'.str_pad((string)$id, 6, '0', STR_PAD_LEFT).' berhasil diperbarui.';
                    else $error = 'Gagal menyimpan perubahan pesanan.';
                    $up->close();
                }
            }
        }
    }
}

$q = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';
$where = []; $params = []; $types = '';
if ($q !== '') {
    $where[] = "(CAST(o.id AS CHAR) LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR o.game_name LIKE ? OR o.player_id LIKE ?)";
    $like = "%$q%";
    for ($i=0; $i<5; $i++) { $params[] = $like; $types .= 's'; }
}
if ($filter !== '' && in_array($filter, $allowed, true)) {
    $where[] = 'o.status=?'; $params[] = $filter; $types .= 's';
}
$sql = 'SELECT o.*,u.name AS customer_name,u.email AS customer_email FROM orders o LEFT JOIN users u ON u.id=o.user_id';
if ($where) $sql .= ' WHERE '.implode(' AND ', $where);
$sql .= ' ORDER BY o.id DESC';
$stmt = $conn->prepare($sql);
if (!$stmt) die('Query pesanan gagal: '.htmlspecialchars($conn->error));
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute(); $rows = $stmt->get_result();

$counts = [];
$cr = $conn->query('SELECT status,COUNT(*) total FROM orders GROUP BY status');
while ($cr && $r=$cr->fetch_assoc()) $counts[$r['status']] = (int)$r['total'];
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($v){return 'Rp'.number_format((float)$v,0,',','.');}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Proses Pesanan — NEXORA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="navbar"><a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">ADMIN</span></a><nav><a href="index.php">Dashboard</a><a class="active" href="orders.php">Proses Pesanan</a><a href="users.php">Pengguna</a><a href="../index.php">Website</a></nav><a class="nav-cta" href="../logout.php">Logout ↗</a></header>
<main class="history-wrap"><div class="eyebrow">ADMIN CONTROL PANEL</div><h1>Proses <span>pesanan.</span></h1><p>Kelola pesanan pelanggan dari pembayaran hingga selesai.</p>
<?php if($message): ?><div class="success-message"><?=h($message)?></div><?php endif; ?>
<?php if($error): ?><div class="order-error"><?=h($error)?></div><?php endif; ?>
<div class="order-status-cards"><?php foreach($allowed as $st): ?><a class="order-status-card" href="orders.php?status=<?=urlencode($st)?>"><span><?=h($st)?></span><b><?=$counts[$st]??0?></b></a><?php endforeach; ?></div>
<form method="get" class="order-filter"><input type="search" name="q" value="<?=h($q)?>" placeholder="Cari kode, pelanggan, game, atau ID pemain"><select name="status"><option value="">Semua status</option><?php foreach($allowed as $st): ?><option value="<?=h($st)?>" <?=$filter===$st?'selected':''?>><?=h($st)?></option><?php endforeach; ?></select><button type="submit">Cari</button><a href="orders.php">Reset</a></form>
<div class="table-wrap"><table class="orders-table"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Detail top up</th><th>Pembayaran</th><th>Total</th><th>Kelola proses</th></tr></thead><tbody>
<?php if($rows && $rows->num_rows): while($o=$rows->fetch_assoc()): ?><tr>
<td><b>#NX<?=str_pad((string)$o['id'],6,'0',STR_PAD_LEFT)?></b><small><?=h($o['created_at'])?></small></td>
<td><?=h($o['customer_name']??'Akun lama')?><small><?=h($o['customer_email']??'')?></small></td>
<td><?=h($o['game_name'])?><small>ID pemain: <?=h($o['player_id'])?></small><small><?=h($o['package_name'])?></small></td>
<td><?=h($o['payment_method'])?><small>Periksa pembayaran melalui kanal resmi.</small></td>
<td><b><?=rupiah($o['price'])?></b></td>
<td><form method="post" class="order-process-form"><input type="hidden" name="csrf_token" value="<?=h($_SESSION['csrf_orders'])?>"><input type="hidden" name="order_id" value="<?=(int)$o['id']?>"><label>Status pesanan</label><select name="status" required><?php foreach($allowed as $st): ?><option value="<?=h($st)?>" <?=$o['status']===$st?'selected':''?>><?=h($st)?></option><?php endforeach; ?></select><label>Catatan admin untuk user</label><textarea name="admin_note" rows="2" maxlength="500" placeholder="Tulis catatan (opsional)"><?=h($o['admin_note']??'')?></textarea><button type="submit">Simpan Perubahan</button><small>Status saat ini: <?=h($o['status'])?></small></form></td>
</tr><?php endwhile; else: ?><tr><td colspan="6" class="no-data">Belum ada pesanan yang cocok.</td></tr><?php endif; ?>
</tbody></table></div>
<p class="order-admin-hint">Pilih “Pembayaran diverifikasi” hanya setelah pembayaran benar-benar diperiksa. Website ini masih menggunakan simulasi dan belum terhubung ke payment gateway.</p>
</main></body></html>