<?php
// Uji CRUD dalam transaksi lalu rollback, sehingga data asli tidak berubah
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: text/html; charset=utf-8');

$cli = PHP_SAPI === 'cli';
if (!$cli) {
    $_SESSION['token'] ??= bin2hex(random_bytes(16));
    $sah = $_SERVER['REQUEST_METHOD'] === 'POST' && is_string($_POST['token'] ?? null) && hash_equals($_SESSION['token'], $_POST['token']);
    if (!$sah) {
        exit('<form method="post"><input type="hidden" name="token" value="' . $_SESSION['token'] . '"><button>Jalankan uji CRUD</button></form>');
    }
    echo '<pre>';
}

function cek(string $nama, bool $ok): void { echo ($ok ? 'PASS ' : 'FAIL ') . $nama . "\n"; }

jalankanAplikasi(function (PDO $pdo) {
    cek('Koneksi', true);
    $repo = new DonasiRepository($pdo);
    $pdo->beginTransaction();
    try {
        $id = $repo->tambah(new Donasi('Uji Demo', 20000, 1, '', 'UJIDEMO'));
        cek('Tambah', $id > 0);
        cek('Baca', ($repo->ambil($id)['nama'] ?? '') === 'Uji Demo');
        cek('Cari', count($repo->cari('UJIDEMO')) === 1);
        $repo->ubah($id, new DonasiLunas('Uji Demo', 30000, 1, '', 'UJIDEMO'));
        cek('Ubah', $repo->ambil($id)['status'] === 'lunas');
        $repo->hapus($id);
        cek('Hapus', $repo->ambil($id) === null);
        try { new Donasi('', 20000, 1); cek('Input tidak valid ditolak', false); }
        catch (InvalidArgumentException) { cek('Input tidak valid ditolak', true); }
        try { $repo->tambah(new Donasi('Uji Demo', 20000, 999999)); cek('Referensi tidak tersedia ditolak', false); }
        catch (PDOException) { cek('Referensi tidak tersedia ditolak', true); }
    } finally {
        $pdo->rollBack();
    }
});
