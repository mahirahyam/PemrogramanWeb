<?php
function daftarSiswa(string $kata): array
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $db = new mysqli('127.0.0.1', 'root', '', 'tutorial', 3306);
        $db->set_charset('utf8mb4');
        $stmt = $db->prepare("SELECT nim, nama_lengkap, no_hp,
            DATE_FORMAT(tanggal_lahir, '%d-%m-%Y') AS lahir
            FROM mahasiswa
            WHERE LOCATE(?, nim) > 0 OR LOCATE(?, nama_lengkap) > 0
            ORDER BY nim");
        $stmt->bind_param('ss', $kata, $kata);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } catch (mysqli_sql_exception $e) {
        http_response_code(503);
        exit('Data tidak tersedia. Periksa MySQL, koneksi.php dan impor database.sql.');
    }
}

$kata = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$siswa = daftarSiswa($kata);
