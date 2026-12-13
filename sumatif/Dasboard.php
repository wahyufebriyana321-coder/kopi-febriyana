<?php
require_once 'functions.php';
require_login();
$menuCount = (int)($conn->query("SELECT COUNT(*) n FROM menus")->fetch_assoc()['n'] ?? 0);
$trxCount = (int)($conn->query("SELECT COUNT(*) n FROM transaksi")->fetch_assoc()['n'] ?? 0);
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COALESCE(SUM(total_bayar),0) total FROM transaksi WHERE DATE(tanggal_transaksi)=?");
$stmt->bind_param('s', $today); $stmt->execute();
$todaySales = (int)$stmt->get_result()->fetch_assoc()['total'];
$lowStock = (int)($conn->query("SELECT COUNT(*) n FROM menus WHERE stok <= 5")->fetch_assoc()['n'] ?? 0);
page_header('Dashboard');
?>
<section class="stats">
  <article class="stat"><span>Total Menu</span><strong><?= $menuCount ?></strong><small>Menu terdaftar</small></article>
  <article class="stat"><span>Total Transaksi</span><strong><?= $trxCount ?></strong><small>Seluruh transaksi</small></article>
  <article class="stat"><span>Penjualan Hari Ini</span><strong><?= rupiah($todaySales) ?></strong><small><?= e($today) ?></small></article>
  <article class="stat"><span>Stok Menipis</span><strong><?= $lowStock ?></strong><small>Stok 5 atau kurang</small></article>
</section>
<section class="panel">
  <h2>Selamat datang di Sistem Kasir Kedai Kopi Febriyana</h2>
  <p>Gunakan menu navigasi untuk mengelola menu, mencatat transaksi multi-item, melihat riwayat, dan membuat laporan penjualan.</p>
  <div class="actions">
    <a class="btn" href="transaksi.php">+ Buat Transaksi</a>
    <?php if ((current_user()['role'] ?? '') === 'admin'): ?><a class="btn secondary" href="menus.php">Kelola Menu</a><?php endif; ?>
  </div>
</section>
<a href="../index.php" class="btn-home">kembali ke Dashboard</a>
<?php page_footer(); ?>
