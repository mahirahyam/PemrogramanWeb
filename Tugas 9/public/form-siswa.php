<form method="post" action="<?= e($action) ?>" class="panel form">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<?php if (isset($siswa['id'])): ?><input type="hidden" name="id" value="<?= e($siswa['id']) ?>"><?php endif; ?>
<label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="64" required value="<?= e($siswa['nama'] ?? '') ?>" placeholder="Nama calon siswa">
<label for="alamat">Alamat</label><textarea id="alamat" name="alamat" maxlength="255" rows="3" required><?= e($siswa['alamat'] ?? '') ?></textarea>
<fieldset><legend>Jenis kelamin</legend><?php foreach (['laki-laki'=>'Laki-laki','perempuan'=>'Perempuan'] as $v=>$label): ?><label class="radio"><input type="radio" name="jenis_kelamin" value="<?= e($v) ?>" required <?= ($siswa['jenis_kelamin'] ?? '') === $v ? 'checked' : '' ?>><?= e($label) ?></label><?php endforeach; ?></fieldset>
<label for="agama">Agama</label><select id="agama" name="agama" required><option value="">Pilih agama</option><?php foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $a): ?><option <?= strcasecmp($siswa['agama'] ?? '', $a) === 0 ? 'selected' : '' ?>><?= e($a) ?></option><?php endforeach; ?></select>
<label for="sekolah">Sekolah asal</label><input id="sekolah" name="sekolah_asal" maxlength="64" required value="<?= e($siswa['sekolah_asal'] ?? '') ?>">
<div class="actions"><button class="btn" type="submit"><?= e($tombol) ?></button><a class="btn secondary" href="list-siswa.php">Batal</a></div></form>
