<?php
require_once 'functions.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'simpan') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama_menu'] ?? '');
        $kategori = $_POST['kategori'] ?? '';
        $harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_INT);
        $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);
        $kategoriValid = ['Kopi','Non-Kopi','Makanan'];
        if ($nama === '' || !in_array($kategori, $kategoriValid, true) || $harga === false || $harga < 0 || $stok === false || $stok < 0) {
            set_flash('error', 'Data menu tidak valid. Periksa nama, kategori, harga, dan stok.');
            redirect('menus.php' . ($id ? '?edit='.$id : ''));
        }
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE menus SET nama_menu=?, kategori=?, harga=?, stok=? WHERE id=?");
            $stmt->bind_param('ssiii', $nama, $kategori, $harga, $stok, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO menus (nama_menu,kategori,harga,stok) VALUES (?,?,?,?)");
            $stmt->bind_param('ssii', $nama, $kategori, $harga, $stok);
        }
        if ($stmt->execute()) set_flash('success', 'Data menu berhasil disimpan.');
        else set_flash('error', 'Gagal menyimpan menu: ' . $stmt->error);
        redirect('menus.php');
    }
    if ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM menus WHERE id=?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) set_flash('success', 'Menu berhasil dihapus.');
        else set_flash('error', 'Menu tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        redirect('menus.php');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM menus WHERE id=?");
    $stmt->bind_param('i', $id); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$result = $conn->query("SELECT * FROM menus ORDER BY kategori,nama_menu");
page_header('Manajemen Menu');
?>
<div class="grid-two">
<section class="panel">
  <h2><?= $edit ? 'Ubah Menu' : 'Tambah Menu' ?></h2>
  <form method="post">
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <label>Nama Menu</label><input name="nama_menu" maxlength="100" required value="<?= e($edit['nama_menu'] ?? '') ?>">
    <label>Kategori</label>
    <select name="kategori" required>
      <?php foreach (['Kopi','Non-Kopi','Makanan'] as $k): ?>
      <option value="<?= e($k) ?>" <?= (($edit['kategori'] ?? '') === $k) ? 'selected' : '' ?>><?= e($k) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Harga (Rp)</label><input type="number" name="harga" min="0" required value="<?= e($edit['harga'] ?? '0') ?>">
    <label>Stok</label><input type="number" name="stok" min="0" required value="<?= e($edit['stok'] ?? '0') ?>">
    <button class="btn" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Menu' ?></button>
    <?php if ($edit): ?><a class="btn secondary" href="menus.php">Batal</a><?php endif; ?>
  </form>
</section>
<section class="panel">
  <h2>Informasi</h2><p>Stok akan berkurang otomatis setelah transaksi berhasil disimpan. Menu yang sudah tercatat pada transaksi tidak bisa dihapus agar riwayat tetap aman.</p>
</section>
</div>
<section class="panel">
<h2>Daftar Menu</h2>
<div class="table-wrap"><table><thead><tr><th>No</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php $no=1; while($m=$result->fetch_assoc()): ?>
<tr><td><?= $no++ ?></td><td><?= e($m['nama_menu']) ?></td><td><?= e($m['kategori']) ?></td><td><?= rupiah($m['harga']) ?></td><td><span class="<?= $m['stok']<=5?'low':'' ?>"><?= (int)$m['stok'] ?></span></td><td class="actions">
<a class="btn small secondary" href="menus.php?edit=<?= (int)$m['id'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Hapus menu ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn small danger">Hapus</button></form>
</td></tr>
<?php endwhile; ?>
</tbody></table></div></section>
<?php page_footer(); ?>
