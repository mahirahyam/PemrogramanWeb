<?php
require __DIR__ . '/sesi.php';
$akun = wajibLevel('admin');
require __DIR__ . '/koneksi.php';
$judul = 'Daftar pengguna';
$kolom = ['Nama lengkap', 'Username', 'Level'];
$baris = koneksi()->query('SELECT nama, username, level FROM pengguna ORDER BY id')->fetch_all();
require __DIR__ . '/dashboard.php';
