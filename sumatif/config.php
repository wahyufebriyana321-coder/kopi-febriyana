<?php
// Sesuaikan dengan konfigurasi MySQL di komputer masing-masing.
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'kedai_kopi_senja';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . htmlspecialchars($conn->connect_error));
}
$conn->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah($angka): string {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert ' . e($f['type']) . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}
