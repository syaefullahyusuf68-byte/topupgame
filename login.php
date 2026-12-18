<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role();
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        redirect_by_role();
    }
    $error = 'Email atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login — NEXORA</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page"><main class="auth-wrap"><a class="brand auth-brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a><section class="auth-card"><div class="eyebrow">SELAMAT DATANG KEMBALI</div><h1>Login ke <span>NEXORA.</span></h1><p class="auth-subtitle">Masuk ke akunmu untuk melanjutkan.</p>
<?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="login.php" class="auth-form">
<label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="email" value="<?= htmlspecialchars($email) ?>" placeholder="nama@email.com">
<label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password">
<button class="primary-btn full-btn" type="submit">Login <span>→</span></button></form>
<p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p></section><a class="back-link" href="index.php">← Kembali ke beranda</a></main></body></html>