-- Migrasi aman untuk database pwb_2422500010 berdasarkan dump yang Anda unggah.
-- Backup database sebelum menjalankan.
-- Kolom total_bayar dan bukti_bayar sudah ada pada dump terbaru, sehingga tidak ditambahkan ulang.
-- Kolom bukti lama dipertahankan agar tidak menghapus data lama; kode aplikasi memakai bukti_bayar.

-- Isi total_bayar dari detail pesanan hanya jika masih 0.
UPDATE pembayaran b
LEFT JOIN (
    SELECT pesanan_id, SUM(harga * jumlah) AS total_detail
    FROM pesanan_produk
    GROUP BY pesanan_id
) d ON d.pesanan_id = b.pesanan_id
SET b.total_bayar = COALESCE(NULLIF(b.total_bayar, 0), d.total_detail, 0);

-- Rapikan nilai status kosong/null.
UPDATE pembayaran
SET status = 'Menunggu Pembayaran'
WHERE status IS NULL OR TRIM(status) = '';

-- Pastikan default status sesuai alur tugas.
ALTER TABLE pembayaran
MODIFY status VARCHAR(50) NOT NULL DEFAULT 'Menunggu Pembayaran';

-- Catatan: dump yang Anda unggah menunjukkan dua FK pada pembayaran.pesanan_id:
-- fk_pembayaran_pesanan dan pembayaran_ibfk_1. Jangan tambah FK ketiga.
-- Setelah memastikan nama constraint pada phpMyAdmin > Structure > Relation view,
-- bila keduanya benar-benar ada, pertahankan salah satu saja secara manual.
