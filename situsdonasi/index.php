<?php
require_once __DIR__ . '/bootstrap.php';

jalankanAplikasi(function (PDO $pdo) {
    $repo = new DonasiRepository($pdo);
    (new HalamanBeranda($repo->program(), $repo->totalPerProgram()))->tampilkan();
});
