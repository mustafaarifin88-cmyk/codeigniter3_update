<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| This file specifies which systems should be loaded by default.
|
| In order to keep the framework as light-weight as possible only the
| absolute minimal resources are loaded by default. For example,
| the database is not connected to automatically since no assumption
| is made regarding whether you intend to use it.  This file lets
| you globally define which systems you would like loaded with every
| request.
|
| -------------------------------------------------------------------
| Instructions
| -------------------------------------------------------------------
|
| These are the things you can load automatically:
|
| 1. Packages
| 2. Libraries
| 3. Drivers
| 4. Helper files
| 5. Custom config files
| 6. Language files
| 7. Models
|
*/

/*
| -------------------------------------------------------------------
|  Auto-load Packages
| -------------------------------------------------------------------
| Prototype:
|
|  $autoload['packages'] = array(APPPATH.'third_party', '/usr/local/shared');
|
*/
// 1. LIBRARIES
// Muat library dasar yang dibutuhkan untuk sesi, validasi form, dan database.
$autoload['libraries'] = array(
    'database',         // Diperlukan untuk interaksi dengan database
    'session',          // Diperlukan untuk sistem login (admin/guru)
    'form_validation',  // Diperlukan untuk memvalidasi input form (login, CRUD, update profil)
    'upload'            // Diperlukan untuk upload foto profil
);

// 2. HELPERS
// Muat helper yang dibutuhkan untuk operasi umum seperti URL dan interaksi file.
$autoload['helper'] = array(
    'url',              // Diperlukan untuk fungsi base_url() dan site_url()
    'file',             // Berguna untuk operasi file (misal: menghapus foto lama)
    'form'              // Berguna untuk membuat form HTML
);

// 3. PACKAGES
// Tidak ada package khusus yang dimuat saat ini.
$autoload['packages'] = array();

// 4. DRIVERS
// Tidak ada driver database khusus yang dimuat saat ini.
$autoload['drivers'] = array();

// 5. CONFIG FILES
// Tidak ada file konfigurasi tambahan yang dimuat saat ini.
$autoload['config'] = array();

// 6. LANGUAGE FILES
// Tidak ada file bahasa khusus yang dimuat saat ini.
$autoload['language'] = array();

// 7. MODELS
// Muat model utama agar dapat diakses dari controller manapun tanpa load manual.
$autoload['model'] = array(
    'User_model'        // Model yang menangani semua operasi user/login/CRUD
);