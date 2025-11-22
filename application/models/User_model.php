<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ===============================================
    // FUNGSI UNTUK AUTENTIKASI (AUTH.php)
    // ===============================================

    /**
     * Mengambil data pengguna berdasarkan username untuk proses login.
     * @param string $username
     * @return object|null
     */
    public function get_user_by_username($username)
    {
        return $this->db->get_where($this->table, array('username' => $username))->row();
    }

    /**
     * Mengambil data pengguna berdasarkan ID.
     * @param int $id
     * @return object|null
     */
    public function get_user_by_id($id)
    {
        return $this->db->get_where($this->table, array('id_user' => $id))->row();
    }

    // ===============================================
    // FUNGSI UNTUK CRUD ADMIN (ADMIN.php)
    // ===============================================

    /**
     * Mengambil semua data pengguna.
     * @return array
     */
    public function get_all_users()
    {
        return $this->db->get($this->table)->result();
    }

    /**
     * Menambahkan pengguna baru ke database.
     * @param array $data Data pengguna yang akan disimpan
     * @return bool
     */
    public function add_user($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Memperbarui data pengguna.
     * Digunakan oleh Admin (CRUD User) dan Guru/Admin (Update Profil).
     * @param int $id ID pengguna yang akan diperbarui
     * @param array $data Data baru
     * @return bool
     */
    public function update_user($id, $data)
    {
        $this->db->where('id_user', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Menghapus pengguna.
     * @param int $id ID pengguna yang akan dihapus
     * @return bool
     */
    public function delete_user($id)
    {
        $this->db->where('id_user', $id);
        return $this->db->delete($this->table);
    }

    public function count_all_users() {
        return $this->db->count_all('users');
    }

    public function get_all_tahun_ajaran() {
    // ASUMSI: Nama tabel adalah 'tahun_ajaran'
    $this->db->select('*');
    $this->db->from('tahun_ajaran');
    $this->db->order_by('tahun_ajaran', 'DESC'); // Urutkan dari yang terbaru
    return $this->db->get()->result();
}

public function get_profil_sekolah() {
    // ASUMSI: Nama tabel profil sekolah adalah 'profil_sekolah'
    return $this->db->get('profil_sekolah')->row();
}

}