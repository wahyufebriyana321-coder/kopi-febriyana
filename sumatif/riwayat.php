<?php
require_once 'functions.php';
require_login();
$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $stmt = $conn->prepare("SELECT * FROM transaksi WHERE kode_transaksi LIKE ? OR nama_pelanggan LIKE ? ORDER BY tanggal_transaksi DESC");
    $stmt->bind_param('ss', $like, $like); $stmt->execute(); $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC");
}
page_header('Riwayat Transaksi');
?>
<section class="panel">
<form method="get" class="search-form"><input name="q" placeholder="Cari kode transaksi / pelanggan" value="<?= e($keyword) ?>"><button class="btn">Cari</button><a class="btn secondary" href="riwayat.php">Reset</a></form>
<div class="table-wrap"><table><thead><tr><th>No</th><th>Kode Transaksi</th><th>Pelanggan</th><th>Total Bayar</th><th>Tanggal</th><th>Detail</th></tr></thead><tbody>
<?php $no=1; while($t=$result->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><?= e($t['kode_transaksi']) ?></td><td><?= e($t['nama_pelanggan']) ?></td><td><?= rupiah($t['total_bayar']) ?></td><td><?= e($t['tanggal_transaksi']) ?></td><td><a class="btn small" href="detail.php?id=<?= (int)$t['id'] ?>">Lihat Detail</a></td></tr>
<?php endwhile; if ($no===1): ?><tr><td colspan="6" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php page_footer(); ?>
