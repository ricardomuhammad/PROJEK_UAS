<?php
class DonasiRepository
{
    private const PILIH = 'SELECT d.*, n.nama, p.judul AS program FROM donasi d
        JOIN donatur n ON n.id_donatur = d.id_donatur
        JOIN program p ON p.id_program = d.id_program';

    public function __construct(private PDO $pdo) {}

    private function jalankan(string $sql, array $isi = []): PDOStatement
    {
        $q = $this->pdo->prepare($sql);
        $q->execute($isi);
        return $q;
    }

    /** Data program, diindeks berdasarkan id_program */
    public function program(): array
    {
        return $this->pdo->query('SELECT id_program, judul, keterangan FROM program ORDER BY id_program')->fetchAll(PDO::FETCH_UNIQUE);
    }

    // Donatur dengan nama sama dipakai ulang; nama baru ditambahkan
    private function idDonatur(string $nama): int
    {
        $this->jalankan('INSERT INTO donatur (nama) VALUES (?) ON DUPLICATE KEY UPDATE id_donatur = LAST_INSERT_ID(id_donatur)', [$nama]);
        return (int)$this->pdo->lastInsertId();
    }

    public function tambah(Donasi $d): int
    {
        $isi = $d->ambilData($this) + ['id_donatur' => $this->idDonatur($d->getNama())];
        $this->jalankan('INSERT INTO donasi (kode,id_program,id_donatur,pesan,nominal,status)
            VALUES (:kode,:id_program,:id_donatur,:pesan,:nominal,:status)', $isi);
        return (int)$this->pdo->lastInsertId();
    }

    public function ubah(int $id, Donasi $d): void
    {
        $isi = $d->ambilData($this) + ['id_donatur' => $this->idDonatur($d->getNama()), 'id' => $id];
        $this->jalankan('UPDATE donasi SET kode=:kode,id_program=:id_program,id_donatur=:id_donatur,
            pesan=:pesan,nominal=:nominal,status=:status WHERE id_donasi=:id', $isi);
    }

    public function hapus(int $id): void
    {
        $this->jalankan('DELETE FROM donasi WHERE id_donasi = ?', [$id]);
    }

    public function ambil(int $id): ?array
    {
        return $this->jalankan(self::PILIH . ' WHERE d.id_donasi = ?', [$id])->fetch() ?: null;
    }

    public function semua(): array
    {
        return $this->jalankan(self::PILIH . ' ORDER BY d.id_donasi DESC')->fetchAll();
    }

    public function cari(string $kata): array
    {
        $k = '%' . addcslashes($kata, '%_\\') . '%';
        return $this->jalankan(self::PILIH . ' WHERE n.nama LIKE ? OR d.kode LIKE ? OR p.judul LIKE ? ORDER BY d.id_donasi DESC', [$k, $k, $k])->fetchAll();
    }

    public function totalPerProgram(): array
    {
        return $this->jalankan('SELECT id_program, SUM(nominal) FROM donasi GROUP BY id_program')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
