<?php
abstract class Catatan
{
    public static bool $lacak = false; // diaktifkan oleh demo_konsep.php
    private string $nama;
    private int $nominal;

    public function __construct(string $nama, string|int $nominal)
    {
        $this->setNama($nama);
        $this->setNominal($nominal);
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '' || mb_strlen($nama) > 100) {
            throw new InvalidArgumentException('Nama wajib diisi (maksimal 100 huruf).');
        }
        $this->nama = $nama;
    }

    public function setNominal(string|int $nominal): void
    {
        $n = filter_var($nominal, FILTER_VALIDATE_INT, ['options' => ['min_range' => 10000, 'max_range' => 100000000]]);
        if ($n === false) {
            throw new InvalidArgumentException('Nominal harus antara Rp 10.000 dan Rp 100.000.000.');
        }
        $this->nominal = $n;
    }

    public function getNama(): string { return $this->nama; }
    public function getNominal(): int { return $this->nominal; }

    abstract public function tampilkanInfo(): string;

    public function __destruct()
    {
        if (self::$lacak) echo 'Destructor: objek ' . static::class . " dihapus\n";
    }
}
