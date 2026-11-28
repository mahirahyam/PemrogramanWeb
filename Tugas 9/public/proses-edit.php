<?php
require 'fungsi.php'; cekPost(); $id = idValid($_POST['id'] ?? null); $data = dataForm();
if (!$id) kembali('ID tidak valid.', true);
if (!$data) kembali('Data tidak valid.', true, 'form-edit.php?id='.$id);
require 'config.php'; $data[] = $id;
$stmt = $db->prepare('UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?');
$stmt->execute($data);
kembali('Perubahan diproses.');
