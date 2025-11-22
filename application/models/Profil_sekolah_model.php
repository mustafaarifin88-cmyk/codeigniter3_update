<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_sekolah_model extends CI_Model {

    protected $table = 'profil_sekolah'; // Asumsikan nama tabel adalah 'profil_sekolah'
    protected $primaryKey = 'id_profil'; // Asumsikan primary key adalah 'id_profil'

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ========================================================
    // GET DATA PROFIL SEKOLAH
    // ========================================================

    /**
     * Mengambil satu baris data profil sekolah.
     * Karena data profil sekolah biasanya tunggal, kita ambil yang pertama (ID 1).
     * @return object|null
     */
    public function get_profil() {
        // Coba ambil baris pertama
        return $this->db->get($this->table, 1)->row();
    }
    
    // ========================================================
    // UPDATE DATA PROFIL SEKOLAH
    // ========================================================

    /**
     * Memperbarui data profil sekolah berdasarkan ID.
     * Jika ID tidak ada, sistem akan mencoba INSERT (atau Anda bisa memastikan ID 1 selalu ada).
     * @param int $id ID baris yang akan diupdate (biasanya 1).
     * @param array $data Data yang akan diperbarui.
     * @return bool
     */
    public function update_profil($id, $data) {
        if ($this->get_profil()) {
            $this->db->where($this->primaryKey, $id);
            return $this->db->update($this->table, $data);
        } else {
            return $this->db->insert($this->table, $data);
        }
    }
    
    // ========================================================
    // INITIAL INSERT (Opsional: untuk memastikan ada data awal)
    // ========================================================
    
    /**
     * Menyediakan fungsi untuk inisiasi data profil jika tabel kosong.
     * Ini bisa dipanggil di Controller Admin saat pertama kali setup.
     */
    public function initialize_profil() {
        if ($this->db->count_all($this->table) == 0) {
            $initial_data = [
                'nama_sekolah' => 'Nama Sekolah Anda',
                'alamat_sekolah' => 'Jl. Contoh No. 1, Kota',
                'logo_sekolah' => 'default_logo.png'
            ];
            $this->db->insert($this->table, $initial_data);
        }
    }
}