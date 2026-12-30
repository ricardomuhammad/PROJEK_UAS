<?php
class HalamanDetail extends Halaman
{
    public function __construct(private DonasiRepository $repo, private array $data)
    {
        parent::__construct('Detail Donasi', 'Rincian dan penghapusan data.');
    }

    public function proses(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->tokenSah()) return;
        if ($this->post('konfirmasi') !== 'ya') {
            $this->error = 'Centang konfirmasi sebelum menghapus.';
            return;
        }
        $this->repo->hapus((int)$this->data['id_donasi']);
        header('Location: daftar.php');
        exit;
    }

    protected function isi(): void
    {
        $r = $this->data;
        $kelas = $r['status'] === 'lunas' ? DonasiLunas::class : Donasi::class;
        $d = new $kelas($r['nama'], $r['nominal'], (int)$r['id_program'], (string)$r['pesan'], $r['kode']);
        $this->pesanError(); ?>
        <div class="kartu">
          <p><?= $this->e($d->tampilkanInfo()) ?></p>
          <dl>
          <?php foreach (['kode' => 'Kode', 'program' => 'Program', 'nama' => 'Nama', 'pesan' => 'Pesan', 'status' => 'Status', 'tanggal' => 'Tanggal'] as $k => $label): ?>
            <dt><?= $label ?></dt><dd><?= $this->e($r[$k] ?: '-') ?></dd>
          <?php endforeach; ?>
            <dt>Nominal</dt><dd><?= $this->rupiah($r['nominal']) ?></dd>
          </dl>
          <p><a href="form.php?id=<?= (int)$r['id_donasi'] ?>">Ubah data</a></p>
          <form method="post">
            <?= $this->csrf() ?>
            <label><input type="checkbox" name="konfirmasi" value="ya" required style="display:inline;width:auto"> Saya yakin menghapus data ini</label>
            <button>Hapus</button>
          </form>
        </div>
<?php }
}
