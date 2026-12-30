<?php
require_once __DIR__ . '/../bootstrap.php';

jalankanAplikasi(function (PDO $pdo) {
    $repo = new DonasiRepository($pdo);
    $data = $repo->ambil((int)($_GET['id'] ?? 0));
    if (!$data) { header('Location: daftar.php'); exit; }
    $halaman = new HalamanDetail($repo, $data);
    $halaman->proses();
    $halaman->tampilkan();
});
