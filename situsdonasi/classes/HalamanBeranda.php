<?php
class HalamanBeranda extends Halaman
{
    public function __construct(private array $program, private array $total)
    {
        parent::__construct('Platform Donasi dan Penggalangan Dana', 'Mari berbagi kebaikan untuk mereka yang membutuhkan.', '');
    }

    protected function isi(): void
    { ?>
      <h2 class="bagian">Kampanye Pilihan</h2>
      <?php if (!$this->program): ?><p class="error">Data program masih kosong. Impor ulang database/schema.sql.</p><?php endif; ?>
      <div class="daftar">
      <?php foreach ($this->program as $id => $p): ?>
        <article class="program">
          <h3><?= $this->e($p['judul']) ?></h3>
          <p><?= $this->e($p['keterangan']) ?></p>
          <p class="total">Terkumpul : <strong><?= $this->rupiah($this->total[$id] ?? 0) ?></strong></p>
          <a href="pages/form.php?program=<?= $id ?>">Donasi Sekarang</a>
        </article>
      <?php endforeach; ?>
      </div>
<?php }
}
