<?php
// Satu form untuk donasi publik ($publik terisi), tambah, dan ubah ($data terisi)
class HalamanForm extends Halaman
{
    public function __construct(private DonasiRepository $repo, private array $program, private ?array $data = null, private int $publik = 0)
    {
        $judul = $publik ? 'Formulir Donasi' : ($data ? 'Ubah Donasi' : 'Tambah Donasi');
        parent::__construct($judul, $publik ? 'Program: ' . $program[$publik]['judul'] : 'Lengkapi data donasi.');
    }

    public function proses(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->tokenSah()) return;
        try {
            $idProgram = $this->publik ?: (int)$this->post('id_program');
            if (!isset($this->program[$idProgram])) throw new InvalidArgumentException('Program tidak valid.');
            // Pengunjung tidak boleh menentukan status dan kode sendiri
            $kelas = !$this->publik && $this->post('status') === 'lunas' ? DonasiLunas::class : Donasi::class;
            $kode = $this->publik ? '' : $this->post('kode');
            $d = new $kelas($this->post('nama'), $this->post('nominal'), $idProgram, $this->post('pesan'), $kode);
            if ($this->data) {
                $id = (int)$this->data['id_donasi'];
                $this->repo->ubah($id, $d);
            } else {
                $id = $this->repo->tambah($d);
            }
            if ($this->publik) $_SESSION['sukses'] = $d->tampilkanInfo();
            header('Location: ' . ($this->publik ? "form.php?program=$this->publik" : "detail.php?id=$id"));
            exit;
        } catch (InvalidArgumentException $ex) {
            $this->error = $ex->getMessage();
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $this->error = $ex->getCode() === '23000' ? 'Kode sudah dipakai atau referensi tidak valid.' : 'Data gagal disimpan.';
        }
    }

    private function input(string $label, string $nama, string $atribut = ''): void
    {
        $nilai = $_SERVER['REQUEST_METHOD'] === 'POST' ? $this->post($nama) : ($this->data[$nama] ?? '');
        echo "<label>$label <input name=\"$nama\" $atribut value=\"{$this->e($nilai)}\"></label>";
    }

    private function pilihan(string $label, string $nama, array $opsi): void
    {
        $nilai = $_SERVER['REQUEST_METHOD'] === 'POST' ? $this->post($nama) : ($this->data[$nama] ?? '');
        echo "<label>$label <select name=\"$nama\">";
        foreach ($opsi as $k => $teks) {
            echo "<option value=\"{$this->e($k)}\"" . ((string)$nilai === (string)$k ? ' selected' : '') . ">{$this->e($teks)}</option>";
        }
        echo '</select></label>';
    }

    protected function isi(): void
    {
        if ($this->publik && isset($_SESSION['sukses'])) {
            echo '<p class="sukses">Terima kasih. ' . $this->e($_SESSION['sukses']) . '</p>';
            unset($_SESSION['sukses']);
        }
        $this->pesanError(); ?>
        <div class="dua-kolom">
        <form method="post" class="kartu">
          <?php
          echo $this->csrf();
          if (!$this->publik) {
              $this->input('Kode (kosongkan untuk otomatis)', 'kode', 'maxlength="20"');
              $this->pilihan('Program', 'id_program', array_map(fn($p) => $p['judul'], $this->program));
          }
          $this->input('Nama', 'nama', 'maxlength="100" required');
          $this->input('Nominal', 'nominal', 'type="number" min="10000" max="100000000" required');
          $this->input('Pesan', 'pesan', 'maxlength="255"');
          if (!$this->publik) $this->pilihan('Status', 'status', ['menunggu' => 'menunggu', 'lunas' => 'lunas']);
          ?>
          <button><?= $this->publik ? 'Saya Sudah Membayar' : 'Simpan' ?></button>
        </form>
        <?php if ($this->publik): ?>
        <aside class="bayar">
          <h2>Metode Pembayaran</h2>
          <div class="qris">
            <?php if (is_file(__DIR__ . '/../assets/qris.png')): ?><img src="../assets/qris.png" alt="Kode QRIS donasi"><?php else: ?>AREA KODE QRIS<?php endif; ?>
          </div>
          <p class="bank">BANK BCA</p>
          <p class="rekening">1234567890</p>
          <p class="bank">a.n. Yayasan Peduli</p>
        </aside>
        <?php endif; ?>
        </div>
<?php }
}
