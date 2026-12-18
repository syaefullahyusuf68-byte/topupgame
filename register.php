<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role();
}

$errMsg = '';
$fullName = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName   = trim($_POST['name'] ?? '');
    $emailInput = strtolower(trim($_POST['email'] ?? ''));
    $passInput  = $_POST['password'] ?? '';
    $passRepeat = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || !filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
        $errMsg = 'Nama dan alamat email yang valid wajib diisi.';
    } elseif (strlen($passInput) < 8) {
        $errMsg = 'Password minimal 8 karakter.';
    } elseif ($passInput !== $passRepeat) {
        $errMsg = 'Konfirmasi password tidak sama.';
    } else {
        $checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $checkStmt->bind_param('s', $emailInput);
        $checkStmt->execute();
        $alreadyRegistered = $checkStmt->get_result()->num_rows > 0;
        $checkStmt->close();

        if ($alreadyRegistered) {
            $errMsg = 'Email sudah terdaftar. Silakan login.';
        } else {
            $passHash = password_hash($passInput, PASSWORD_DEFAULT);
            $insertStmt = $conn->prepare(
                "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')"
            );
            $insertStmt->bind_param('sss', $fullName, $emailInput, $passHash);

            if ($insertStmt->execute()) {
                $newUserId = (int) $conn->insert_id;
                $insertStmt->close();

                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'    => $newUserId,
                    'name'  => $fullName,
                    'email' => $emailInput,
                    'role'  => 'user',
                ];
                header('Location: dashboard.php');
                exit;
            }

            $errMsg = 'Registrasi gagal. Silakan coba kembali.';
            $insertStmt->close();
        }
    }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — NEXORA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-wrap">
        <a class="brand auth-brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>

        <section class="auth-card">
            <div class="eyebrow">BUAT AKUN BARU</div>
            <h1>Gabung <span>NEXORA.</span></h1>
            <p class="auth-subtitle">Daftar untuk mulai menikmati pengalaman top up game.</p>

            <?php if ($errMsg !== ''): ?>
                <div class="alert-error"><?= h($errMsg) ?></div>
            <?php endif; ?>

            <form method="post" action="register.php" class="auth-form">
                <label for="name">Nama lengkap</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="100"
                    required
                    autocomplete="name"
                    value="<?= h($fullName) ?>"
                    placeholder="Nama kamu"
                >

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
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                >

                <label for="confirm_password">Konfirmasi password</label>
                <input
                    id="confirm_password"
                    name="confirm_password"
                    type="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                >

                <button class="primary-btn full-btn" type="submit">Buat Akun <span>→</span></button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </section>

        <a class="back-link" href="index.php">← Kembali ke beranda</a>
    </main>
</body>
</html>