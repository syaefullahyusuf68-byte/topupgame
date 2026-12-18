<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$notice = '';
$currentUserId = (int) ($_SESSION['user']['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = (int) ($_POST['user_id'] ?? 0);
    $nextRole = $_POST['role'] ?? '';

    if ($targetId > 0 && $targetId !== $currentUserId && in_array($nextRole, ['user', 'admin'], true)) {
        $stmt = $conn->prepare('UPDATE users SET role = ? WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('si', $nextRole, $targetId);
            if ($stmt->execute()) {
                $notice = 'Hak akses pengguna berhasil diperbarui.';
            }
            $stmt->close();
        }
    }
}

$users = $conn->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC');

function h($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna — NEXORA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">ADMIN</span></a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="orders.php">Proses Pesanan</a>
            <a class="active" href="users.php">Pengguna</a>
            <a href="../index.php">Website</a>
        </nav>
        <a class="nav-cta" href="../logout.php">Logout ↗</a>
    </header>

    <main class="history-wrap">
        <div class="eyebrow">MANAJEMEN AKUN</div>
        <h1>Kelola <span>pengguna.</span></h1>
        <p>Ubah hak akses akun. Role akun Admin yang sedang digunakan tidak dapat diubah dari halaman ini.</p>

        <?php if ($notice !== ''): ?>
            <div class="success-message"><?= h($notice) ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role saat ini</th>
                        <th>Terdaftar</th>
                        <th>Ubah hak akses</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users && $users->num_rows > 0): ?>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <?php $isSelf = (int) $u['id'] === $currentUserId; ?>
                            <tr>
                                <td><?= h($u['name']) ?></td>
                                <td><?= h($u['email']) ?></td>
                                <td><span class="status"><?= h($u['role']) ?></span></td>
                                <td><?= h($u['created_at']) ?></td>
                                <td>
                                    <?php if ($isSelf): ?>
                                        <small>Akun admin aktif</small>
                                    <?php else: ?>
                                        <form method="post" class="status-form">
                                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                            <select name="role">
                                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                            <button type="submit">Simpan</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-data">Belum ada pengguna.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>