<?php
function handleAction($page, $action)
{
    global $definitions;
    if ($page === 'login') {
        $user = run('SELECT * FROM users WHERE username = ?', [input($_POST, 'username')])->fetch();
        $password = $_POST['password'] ?? '';
        if ($action !== 'login' || !$user || !is_string($password) || !password_verify($password, $user['password'])) {
            throw new RuntimeException('Username atau password salah.');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        go();
    }
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        go('login');
    }
    if (isset($definitions[$page])) {
        $id = whole('id', 'ID', 0);
        if ($action === 'delete' && $id) {
            if (!run("DELETE FROM $page WHERE id = ?", [$id])->rowCount()) {
                throw new RuntimeException('Data tidak ditemukan.');
            }
            return 'Data berhasil dihapus.';
        }
        if ($action === 'save') {
            saveRecord($page, $definitions[$page][1], $id);
            return 'Data berhasil disimpan.';
        }
    }
    if ($action === 'stock' && in_array($page, ['in', 'out'], true)) {
        changeStock($page);
        return 'Transaksi stok berhasil.';
    }
    throw new RuntimeException('Tindakan tidak tersedia.');
}

function saveRecord($table, $fields, $id)
{
    global $db, $relations, $limits;
    $values = [];
    foreach ($fields as $key => $label) {
        if ($key === 'stock' && $id) {
            continue;
        }
        $value = input($_POST, $key);
        if (isset($relations[$key])) {
            $value = whole($key, $label);
        } elseif ($key === 'stock') {
            $value = whole($key, $label, 0, 4294967295);
        } elseif ($key === 'price') {
            $value = str_replace(',', '.', $value);
            if (!preg_match('/^[0-9]{1,10}(?:[.][0-9]{1,2})?$/D', $value)) {
                throw new RuntimeException('Harga harus 0–9.999.999.999,99 dengan maksimal dua angka desimal.');
            }
        } elseif ($value === '' && in_array($key, ['code', 'name'], true)) {
            throw new RuntimeException("$label wajib diisi.");
        } elseif (mb_strlen($value) > $limits[$key]) {
            throw new RuntimeException("$label maksimal $limits[$key] karakter.");
        }
        $values[$key] = $value;
    }

    // Nama tabel dan kolom berasal dari definisi katalog di index.php.
    $keys = array_keys($values);
    $db->beginTransaction();
    if ($id) {
        if (!run("SELECT id FROM $table WHERE id = ? FOR UPDATE", [$id])->fetch()) {
            throw new RuntimeException('Data yang diedit sudah tidak tersedia.');
        }
        $assignments = implode(', ', array_map(fn($key) => "$key = ?", $keys));
        run("UPDATE $table SET $assignments WHERE id = ?", [...array_values($values), $id]);
    } else {
        $columns = implode(', ', $keys);
        $marks = implode(', ', array_fill(0, count($keys), '?'));
        run("INSERT INTO $table ($columns) VALUES ($marks)", array_values($values));
        if ($table === 'products' && $values['stock'] > 0) {
            recordStock($db->lastInsertId(), $values['name'], 'in', $values['stock'], 'Stok awal');
        }
    }
    $db->commit();
}

function recordStock($id, $name, $type, $qty, $note)
{
    run('INSERT INTO stock_transactions (product_id, product_name, type, quantity, note)
         VALUES (?, ?, ?, ?, ?)', [$id, $name, $type, $qty, $note]);
}

function changeStock($type)
{
    global $db;
    $id = whole('product_id', 'ID barang');
    $qty = whole('quantity', 'Jumlah', 1, 4294967295);
    $note = input($_POST, 'note');
    if (mb_strlen($note) > 255) {
        throw new RuntimeException('Catatan maksimal 255 karakter.');
    }
    $db->beginTransaction();
    $product = run('SELECT * FROM products WHERE id = ? FOR UPDATE', [$id])->fetch();
    if (!$product) {
        throw new RuntimeException('Barang tidak ditemukan.');
    }
    $next = $product['stock'] + ($type === 'in' ? $qty : -$qty);
    if ($next < 0) {
        throw new RuntimeException("Stok tidak cukup. Tersedia {$product['stock']} unit.");
    }
    if ($next > 4294967295) {
        throw new RuntimeException('Stok melebihi kapasitas penyimpanan.');
    }
    run('UPDATE products SET stock = ? WHERE id = ?', [$next, $id]);
    recordStock($id, $product['name'], $type, $qty, $note);
    $db->commit();
}
