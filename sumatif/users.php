<?php
require_once 'functions.php'; require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $nama=trim($_POST['nama']??''); $username=trim($_POST['username']??''); $passwordInput=$_POST['password']??''; $role=$_POST['role']??'kasir';
        if ($nama==='' || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/',$username) || strlen($passwordInput)<8 || !in_array($role,['admin','kasir'],true)) {
            set_flash('error','Data tidak valid. Username minimal 3 karakter dan password minimal 8 karakter.'); redirect('users.php');
        }
        $hash=password_hash($passwordInput,PASSWORD_DEFAULT);
        $stmt=$conn->prepare("INSERT INTO users (nama,username,password,role) VALUES (?,?,?,?)"); $stmt->bind_param('ssss',$nama,$username,$hash,$role);
        if ($stmt->execute()) set_flash('success','Pengguna berhasil ditambahkan.'); else set_flash('error','Gagal menambahkan. Username mungkin sudah digunakan.');
        redirect('users.php');
    }
    if ($aksi === 'status') {
        $id=(int)($_POST['id']??0); $status=$_POST['status']??'';
        if ($id === (int)current_user()['id']) { set_flash('error','Anda tidak dapat menonaktifkan akun sendiri.'); redirect('users.php'); }
        if (in_array($status,['aktif','nonaktif'],true)) { $stmt=$conn->prepare("UPDATE users SET status=? WHERE id=?"); $stmt->bind_param('si',$status,$id); $stmt->execute(); set_flash('success','Status pengguna diperbarui.'); }
        redirect('users.php');
    }
    if ($aksi === 'password') {
        $id=(int)($_POST['id']??0); $new=$_POST['password_baru']??'';
        if (strlen($new)<8) set_flash('error','Password minimal 8 karakter.');
        else { $hash=password_hash($new,PASSWORD_DEFAULT); $stmt=$conn->prepare("UPDATE users SET password=? WHERE id=?"); $stmt->bind_param('si',$hash,$id); $stmt->execute(); set_flash('success','Password berhasil diubah.'); }
        redirect('users.php');
    }
}
$list=$conn->query("SELECT id,nama,username,role,status,created_at FROM users ORDER BY role,nama");
page_header('Manajemen Pengguna'); ?>
<div class="grid-two"><section class="panel"><h2>Tambah Pengguna</h2><form method="post"><input type="hidden" name="aksi" value="tambah"><label>Nama Lengkap</label><input name="nama" maxlength="100" required><label>Username</label><input name="username" minlength="3" maxlength="50" pattern="[a-zA-Z0-9_.-]+" required><label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required><label>Hak Akses</label><select name="role"><option value="kasir">Kasir</option><option value="admin">Admin</option></select><button class="btn">Tambah Pengguna</button></form></section>
<section class="panel"><h2>Pembagian Hak Akses</h2><p><b>Admin:</b> dashboard, kelola menu dan stok, transaksi, riwayat, laporan, serta manajemen pengguna.</p><p><b>Kasir:</b> dashboard, membuat transaksi, melihat riwayat, dan melihat/cetak detail struk. Tidak dapat mengelola menu, laporan, atau akun pengguna.</p></section></div>
<section class="panel"><h2>Daftar Pengguna</h2><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Ubah Password</th><th>Aksi</th></tr></thead><tbody>
<?php while($u=$list->fetch_assoc()): ?><tr><td><?=e($u['nama'])?></td><td><?=e($u['username'])?></td><td><?=e(strtoupper($u['role']))?></td><td><?=e($u['status'])?></td><td><form method="post" class="inline-form"><input type="hidden" name="aksi" value="password"><input type="hidden" name="id" value="<?=$u['id']?>"><input type="password" name="password_baru" minlength="8" placeholder="Password baru" required><button class="btn small secondary">Ubah</button></form></td><td><?php if ((int)$u['id'] !== (int)current_user()['id']): ?><form method="post"><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?=$u['id']?>"><input type="hidden" name="status" value="<?=$u['status']==='aktif'?'nonaktif':'aktif'?>"><button class="btn small <?=$u['status']==='aktif'?'danger':'secondary'?>"><?=$u['status']==='aktif'?'Nonaktifkan':'Aktifkan'?></button></form><?php else: ?>Akun Anda<?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div></section><?php page_footer(); ?>
