-- PERBAIKAN ERROR 1054: Unknown column 'total' in 'field list'
-- Pilih database pwb_2422500010 terlebih dahulu di phpMyAdmin.
-- Jalankan SATU KALI. Script ini hanya menambahkan kolom total jika belum ada.

SET @db_name = DATABASE();
SET @has_total = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db_name
      AND TABLE_NAME = 'keranjang'
      AND COLUMN_NAME = 'total'
);

SET @sql_fix = IF(
    @has_total = 0,
    'ALTER TABLE `keranjang` ADD COLUMN `total` INT NOT NULL DEFAULT 0 AFTER `pelanggan_id`',
    'SELECT ''Kolom total sudah tersedia; tidak ada perubahan.'' AS keterangan'
);

PREPARE stmt_fix FROM @sql_fix;
EXECUTE stmt_fix;
DEALLOCATE PREPARE stmt_fix;

-- Verifikasi struktur tabel. Pastikan kolom total terlihat pada hasil.
SHOW COLUMNS FROM `keranjang`;
