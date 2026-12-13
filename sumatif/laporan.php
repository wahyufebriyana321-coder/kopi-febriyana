<?php
require_once 'functions.php';
require_role('admin');
$mulai = $_GET['mulai'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) jumlah_transaksi, COALESCE(SUM(total_bayar),0) omzet FROM transaksi WHERE DATE(tanggal_transaksi) BETWEEN ? AND ?");
$stmt->bind_param('ss', $mulai, $sampai); $stmt->execute(); $ringkasan = $stmt->get_result()->fetch_assoc();
$stmt2 = $conn->prepare("SELECT m.nama_menu, SUM(d.jumlah) terjual, SUM(d.subtotal) omzet FROM detail_transaksi d JOIN transaksi t ON t.id=d.transaksi_id JOIN menus m ON m.id=d.menu_id WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ? GROUP BY m.id,m.nama_menu ORDER BY terjual DESC");
$stmt2->bind_param('ss', $mulai, $sampai); $stmt2->execute(); $items = $stmt2->get_result();
page_header('Laporan Penjualan');
?>
<section class="panel">
<form method="get" class="filter-form">
  <div><label>Dari Tanggal</label><input type="date" name="mulai" value="<?= e($mulai) ?>" required></div>
  <div><label>Sampai Tanggal</label><input type="date" name="sampai" value="<?= e($sampai) ?>" required></div>
  <button class="btn">Tampilkan</button>
</form>
<div class="stats compact">
  <article class="stat"><span>Jumlah Transaksi</span><strong><?= (int)$ringkasan['jumlah_transaksi'] ?></strong></article>
  <article class="stat"><span>Total Omzet</span><strong><?= rupiah($ringkasan['omzet']) ?></strong></article>
</div>
<h2>Penjualan per Menu</h2>
<div class="table-wrap"><table><thead><tr><th>No</th><th>Nama Menu</th><th>Jumlah Terjual</th><th>Omzet</th></tr></thead><tbody>
<?php $no=1; while($it=$items->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><?= e($it['nama_menu']) ?></td><td><?= (int)$it['terjual'] ?></td><td><?= rupiah($it['omzet']) ?></td></tr>
<?php endwhile; if ($no===1): ?><tr><td colspan="4" class="empty">Tidak ada penjualan pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div>
</section>
<?php page_footer(); ?>
