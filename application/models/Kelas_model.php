<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

    // Nama tabel di database
    private $table = 'kelas';
    
    // ===========================================
    // READ OPERATIONS
    // ===========================================

    /**
     * Mengambil semua data kelas.
     *
     * @return array
     */
    public function get_all_kelas() {
        // Asumsi kolom kelas memiliki nama_kelas dan jurusan
        $this->db->order_by('nama_kelas', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Mengambil data kelas berdasarkan ID unik (Primary Key).
     *
     * @param int $id_kelas
     * @return object|null
     */
    public function get_kelas_by_id($id_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->get($this->table)->row();
    }
    
    /**
     * Mengambil data kelas berdasarkan Nama Kelas dan Jurusan untuk validasi.
     *
     * @param string $nama_kelas
     * @param string $jurusan
     * @param int $exclude_id (opsional, untuk mode edit)
     * @return object|null
     */
    public function get_kelas_by_name_and_jurusan($nama_kelas, $jurusan, $exclude_id = NULL) {
        $this->db->where('nama_kelas', $nama_kelas);
        $this->db->where('jurusan', $jurusan);
        if ($exclude_id) {
            $this->db->where('id_kelas !=', $exclude_id);
        }
        return $this->db->get($this->table)->row();
    }

    // ===========================================
    // CREATE OPERATION
    // ===========================================

    /**
     * Menambahkan data kelas baru ke database.
     *
     * @param array $data_kelas
     * @return bool
     */
    public function add_kelas($data_kelas) {
        return $this->db->insert($this->table, $data_kelas);
    }

    // ===========================================
    // UPDATE OPERATION
    // ===========================================

    /**
     * Memperbarui data kelas berdasarkan ID.
     *
     * @param int $id_kelas
     * @param array $data_kelas
     * @return bool
     */
    public function update_kelas($id_kelas, $data_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->update($this->table, $data_kelas);
    }

    // ===========================================
    // DELETE OPERATION
    // ===========================================

    /**
     * Menghapus data kelas berdasarkan ID.
     *
     * @param int $id_kelas
     * @return bool
     */
    public function delete_kelas($id_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->delete($this->table);
    }

    // ===========================================
    // HELPER & COUNTING
    // ===========================================

    /**
     * Menghitung total jumlah kelas.
     *
     * @return int
     */
    public function count_all_kelas() {
        return $this->db->count_all($this->table);
    }

    public function get_all() {
        // Mengurutkan berdasarkan nama_kelas dan jurusan (misalnya: X TKJ, XI TKJ, XII TKJ)
        $this->db->order_by('nama_kelas', 'ASC'); 
        $this->db->order_by('jurusan', 'ASC');
        return $this->db->get($this->table)->result();
    }
}