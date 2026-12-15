<?php
require __DIR__ . '/config.php';
require __DIR__ . '/includes/actions.php';

$nav = [
    'dashboard' => 'Ringkasan', 'products' => 'Data Barang',
    'categories' => 'Kategori', 'suppliers' => 'Supplier',
    'in' => 'Stok Masuk', 'out' => 'Stok Keluar', 'history' => 'Riwayat Stok',
];
$definitions = [
    'products' => ['Barang', [
        'code' => 'Kode', 'name' => 'Nama barang', 'category_id' => 'Kategori',
        'supplier_id' => 'Supplier', 'price' => 'Harga', 'stock' => 'Stok awal',
    ]],
    'categories' => ['Kategori', ['name' => 'Nama kategori', 'description' => 'Deskripsi']],
    'suppliers' => ['Supplier', ['name' => 'Nama supplier', 'phone' => 'Telepon', 'address' => 'Alamat']],
];
$limits = ['code' => 40, 'name' => 100, 'phone' => 40, 'description' => 255, 'address' => 255];
$relations = ['category_id' => 'categories', 'supplier_id' => 'suppliers'];
$page = isset($_SESSION['user']) ? input($_GET, 'page', 'dashboard') : 'login';
if ($page !== 'login' && !isset($nav[$page]) || $page === 'login' && isset($_SESSION['user'])) {
    go();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$old = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals(token(), input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Token tidak valid. Muat ulang halaman.');
    }
    try {
        $message = handleAction($page, input($_POST, 'action'));
        $_SESSION['flash'] = [$message, 'success'];
        go(in_array($page, ['in', 'out'], true) ? 'history' : $page);
    } catch (RuntimeException $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $message = $error->getMessage();
        if ($error instanceof PDOException) {
            $message = match ($error->errorInfo[1] ?? 0) {
                1062 => $page === 'products' ? 'Kode barang sudah terdaftar.' : 'Nama kategori sudah terdaftar.',
                1451 => 'Data masih digunakan oleh barang. Ubah relasi barang terlebih dahulu.',
                1452 => 'Kategori atau supplier tidak tersedia. Pilih kembali.',
                default => 'Penyimpanan gagal. Silakan coba lagi.',
            };
        }
        $flash = [$message, 'danger'];
        if (input($_POST, 'action') !== 'delete') {
            $old = array_filter($_POST, 'is_string');
            unset($old['password']);
        }
    }
}

$view = match ($page) {
    'products', 'categories', 'suppliers' => 'catalog',
    'in', 'out' => 'stock',
    default => $page,
};
require __DIR__ . '/includes/layout.php';
