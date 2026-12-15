<?php
session_start();

const DB_HOST = '127.0.0.1';
const DB_NAME = 'inventra';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $port = (int) (getenv('INVENTRA_PORT') ?: 3306);
    $db = new PDO('mysql:host=' . DB_HOST . ";port=$port;dbname=" . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
} catch (PDOException $error) {
    http_response_code(503);
    exit('Database belum terhubung. Import inventra.sql dan periksa config.php.');
}

function run($sql, $args = [])
{
    global $db;
    $statement = $db->prepare($sql);
    $statement->execute($args);
    return $statement;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function go($page = 'dashboard')
{
    header('Location: index.php?page=' . urlencode($page));
    exit;
}

function token()
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf()
{
    echo '<input type="hidden" name="csrf" value="' . e(token()) . '">';
}

function money($price)
{
    return 'Rp ' . number_format((float) $price, 2, ',', '.');
}

function input($source, $key, $default = '')
{
    return is_string($source[$key] ?? null) ? trim($source[$key]) : $default;
}

function whole($key, $label, $min = 1, $max = 2147483647)
{
    $value = filter_var(input($_POST, $key), FILTER_VALIDATE_INT);
    if ($value === false || $value < $min || $value > $max) {
        throw new RuntimeException("$label harus berupa bilangan bulat antara $min dan $max.");
    }
    return $value;
}
