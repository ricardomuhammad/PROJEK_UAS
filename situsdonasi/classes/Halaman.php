<?php
abstract class Halaman
{
    protected string $error = '';

    public function __construct(protected string $judul, protected string $subjudul, protected string $akar = '../') {}

    abstract protected function isi(): void;

    protected function e(mixed $s): string
    {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }

    protected function rupiah(mixed $n): string
    {
        return 'Rp ' . number_format((float)$n, 0, ',', '.');
    }

    protected function post(string $kunci): string
    {
        return is_string($_POST[$kunci] ?? null) ? $_POST[$kunci] : '';
    }

    protected function csrf(): string
    {
        $_SESSION['token'] ??= bin2hex(random_bytes(16));
        return '<input type="hidden" name="token" value="' . $this->e($_SESSION['token']) . '">';
    }

    protected function tokenSah(): bool
    {
        if (isset($_SESSION['token']) && hash_equals($_SESSION['token'], $this->post('token'))) return true;
        $this->error = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
        return false;
    }

    protected function pesanError(): void
    {
        if ($this->error) echo '<p class="error">' . $this->e($this->error) . '</p>';
    }

    public function tampilkan(): void
    { ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->e($this->judul) ?></title>
  <link rel="stylesheet" href="<?= $this->akar ?>assets/style.css">
</head>
<body>
  <nav class="atas">
    <div>
      <strong>PEDULI</strong>
      <p>Menebar Kebaikan, Membangun Kepedulian,<br>Menghadirkan Harapan, Mewujudkan Kebahagiaan.</p>
    </div>
  </nav>
  <div class="wadah">
    <p class="menu"><a href="<?= $this->akar ?>index.php">Beranda</a> <a href="<?= $this->akar ?>pages/daftar.php">Data Donasi</a> <a href="<?= $this->akar ?>pages/form.php">Tambah Donasi</a></p>
    <header>
      <h1><?= $this->e($this->judul) ?></h1>
      <p><?= $this->e($this->subjudul) ?></p>
    </header>
    <main><?php $this->isi(); ?></main>
  </div>
</body>
</html>
<?php }
}
