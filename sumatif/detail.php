<?php
require_once 'functions.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id=?");
$stmt->bind_param('i', $id); $stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();
if (!$trx) { http_response_code(404); page_header('Transaksi Tidak Ditemukan'); echo '<section class="panel">Data transaksi tidak ditemukan.</section>'; page_footer(); exit; }
$stmtD = $conn->prepare("SELECT d.*,m.nama_menu,m.kategori FROM detail_transaksi d JOIN menus m ON m.id=d.menu_id WHERE d.transaksi_id=? ORDER BY d.id");
$stmtD->bind_param('i', $id); $stmtD->execute(); $details = $stmtD->get_result();
page_header('Detail Transaksi');
?>
<section class="panel receipt" id="struk">
  <div class="receipt-head"><h2>KEDAI KOPI FEBRIYANA</h2><p>Struk Pembelian</p></div>
  <div class="receipt-meta">
    <div><span>Kode</span><strong><?= e($trx['kode_transaksi']) ?></strong></div>
    <div><span>Pelanggan</span><strong><?= e($trx['nama_pelanggan']) ?></strong></div>
    <div><span>Tanggal</span><strong><?= e($trx['tanggal_transaksi']) ?></strong></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>
  <?php while($d=$details->fetch_assoc()): ?>
  <tr><td><?= e($d['nama_menu']) ?></td><td><?= rupiah($d['harga_satuan']) ?></td><td><?= (int)$d['jumlah'] ?></td><td><?= rupiah($d['subtotal']) ?></td></tr>
  <?php endwhile; ?>
  </tbody></table></div>
  <div class="total-box">TOTAL BAYAR: <strong><?= rupiah($trx['total_bayar']) ?></strong></div>
  <p class="thanks">Terima kasih, selamat menikmati!</p>
</section>
<div class="actions no-print"><button class="btn" onclick="window.print()">Cetak Struk</button><a class="btn secondary" href="riwayat.php">Kembali ke Riwayat</a></div>
<?php page_footer(); ?>
