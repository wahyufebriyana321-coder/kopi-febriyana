<?php
require_once 'config.php';
if (!empty($_SESSION['user'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? ''); $passwordInput = $_POST['password'] ?? '';
    if ($username === '' || $passwordInput === '') $error = 'Username dan password wajib diisi.';
    else {
        $stmt = $conn->prepare("SELECT id,nama,username,password,role,status FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $username); $stmt->execute(); $account = $stmt->get_result()->fetch_assoc();
        if ($account && $account['status'] === 'aktif' && password_verify($passwordInput, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>(int)$account['id'], 'nama'=>$account['nama'], 'username'=>$account['username'], 'role'=>$account['role']];
            redirect('Dasboard.php');
        }
        $error = 'Username atau password salah, atau akun tidak aktif.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - Kedai Kopi Febriyana</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page"><main class="login-card"><div class="login-logo">☕</div><h1>Kedai Kopi Febriyana</h1><p>Silakan masuk ke sistem kasir</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="on"><label>Username</label><input name="username" required autofocus autocomplete="username" placeholder="Masukkan username"><label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"><button class="btn full" type="submit">Login</button></form>
</main></body></html>
