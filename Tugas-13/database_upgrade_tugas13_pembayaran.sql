-- TUGAS 13: migrasi pembayaran (aman dijalankan ulang)
-- Pilih database pwb_2422500010 di phpMyAdmin sebelum menjalankan.
-- Backup database terlebih dahulu.
SET @db_name = DATABASE();

SET @has_bukti = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'pembayaran' AND COLUMN_NAME = 'bukti'
);
SET @has_bukti_bayar = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'pembayaran' AND COLUMN_NAME = 'bukti_bayar'
);
SET @sql_bukti = IF(@has_bukti > 0 AND @has_bukti_bayar = 0,
  'ALTER TABLE pembayaran CHANGE COLUMN bukti bukti_bayar VARCHAR(255) NULL',
  'SELECT ''Kolom bukti_bayar sudah tersedia atau kolom bukti tidak ada; lewati'' AS info');
PREPARE stmt_bukti FROM @sql_bukti;
EXECUTE stmt_bukti;
DEALLOCATE PREPARE stmt_bukti;

SET @has_total_bayar = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'pembayaran' AND COLUMN_NAME = 'total_bayar'
);
SET @sql_total = IF(@has_total_bayar = 0,
  'ALTER TABLE pembayaran ADD COLUMN total_bayar INT NOT NULL DEFAULT 0 AFTER pesanan_id',
  'SELECT ''Kolom total_bayar sudah tersedia; lewati'' AS info');
PREPARE stmt_total FROM @sql_total;
EXECUTE stmt_total;
DEALLOCATE PREPARE stmt_total;

-- Isi total_bayar dari nilai pesanan jika masih 0.
UPDATE pembayaran p
LEFT JOIN pesanan ps ON ps.id_pesanan = p.pesanan_id
SET p.total_bayar = COALESCE(ps.total, 0)
WHERE p.total_bayar = 0;
