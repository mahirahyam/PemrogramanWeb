<?php
[$label, $fields] = $definitions[$page];
$id = (int) input($_GET, 'edit', '0');
$edit = $id ? run("SELECT * FROM $page WHERE id = ?", [$id])->fetch() : null;
?>
<?php if ($id && !$edit): ?>
    <p class="alert alert-warning">Data yang ingin diedit tidak tersedia.</p>
<?php else: ?>
<section class="panel mb-4">
    <h2><?= $edit ? 'Edit' : 'Tambah' ?> <?= e($label) ?></h2>
    <form method="post">
        <?php csrf() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="row g-3">
            <?php foreach ($fields as $key => $title):
                if ($edit && $key === 'stock') continue;
                $numeric = in_array($key, ['price', 'stock'], true);
                $value = $old[$key] ?? $edit[$key] ?? ($numeric ? '0' : '');
            ?>
                <div class="col-md-6">
                    <label class="form-label" for="<?= $key ?>"><?= e($title) ?></label>
                    <?php if (isset($relations[$key])): ?>
                        <select id="<?= $key ?>" name="<?= $key ?>" class="form-select" required>
                            <option value="">Pilih <?= e($title) ?></option>
                            <?php foreach (run("SELECT id, name FROM {$relations[$key]} ORDER BY name") as $option): ?>
                                <option value="<?= $option['id'] ?>" <?= $value == $option['id'] ? 'selected' : '' ?>>
                                    <?= e($option['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    <?php else: ?>
                        <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($value) ?>"
                            <?php if ($numeric): ?>
                                type="number" min="0" required
                                step="<?= $key === 'price' ? '0.01' : '1' ?>"
                                max="<?= $key === 'price' ? '9999999999.99' : '4294967295' ?>"
                            <?php else: ?>
                                maxlength="<?= $limits[$key] ?>" <?= in_array($key, ['code', 'name']) ? 'required' : '' ?>
                            <?php endif ?>>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
        <button class="btn btn-primary mt-3" name="action" value="save">Simpan</button>
        <?php if ($edit): ?>
            <a class="btn btn-light mt-3" href="?page=<?= $page ?>">Batal</a>
        <?php endif ?>
    </form>
</section>
<?php endif ?>
<?php
$heading = "Daftar $label";
$columns = array_combine(array_keys($fields), array_keys($fields));
if ($page === 'products') {
    $fields['stock'] = 'Stok';
    $columns['category_id'] = 'category_name';
    $columns['supplier_id'] = 'supplier_name';
    $from = 'products p JOIN categories c ON c.id = p.category_id JOIN suppliers s ON s.id = p.supplier_id';
    $select = 'p.*, c.name AS category_name, s.name AS supplier_name';
    $columns['name'] = 'p.name';
} else {
    $from = "$page p";
    $select = 'p.*';
}
require __DIR__ . '/../includes/table.php';
