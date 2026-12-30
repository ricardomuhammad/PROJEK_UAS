<?php
require_once __DIR__ . '/config/Database.php';
spl_autoload_register(function (string $kelas) {
    $file = __DIR__ . "/classes/$kelas.php";
    if (is_file($file)) require_once $file;
});

if (PHP_SAPI !== 'cli') session_start();

// Kesalahan ditangani tanpa menampilkan kredensial atau detail server
function jalankanAplikasi(callable $aksi): void
{
    try {
        $aksi((new Database())->getKoneksi());
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo 'Database tidak dapat diakses. Pastikan MySQL aktif dan schema.sql sudah diimpor.';
    }
}
