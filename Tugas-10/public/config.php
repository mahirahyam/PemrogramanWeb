<?php
$sessions = dirname(__DIR__) . '/data/sessions';
if (!is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) {
    http_response_code(500);
    exit('Folder data tidak dapat dibuat. Periksa izin tulis proyek.');
}
session_name('tugas10');
session_save_path($sessions);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$db = new PDO('sqlite:'.dirname(__DIR__).'/data/pendaftaran_siswa.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('CREATE TABLE IF NOT EXISTS calon_siswa (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT NOT NULL, alamat TEXT NOT NULL, jenis_kelamin TEXT NOT NULL, agama TEXT NOT NULL, sekolah_asal TEXT NOT NULL)');
$db->exec('CREATE TABLE IF NOT EXISTS admin (id INTEGER PRIMARY KEY, username TEXT UNIQUE NOT NULL, password TEXT NOT NULL)');
if (!$db->query('SELECT COUNT(*) FROM admin')->fetchColumn()) { $db->prepare('INSERT OR IGNORE INTO admin VALUES (1,?,?)')->execute(['admin',password_hash('admin123',PASSWORD_DEFAULT)]); }
function e($s){return htmlspecialchars((string)$s, ENT_QUOTES,'UTF-8');}
function admin(){return isset($_SESSION['admin']);}
function require_admin(){if(!admin()){header('Location: login.php');exit;}}
function go($url){header('Location: '.$url);exit;}
function flash($s){$_SESSION['flash']=$s;}
function token(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function csrf(){echo '<input type="hidden" name="csrf" value="'.e(token()).'">';}
function verify(){if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(token(),(string)($_POST['csrf']??''))){http_response_code(400);exit('Permintaan tidak valid.');}}
function fields(){ $out=[]; foreach(['nama'=>64,'alamat'=>255,'jenis_kelamin'=>16,'agama'=>16,'sekolah_asal'=>64] as $k=>$max){$v=is_string($_POST[$k]??null)?trim($_POST[$k]):'';if($v===''||preg_match_all('/./us',$v)>$max)throw new InvalidArgumentException('Data wajib diisi dan tidak boleh melebihi batas panjang.');$out[]=$v;} if(!in_array($out[2],['Laki-laki','Perempuan'],true)||!in_array($out[3],['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'],true))throw new InvalidArgumentException('Pilihan tidak valid.');return $out;}
function student($db,$id){$s=$db->prepare('SELECT * FROM calon_siswa WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r){http_response_code(404);exit('Data tidak ditemukan.');}return $r;}
