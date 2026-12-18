<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role();
}

$errMsg = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = strtolower(trim($_POST['email'] ?? ''));
    $passInput = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $emailInput);
    $stmt->execute();
    $account = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($account && password_verify($passInput, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int) $account['id'],
            'name'  => $account['name'],
            'email' => $account['email'],
            'role'  => $account['role'],
        ];
        redirect_by_role();
    }

    $errMsg = 'Email atau password salah.';
}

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
    <title>Login — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-wrap">
        <a class="brand auth-brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>

        <section class="auth-card">
            <div class="eyebrow">SELAMAT DATANG KEMBALI</div>
            <h1>Login ke <span>NEXORA.</span></h1>
            <p class="auth-subtitle">Masuk ke akunmu untuk melanjutkan.</p>

            <?php if ($errMsg !== ''): ?>
                <div class="alert-error"><?= h($errMsg) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" class="auth-form">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autocomplete="email"
                    value="<?= h($emailInput) ?>"
                    placeholder="nama@email.com"
                >

                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                >

                <button class="primary-btn full-btn" type="submit">Login <span>→</span></button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        </section>

        <a class="back-link" href="index.php">← Kembali ke beranda</a>
    </main>
</body>
</html>