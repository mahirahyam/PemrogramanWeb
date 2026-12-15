<?php
$stats = [
    'Jenis barang' => 'SELECT COUNT(*) FROM products',
    'Kategori' => 'SELECT COUNT(*) FROM categories',
    'Supplier' => 'SELECT COUNT(*) FROM suppliers',
    'Stok menipis (≤5)' => 'SELECT COUNT(*) FROM products WHERE stock <= 5',
];
$days = [];
$today = run('SELECT CURRENT_DATE')->fetchColumn();
for ($i = 6; $i >= 0; $i--) {
    $days[date('Y-m-d', strtotime("$today -$i days"))] = ['in' => 0, 'out' => 0];
}
$peak = 1;
$movement = run('SELECT DATE(created_at) AS day_key, type, SUM(quantity) AS units
                 FROM stock_transactions
                 WHERE created_at >= CURRENT_DATE - INTERVAL 6 DAY
                   AND created_at < CURRENT_DATE + INTERVAL 1 DAY
                 GROUP BY DATE(created_at), type');
foreach ($movement as $item) {
    $days[$item['day_key']][$item['type']] = (int) $item['units'];
    $peak = max($peak, (int) $item['units']);
}
$recent = run('SELECT * FROM stock_transactions ORDER BY id DESC LIMIT 5')->fetchAll();
?>
<div class="stats">
    <?php foreach ($stats as $label => $sql): ?>
        <article class="panel stat">
            <span><?= e($label) ?></span>
            <strong><?= e(run($sql)->fetchColumn()) ?></strong>
        </article>
    <?php endforeach ?>
</div>
<div class="overview">
    <section class="panel">
        <h2>Pergerakan stok</h2>
        <p class="muted">7 hari terakhir · unit, termasuk stok awal</p>
        <div class="chart">
            <?php foreach ($days as $day => $values): ?>
                <div>
                    <small><?= date('d/m', strtotime($day)) ?></small>
                    <?php foreach ($values as $type => $units): ?>
                        <div class="series <?= $type ?>">
                            <span style="width: <?= round(100 * $units / $peak, 2) ?>%"></span>
                            <b><?= $units ?></b>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </div>
        <p class="legend"><span>● Masuk</span> <span>● Keluar</span></p>
    </section>
    <section class="panel">
        <h2>Transaksi terbaru</h2>
        <?php foreach ($recent as $row): ?>
            <div class="activity">
                <div><?= e($row['product_name']) ?><small><?= e($row['created_at']) ?></small></div>
                <b class="<?= $row['type'] ?>"><?= $row['type'] === 'in' ? '+' : '−' ?><?= $row['quantity'] ?></b>
            </div>
        <?php endforeach ?>
        <?php if (!$recent): ?><p>Belum ada transaksi.</p><?php endif ?>
        <a href="?page=history">Lihat riwayat →</a>
    </section>
</div>
<section class="panel">
    <h2>Perlu perhatian</h2>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Kode</th><th>Barang</th><th>Stok</th></tr></thead>
            <tbody>
            <?php foreach (run('SELECT code, name, stock FROM products WHERE stock <= 5 ORDER BY stock, id LIMIT 5') as $item): ?>
                <tr>
                    <td><?= e($item['code']) ?></td>
                    <td><?= e($item['name']) ?></td>
                    <td><span class="badge text-bg-warning"><?= $item['stock'] ?></span></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <a href="?page=products&sort=stock&dir=asc">Lihat seluruh barang →</a>
</section>
