<?php
require __DIR__ . '/sesi.php';
$akun = wajibLevel('pengurus');
$judul = 'Rekap kegiatan tim';
$kolom = ['Kegiatan', 'Penanggung jawab', 'Status'];
$baris = [
    ['Koordinasi mingguan', 'Nadia Ayu', 'Selesai'],
    ['Pendataan inventaris', 'Dimas Putra', 'Berjalan'],
    ['Penyusunan laporan', 'Dimas Putra', 'Terjadwal'],
];
require __DIR__ . '/dashboard.php';
