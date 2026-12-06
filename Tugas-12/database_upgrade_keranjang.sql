-- Upgrade database PWB Pertemuan 11: Keranjang
-- Jalankan melalui phpMyAdmin pada database pwb_2422500010.
-- Data yang sudah ada tidak dihapus.

DELIMITER $$

DROP PROCEDURE IF EXISTS upgrade_keranjang_pwb $$
CREATE PROCEDURE upgrade_keranjang_pwb()
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keranjang'
    ) THEN
        CREATE TABLE keranjang (
            id_keranjang INT NOT NULL AUTO_INCREMENT,
            pelanggan_id INT NOT NULL,
            total INT NOT NULL DEFAULT 0,
            PRIMARY KEY (id_keranjang),
            KEY pelanggan_id (pelanggan_id),
            CONSTRAINT fk_keranjang_pelanggan
                FOREIGN KEY (pelanggan_id) REFERENCES pelanggan (id_pelanggan)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keranjang_produk'
    ) THEN
        CREATE TABLE keranjang_produk (
            id_keranjang_produk INT NOT NULL AUTO_INCREMENT,
            keranjang_id INT NOT NULL,
            produk_id INT NOT NULL,
            jumlah INT NOT NULL DEFAULT 1,
            PRIMARY KEY (id_keranjang_produk),
            KEY keranjang_id (keranjang_id),
            KEY produk_id (produk_id),
            CONSTRAINT fk_keranjang_produk_keranjang
                FOREIGN KEY (keranjang_id) REFERENCES keranjang (id_keranjang)
                ON DELETE CASCADE,
            CONSTRAINT fk_keranjang_produk_produk
                FOREIGN KEY (produk_id) REFERENCES produk (id_produk)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'keranjang'
          AND COLUMN_NAME = 'total'
    ) THEN
        ALTER TABLE keranjang
            ADD COLUMN total INT NOT NULL DEFAULT 0 AFTER pelanggan_id;
    END IF;

    IF EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'keranjang_produk'
          AND COLUMN_NAME = 'id'
    ) AND NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'keranjang_produk'
          AND COLUMN_NAME = 'id_keranjang_produk'
    ) THEN
        ALTER TABLE keranjang_produk
            CHANGE COLUMN id id_keranjang_produk INT NOT NULL AUTO_INCREMENT;
    END IF;
END $$

CALL upgrade_keranjang_pwb() $$
DROP PROCEDURE upgrade_keranjang_pwb $$

DELIMITER ;
