<?php
require __DIR__ . '/sesi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    setcookie(session_name(), '', time() - 3600, session_get_cookie_params()['path']);
    session_destroy();
    arahkan('index.php?pesan=keluar');
}
arahkan('index.php');
