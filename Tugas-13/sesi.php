<?php
session_name('portal13');
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_path' => str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])) ?: '/',
]);
header('Cache-Control: no-store');

const HALAMAN = [
    'admin' => 'halaman_admin.php',
    'pegawai' => 'halaman_pegawai.php',
    'pengurus' => 'halaman_pengurus.php',
];

function arahkan(string $url): never
{
    header("Location: $url", true, 303);
    exit;
}

function aman(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function wajibLevel(string $level): array
{
    $akun = $_SESSION['akun'] ?? null;
    if (!isset(HALAMAN[$akun['level'] ?? ''])) {
        arahkan('index.php?pesan=masuk');
    }
    if ($akun['level'] !== $level) {
        arahkan(HALAMAN[$akun['level']] . '?pesan=ditolak');
    }
    return $akun;
}
