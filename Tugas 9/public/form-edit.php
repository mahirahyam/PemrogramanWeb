<?php
require 'fungsi.php'; $id = idValid($_GET['id'] ?? null);
if (!$id) kembali('ID siswa tidak valid.', true);
require 'config.php';
$stmt = $db->prepare('SELECT * FROM calon_siswa WHERE id = ?');
$stmt->execute([$id]);
$siswa = $stmt->fetch();
if (!$siswa) kembali('Data siswa tidak ditemukan.', true);
$judul = 'Edit Siswa'; $action = 'proses-edit.php'; $tombol = 'Simpan perubahan'; require 'header.php'; ?>
<h1>Edit data siswa</h1><p>Perbarui informasi pendaftaran.</p><?php require 'form-siswa.php'; require 'footer.php'; ?>
