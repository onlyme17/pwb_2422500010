# PWB 2422500010 — Revisi Pertemuan 11 (Keranjang)

## Perubahan
Fitur keranjang belanja telah diintegrasikan ke proyek CodeIgniter 3 yang sudah ada, mengikuti materi `PERTEMUAN 11 KERANJANG`:

1. Tabel `keranjang` dengan kolom `id_keranjang`, `pelanggan_id`, dan `total`.
2. Tabel `keranjang_produk` dengan kolom `id_keranjang_produk`, `keranjang_id`, `produk_id`, dan `jumlah`.
3. Routes keranjang di `application/config/routes.php`.
4. Controller `application/controllers/Keranjang_controller.php`.
5. Model `application/models/Keranjang_model.php`.
6. Model `application/models/Keranjang_produk_model.php`.
7. View `application/views/ecom/keranjang.php`.

Fungsi yang tersedia: melihat keranjang, menambahkan produk, memperbarui jumlah, menghapus produk, menghitung subtotal dan total, serta checkout sederhana yang membuat record pesanan dan mengurangi stok dalam transaksi database.

## Cara memasang di Laragon / XAMPP

1. Ekstrak folder `pwb_2422500010` ke folder web server, misalnya `C:\laragon\www\pwb_2422500010`.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin dan pilih database `pwb_2422500010`.
4. Jika database sudah berisi tabel proyek sebelumnya, import/jalankan file `database_upgrade_keranjang.sql` satu kali. Script ini menambahkan kolom `total` dan menyesuaikan nama primary key detail keranjang tanpa menghapus data pelanggan/produk.
5. Jika membuat database dari awal, import `pwb_2422500010.sql` yang sudah diperbarui. Jangan jalankan file upgrade setelah mengimpor dump yang sudah diperbarui.
6. Periksa `application/config/database.php`. Default proyek menggunakan:
   - Host: `localhost`
   - Username: `root`
   - Password: kosong
   - Database: `pwb_2422500010`
   Sesuaikan jika konfigurasi MySQL lokal berbeda.
7. Buka `http://localhost/pwb_2422500010/`.
8. Login atau daftar sebagai pelanggan. Fitur keranjang disimpan per akun pelanggan, sehingga harus login sebelum menambahkan atau membuka keranjang.

## URL utama
- Beranda: `http://localhost/pwb_2422500010/`
- Produk: `http://localhost/pwb_2422500010/produk`
- Keranjang: `http://localhost/pwb_2422500010/keranjang`
- Login pelanggan: `http://localhost/pwb_2422500010/login`
- Admin: `http://localhost/pwb_2422500010/admin`

## Pemeriksaan
Seluruh 250 file PHP di paket proyek lulus pemeriksaan sintaks `php -l` pada saat revisi. Pengujian transaksi langsung membutuhkan MySQL/MariaDB dan database lokal pengguna; karena itu pastikan langkah migrasi database di atas dilakukan sebelum membuka halaman keranjang.
