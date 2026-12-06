# Tugas Pertemuan 12: Checkout, Pesanan, dan Histori Pesanan

## Tujuan
Menerapkan transaksi checkout, menyimpan item per pesanan, menambahkan menu Pesanan di antara Profil dan Keranjang, serta menampilkan histori secara terpisah berdasarkan `id_pesanan`.

## Penyesuaian dengan database proyek
Kode menggunakan struktur database `pwb_2422500010` yang sudah ada:
- `pesanan`: `id_pesanan`, `pelanggan_id`, `tanggal`, `total`, `status`.
- `pesanan_produk`: `id`, `pesanan_id`, `produk_id`, `jumlah`, `harga`.

Tabel tersebut sudah ditemukan pada dump database lama yang diunggah. SQL migrasi disertakan sebagai cadangan dan menggunakan `CREATE TABLE IF NOT EXISTS`, sehingga tidak menghapus data yang sudah ada.

## Isi folder
- `database_upgrade_pesanan.sql`: definisi tabel yang sesuai dengan database proyek.
- `kode-sumber/`: salinan file implementasi untuk dokumentasi tugas.
- File aplikasi utama di luar folder `Tugas-12/` pada paket ini adalah patch yang harus digabungkan ke root proyek CodeIgniter.

## Cara memasang ke proyek lokal
1. Cadangkan folder proyek dan database terlebih dahulu.
2. Ekstrak isi ZIP langsung ke root proyek: `C:\laragon\www\pwb_2422500010\pwb_2422500010\pwb_2422500010`.
3. Izinkan Windows menggabungkan folder `application` dan mengganti hanya file yang diminta. Jangan mengganti folder `.git`, `system`, `assets`, atau `uploads`.
4. Pastikan file baru `Pesanan_controller.php`, `Pesanan_model.php`, `Pesanan_produk_model.php`, `pesanan.php`, dan `pesanan_detail.php` masuk ke lokasi `application` sesuai struktur foldernya.
5. Database lama sudah memiliki kedua tabel. Jalankan `Tugas-12/database_upgrade_pesanan.sql` hanya jika tabel tersebut belum ada; jangan import ulang dump lama ke database aktif karena dapat menimpa data.
6. Jalankan Laragon, login sebagai pelanggan, tambahkan produk ke keranjang, lakukan checkout dua kali, lalu buka `/pesanan`. Setiap transaksi harus muncul sebagai kartu Pesanan dengan ID yang berbeda.

## Catatan pengujian
File PHP diperiksa dengan `php -l` jika executable PHP tersedia di lingkungan pembuatan. Pengujian runtime tetap perlu dilakukan di Laragon karena koneksi database, konfigurasi lokal, dan data pengguna berada di komputer pemilik proyek.
