<?php
// form.php = tambah, form.php?id=1 = ubah, form.php?program=1 = donasi publik
require_once __DIR__ . '/../bootstrap.php';

jalankanAplikasi(function (PDO $pdo) {
    $repo = new DonasiRepository($pdo);
    $program = $repo->program();
    $data = isset($_GET['id']) ? $repo->ambil((int)$_GET['id']) : null;
    $publik = (int)($_GET['program'] ?? 0);
    if ((isset($_GET['id']) && !$data) || (isset($_GET['program']) && !isset($program[$publik]))) {
        header('Location: daftar.php');
        exit;
    }
    $halaman = new HalamanForm($repo, $program, $data, $data ? 0 : $publik);
    $halaman->proses();
    $halaman->tampilkan();
});
