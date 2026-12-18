<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role();
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nama dan alamat email yang valid wajib diisi.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->bind_param('s', $email);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param('sss', $name, $email, $hash);
            if ($stmt->execute()) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $conn->insert_id, 'name' => $name, 'email' => $email, 'role' => 'user'];
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Registrasi gagal. Silakan coba kembali.';
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Daftar — NEXORA</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page"><main class="auth-wrap"><a class="brand auth-brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a><section class="auth-card"><div class="eyebrow">BUAT AKUN BARU</div><h1>Gabung <span>NEXORA.</span></h1><p class="auth-subtitle">Daftar untuk mulai menikmati pengalaman top up game.</p>
<?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="register.php" class="auth-form">
<label for="name">Nama lengkap</label><input id="name" name="name" type="text" maxlength="100" required autocomplete="name" value="<?= htmlspecialchars($name) ?>" placeholder="Nama kamu">
<label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="email" value="<?= htmlspecialchars($email) ?>" placeholder="nama@email.com">
<label for="password">Password</label><input id="password" name="password" type="password" minlength="8" required autocomplete="new-password" placeholder="Minimal 8 karakter">
<label for="confirm_password">Konfirmasi password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" required autocomplete="new-password" placeholder="Ulangi password">
<button class="primary-btn full-btn" type="submit">Buat Akun <span>→</span></button></form>
<p class="auth-switch">Sudah punya akun? <a href="login.php">Login di sini</a></p></section><a class="back-link" href="index.php">← Kembali ke beranda</a></main></body></html>