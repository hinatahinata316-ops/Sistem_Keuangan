<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['transaksi'] = 'transaksi/index';
$route['transaksi/cari_barcode'] = 'transaksi/cari_barcode';
$route['transaksi/simpan'] = 'transaksi/simpan';
$route['transaksi/struk/(:num)'] = 'transaksi/struk/$1';
$route['kategori-transaksi'] = 'kategori_transaksi';
$route['kategori_transaksi'] = 'kategori_transaksi';

$route['kategori-transaksi/tambah'] = 'kategori_transaksi/tambah';
$route['kategori-transaksi/simpan'] = 'kategori_transaksi/simpan';

$route['kategori-transaksi/edit/(:num)'] = 'kategori_transaksi/edit/$1';
$route['kategori-transaksi/update/(:num)'] = 'kategori_transaksi/update/$1';

$route['kategori-transaksi/hapus/(:num)'] = 'kategori_transaksi/hapus/$1';
$route['piutang'] = 'piutang';
$route['piutang/tambah'] = 'piutang/tambah';
$route['piutang/simpan'] = 'piutang/simpan';

$route['piutang/edit/(:num)'] =
    'piutang/edit/$1';

$route['piutang/update/(:num)'] =
    'piutang/update/$1';

$route['piutang/bayar/(:num)'] =
    'piutang/bayar/$1';

$route['piutang/proses_bayar/(:num)'] =
    'piutang/proses_bayar/$1';

$route['piutang/hapus/(:num)'] =
    'piutang/hapus/$1';
$route['laporan/laba_rugi'] = 'laporan/laba_rugi';