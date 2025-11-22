<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tahun_ajaran_model extends CI_Model {

    // Nama tabel di database
    private $table = 'tahun_ajaran';
    
    // ===========================================
    // READ OPERATIONS
    // ===========================================

    /**
     * Mengambil semua data tahun ajaran.
     *
     * @return array
     */
    public function get_all_ta() {
        $this->db->order_by('id_ta', 'DESC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Mengambil data tahun ajaran berdasarkan ID unik (Primary Key).
     *
     * @param int $id_ta
     * @return object|null
     */
    public function get_ta_by_id($id_ta) {
        $this->db->where('id_ta', $id_ta);
        return $this->db->get($this->table)->row();
    }

    /**
     * Mengambil tahun ajaran aktif (jika ada kolom 'status' di tabel).
     * Jika tidak ada kolom status, fungsi ini dapat diabaikan atau disesuaikan.
     *
     * @return object|null
     */
    public function get_active_ta() {
        // Asumsi ada kolom 'status' (misalnya, 1 = aktif)
        // Jika tidak ada kolom status, hapus fungsi ini
        // $this->db->where('status', 1);
        // return $this->db->get($this->table)->row();
        return null; 
    }

    // ===========================================
    // CREATE OPERATION
    // ===========================================

    /**
     * Menambahkan data tahun ajaran baru ke database.
     *
     * @param array $data_ta
     * @return bool
     */
    public function add_ta($data_ta) {
        return $this->db->insert($this->table, $data_ta);
    }

    // ===========================================
    // UPDATE OPERATION
    // ===========================================

    /**
     * Memperbarui data tahun ajaran berdasarkan ID.
     *
     * @param int $id_ta
     * @param array $data_ta
     * @return bool
     */
    public function update_ta($id_ta, $data_ta) {
        $this->db->where('id_ta', $id_ta);
        return $this->db->update($this->table, $data_ta);
    }

    // ===========================================
    // DELETE OPERATION
    // ===========================================

    /**
     * Menghapus data tahun ajaran berdasarkan ID.
     *
     * @param int $id_ta
     * @return bool
     */
    public function delete_ta($id_ta) {
        $this->db->where('id_ta', $id_ta);
        return $this->db->delete($this->table);
    }

    // ===========================================
    // HELPER & COUNTING
    // ===========================================

    /**
     * Menghitung total jumlah tahun ajaran.
     *
     * @return int
     */
    public function count_all_ta() {
        return $this->db->count_all($this->table);
    }
}