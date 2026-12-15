<?php
function koneksi(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $db = new mysqli('127.0.0.1', 'root', '', 'tugas13_portal', 3306);
        $db->set_charset('utf8mb4');
        return $db;
    } catch (mysqli_sql_exception $e) {
        http_response_code(503);
        exit('Database belum tersedia. Periksa MySQL, koneksi.php, dan impor database.sql.');
    }
}
