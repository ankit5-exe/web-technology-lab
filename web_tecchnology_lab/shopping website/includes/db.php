<?php
// XAMPP defaults: user "root", empty password.
// Put a different password in includes/config.local.php (ignored by Git).
function db_connect()
{
    $config = ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'name' => 'shop_db'];
    if (file_exists(__DIR__ . '/config.local.php')) {
        $config = array_merge($config, require __DIR__ . '/config.local.php');
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name']);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $ex) {
        exit('Database connection failed. Start MySQL in XAMPP and import database.sql.');
    }
}
