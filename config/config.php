<?php
// Konfigurasi database default Laragon. Ubah jika MySQL Anda memakai kredensial lain.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_inventaris');
define('APP_NAME', 'InventarisKu');

// Deteksi otomatis alamat subfolder project, sehingga folder boleh diganti nama.
$projectRoot = realpath(__DIR__ . '/..');
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$basePath = '';
if ($projectRoot && $documentRoot && strpos($projectRoot, $documentRoot) === 0) {
    $basePath = str_replace('\\', '/', substr($projectRoot, strlen($documentRoot)));
}
define('BASE_URL', rtrim($basePath, '/'));
