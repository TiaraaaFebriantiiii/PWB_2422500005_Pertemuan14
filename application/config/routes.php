<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'Dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin/login'] = 'administrator/Admin_auth_controller';
$route['admin/logout'] = 'administrator/Admin_auth_controller/logout';

$route['admin'] = 'administrator/Admin_dashboard_controller';

$route['administrator/kategori'] = 'administrator/kategori_controller/index';
$route['administrator/kategori/tambah'] = 'administrator/kategori_controller/tambah_kategori';
$route['administrator/kategori/hapus/(:num)'] = 'administrator/kategori_controller/hapus_kategori/$1';
$route['administrator/kategori/ubah/(:num)'] = 'administrator/kategori_controller/ubah_kategori/$1';

$route['administrator/produk'] = 'administrator/Produk_controller/index';
$route['administrator/produk/tambah'] = 'administrator/Produk_controller/tambah_produk';
$route['administrator/produk/ubah/(:num)'] = 'administrator/Produk_controller/ubah_produk/$1';
$route['administrator/produk/hapus/(:num)'] = 'administrator/Produk_controller/hapus_produk/$1';
$route['administrator/produk/hapus_gambar/(:num)/(:num)'] = 'administrator/Produk_controller/hapus_gambar/$1/$2';
$route['administrator/produk/edit_gambar'] = 'administrator/Produk_controller/edit_gambar';

$route['administrator/kota2422500005'] = 'administrator/Kota2422500005_controller/index';
$route['administrator/kota2422500005/tambah'] = 'administrator/Kota2422500005_controller/tambah_kota';
$route['administrator/kota2422500005/ubah/(:num)'] = 'administrator/Kota2422500005_controller/ubah_kota/$1';
$route['administrator/kota2422500005/hapus/(:num)'] = 'administrator/Kota2422500005_controller/hapus_kota/$1';

$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';
$route['profil'] = 'pelanggan_controller/profil';

$route['produk'] = 'Produk_controller/detail';
$route['produk/(:num)'] = 'Produk_controller/detail/$1';

$route['keranjang'] = 'keranjang_controller/index';
$route['profil'] = 'pelanggan_controller/profil';

$route['produk'] = 'Produk_controller/detail';
$route['produk/(:num)'] = 'Produk_controller/detail/$1';

$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah_keranjang';
$route['keranjang/hapus'] = 'keranjang_controller/hapus_produk_keranjang';

$route['pesanan'] = 'pesanan_controller/index';
$route['pesanan/tambah'] = 'pesanan_controller/tambah_pesanan';

$route['pembayaran/(:num)'] = 'pembayaran_controller/index/$1';

$route['admin/pesanan'] = 'administrator/admin_pesanan_controller/index';
$route['admin/pesanan/cetak/(:num)'] = 'administrator/admin_pesanan_controller/cetak_struk/$1';
$route['admin/pesanan/input-kirim/(:num)'] = 'administrator/admin_pesanan_controller/input_pengiriman/$1';
$route['admin/pesanan/data-kirim/(:num)'] = 'administrator/admin_pesanan_controller/data_kirim/$1';
$route['admin/pesanan/cetak-kirim/(:num)'] = 'administrator/admin_pesanan_controller/cetak_kirim/$1';

$route['admin/laporan'] = 'administrator/admin_laporan_controller/index';