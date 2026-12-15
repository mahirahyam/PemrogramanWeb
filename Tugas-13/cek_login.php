<?php
require __DIR__ . '/sesi.php';
require __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || isset($_SESSION['akun'])) {
    arahkan('index.php');
}

$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
if ($username === '' || $password === '') {
    arahkan('index.php?pesan=kosong');
}

$db = koneksi();
$stmt = $db->prepare('SELECT id, nama, username, password_hash, level FROM pengguna WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();

if (!$akun || !isset(HALAMAN[$akun['level']]) || !password_verify($password, $akun['password_hash'])) {
    arahkan('index.php?pesan=gagal');
}

session_regenerate_id(true);
unset($akun['password_hash']);
$_SESSION['akun'] = $akun;
arahkan(HALAMAN[$akun['level']]);
