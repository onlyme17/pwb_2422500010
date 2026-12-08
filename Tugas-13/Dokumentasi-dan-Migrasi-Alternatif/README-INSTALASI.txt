PAKET PATCH TUGAS 13 - PEMBAYARAN, UPLOAD BUKTI, DAN CETAK STRUK

Paket ini berisi file tambahan/perbaikan untuk proyek CodeIgniter 3. Ini bukan salinan penuh proyek.
Salin isi folder application ke:
C:\laragon\www\pwb_2422500010\application
(jika aplikasi Anda memang dijalankan dari folder tersebut).

PENTING:
1. Backup folder proyek dan Export database phpMyAdmin terlebih dahulu.
2. Cocokkan lokasi aplikasi aktif. Dari log Anda, aplikasi pernah berjalan dari folder bertingkat:
   C:\laragon\www\pwb_2422500010\pwb_2422500010\pwb_2422500010\
   Jangan menaruh patch pada folder yang bukan root aplikasi aktif.
3. Gabungkan routes.php secara manual; jangan menimpa seluruh file routes.php.
4. Periksa nama session login admin/pelanggan. Kode memakai session pelanggan 'id' dan helper is_admin_logged_in()
   mengikuti petunjuk PDF.
5. Pastikan database.php menunjuk database pwb_2422500010.
6. Buat folder uploads/pembayaran (controller juga mencoba membuat otomatis).
7. File SQL migrasi bersifat aman untuk struktur database yang sudah ada: tidak menambahkan kolom total_bayar
   jika kolom itu sudah ada, dan tidak mengganti bukti_bayar menjadi nama yang sama.
   Jalankan setelah backup. File SQL dibuat untuk MySQL/MariaDB melalui phpMyAdmin.

STRUKTUR:
application/config/routes_tugas13_snippet.php  -> salin 3 route ke routes.php
application/controllers/Pembayaran_controller.php
application/controllers/administrator/Admin_pesanan_controller.php
application/models/Pembayaran_model.php
application/views/ecom/pembayaran.php
application/views/administrator/pesanan/index.php
application/views/administrator/pesanan/cetak_struk.php
database_upgrade_tugas13_aman.sql

CATATAN PENYESUAIAN DATABASE:
Database unggahan Anda memakai:
- pelanggan.nama_pelanggan, pelanggan.telp_pelanggan
- pesanan.tanggal, pesanan.total, pesanan.status
- pembayaran.bukti_bayar, pembayaran.total_bayar, pembayaran.nama_pembayar, pembayaran.bukti
Kode di bawah menggunakan nama kolom tersebut. Kolom lama 'bukti' tidak dipakai.
