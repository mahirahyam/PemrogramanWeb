<?php
if (!isset($akun, $judul, $kolom, $baris)) {
    http_response_code(404);
    exit;
}
$level = ucfirst($akun['level']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard <?= aman($level) ?> · Ruang Kerja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="dashboard">
    <header>
        <strong class="brand">Ruang Kerja</strong>
        <form action="logout.php" method="post"><button>Keluar</button></form>
    </header>
    <?php if (($_GET['pesan'] ?? '') === 'ditolak'): ?>
        <p role="alert" class="notice">Akses ditolak. Halaman tersebut hanya untuk level lain.</p>
    <?php endif; ?>
    <section class="banner">
        <small>Dashboard <?= aman($level) ?></small>
        <h1>Halo, <?= aman($akun['nama']) ?>!</h1>
        <div>@<?= aman($akun['username']) ?></div>
    </section>
    <section class="data">
        <h2><?= aman($judul) ?></h2>
        <table>
            <thead><tr>
                <?php foreach ($kolom as $label): ?>
                    <th scope="col"><?= aman($label) ?></th>
                <?php endforeach; ?>
            </tr></thead>
            <tbody>
                <?php foreach ($baris as $isi): ?>
                    <tr>
                        <?php foreach ($isi as $nilai): ?>
                            <td><?= aman($nilai) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
