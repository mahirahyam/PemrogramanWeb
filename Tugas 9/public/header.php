<!doctype html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($judul) ?> | SMK Coding</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="top"><nav><a class="brand" href="index.php">SMK Coding</a><div><a href="index.php">Beranda</a><a href="form-daftar.php">Daftar Baru</a><a href="list-siswa.php">Data Siswa</a></div></nav></header><main>
<?php if (isset($_SESSION['pesan'])): [$pesan,$gagal] = $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
<div role="status" class="notice <?= $gagal ? 'error' : '' ?>"><?= e($pesan) ?></div><?php endif; ?>
