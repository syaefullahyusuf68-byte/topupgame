<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

$catalog = [
    [
        'id'       => 'ml',
        'name'     => 'Mobile Legends',
        'genre'    => 'MOBA',
        'icon'     => '⚔️',
        'color'    => 'ml',
        'packages' => [
            ['name' => '86 Diamonds',  'price' => 20000],
            ['name' => '172 Diamonds', 'price' => 39000],
            ['name' => '257 Diamonds', 'price' => 58000],
            ['name' => '344 Diamonds', 'price' => 77000],
        ],
    ],
    [
        'id'       => 'ff',
        'name'     => 'Free Fire',
        'genre'    => 'Battle Royale',
        'icon'     => '🔥',
        'color'    => 'ff',
        'packages' => [
            ['name' => '70 Diamonds',  'price' => 10000],
            ['name' => '140 Diamonds', 'price' => 19500],
            ['name' => '355 Diamonds', 'price' => 48000],
            ['name' => '720 Diamonds', 'price' => 95000],
        ],
    ],
    [
        'id'       => 'pubg',
        'name'     => 'PUBG Mobile',
        'genre'    => 'Battle Royale',
        'icon'     => '🎯',
        'color'    => 'pubg',
        'packages' => [
            ['name' => '60 UC',   'price' => 16000],
            ['name' => '325 UC',  'price' => 79000],
            ['name' => '660 UC',  'price' => 155000],
            ['name' => '1800 UC', 'price' => 390000],
        ],
    ],
    [
        'id'       => 'genshin',
        'name'     => 'Genshin Impact',
        'genre'    => 'Adventure RPG',
        'icon'     => '✨',
        'color'    => 'genshin',
        'packages' => [
            ['name' => '60 Genesis Crystal',        'price' => 16000],
            ['name' => 'Blessing of the Welkin Moon', 'price' => 79000],
            ['name' => '300 + 30 Crystal',            'price' => 79000],
        ],
    ],
];

$loggedIn = is_logged_in();
$role     = current_role();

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
    <title>NEXORA — Game Top Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>
        <nav>
            <a class="active" href="index.php">Beranda</a>
            <a href="#games">Daftar Game</a>
            <?php if ($loggedIn && $role === 'user'): ?>
                <a href="riwayat.php">Pesanan Saya</a>
            <?php endif; ?>
        </nav>

        <?php if ($loggedIn && $role === 'admin'): ?>
            <div class="account-nav">
                <a class="nav-cta" href="admin/index.php">Dashboard Admin ↗</a>
                <a class="nav-logout" href="logout.php">Keluar</a>
            </div>
        <?php elseif ($loggedIn): ?>
            <div class="account-nav">
                <a class="nav-cta" href="dashboard.php">Akun Saya ↗</a>
                <a class="nav-logout" href="logout.php">Keluar</a>
            </div>
        <?php else: ?>
            <div class="account-nav">
                <a class="nav-login" href="login.php">Login</a>
                <a class="nav-cta" href="register.php">Daftar <span>↗</span></a>
            </div>
        <?php endif; ?>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow"><span class="live-dot"></span> PLATFORM TOP UP GAME</div>
                <h1>Level up your<br><span>game.</span> Instan.</h1>
                <p>Top up game favoritmu dengan proses mudah, pilihan pembayaran praktis, dan pengalaman belanja yang nyaman.</p>
                <a class="primary-btn" href="#games">Pilih Game <span>→</span></a>
                <div class="hero-note"><span>✓</span> Praktis &nbsp; <span>✓</span> Cepat &nbsp; <span>✓</span> Aman bertransaksi</div>
            </div>

            <div class="hero-art">
                <div class="orb orb-one"></div>
                <div class="orb orb-two"></div>
                <div class="game-panel">
                    <div class="panel-top"><span>YOUR NEXT LEVEL</span><span class="panel-dots">● ● ●</span></div>
                    <div class="controller">🎮</div>
                    <div class="panel-bottom">
                        <div><small>GAMING EXPERIENCE</small><b>UNLOCKED<span>.</span></b></div>
                        <span class="bolt">✦</span>
                    </div>
                </div>
                <div class="float-tag tag-one">✦ TOP UP MUDAH</div>
                <div class="float-tag tag-two">NEXORA / 001</div>
            </div>
        </section>

        <section class="stats">
            <div><b>4+</b><span>Game populer</span></div>
            <div><b>24/7</b><span>Akses website</span></div>
            <div><b>Simple</b><span>Proses pemesanan</span></div>
        </section>

        <section class="section" id="games">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">PILIH FAVORITMU</div>
                    <h2>Game <span>Populer.</span></h2>
                    <p>Pilih game, tentukan nominal, lalu lanjutkan pemesanan.</p>
                </div>
                <div class="search-box">⌕ <input id="gameSearch" type="search" placeholder="Cari game..."></div>
            </div>

            <div class="game-grid" id="gameGrid">
                <?php foreach ($catalog as $game): ?>
                    <article class="game-card" data-name="<?= h(strtolower($game['name'])) ?>">
                        <div class="game-cover <?= h($game['color']) ?>">
                            <span class="game-icon"><?= $game['icon'] ?></span>
                            <span class="cover-label">NEXORA SELECT</span>
                        </div>
                        <div class="game-info">
                            <div>
                                <h3><?= h($game['name']) ?></h3>
                                <p><?= h($game['genre']) ?></p>
                            </div>
                            <span class="arrow-round">↗</span>
                        </div>
                        <form action="checkout.php" method="get">
                            <input type="hidden" name="game" value="<?= h($game['id']) ?>">
                            <button class="choose-btn" type="submit">Pilih Game <span>→</span></button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
            <p id="emptySearch" class="empty-search" hidden>Game tidak ditemukan.</p>
        </section>

        <section class="how">
            <div>
                <div class="eyebrow">CARA PEMESANAN</div>
                <h2>Tiga langkah.<br><span>Selesai.</span></h2>
            </div>
            <div class="steps">
                <div class="step"><b>01</b><h3>Pilih game</h3><p>Tentukan game yang ingin kamu top up.</p></div>
                <div class="step"><b>02</b><h3>Isi data</h3><p>Masukkan ID pemain dan pilih nominal.</p></div>
                <div class="step"><b>03</b><h3>Buat pesanan</h3><p>Pilih pembayaran dan simpan pesananmu.</p></div>
            </div>
        </section>
    </main>

    <footer>
        <a class="brand" href="index.php"><span class="brand-mark">N</span>NEXORA<span class="brand-light">TOP UP</span></a>
        <p>© <?= date('Y') ?> NEXORA TOP UP. Demo project pembelajaran.</p>
        <?php if ($loggedIn && $role === 'admin'): ?>
            <a href="admin/index.php">Dashboard Admin</a>
        <?php endif; ?>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>