<?php
require __DIR__ . '/koneksi.php';
$url = 'laporan.php?q=' . rawurlencode($kata);
function aman(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Siswa IX RPL · SMK Negeri 2 Langsa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="wrap">
        <svg width="38" height="38" viewBox="0 0 40 40" aria-hidden="true">
            <rect width="40" height="40" rx="11" fill="#304fc5"/>
            <path d="M7 15L20 9L33 15L20 21Z M12 20V26Q20 33 28 26V20L20 24Z" fill="white"/>
            <path d="M32 15V25" stroke="white" stroke-width="2"/>
        </svg>
        SMK Negeri 2 Langsa
    </div>
</header>
<main class="wrap">
    <section>
        <div>
            <small>Rekayasa Perangkat Lunak</small>
            <h1>Daftar Siswa Kelas IX</h1>
        </div>
        <nav>
            <a href="<?= $url ?>" target="_blank" rel="noopener">Lihat PDF</a>
            <a class="primary" href="<?= $url ?>&amp;unduh=1">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>
                </svg> Unduh PDF
            </a>
        </nav>
    </section>
    <article>
        <form method="get">
            <input type="search" name="q" aria-label="Cari nama atau NIM" placeholder="Cari nama atau NIM" value="<?= aman($kata) ?>">
            <button>Cari</button>
            <?php if ($kata !== ''): ?><a href="index.php">Reset</a><?php endif; ?>
            <strong><?= count($siswa) ?> siswa</strong>
        </form>
        <div class="scroll">
            <table>
                <thead><tr><th>No.</th><th>NIM</th><th>Nama lengkap</th><th>No. HP</th><th>Tanggal lahir</th></tr></thead>
                <tbody>
                <?php foreach ($siswa as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= aman($row['nim']) ?></td>
                        <td><?= aman($row['nama_lengkap']) ?></td>
                        <td><?= aman($row['no_hp']) ?></td>
                        <td><?= aman($row['lahir']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$siswa): ?>
                    <tr><td colspan="5">Tidak ada siswa yang cocok.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
    <p>PDF memuat seluruh hasil pencarian. Data siswa ini merupakan contoh untuk praktikum.</p>
</main>
</body>
</html>
