<?php
require_once __DIR__ . '/config.php';

function db(): mysqli
{
    static $connection = null;
    if ($connection instanceof mysqli) {
        return $connection;
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($connection->connect_errno) {
        http_response_code(500);
        die('Koneksi database gagal. Pastikan MySQL Laragon aktif dan database db_inventaris sudah dibuat. Detail: ' .
            htmlspecialchars($connection->connect_error, ENT_QUOTES, 'UTF-8'));
    }
    $connection->set_charset('utf8mb4');
    return $connection;
}
