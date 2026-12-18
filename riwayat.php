<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_user();
$userId=(int)$_SESSION['user']['id'];
$stmt=$conn->prepare('SELECT id,game_name,player_id,package_name,price,payment_method,status,admin_note,created_at,updated_at FROM orders WHERE user_id=? ORDER BY id DESC');
if(!$stmt) die('Query riwayat gagal: '.htmlspecialchars($conn->error));
$stmt->bind_param('i',$userId);$stmt->execute();$orders=$stmt->get_result();
function rupiah($n){return 'Rp'.number_format($n,0,',','.');}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pesanan Saya — NEXORA</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="navbar"><a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">USER</span></a><nav><a href="dashboard.php">Dashboard</a><a class="active" href="riwayat.php">Pesanan Saya</a><a href="profil.php">Profil</a></nav><a class="nav-cta" href="logout.php">Logout ↗</a></header>
<main class="history-wrap"><div class="eyebrow">AREA PENGGUNA</div><h1>Pesanan <span>saya.</span></h1><p>Pantau perkembangan pesananmu. Catatan admin akan tampil di bawah status.</p><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Game / ID</th><th>Nominal</th><th>Total</th><th>Pembayaran</th><th>Status pesanan</th></tr></thead><tbody>
<?php if($orders&&$orders->num_rows):while($o=$orders->fetch_assoc()):?><tr><td>#NX<?=str_pad((string)$o['id'],6,'0',STR_PAD_LEFT)?><small><?=h($o['created_at'])?></small></td><td><?=h($o['game_name'])?><small>ID: <?=h($o['player_id'])?></small></td><td><?=h($o['package_name'])?></td><td><?=rupiah($o['price'])?></td><td><?=h($o['payment_method'])?></td><td><span class="status"><?=h($o['status'])?></span><?php if(!empty($o['admin_note'])):?><small>Catatan admin: <?=h($o['admin_note'])?></small><?php endif;?><small>Pembaruan: <?=h($o['updated_at']??$o['created_at'])?></small></td></tr><?php endwhile;else:?><tr><td colspan="6" class="no-data">Kamu belum memiliki pesanan.</td></tr><?php endif;?>
</tbody></table></div></main></body></html>