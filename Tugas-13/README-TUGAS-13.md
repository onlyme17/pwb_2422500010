# TUGAS 13 — PEMBAYARAN, UPLOAD BUKTI, DAN CETAK STRUK

Folder ini berisi file sumber Tugas 13 untuk proyek CodeIgniter 3:
- controller pembayaran pelanggan dan controller pesanan admin;
- model pembayaran, pesanan, dan detail pesanan;
- view pembayaran, histori pesanan, daftar pesanan admin, dan cetak struk;
- konfigurasi route (patch untuk digabungkan);
- migrasi SQL pembayaran;
- folder upload `uploads/pembayaran`;
- petunjuk pemasangan.

## Lokasi folder
Letakkan folder ini sebagai:
`C:\laragon\www\pwb_2422500010\pwb_2422500010\Tugas-13`

## Catatan penting
Folder Tugas-13 ini adalah arsip kerja/dokumentasi tugas. File aplikasi di dalam
`Tugas-13/application/` belum otomatis aktif hanya karena folder ini berada di
dalam proyek. Untuk menerapkan patch, gabungkan isi `application/` ke folder
`application/` pada root aplikasi yang benar, dengan backup terlebih dahulu.
Gabungkan route sesuai petunjuk; jangan menimpa seluruh `routes.php`.

Sebelum menjalankan SQL:
1. Pilih database `pwb_2422500010` di phpMyAdmin.
2. Export/backup database.
3. Baca `PETUNJUK-INSTALASI.txt`.
4. Gunakan satu skrip migrasi yang sesuai dengan struktur database saat ini.
   Jangan menjalankan dua migrasi alternatif sekaligus tanpa memeriksa struktur tabel.

Paket ini tidak menyertakan database dump penuh atau bukti transaksi buatan.
Uji upload bukti menggunakan file uji milik sendiri.
