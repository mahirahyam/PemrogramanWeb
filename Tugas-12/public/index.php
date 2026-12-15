<?php
$sessions = dirname(__DIR__) . '/data/sessions';
if (!is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) {
    http_response_code(500);
    exit('Folder data tidak dapat dibuat. Periksa izin tulis proyek.');
}
session_name('tugas12');
session_save_path($sessions);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
if (!extension_loaded('pdo_sqlite')) exit('Aktifkan extension=pdo_sqlite di php.ini.');
$dir=dirname(__DIR__).'/data/images';
if (!is_dir($dir)) mkdir($dir,0775,true);
$db=new PDO('sqlite:'.dirname(__DIR__).'/data/siswa.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$db->exec(file_get_contents(dirname(__DIR__).'/schema.sql'));
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function go($url='index.php'){header('Location: '.$url);exit;}
function student($db,$id){$q=$db->prepare('SELECT * FROM siswa WHERE id=?');$q->execute([$id]);$r=$q->fetch();if(!$r){http_response_code(404);exit('Siswa tidak ditemukan.');}return $r;}
function upload($f,$dir){
 if (($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
 if ($f['error']!==UPLOAD_ERR_OK || $f['size']>2097152 || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('Upload gagal atau ukuran melebihi 2 MB.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 $types=['image/jpeg'=>'jpg','image/png'=>'png'];
 $info=isset($types[$mime]) ? @getimagesize($f['tmp_name']) : false;
 if(!$info || !$info[0] || !$info[1] || $info['mime']!==$mime) throw new RuntimeException('Foto harus JPG atau PNG yang valid.');
 if(abs($info[0]/$info[1]-.75)>.08) throw new RuntimeException('Gunakan foto dengan rasio lebar:tinggi mendekati 3:4.');
 $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
 if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Foto gagal disimpan.');return $name;
}
$_SESSION['csrf']??=bin2hex(random_bytes(32));
$page=$_GET['page']??'list';$id=(int)($_GET['id']??0);$error='';
if($page==='foto'){$r=student($db,$id);$path=$dir.'/'.basename($r['foto']);if(!is_file($path)){http_response_code(404);exit;}header('Content-Type: '.(str_ends_with($path,'.png')?'image/png':'image/jpeg'));header('X-Content-Type-Options: nosniff');readfile($path);exit;}
$row=['nama'=>'','alamat'=>'','jenis_kelamin'=>'','agama'=>'','sekolah_asal'=>'','foto'=>''];
if(in_array($page,['edit','bukti'],true)) $row=student($db,$id);
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')){http_response_code(403);exit('Token tidak valid.');}
 $new=null;
 try{
 if($page==='hapus'){$r=student($db,$id);$q=$db->prepare('DELETE FROM siswa WHERE id=?');$q->execute([$id]);if(is_file($dir.'/'.$r['foto']))unlink($dir.'/'.$r['foto']);$_SESSION['msg']='Data dihapus.';go();}
 if(!in_array($page,['tambah','edit'],true))throw new RuntimeException('Aksi tidak valid.');
 $old=$row['foto'];foreach(['nama','alamat','jenis_kelamin','agama','sekolah_asal'] as $k){$row[$k]=is_string($_POST[$k]??null)?trim($_POST[$k]):'';if($row[$k]==='' || preg_match_all('/./us',$row[$k])>200)throw new RuntimeException('Lengkapi semua biodata (maksimal 200 karakter per kolom).');}
 if(!in_array($row['jenis_kelamin'],['Laki-laki','Perempuan'],true))throw new RuntimeException('Jenis kelamin tidak valid.');
 $new=upload($_FILES['foto']??[],$dir);$foto=$new??$old;if(!$foto)throw new RuntimeException('Pas foto wajib diunggah.');
 $values=[$row['nama'],$row['alamat'],$row['jenis_kelamin'],$row['agama'],$row['sekolah_asal'],$foto];
 if($page==='edit'){$q=$db->prepare('UPDATE siswa SET nama=?,alamat=?,jenis_kelamin=?,agama=?,sekolah_asal=?,foto=? WHERE id=?');$q->execute([...$values,$id]);}else{$q=$db->prepare('INSERT INTO siswa(nama,alamat,jenis_kelamin,agama,sekolah_asal,foto) VALUES(?,?,?,?,?,?)');$q->execute($values);$id=(int)$db->lastInsertId();}
 if($new && $old && is_file($dir.'/'.$old))unlink($dir.'/'.$old);go('index.php?page=bukti&id='.$id);
 }catch(Throwable $ex){if($new && is_file($dir.'/'.$new))unlink($dir.'/'.$new);$error=$ex instanceof PDOException?'Database gagal menyimpan data.':$ex->getMessage();}
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>FotoDaftar | Pendaftaran Siswa</title><link rel="stylesheet" href="style.css"></head><body><header><a class="brand" href="index.php">FotoDaftar <small> / PPDB</small></a><nav><a href="index.php">Data siswa</a><a class="btn" href="?page=tambah">+ Daftar siswa</a></nav></header><main>
<?php if($error):?><p class="alert"><?=e($error)?></p><?php endif; if(isset($_SESSION['msg'])):?><p class="notice"><?=e($_SESSION['msg'])?></p><?php unset($_SESSION['msg']);endif;?>
<?php if(in_array($page,['tambah','edit'],true)):?>
<h1><?= $page==='edit'?'Edit biodata':'Pendaftaran siswa baru'?></h1><p>Lengkapi biodata dan pas foto siswa.</p><form class="panel form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><section><?php foreach(['nama'=>'Nama lengkap','alamat'=>'Alamat','agama'=>'Agama','sekolah_asal'=>'Sekolah asal'] as $k=>$label):?><label><?=e($label)?><input name="<?=$k?>" required maxlength="200" value="<?=e($row[$k])?>"></label><?php endforeach;?><label>Jenis kelamin<select name="jenis_kelamin" required><option value="">Pilih</option><?php foreach(['Laki-laki','Perempuan'] as $v):?><option <?= $row['jenis_kelamin']===$v?'selected':''?>><?=$v?></option><?php endforeach;?></select></label></section><section><label>Pas foto 3 × 4<input type="file" name="foto" id="foto" accept="image/jpeg,image/png" <?=$page==='tambah'?'required':''?>></label><p>JPG / PNG, maksimal 2 MB. Rasio 3:4.</p><img id="preview" class="portrait" alt="Preview pas foto" <?=$row['foto']?'src="?page=foto&id='.$id.'"':'hidden'?> ><p>Foto lama dipertahankan jika tidak memilih foto baru.</p></section><div><button>Simpan pendaftaran</button> <a href="index.php">Batal</a></div></form>
<?php elseif($page==='bukti'):?><h1>Bukti pendaftaran</h1><article class="panel receipt"><h2>PPDB — Bukti Pendaftaran Siswa</h2><p>Nomor: PPDB-<?=str_pad((string)$id,5,'0',STR_PAD_LEFT)?></p><img class="portrait" src="?page=foto&id=<?=$id?>" alt="Pas foto siswa"><dl><?php foreach(['nama'=>'Nama','alamat'=>'Alamat','jenis_kelamin'=>'Jenis kelamin','agama'=>'Agama','sekolah_asal'=>'Sekolah asal'] as $k=>$label):?><dt><?=$label?></dt><dd><?=e($row[$k])?></dd><?php endforeach;?></dl></article><p class="actions"><button onclick="window.print()">Cetak bukti</button> <a href="index.php">Kembali</a></p>
<?php else:$q=is_string($_GET['q']??null)?trim($_GET['q']):'';$s=$db->prepare('SELECT * FROM siswa WHERE nama LIKE ? ORDER BY id DESC');$s->execute(['%'.$q.'%']);$rows=$s->fetchAll();?>
<h1>Data pendaftaran siswa</h1><p>Kelola biodata dan pas foto calon siswa.</p><div class="panel"><form class="search"><input name="q" placeholder="Cari nama siswa" value="<?=e($q)?>"><button>Cari</button></form><div class="scroll"><table><thead><tr><th>Foto</th><th>Nama</th><th>Jenis kelamin</th><th>Sekolah asal</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><img class="thumb" src="?page=foto&id=<?=$r['id']?>" alt="Pas foto"></td><td><?=e($r['nama'])?></td><td><?=e($r['jenis_kelamin'])?></td><td><?=e($r['sekolah_asal'])?></td><td><a href="?page=edit&id=<?=$r['id']?>">Edit</a> · <a href="?page=bukti&id=<?=$r['id']?>">Bukti</a><form class="inline" method="post" action="?page=hapus&id=<?=$r['id']?>" onsubmit="return confirm('Hapus siswa dan fotonya?')"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><button class="danger">Hapus</button></form></td></tr><?php endforeach;if(!$rows):?><tr><td colspan="5">Belum ada data siswa.</td></tr><?php endif;?></tbody></table></div></div><?php endif;?></main><footer>FotoDaftar · Praktikum Pemrograman Web</footer><script src="app.js"></script></body></html>
