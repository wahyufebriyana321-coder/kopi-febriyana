<?php
require_once __DIR__ . '/config.php';

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) { set_flash('error', 'Silakan login terlebih dahulu.'); redirect('login.php'); }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array(current_user()['role'] ?? '', $roles, true)) {
        http_response_code(403);
        page_header('Akses Ditolak');
        echo '<section class="panel"><h2>403 - Akses Ditolak</h2><p>Akun Anda tidak memiliki hak akses untuk halaman ini.</p><a class="btn" href="index.php">Kembali ke Dashboard</a></section>';
        page_footer(); exit;
    }
}
function page_header(string $title): void { ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - Kedai Kopi Febriyana</title><link rel="stylesheet" href="style.css">
</head><body>
<header class="topbar">
  <a class="brand" href="index.php">☕ Kedai Kopi Febriyana</a>
  <nav>
    <a href="Dasboard.php">Dashboard</a>
    <?php if ((current_user()['role'] ?? '') === 'admin'): ?><a href="menus.php">Data Menu</a><?php endif; ?>
    <a href="transaksi.php">Transaksi Kasir</a><a href="riwayat.php">Riwayat</a>
    <?php if ((current_user()['role'] ?? '') === 'admin'): ?><a href="laporan.php">Laporan</a><a href="users.php">Pengguna</a><?php endif; ?>
    <span class="user-chip"><?= e(current_user()['nama'] ?? '') ?> (<?= e(strtoupper(current_user()['role'] ?? '')) ?>)</span>
    <a href="logout.php">Keluar</a>
  </nav>
</header>
<main class="container"><div class="page-title"><h1><?= e($title) ?></h1><span><?= date('d-m-Y') ?></span></div><?php show_flash(); ?>
<?php }
function page_footer(): void { ?>
</main><footer class="footer">Kedai Kopi Febriyana &copy; <?= date('Y') ?> — Aplikasi Kasir Sederhana</footer></body></html>
<?php }
