<section class="panel">
    <h2>Catat <?= e($nav[$page]) ?></h2>
    <form method="post">
        <?php csrf() ?>
        <label for="product">Barang</label>
        <select class="form-select mb-3" id="product" name="product_id" required>
            <option value="">Pilih barang</option>
            <?php foreach (run('SELECT id, code, name, stock FROM products ORDER BY name') as $product): ?>
                <option value="<?= $product['id'] ?>" <?= ($old['product_id'] ?? '') == $product['id'] ? 'selected' : '' ?>>
                    <?= e($product['code'] . ' · ' . $product['name'] . ' — stok ' . $product['stock']) ?>
                </option>
            <?php endforeach ?>
        </select>
        <label for="quantity">Jumlah</label>
        <input class="form-control mb-3" type="number" min="1" max="4294967295" required
               id="quantity" name="quantity" value="<?= e($old['quantity'] ?? '') ?>">
        <label for="note">Catatan</label>
        <input class="form-control mb-3" id="note" name="note" maxlength="255" value="<?= e($old['note'] ?? '') ?>">
        <button class="btn btn-primary" name="action" value="stock">Simpan transaksi</button>
    </form>
</section>
