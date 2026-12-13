<?php
require_once 'functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('transaksi.php');

$nama = trim($_POST['nama_pelanggan'] ?? '');
$menuIds = $_POST['menu_id'] ?? [];
$jumlahs = $_POST['jumlah'] ?? [];

if ($nama === '' || !is_array($menuIds) || !is_array($jumlahs) || count($menuIds) < 1 || count($menuIds) !== count($jumlahs)) {
    set_flash('error', 'Nama pelanggan dan minimal satu item wajib diisi.');
    redirect('transaksi.php');
}

$items = [];
$kebutuhanStok = [];
foreach ($menuIds as $i => $menuId) {
    $mid = filter_var($menuId, FILTER_VALIDATE_INT);
    $qty = filter_var($jumlahs[$i] ?? null, FILTER_VALIDATE_INT);
    if (!$mid || !$qty || $qty < 1) {
        set_flash('error', 'Item transaksi tidak valid. Silakan ulangi.');
        redirect('transaksi.php');
    }
    $items[] = ['menu_id' => $mid, 'jumlah' => $qty];
    $kebutuhanStok[$mid] = ($kebutuhanStok[$mid] ?? 0) + $qty;
}

try {
    $conn->begin_transaction();

    // Kunci data menu selama pengecekan agar stok tidak terjual melebihi jumlah tersedia.
    $stmtMenu = $conn->prepare("SELECT id,nama_menu,harga,stok FROM menus WHERE id=? FOR UPDATE");
    $dataMenu = [];
    foreach ($kebutuhanStok as $mid => $needed) {
        $stmtMenu->bind_param('i', $mid);
        $stmtMenu->execute();
        $menu = $stmtMenu->get_result()->fetch_assoc();
        if (!$menu) throw new Exception('Salah satu menu tidak ditemukan.');
        if ((int)$menu['stok'] < $needed) {
            throw new Exception('Stok ' . $menu['nama_menu'] . ' tidak cukup. Tersedia ' . $menu['stok'] . ', diminta ' . $needed . '.');
        }
        $dataMenu[$mid] = $menu;
    }

    $total = 0;
    foreach ($items as &$item) {
        $menu = $dataMenu[$item['menu_id']];
        $item['harga'] = (int)$menu['harga'];
        $item['subtotal'] = $item['harga'] * $item['jumlah'];
        $total += $item['subtotal'];
    }
    unset($item);

    $kode = 'TRX-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    $stmtTrx = $conn->prepare("INSERT INTO transaksi (kode_transaksi,nama_pelanggan,total_bayar) VALUES (?,?,?)");
    $stmtTrx->bind_param('ssi', $kode, $nama, $total);
    $stmtTrx->execute();
    $transaksiId = $conn->insert_id;

    $stmtDetail = $conn->prepare("INSERT INTO detail_transaksi (transaksi_id,menu_id,harga_satuan,jumlah,subtotal) VALUES (?,?,?,?,?)");
    $stmtUpdate = $conn->prepare("UPDATE menus SET stok = stok - ? WHERE id = ? AND stok >= ?");
    foreach ($items as $item) {
        $mid = $item['menu_id']; $qty = $item['jumlah']; $harga = $item['harga']; $subtotal = $item['subtotal'];
        $stmtDetail->bind_param('iiiii', $transaksiId, $mid, $harga, $qty, $subtotal);
        $stmtDetail->execute();
        $stmtUpdate->bind_param('iii', $qty, $mid, $qty);
        $stmtUpdate->execute();
        if ($stmtUpdate->affected_rows !== 1) throw new Exception('Stok berubah saat transaksi diproses. Silakan ulangi.');
    }

    $conn->commit();
    set_flash('success', 'Transaksi berhasil disimpan. Kode: ' . $kode);
    redirect('detail.php?id=' . $transaksiId);
} catch (Throwable $e) {
    $conn->rollback();
    set_flash('error', 'Transaksi dibatalkan: ' . $e->getMessage());
    redirect('transaksi.php');
}
