<?php
class Donasi extends Catatan
{
    private string $kode;
    private string $pesan;

    public function __construct(string $nama, string|int $nominal, private int $idProgram, string $pesan = '', string $kode = '')
    {
        parent::__construct($nama, $nominal);
        $kode = trim($kode);
        $this->kode  = $kode !== '' ? mb_substr($kode, 0, 20) : 'DN' . strtoupper(bin2hex(random_bytes(4)));
        $this->pesan = mb_substr(trim($pesan), 0, 255);
    }

    // Analogi friend: method publik yang mensyaratkan objek DonasiRepository
    public function ambilData(DonasiRepository $repo): array
    {
        return [
            'kode' => $this->kode, 'id_program' => $this->idProgram, 'pesan' => $this->pesan,
            'nominal' => $this->getNominal(), 'status' => $this->status(),
        ];
    }

    public function status(): string { return 'menunggu'; }

    public function tampilkanInfo(): string
    {
        return $this->getNama() . ', donasi Anda menunggu verifikasi.';
    }

    final public function hitungTotalAkhir(int $totalLama): int
    {
        return $totalLama + $this->getNominal();
    }

    // Overloading dinamis: ringkasan() atau ringkasan('Judul')
    public function __call(string $method, array $args): string
    {
        if ($method !== 'ringkasan') {
            throw new BadMethodCallException("Method $method tidak ada.");
        }
        if (count($args) > 1 || (isset($args[0]) && !is_string($args[0]))) {
            throw new InvalidArgumentException('ringkasan() hanya menerima paling banyak satu teks.');
        }
        $teks = $this->getNama() . ' - Rp ' . number_format($this->getNominal(), 0, ',', '.');
        return $args ? "$args[0]: $teks" : $teks;
    }
}
