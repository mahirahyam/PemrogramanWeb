<?php
require 'fungsi.php'; cekPost();
$data = dataForm();
if (!$data) kembali('Data tidak valid. Lengkapi formulir sesuai ketentuan.', true, 'form-daftar.php');
require 'config.php';
$stmt = $db->prepare('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)');
$stmt->execute($data);
kembali('Pendaftaran siswa berhasil.');
