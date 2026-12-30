PLATFORM DONASI DAN PENGGALANGAN DANA (Mini Project PBO)

IDENTITAS
Ketua   : Muhammad Nafis Asy Syafiq - 2530521029 - Kelas 3B
Anggota : (isi nama, NIM, dan pembagian tugas)

CARA MENJALANKAN
1. Salin folder donasi ke htdocs.
2. Aktifkan Apache dan MySQL di XAMPP.
3. Impor database/schema.sql lewat phpMyAdmin (membuat database db_donasi_peduli).
4. Jika port/password MySQL berbeda, ubah config/koneksi.php.
5. Buka http://localhost/donasi/
6. Demo konsep PBO : http://localhost/donasi/demo_konsep.php
7. Uji CRUD        : http://localhost/donasi/demo_crud.php
Gambar QRIS (opsional) diletakkan di assets/qris.png.

MATRIKS KONSEP PBO
Class/object   : classes/*.php, config/Database.php
Constructor    : Database::__construct (membuka PDO), Catatan::__construct
Destructor     : Catatan::__destruct (terlihat di demo_konsep.php), Database::__destruct
Enkapsulasi    : atribut private + setter/getter pada Catatan
Inheritance    : Donasi extends Catatan, DonasiLunas extends Donasi, Halaman* extends Halaman
Overriding     : DonasiLunas::tampilkanInfo() dan status()
Polimorfisme   : demo_konsep.php (perulangan objek), HalamanDetail::isi()
Final          : final class Database, final Donasi::hitungTotalAkhir()
Overloading    : Donasi::__call() -> ringkasan()
Analogi friend : Donasi::ambilData(DonasiRepository) (bukan akses ke anggota private)

RELASI DATABASE
program 1:N donasi (id_program), donatur 1:N donasi (id_donatur)

BLACK BOX TESTING (isi kolom Aktual setelah diuji di XAMPP sendiri)
ID | Skenario             | Diharapkan                     | Aktual/Status
01 | Koneksi valid        | PDO terhubung                  |
02 | Koneksi gagal        | Pesan terkendali               |
03 | Tambah data          | Data tersimpan                 |
04 | Lihat detail         | Detail sesuai data             |
05 | Ubah data            | Perubahan tersimpan            |
06 | Hapus data           | Data terhapus setelah konfirmasi|
07 | Cari data            | Hasil sesuai kata kunci        |
08 | Input kosong/salah   | Ditolak                        |
09 | Foreign key invalid  | Ditolak                        |
10 | Input petik/HTML     | Diproses aman                  |
11 | POST tanpa token     | Ditolak                        |
12 | Demo PBO             | Seluruh konsep terbukti        |
13 | Buka ulang browser   | Data tetap tersimpan           |
