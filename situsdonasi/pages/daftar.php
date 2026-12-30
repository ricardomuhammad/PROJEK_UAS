<?php
require_once __DIR__ . '/../bootstrap.php';

jalankanAplikasi(fn(PDO $pdo) => (new HalamanDaftar(new DonasiRepository($pdo)))->tampilkan());
