<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('User_model', 'Siswa_model'));
        $this->load->library('session');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect($this->session->userdata('level') . '/dashboard');
        }
        $this->load->view('auth/login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // 1. Coba Login sebagai ADMIN atau PETUGAS (Tabel users)
        $user = $this->User_model->get_user_by_username($username);

        // TANPA HASHING: Membandingkan password teks biasa
        if ($user && ($password == $user->password)) { 
            // Login Admin/Petugas berhasil
            $session_data = array(
                'id_user'     => $user->id_user,
                'nama_user'   => $user->nama_user,
                'username'    => $user->username,
                'level'       => $user->level,
                'foto_profil' => $user->foto_profil,
                'logged_in'   => TRUE
            );
            $this->session->set_userdata($session_data);
            redirect($user->level . '/dashboard');
            return;
        }

        // 2. Jika gagal, Coba Login sebagai SISWA (Tabel siswa)
        $siswa = $this->Siswa_model->get_siswa_by_username($username);

        // TANPA HASHING: Membandingkan password teks biasa
        if ($siswa && ($password == $siswa->password)) { 
            // Login Siswa berhasil
            $session_data = array(
                'id_user'     => $siswa->id_siswa, 
                'nama_user'   => $siswa->nama_lengkap,
                'username'    => $siswa->username,
                'level'       => 'siswa',
                'foto_profil' => $siswa->foto_profil,
                'logged_in'   => TRUE
            );
            $this->session->set_userdata($session_data);
            redirect('siswa/dashboard');
            return;
        }

        // 3. Login Gagal Total
        $this->session->set_flashdata('error', 'Username atau Password salah.');
        redirect('auth');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}