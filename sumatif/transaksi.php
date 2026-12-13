<?php
require_once 'functions.php';
require_login();
$menus = $conn->query("SELECT id,nama_menu,kategori,harga,stok FROM menus WHERE stok > 0 ORDER BY kategori,nama_menu");
$menuData = [];
while ($m = $menus->fetch_assoc()) $menuData[] = $m;
page_header('Transaksi Kasir');
?>
<section class="panel">
<form method="post" action="simpan_transaksi.php" id="formTransaksi">
  <label>Nama Pelanggan</label>
  <input type="text" name="nama_pelanggan" maxlength="100" placeholder="Masukkan nama pelanggan" required>
  <div class="row-between"><h2>Item Pesanan</h2><button type="button" class="btn secondary" id="tambahItem">+ Tambah Item</button></div>
  <div class="table-wrap"><table id="tabelItem">
    <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
    <tbody id="itemBody"></tbody>
  </table></div>
  <div class="total-box">Total Bayar: <strong id="totalBayar">Rp 0</strong></div>
  <button class="btn" type="submit">Simpan Transaksi</button>
</form>
</section>
<script>
const daftarMenu = <?= json_encode($menuData, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
const bodyItem = document.getElementById('itemBody');
const totalEl = document.getElementById('totalBayar');
const formatRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
function hitung() {
  let total = 0;
  bodyItem.querySelectorAll('tr').forEach(row => {
    const select = row.querySelector('.pilih-menu');
    const menu = daftarMenu.find(m => String(m.id) === select.value);
    const jumlah = Math.max(1, parseInt(row.querySelector('.jumlah').value || '1'));
    const subtotal = menu ? Number(menu.harga) * jumlah : 0;
    row.querySelector('.harga').textContent = menu ? formatRp(menu.harga) : '-';
    row.querySelector('.subtotal').textContent = formatRp(subtotal);
    total += subtotal;
  });
  totalEl.textContent = formatRp(total);
}
function tambahBaris() {
  if (!daftarMenu.length) { alert('Belum ada menu dengan stok tersedia. Tambahkan stok pada halaman Data Menu.'); return; }
  const tr = document.createElement('tr');
  const options = daftarMenu.map(m => `<option value="${m.id}">${String(m.nama_menu).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))} (stok: ${m.stok})</option>`).join('');
  tr.innerHTML = `<td><select class="pilih-menu" name="menu_id[]" required>${options}</select></td>
    <td class="harga"></td><td><input class="jumlah" type="number" name="jumlah[]" min="1" value="1" required></td>
    <td class="subtotal">Rp 0</td><td><button type="button" class="btn danger small hapus">×</button></td>`;
  bodyItem.appendChild(tr);
  tr.querySelectorAll('select,input').forEach(el => el.addEventListener('change', hitung));
  tr.querySelector('.hapus').addEventListener('click', () => { tr.remove(); hitung(); });
  hitung();
}
document.getElementById('tambahItem').addEventListener('click', tambahBaris);
document.getElementById('formTransaksi').addEventListener('submit', e => {
  if (!bodyItem.querySelector('tr')) { e.preventDefault(); alert('Tambahkan minimal satu item.'); }
});
tambahBaris();
</script>
<?php page_footer(); ?>
