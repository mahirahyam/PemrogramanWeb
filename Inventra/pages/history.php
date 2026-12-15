<?php
$heading = 'Riwayat transaksi';
$fields = [
    'created_at' => 'Tanggal', 'product_name' => 'Barang', 'type' => 'Jenis',
    'quantity' => 'Jumlah', 'note' => 'Catatan',
];
$columns = array_combine(array_keys($fields), array_keys($fields));
$from = 'stock_transactions p';
$select = 'p.*';
require __DIR__ . '/../includes/table.php';
