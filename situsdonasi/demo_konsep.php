<?php
require_once __DIR__ . '/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
Catatan::$lacak = true;

$daftar = [new Donasi('Budi', 50000, 1), new DonasiLunas('Sari', 75000, 2)];
foreach ($daftar as $d) {
    echo $d->tampilkanInfo(), "\n";                        // overriding + polimorfisme
    echo $d->ringkasan(), "\n";                            // __call tanpa argumen
    echo $d->ringkasan('Bukti'), "\n";                     // __call satu argumen
    echo 'Total akhir: ', $d->hitungTotalAkhir(100000), "\n\n"; // final method
}
try {
    $daftar[0]->ringkasan('a', 'b');
} catch (InvalidArgumentException $ex) {
    echo 'Validasi __call: ', $ex->getMessage(), "\n";
}
try {
    $daftar[0]->setNominal(5);
} catch (InvalidArgumentException $ex) {
    echo 'Enkapsulasi: ', $ex->getMessage(), "\n";
}
echo 'Class Database final: ', (new ReflectionClass(Database::class))->isFinal() ? 'ya' : 'tidak', "\n";
unset($d, $daftar); // destructor
