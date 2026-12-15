<?php
require __DIR__ . '/sesi.php';
if (isset($_SESSION['akun'])) {
    arahkan(HALAMAN[$_SESSION['akun']['level']]);
}
$pesan = [
    'gagal' => 'Username atau kata sandi salah.',
    'kosong' => 'Isi username dan kata sandi.',
    'masuk' => 'Silakan masuk untuk membuka dashboard.',
    'keluar' => 'Anda berhasil keluar.',
];
$kode = is_string($_GET['pesan'] ?? null) ? $_GET['pesan'] : '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Ruang Kerja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="login">
    <section class="cover">
        <strong class="brand">Ruang Kerja</strong>
        <div class="intro">
            <small>Portal internal</small>
            <h1>Satu pintu untuk<br>seluruh tim.</h1>
        </div>
    </section>
    <section class="panel">
        <h2>Selamat datang</h2>
        <p>Masuk dengan akun yang diberikan admin.</p>
        <?php if (isset($pesan[$kode])): ?>
            <p class="notice" role="status"><?= $pesan[$kode] ?></p>
        <?php endif; ?>
        <form method="post" action="cek_login.php">
            <label for="username">Username</label>
            <input id="username" name="username" placeholder="Masukkan username" autocomplete="username" maxlength="40" required>
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
            <button>Masuk <span aria-hidden="true">→</span></button>
        </form>
        <details>
            <summary>Akun demo</summary>
            <p>Pasangan username dan kata sandi</p>
            <code>admin / 13012026<br>pegawai / 13022026<br>pengurus / 13032026</code>
        </details>
    </section>
</main>
</body>
</html>
