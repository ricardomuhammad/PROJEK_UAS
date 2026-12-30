CREATE DATABASE IF NOT EXISTS db_donasi_peduli CHARACTER SET utf8mb4;
USE db_donasi_peduli;

CREATE TABLE IF NOT EXISTS program (
  id_program INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100) NOT NULL UNIQUE,
  keterangan VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donatur (
  id_donatur INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donasi (
  id_donasi INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  id_program INT NOT NULL,
  id_donatur INT NOT NULL,
  nominal INT UNSIGNED NOT NULL,
  pesan VARCHAR(255),
  status ENUM('menunggu','lunas') NOT NULL DEFAULT 'menunggu',
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_program) REFERENCES program(id_program),
  FOREIGN KEY (id_donatur) REFERENCES donatur(id_donatur)
) ENGINE=InnoDB;

-- Data uji fiktif
INSERT IGNORE INTO program (judul, keterangan) VALUES
('Anak Yatim Piatu', 'Biaya sekolah dan kebutuhan harian anak yatim piatu'),
('Panti Asuhan', 'Makanan, pakaian, dan perbaikan fasilitas panti'),
('Bantuan Bencana', 'Logistik, selimut, dan obat-obatan untuk korban bencana'),
('Pengobatan', 'Meringankan biaya pengobatan pasien yang kurang mampu');
INSERT IGNORE INTO donatur (nama) VALUES ('Budi Contoh'), ('Sari Contoh');
INSERT IGNORE INTO donasi (kode, id_program, id_donatur, nominal, pesan, status) VALUES
('DNCONTOH1', 1, 1, 50000, 'Semoga bermanfaat', 'menunggu'),
('DNCONTOH2', 2, 2, 75000, '', 'lunas');
