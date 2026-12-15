<?php
$sessions = dirname(__DIR__) . '/data/sessions';
if (!is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) {
    http_response_code(500);
    exit('Folder data tidak dapat dibuat. Periksa izin tulis proyek.');
}
session_name('tugas11');
session_save_path($sessions);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
date_default_timezone_set('Asia/Jakarta');
if (!in_array('sqlite', PDO::getAvailableDrivers())) { http_response_code(500); exit('Aktifkan extension=pdo_sqlite pada php.ini.'); }
$db = new PDO('sqlite:'.__DIR__.'/../data/laundry.sqlite', null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys=ON');
$db->exec(file_get_contents(__DIR__.'/../schema.sql'));
foreach (['admin'=>'admin123','kasir'=>'kasir123'] as $u=>$p) { if(q('SELECT 1 FROM user WHERE username=?',[$u])->fetchColumn()) continue; $s=$db->prepare('INSERT OR IGNORE INTO user(username,password,role) VALUES(?,?,?)'); $s->execute([$u,password_hash($p,PASSWORD_DEFAULT),$u]); }
if (!$db->query("SELECT 1 FROM sqlite_sequence WHERE name='layanan'")->fetchColumn()) $db->exec("INSERT OR IGNORE INTO layanan(id_layanan,nama_layanan,harga_per_kg) VALUES(1,'Cuci Kering',5000),(2,'Cuci Setrika',8000),(3,'Express',15000)");
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rup($v){return 'Rp '.number_format((float)$v,0,',','.');}
function q($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function go($page){header('Location: ?page='.$page);exit;}
function token(){return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function admin(){return ($_SESSION['role']??'')==='admin';}
function dateok($v){$d=DateTime::createFromFormat('!Y-m-d',$v);return $d && $d->format('Y-m-d')===$v;}
$_SESSION['csrf']??=bin2hex(random_bytes(32));
