<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_model extends CI_Model {

    // Nama tabel di database
    private $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    

    public function get_all_siswa() {
        $this->db->select('s.*, k.nama_kelas, k.jurusan, ta.tahun_ajaran, ta.jumlah_pembayaran');
        $this->db->from($this->table . ' s');
        $this->db->join('kelas k', 's.id_kelas = k.id_kelas', 'left');
        $this->db->join('tahun_ajaran ta', 's.id_ta = ta.id_ta', 'left');
        $this->db->order_by('s.id_siswa', 'DESC');
        return $this->db->get()->result();
    }

    public function get_siswa_by_id($id_siswa) {
        $this->db->select('s.*, k.nama_kelas, k.jurusan, ta.tahun_ajaran');
        $this->db->from($this->table . ' s');
        $this->db->join('kelas k', 's.id_kelas = k.id_kelas', 'left');
        $this->db->join('tahun_ajaran ta', 's.id_ta = ta.id_ta', 'left');
        $this->db->where('s.id_siswa', $id_siswa);
        return $this->db->get()->row();
    }

    public function get_siswa_by_username($username) {
        $this->db->where('username', $username);
        return $this->db->get($this->table)->row();
    }
    
    public function get_siswa_by_nisn($nisn) {
        $this->db->where('nisn', $nisn);
        return $this->db->get($this->table)->row();
    }

    // ===========================================
    // CREATE OPERATION
    // ===========================================

    public function add_siswa($data_siswa) {
        return $this->db->insert($this->table, $data_siswa);
    }

    // ===========================================
    // UPDATE OPERATION
    // ===========================================

    public function update_siswa($id_siswa, $data_siswa) {
        $this->db->where('id_siswa', $id_siswa);
        return $this->db->update($this->table, $data_siswa);
    }

    // ===========================================
    // DELETE OPERATION
    // ===========================================

    public function delete_siswa($id_siswa) {
        $this->db->where('id_siswa', $id_siswa);
        return $this->db->delete($this->table);
    }

    // ===========================================
    // HELPER & COUNTING
    // ===========================================

    public function count_all_siswa() {
        return $this->db->count_all($this->table);
    }

    public function count_siswa_by_kelas($id_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->count_all_results('siswa');
    }

    public function count_siswa_by_ta($id_ta) {
        $this->db->where('id_ta', $id_ta);
        return $this->db->count_all_results('siswa');
    }

    // ========================================================
    // MODIFIKASI UNTUK FITUR PEMBAYARAN SPP 💳
    // ========================================================

    public function get_siswa_detail_by_nisn($nisn) {
        // KOMENTAR DIHILANGKAN DARI STRING SELECT
        $this->db->select('
            s.id_siswa, s.nisn, s.nama_lengkap,
            k.nama_kelas, k.jurusan,
            t.id_ta, 
            t.tahun_ajaran, 
            t.jumlah_pembayaran, 
            SUBSTRING_INDEX(t.tahun_ajaran, "/", 1) as tahun_awal,
            SUBSTRING_INDEX(t.tahun_ajaran, "/", -1) as tahun_akhir
        ');
        $this->db->from($this->table . ' s');
        $this->db->join('kelas k', 's.id_kelas = k.id_kelas', 'left');
        $this->db->join('tahun_ajaran t', 's.id_ta = t.id_ta', 'left');
        $this->db->where('s.nisn', $nisn);
        
        return $this->db->get()->row();
    }

    public function get_siswa_detail_by_id($id_siswa) {
        // KOMENTAR DIHILANGKAN DARI STRING SELECT & QUERY LENGKAP DIPERBAIKI
        $this->db->select('
            s.id_siswa, s.nisn, s.nama_lengkap, s.username, s.password, s.foto_profil,
            k.nama_kelas, k.jurusan,
            t.id_ta, 
            t.tahun_ajaran, 
            t.jumlah_pembayaran, 
            SUBSTRING_INDEX(t.tahun_ajaran, "/", 1) as tahun_awal,
            SUBSTRING_INDEX(t.tahun_ajaran, "/", -1) as tahun_akhir
        ');
        $this->db->from($this->table . ' s');
        $this->db->join('kelas k', 's.id_kelas = k.id_kelas', 'left');
        $this->db->join('tahun_ajaran t', 's.id_ta = t.id_ta', 'left');
        $this->db->where('s.id_siswa', $id_siswa); // WHERE DARI ID
        
        return $this->db->get()->row();
    }

    // ========================================================
    // FUNGSI LAINNYA
    // ========================================================
    
    public function get_total_siswa() {
        return $this->db->count_all($this->table);
    }

    public function is_nisn_unique($nisn, $id = null) {
        $this->db->where('nisn', $nisn);
        if ($id) {
            $this->db->where($this->primaryKey . ' !=', $id);
        }
        return $this->db->get($this->table)->num_rows() == 0;
    }

    public function get_all_kelas() {
        // Mengambil semua data kelas untuk dropdown
        return $this->db->get('kelas')->result();
    }

    public function get_all_tahun_ajaran() {
        // Mengambil semua data tahun ajaran untuk dropdown
        $this->db->order_by('id_ta', 'DESC');
        return $this->db->get('tahun_ajaran')->result();
    }

    public function get_siswa_by_kelas($id_kelas = NULL) {
    $this->db->select('s.id_siswa, s.nisn, s.nama_lengkap, k.nama_kelas, k.jurusan, ta.tahun_ajaran');
    $this->db->from('siswa s');
    $this->db->join('kelas k', 'k.id_kelas = s.id_kelas', 'left');
    $this->db->join('tahun_ajaran ta', 'ta.id_ta = s.id_ta', 'left');

    if ($id_kelas !== NULL) {
        $this->db->where('s.id_kelas', $id_kelas);
    }
    
    $this->db->order_by('k.nama_kelas', 'ASC');
    $this->db->order_by('s.nama_lengkap', 'ASC');
    
    return $this->db->get()->result();
}

/**
 * Melakukan update massal (batch update) pada kolom id_kelas siswa.
 * @param array $data_batch Array data update [['id_siswa' => x, 'id_kelas' => y], ...]
 * @return int Jumlah baris yang berhasil diupdate
 */
public function update_kelas_batch($data_batch) {
    // Memastikan $data_batch adalah array yang tidak kosong
    if (empty($data_batch)) {
        return 0;
    }
    
    // Perintah untuk melakukan update massal pada kolom id_kelas berdasarkan id_siswa
    $this->db->update_batch('siswa', $data_batch, 'id_siswa');
    
    return $this->db->affected_rows();
}
}