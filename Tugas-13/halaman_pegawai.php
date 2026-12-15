<?php
require __DIR__ . '/sesi.php';
$akun = wajibLevel('pegawai');
$judul = 'Agenda kerja saya';
$kolom = ['Waktu', 'Kegiatan', 'Lokasi'];
$baris = [
    ['08.30', 'Koordinasi mingguan', 'Ruang A'],
    ['10.00', 'Pendataan inventaris', 'Gudang'],
    ['14.00', 'Penyusunan laporan', 'Ruang staf'],
];
require __DIR__ . '/dashboard.php';
