<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat Model yang dibutuhkan untuk fungsionalitas Siswa
        $this->load->model(array('Siswa_model', 'Spp_model'));
        $this->load->library('session');
        $this->load->helper('form');
        
        // Cek Autentikasi dan Level Akses Siswa
        if (!$this->session->userdata('logged_in') || $this->session->userdata('level') != 'siswa') {
            $this->session->set_flashdata('error', 'Akses ditolak. Silakan login sebagai Siswa.');
            redirect('auth');
        }
    }

    /**
     * Halaman Dashboard Siswa (Landing page setelah login)
     */
    public function dashboard() {
        $id_siswa = $this->session->userdata('id_user');
        
        // Menggunakan get_siswa_by_id atau get_siswa_detail_by_id dari model Anda
        // Saya menggunakan get_siswa_detail_by_id karena memiliki data TA dan pembayaran yang lebih lengkap.
        $data['siswa'] = $this->Siswa_model->get_siswa_detail_by_id($id_siswa);
        
        $data['title'] = 'Dashboard Siswa';
        
        $this->load->view('templates/header', $data);
        $this->load->view('siswa/dashboard_view', $data); 
        $this->load->view('templates/footer', $data);
    }

    /**
     * Menampilkan riwayat pembayaran SPP siswa yang sedang login.
     */
    public function riwayat_pembayaran() {
    $id_siswa = $this->session->userdata('id_user');
    
    // 1. Ambil Detail Siswa (untuk mendapatkan Tahun Ajaran Aktif)
    $siswa_detail = $this->Siswa_model->get_siswa_detail_by_id($id_siswa); 
    
    $tahun_ajaran = null; // Inisialisasi default

    // Cek apakah data siswa ditemukan dan memiliki Tahun Ajaran
    if ($siswa_detail && !empty($siswa_detail->tahun_ajaran)) {
        // Line 44/45: Variabel $tahun_ajaran hanya di-set jika data valid
        $tahun_ajaran = $siswa_detail->tahun_ajaran; 
    } else {
        // Jika tidak valid, tampilkan error dan redirect
        $this->session->set_flashdata('error', 'Data siswa atau Tahun Ajaran tidak ditemukan. (Kode: R01)');
        redirect('siswa/dashboard'); 
        return;
    }

    // Kini kita yakin $tahun_ajaran terisi (contoh: '2024/2025')
    
    // 2. Ambil Riwayat Transaksi DETAIL (List Transaksi per Baris)
    $data['riwayat_transaksi'] = $this->Spp_model->get_detail_transaksi_siswa($id_siswa, $tahun_ajaran); 
    
    // 3. Ambil Status SPP Per Bulan (Untuk Ringkasan Status Bulanan)
    $data['riwayat_pembayaran_per_bulan'] = $this->Spp_model->get_riwayat_pembayaran_per_siswa($id_siswa, $tahun_ajaran);
    $data['status_spp'] = $this->Spp_model->get_status_spp_ta_sekarang($id_siswa, $tahun_ajaran);


    $data['title'] = 'Riwayat Pembayaran';
    $data['siswa'] = $siswa_detail;

    // Load View
    $this->load->view('templates/header', $data);
    $this->load->view('siswa/riwayat_pembayaran_view', $data);
    $this->load->view('templates/footer', $data);
}
    
    /**
     * Menampilkan halaman profil Siswa (untuk melihat dan mengubah data diri/password).
     */
    public function profile() { // Ganti 'profile' menjadi 'profil' (sesuai penamaan di controller yang Anda berikan)
        $id_siswa = $this->session->userdata('id_user');
        
        $data['siswa'] = $this->Siswa_model->get_siswa_detail_by_id($id_siswa);
        $data['title'] = 'Profil Saya';

        $this->load->view('templates/header', $data);
        $this->load->view('siswa/profil_view', $data); 
        $this->load->view('templates/footer', $data);
    }


    /**
     * Logika untuk memproses update profil siswa (Termasuk Foto dan Kontak).
     */
    public function update_profil() {
        $id_siswa = $this->session->userdata('id_user');
        
        $new_password = $this->input->post('new_password');
        

        // 1. PENANGANAN UPLOAD FOTO PROFIL
        $config['upload_path']   = './assets/images/profile/'; // Ganti dengan path folder Anda
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048; // Max 2MB
        $config['file_name']     = 'profil_' . $id_siswa . '_' . time();

        $this->upload->initialize($config);

        if (!empty($_FILES['foto_profil']['name'])) {
            if ($this->upload->do_upload('foto_profil')) {
                $upload_data = $this->upload->data();
                $data_update['foto_profil'] = $upload_data['file_name'];
                
                // Hapus foto lama jika bukan 'default.png'
                $siswa_lama = $this->Siswa_model->get_siswa_by_id($id_siswa);
                if ($siswa_lama->foto_profil && $siswa_lama->foto_profil != 'default.png') {
                    $file_path = $config['upload_path'] . $siswa_lama->foto_profil;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            } else {
                // Gagal upload, tampilkan error dan kembali ke halaman profil
                $this->session->set_flashdata('error', 'Gagal mengunggah foto: ' . $this->upload->display_errors('', ''));
                redirect('siswa/profil');
                return;
            }
        }

        // 2. PENANGANAN PASSWORD
        if (!empty($new_password)) {
            // CATATAN: Jika Anda menggunakan enkripsi (misal: MD5 atau Password Hash), gunakan di sini
            $data_update['password'] = $new_password; 
        }

        // 3. PROSES UPDATE DATABASE
        if ($this->Siswa_model->update_siswa($id_siswa, $data_update)) {
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
            
            // Perbarui data sesi (Nama dan Foto)
            if (isset($data_update['nama_lengkap'])) {
                 $this->session->set_userdata('nama_user', $data_update['nama_lengkap']);
            }
            if (isset($data_update['foto_profil'])) {
                 $this->session->set_userdata('foto_profil', $data_update['foto_profil']);
            }
            
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil. Data tidak berubah atau terjadi error database.');
        }

        redirect('siswa/profil');
    }
}