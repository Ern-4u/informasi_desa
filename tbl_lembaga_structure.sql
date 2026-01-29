-- SQL untuk membuat/update tabel tbl_lembaga dengan field foto
-- Jalankan query ini jika tabel belum ada atau untuk menambah field foto

-- Jika tabel belum ada, buat tabel baru:
CREATE TABLE IF NOT EXISTS `tbl_lembaga` (
  `id_lembaga` int NOT NULL AUTO_INCREMENT,
  `nama_lembaga` varchar(100) NOT NULL,
  `deskripsi_lembaga` text,
  `nama_ketua` varchar(100) DEFAULT NULL,
  `periode_ketua` varchar(50) DEFAULT NULL,
  `foto_lembaga` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_lembaga`),
  UNIQUE KEY `nama_lembaga` (`nama_lembaga`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Jika tabel sudah ada, tambahkan field foto_lembaga (jika belum ada):
ALTER TABLE `tbl_lembaga` ADD COLUMN `foto_lembaga` varchar(255) DEFAULT NULL;
