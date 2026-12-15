<?php
$sessions = dirname(__DIR__) . '/data/sessions';
if (!is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) {
    http_response_code(500);
    exit('Folder data tidak dapat dibuat. Periksa izin tulis proyek.');
}
session_name('tugas9');
session_save_path($sessions);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function cekPost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['csrf'] ?? null) || !hash_equals(csrf(), $_POST['csrf'])) {
        http_response_code(403); exit('Akses tidak valid.');
    }
}
function kembali($pesan, $gagal = false, $url = 'list-siswa.php') {
    $_SESSION['pesan'] = [$pesan, $gagal];
    header('Location: ' . $url); exit;
}
function idValid($value) { return filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]); }
function dataForm() {
    $data = [];
    foreach (['nama'=>64, 'alamat'=>255, 'jenis_kelamin'=>16, 'agama'=>16, 'sekolah_asal'=>64] as $key=>$max) {
        $v = $_POST[$key] ?? '';
        if (!is_string($v) || trim($v) === '' || preg_match_all('/./us', trim($v)) > $max) { return false; }
        $data[] = trim($v);
    }
    if (!in_array($data[2], ['laki-laki','perempuan'], true) || !in_array($data[3], ['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'], true)) return false;
    return $data;
}
