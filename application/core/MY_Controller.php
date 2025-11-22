<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class MY_Controller
 * Controller dasar yang akan diwarisi oleh semua controller aplikasi (Admin, Guru, dll.)
 */
class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Anda dapat memuat library atau helper yang sering digunakan di sini
        $this->load->library('session');
        $this->load->helper('url');
    }

    /**
     * Fungsi untuk mencek apakah pengguna sudah login.
     * Jika sudah login, fungsi ini akan mengarahkan pengguna ke dashboard yang sesuai
     * berdasarkan level mereka.
     */
    protected function is_logged_in() {
        if ($this->session->userdata('logged_in')) {
            $level = $this->session->userdata('level');
            
            // Redirect ke dashboard yang sesuai
            if ($level == 'admin') {
                redirect('admin/dashboard');
            } elseif ($level == 'guru') {
                redirect('guru/dashboard');
            }
            // Jika level tidak dikenal, biarkan eksekusi berlanjut atau bisa logout paksa
        }
    }

    /**
     * Fungsi untuk membatasi akses.
     * Digunakan di dalam constructor controller yang membutuhkan autentikasi (Admin.php, Guru.php)
     *
     * @param string $allowed_level Level yang diizinkan ('admin' atau 'guru')
     */
    protected function restrict_access($allowed_level) {
        // Cek apakah sudah login
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Anda harus login untuk mengakses halaman ini.');
            redirect('auth');
            return;
        }

        $current_level = $this->session->userdata('level');

        // Cek apakah level pengguna sesuai
        if ($current_level !== $allowed_level) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses ke halaman ini.');
            
            // Arahkan ke dashboard level mereka sendiri jika level tidak sesuai
            if ($current_level == 'admin') {
                redirect('admin/dashboard');
            } elseif ($current_level == 'guru') {
                redirect('guru/dashboard');
            } else {
                // Jika level tidak dikenal atau tidak sesuai, arahkan ke logout atau auth
                redirect('auth/logout'); 
            }
        }
    }
}