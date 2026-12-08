<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'pelanggan_controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'administrator/Admin_dashboard_controller/index';
$route['admin/login'] = 'administrator/Admin_auth_controller/index';
$route['admin/logout'] = 'administrator/Admin_auth_controller/logout';

$route['KotaNimAnda_controller'] = 'KotaNimAnda_controller/index';
$route['KotaNimAnda_controller/tambah'] = 'KotaNimAnda_controller/tambah';
$route['KotaNimAnda_controller/ubah/(:num)'] = 'KotaNimAnda_controller/ubah/$1';
$route['KotaNimAnda_controller/hapus/(:num)'] = 'KotaNimAnda_controller/hapus/$1';

$route['admin/kategori'] = 'administrator/kategori_controller/index';
$route['admin/kategori/tambah'] = 'administrator/kategori_controller/tambah';
$route['admin/kategori/ubah/(:num)'] = 'administrator/kategori_controller/ubah/$1';
$route['admin/kategori/hapus/(:num)'] = 'administrator/kategori_controller/hapus/$1';

$route['admin/produk'] = 'administrator/Produk_controller/index';
$route['admin/produk/tambah'] = 'administrator/Produk_controller/tambah_produk';
$route['admin/produk/ubah/(:num)'] = 'administrator/Produk_controller/ubah_produk/$1';
$route['admin/produk/hapus/(:num)'] = 'administrator/Produk_controller/hapus_produk/$1';
$route['admin/produk/hapus_satu_gambar/(:num)/(:num)'] = 'administrator/Produk_controller/hapus_satu_gambar/$1/$2';

$route['produk'] = 'pelanggan_controller/index';
$route['produk/(:num)'] = 'Produk_controller/detail/$1';
$route['produk/tambah-keranjang'] = 'Keranjang_controller/tambah';
$route['beranda'] = 'pelanggan_controller/index';
$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['profil'] = 'pelanggan_controller/profil';

$route['pesanan'] = 'Pesanan_controller/index';
$route['pesanan/detail/(:num)'] = 'Pesanan_controller/detail/$1';
$route['pembayaran/(:num)'] = 'Pembayaran_controller/index/$1';
$route['admin/pesanan'] = 'administrator/Admin_pesanan_controller/index';
$route['admin/pesanan/cetak/(:num)'] = 'administrator/Admin_pesanan_controller/cetak_struk/$1';

$route['keranjang'] = 'Keranjang_controller/index';
$route['keranjang/tambah'] = 'Keranjang_controller/tambah';
$route['keranjang/tambah/(:num)'] = 'Keranjang_controller/tambah/$1';
$route['keranjang/ubah'] = 'Keranjang_controller/ubah';
$route['keranjang/hapus'] = 'Keranjang_controller/hapus';
$route['keranjang/hapus/(:num)'] = 'Keranjang_controller/hapus/$1';
$route['keranjang/checkout'] = 'Keranjang_controller/checkout';
$route['logout'] = 'pelanggan_controller/logout';
