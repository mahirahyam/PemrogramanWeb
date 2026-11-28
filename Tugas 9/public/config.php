<?php
if (!extension_loaded('pdo_sqlite')) {
    http_response_code(500);
    exit('Aktifkan extension=pdo_sqlite pada php.ini, lalu restart server PHP.');
}
try {
    $folder = dirname(__DIR__) . '/data';
    if (!is_dir($folder)) mkdir($folder, 0775, true);
    $db = new PDO('sqlite:' . $folder . '/pendaftaran_siswa.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA busy_timeout = 5000');
    $db->exec(file_get_contents(dirname(__DIR__) . '/schema.sql'));
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database gagal dibuka. Pastikan folder data dapat ditulis.');
}
