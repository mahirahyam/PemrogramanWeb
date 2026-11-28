<?php
require 'fungsi.php'; cekPost(); $id = idValid($_POST['id'] ?? null);
if (!$id) kembali('ID tidak valid.', true);
require 'config.php';
$stmt = $db->prepare('DELETE FROM calon_siswa WHERE id=?'); $stmt->execute([$id]);
if (!$stmt->rowCount()) kembali('Data tidak ditemukan.', true);
kembali('Data siswa berhasil dihapus.');
