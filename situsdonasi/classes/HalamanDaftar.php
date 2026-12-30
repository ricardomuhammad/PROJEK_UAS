<?php
class HalamanDaftar extends Halaman
{
    public function __construct(private DonasiRepository $repo)
    {
        parent::__construct('Data Donasi', 'Daftar dan pencarian data donasi.');
    }

    protected function isi(): void
    {
        $cari = is_string($_GET['cari'] ?? null) ? trim($_GET['cari']) : '';
        $data = $cari === '' ? $this->repo->semua() : $this->repo->cari($cari); ?>
        <form class="cari"><input name="cari" placeholder="Cari nama, kode, atau program" value="<?= $this->e($cari) ?>"><button>Cari</button></form>
        <div class="tabel"><table>
          <tr><th>Kode</th><th>Program</th><th>Nama</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
          <?php foreach ($data as $r): $id = (int)$r['id_donasi']; ?>
          <tr><td><?= $this->e($r['kode']) ?></td><td><?= $this->e($r['program']) ?></td><td><?= $this->e($r['nama']) ?></td>
            <td><?= $this->rupiah($r['nominal']) ?></td><td><?= $this->e($r['status']) ?></td>
            <td><a href="detail.php?id=<?= $id ?>">Detail</a> <a href="form.php?id=<?= $id ?>">Ubah</a></td></tr>
          <?php endforeach; ?>
          <?php if (!$data): ?><tr><td colspan="6">Data tidak ditemukan.</td></tr><?php endif; ?>
        </table></div>
<?php }
}
