<?php
// Default XAMPP settings: user "root" with an empty password.
// If your password is different, create includes/config.local.php
// (it is listed in .gitignore, so it is never uploaded to GitHub).
function db_connect()
{
    $config = ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'name' => 'college_db'];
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
