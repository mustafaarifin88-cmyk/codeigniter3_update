<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Updater extends CI_Controller {

    // HILANGKAN: const CURRENT_VERSION = '1.0';
    // Versi aplikasi sekarang dibaca dari constants.php (APP_VERSION)

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'file')); 
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        
        // Memastikan hanya Admin yang dapat menjalankan proses instalasi (process_update)
        if ($this->uri->segment(2) === 'process_update' && $this->session->userdata('level') !== 'admin') {
             $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menjalankan proses pembaruan sistem.');
             redirect('admin/dashboard');
        }
    }

    // ===============================================
    // 1. Cek Ketersediaan Update
    // ===============================================

    public function check_update() {
        $this->output->set_content_type('application/json');

        // AMBIL CURRENT VERSION DARI CONSTANTS.PHP
        $current_version = defined('APP_VERSION') ? APP_VERSION : '1.0'; // Fallback
        
        // --- MENGAMBIL DATA DARI SERVER DEPO ---
        $api_url = 'https://digitalolshop.my.id/ci3_depo/api/latest_version';
        $json_response = @file_get_contents($api_url); 
        $latest_data = json_decode($json_response);

        if (empty($latest_data) || !isset($latest_data->latest_version)) {
             $latest_version = $current_version;
        } else {
             $latest_version = $latest_data->latest_version;
        }

        // --- Logika Perbandingan Versi ---
        if (version_compare($latest_version, $current_version, '>')) {
            $response = [
                'status'  => 'available',
                'current' => $current_version,
                'latest'  => $latest_version,
                'file_url' => $latest_data->file_url ?? '',
                'features' => $latest_data->features ?? []
            ];
        } else {
            $response = [
                'status'  => 'latest',
                'current' => $current_version,
                'latest'  => $latest_version,
                'message' => 'Aplikasi sudah menggunakan versi terbaru.'
            ];
        }

        $this->output->set_output(json_encode($response));
    }

    // ===============================================
    // 2. PROSES INSTALASI OTOMATIS
    // ===============================================

    public function process_update() {
        $this->output->set_content_type('application/json');
        
        $update_url = $this->input->post('update_url');
        $temp_file = FCPATH . 'update_temp.zip'; 
        $extract_dir = FCPATH . 'update_extract/';
        
        if (empty($update_url)) {
            $this->output->set_output(json_encode(['status' => 'error', 'message' => 'URL file pembaruan tidak ditemukan.']));
            return;
        }

        if (!class_exists('ZipArchive')) {
            $this->output->set_output(json_encode(['status' => 'error', 'message' => 'Ekstensi PHP ZipArchive tidak terinstal di server. Update otomatis gagal.']));
            return;
        }
        
        // OPSIONAL: Coba reset OPCache untuk memastikan PHP memuat file baru setelah ditimpa
        if (function_exists('opcache_reset')) {
            opcache_reset();
        }

        // --- 1. UNDUH FILE ZIP ---
        try {
            if (!copy($update_url, $temp_file)) {
                throw new Exception("Gagal mengunduh file update dari server. Cek koneksi server.");
            }
        } catch (Exception $e) {
            $this->output->set_output(json_encode(['status' => 'error', 'message' => 'Gagal mengunduh: ' . $e->getMessage()]));
            return;
        }

        // --- 2. EKSTRAK FILE ZIP ---
        $zip = new ZipArchive;
        if ($zip->open($temp_file) === TRUE) {
            if (!is_dir($extract_dir)) {
                if (!@mkdir($extract_dir, 0777, true)) { 
                    @unlink($temp_file);
                    $this->output->set_output(json_encode(['status' => 'error', 'message' => 'Gagal membuat folder ekstraksi. Pastikan izin root folder diatur ke 777.']));
                    return;
                }
            }
            $zip->extractTo($extract_dir);
            $zip->close();
            @unlink($temp_file);
        } else {
            @unlink($temp_file);
            $this->output->set_output(json_encode(['status' => 'error', 'message' => 'Gagal membuka atau mengekstrak file ZIP. File mungkin rusak.']));
            return;
        }

        // --- 3. TIMPA FILE LAMA ---
        $source_path_app = $extract_dir . 'application/';
        $target_path_app = FCPATH . 'application/';
        $source_path_sys = $extract_dir . 'system/';
        $target_path_sys = FCPATH . 'system/';

        if (!is_dir($source_path_app)) {
            $this->output->set_output(json_encode(['status' => 'error', 'message' => 'Struktur file update tidak sesuai. Folder "application" tidak ditemukan dalam ZIP.']));
            $this->_clean_up($extract_dir);
            return;
        }
        
        // Lakukan penimpaan file
        $is_copied_app = $this->_copy_recursive($source_path_app, $target_path_app);
        $is_copied_sys = TRUE;
        if (is_dir($source_path_sys)) {
             $is_copied_sys = $this->_copy_recursive($source_path_sys, $target_path_sys);
        }
        
        if ($is_copied_app && $is_copied_sys) {
            $this->_clean_up($extract_dir);
            $response = ['status' => 'success', 'message' => 'Pembaruan versi berhasil! Aplikasi akan segera me-reload.'];
        } else {
            $this->_clean_up($extract_dir); 
            $response = ['status' => 'error', 'message' => 'Gagal menimpa file! Pastikan izin tulis (777) diatur pada folder /application/ dan subfolder.'];
        }
        
        $this->output->set_output(json_encode($response));
    }
    
    // ===============================================
    // 3. FUNGSI HELPER
    // ===============================================

    private function _clean_up($dir) {
        if (is_dir($dir)) {
             delete_files($dir, TRUE);
             @rmdir($dir);
        }
    }

    /**
     * Helper Copy Rekursif (SIMULASI/DASAR).
     */
    private function _copy_recursive($src, $dst) {
        $dir = @opendir($src);
        @mkdir($dst, 0777, true);
        
        if (!$dir) return FALSE;
        
        while(false !== ( $file = readdir($dir)) ) {
            if (( $file != '.' ) && ( $file != '..' )) {
                if ( is_dir($src . '/' . $file) ) {
                    $this->_copy_recursive($src . '/' . $file,$dst . '/' . $file);
                } else {
                    if (!@copy($src . '/' . $file, $dst . '/' . $file)) {
                        closedir($dir);
                        return FALSE;
                    }
                }
            }
        }
        closedir($dir);
        return TRUE;
    }
}