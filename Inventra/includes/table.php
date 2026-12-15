<?php
$history = $page === 'history';
$q = input($_GET, 'q');
$like = "%$q%";
$where = $history ? 'p.product_name LIKE ?' : 'p.name LIKE ?';
$args = [$like];
if ($page === 'products') {
    $where = '(p.name LIKE ? OR p.code LIKE ?)';
    $args[] = $like;
}
$params = ['page' => $page, 'q' => $q];
if ($history) {
    $type = input($_GET, 'type');
    if (in_array($type, ['in', 'out'], true)) {
        $where .= ' AND p.type = ?';
        $args[] = $params['type'] = $type;
    }
    foreach (['start' => '>= ?', 'end' => '< DATE_ADD(?, INTERVAL 1 DAY)'] as $key => $condition) {
        $date = input($_GET, $key);
        if ($date === '') continue;
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date) || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8), (int) $date)) {
            echo '<p class="alert alert-warning">Tanggal tidak valid.</p>';
            continue;
        }
        $where .= " AND p.created_at $condition";
        $args[] = $params[$key] = $date;
    }
    if (($params['start'] ?? '') > ($params['end'] ?? '9999-12-31')) {
        echo '<p class="alert alert-warning">Tanggal awal harus sebelum atau sama dengan tanggal akhir.</p>';
    }
}

$sort = input($_GET, 'sort');
$order = $columns[$sort] ?? 'p.id';
$direction = input($_GET, 'dir') === 'asc' ? 'ASC' : 'DESC';
$params += ['sort' => $sort, 'dir' => strtolower($direction)];
$total = (int) run("SELECT COUNT(*) FROM $from WHERE $where", $args)->fetchColumn();
$size = 10;
$last = max(1, (int) ceil($total / $size));
$current = min($last, max(1, (int) input($_GET, 'n')));
$offset = ($current - 1) * $size;
$rows = run("SELECT $select FROM $from WHERE $where
             ORDER BY $order $direction, p.id DESC LIMIT $size OFFSET $offset", $args);
$link = fn($changes) => '?' . e(http_build_query(array_replace($params, $changes)));
?>
<section class="panel">
    <h2><?= e($heading) ?></h2>
    <form method="get" class="d-flex flex-wrap gap-2 align-items-end mb-3">
        <input type="hidden" name="page" value="<?= $page ?>">
        <label>Cari
            <input class="form-control" name="q" placeholder="<?= $page === 'products' ? 'Nama atau kode' : 'Nama' ?>" value="<?= e($q) ?>">
        </label>
        <?php if ($history): ?>
            <label>Jenis
                <select class="form-select" name="type">
                    <option value="">Semua</option>
                    <option value="in" <?= $type === 'in' ? 'selected' : '' ?>>Masuk</option>
                    <option value="out" <?= $type === 'out' ? 'selected' : '' ?>>Keluar</option>
                </select>
            </label>
            <?php foreach (['start' => 'Dari', 'end' => 'Sampai'] as $key => $title): ?>
                <label><?= $title ?>
                    <input class="form-control" type="date" name="<?= $key ?>" value="<?= e($params[$key] ?? '') ?>">
                </label>
            <?php endforeach ?>
        <?php endif ?>
        <button class="btn btn-primary">Cari</button>
        <a class="btn btn-light" href="?page=<?= $page ?>">Reset</a>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr>
                <?php foreach ($fields as $key => $title):
                    $ascending = $sort === $key && $direction === 'ASC';
                    $url = $link(['sort' => $key, 'dir' => $ascending ? 'desc' : 'asc']);
                ?>
                    <th><a href="<?= $url ?>"><?= e($title) ?> <?= $sort !== $key ? '↕' : ($ascending ? '↑' : '↓') ?></a></th>
                <?php endforeach ?>
                <?php if (!$history): ?><th>Aksi</th><?php endif ?>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($fields as $key => $title): ?>
                        <td><?= e(match ($key) {
                            'category_id' => $row['category_name'],
                            'supplier_id' => $row['supplier_name'],
                            'price' => money($row['price']),
                            'type' => $row['type'] === 'in' ? 'Masuk' : 'Keluar',
                            default => $row[$key],
                        }) ?></td>
                    <?php endforeach ?>
                    <?php if (!$history): ?>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= $link(['edit' => $row['id'], 'n' => $current]) ?>">Edit</a>
                            <form method="post" class="d-inline delete-form">
                                <?php csrf() ?>
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button name="action" value="delete" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    <?php endif ?>
                </tr>
            <?php endforeach ?>
            <?php if (!$total): ?>
                <tr><td colspan="<?= count($fields) + (int) !$history ?>">Tidak ada data yang cocok.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="d-flex gap-3 flex-wrap align-items-center">
        <small class="muted"><?= $total ?> data · Halaman <?= $current ?> dari <?= $last ?></small>
        <?php if ($current > 1): ?><a href="<?= $link(['n' => $current - 1]) ?>">← Sebelumnya</a><?php endif ?>
        <?php if ($current < $last): ?><a href="<?= $link(['n' => $current + 1]) ?>">Berikutnya →</a><?php endif ?>
    </div>
</section>
