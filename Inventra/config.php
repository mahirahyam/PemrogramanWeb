<?php
session_start();
const DB_HOST='127.0.0.1'; const DB_NAME='inventra'; const DB_USER='root'; const DB_PASS='';
try { $db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); } catch(PDOException $e){ http_response_code(503); exit('Database belum terhubung. Import inventra.sql dan periksa config.php.'); }
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function run($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s;}
function go($page='dashboard'){header('Location: index.php?page='.urlencode($page));exit;}
function token(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf(){echo '<input type="hidden" name="csrf" value="'.e(token()).'">';}
function flash($msg,$type='success'){$_SESSION['flash']=[$msg,$type];}
function need($v,$label){if(trim((string)$v)==='')throw new RuntimeException($label.' wajib diisi.');return trim((string)$v);}
function whole($v,$min=0){$n=filter_var($v,FILTER_VALIDATE_INT);if($n===false||$n<$min)throw new RuntimeException('Jumlah tidak valid.');return $n;}
