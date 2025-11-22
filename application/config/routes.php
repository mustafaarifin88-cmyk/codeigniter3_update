<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// -------------------------------------------------------------------------
// Rute Otentikasi Umum
// -------------------------------------------------------------------------

$route['login']  = 'Auth/login_action';
$route['logout'] = 'Auth/logout';


// -------------------------------------------------------------------------
// Rute Level ADMIN
// -------------------------------------------------------------------------

$route['admin/dashboard'] = 'Admin/dashboard';
$route['admin/profile']   = 'Admin/profile';

// Rute Spesifik Data Master
$route['admin/users']           = 'Admin/users';
$route['admin/siswa']           = 'Admin/siswa';
$route['admin/kelas']           = 'Admin/kelas';
$route['admin/tahun_ajaran']    = 'Admin/tahun_ajaran';

// Rute Spesifik Pengaturan
$route['admin/profil_sekolah']  = 'Admin/profil_sekolah';
$route['admin/update_profil_sekolah'] = 'Admin/update_profil_sekolah';

// Catch-all untuk Aksi Admin (CRUD, delete/add/edit, dll.)
$route['admin/(:any)']  = 'Admin/$1';


// -------------------------------------------------------------------------
// Rute Level PETUGAS (Fokus pada Pembayaran)
// -------------------------------------------------------------------------

$route['petugas/dashboard'] = 'Petugas/dashboard';
$route['petugas/profile']   = 'Petugas/profile';

// Rute Transaksi SPP
$route['petugas/pembayaran']            = 'Petugas/pembayaran';
$route['petugas/cari_siswa']            = 'Petugas/cari_siswa';
$route['petugas/proses_pembayaran']     = 'Petugas/proses_pembayaran';
$route['petugas/nota_pembayaran']       = 'Petugas/nota_pembayaran';

// Catch-all untuk Aksi Petugas (misalnya jika ada CRUD lain)
$route['petugas/(:any)']  = 'Petugas/$1';


// -------------------------------------------------------------------------
// Rute Level GURU (Jika masih digunakan)
// -------------------------------------------------------------------------

$route['guru/dashboard'] = 'Guru/dashboard';
$route['guru/profile']   = 'Guru/profile';
$route['guru/(:any)']    = 'Guru/$1';

// -------------------------------------------------------------------------
// Rute Updater
// -------------------------------------------------------------------------

$route['updater/check_update'] = 'Updater/check_update';
$route['updater/apply_update'] = 'Updater/apply_update';

$route['siswa/dashboard'] = 'siswa/dashboard';
$route['siswa/(:any)'] = 'siswa/$1';