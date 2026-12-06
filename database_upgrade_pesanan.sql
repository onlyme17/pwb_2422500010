-- Upgrade database PWB Pertemuan 12: Checkout, Pesanan, dan Histori Pesanan
-- Aman dijalankan pada database pwb_2422500010. Tabel yang sudah ada tidak dihapus.
-- Struktur mengikuti kolom yang digunakan proyek saat ini.

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` int NOT NULL AUTO_INCREMENT,
  `pelanggan_id` int NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` int NOT NULL DEFAULT 0,
  `status` varchar(50) NOT NULL DEFAULT 'baru',
  PRIMARY KEY (`id_pesanan`),
  KEY `pelanggan_id` (`pelanggan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pesanan_produk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pesanan_id` int NOT NULL,
  `produk_id` int NOT NULL,
  `jumlah` int NOT NULL DEFAULT 1,
  `harga` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `produk_id` (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
