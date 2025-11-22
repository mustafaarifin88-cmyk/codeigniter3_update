<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat Model yang diperlukan
        $this->load->model(array('User_model', 'Tahun_ajaran_model', 'Kelas_model', 'Siswa_model', 'Profil_sekolah_model', 'Spp_model')); 
        $this->load->helper(array('url', 'form', 'file'));
        $this->load->library(array('session', 'form_validation', 'upload'));

        // Cek Akses Kontrol: Pastikan hanya Admin yang bisa masuk
        if ($this->session->userdata('level') != 'admin' || !$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses sebagai Administrator.');
            redirect('auth');
        }
    }

    // ===============================================
    // 1. DASHBOARD
    // ===============================================

    public function dashboard() {
        $data['title'] = 'Dashboard Administrator';
        // Mengambil total data untuk statistik dashboard
        $data['total_users'] = $this->User_model->count_all_users(); 
        $data['total_siswa'] = $this->Siswa_model->count_all_siswa(); 
        $data['total_kelas'] = $this->Kelas_model->count_all_kelas(); 
        $data['total_ta']    = $this->Tahun_ajaran_model->count_all_ta(); 

        $this->load->view('templates/header', $data);
        $this->load->view('admin/dashboard_view', $data);
        $this->load->view('templates/footer', $data); 
    }

    // ===============================================
    // 2. CRUD USER (Admin & Petugas)
    // ===============================================

    public function users() {
        $data['title'] = 'Manajemen Pengguna';
        $data['users'] = $this->User_model->get_all_users(); 

        $this->load->view('templates/header', $data);
        $this->load->view('admin/user_crud_view', $data);
        $this->load->view('templates/footer', $data); 
    }
    
    public function add_user() {
        $data['title'] = 'Tambah Pengguna Baru';
        
        $this->form_validation->set_rules('nama_user', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('level', 'Level', 'required|in_list[admin,petugas]'); 

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $data['user'] = NULL; 
            $this->load->view('admin/user_form_view', $data);
            $this->load->view('templates/footer', $data);
        } else {
            $data_user = array(
                'nama_user' => $this->input->post('nama_user'),
                'username'  => $this->input->post('username'),
                // TANPA HASHING
                'password'  => $this->input->post('password'), 
                'level'     => $this->input->post('level'), 
                'foto_profil' => 'default.png'
            );

            $this->User_model->add_user($data_user);
            $this->session->set_flashdata('success', 'Pengguna baru berhasil ditambahkan.');
            redirect('admin/users');
        }
    }

    public function edit_user($id) {
        $data['title'] = 'Edit Pengguna';
        $data['user'] = $this->User_model->get_user_by_id($id);

        if (!$data['user']) {
            $this->session->set_flashdata('error', 'Pengguna tidak ditemukan.');
            redirect('admin/users');
        }

        $this->form_validation->set_rules('nama_user', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('level', 'Level', 'required|in_list[admin,petugas]');

        $original_username = $data['user']->username;
        if ($this->input->post('username') != $original_username) {
            $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        } else {
            $this->form_validation->set_rules('username', 'Username', 'required');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/user_form_view', $data);
            $this->load->view('templates/footer', $data);
        } else {
            $level_input = $this->input->post('level'); 

            $data_update = array(
                'nama_user' => $this->input->post('nama_user'),
                'username'  => $this->input->post('username'),
                'level'     => $level_input
            );
            
            if (!empty($this->input->post('password'))) {
                $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
                if ($this->form_validation->run() === FALSE) {
                    $this->load->view('templates/header', $data);
                    $this->load->view('admin/user_form_view', $data);
                    $this->load->view('templates/footer', $data);
                    return;
                }
                // TANPA HASHING
                $data_update['password'] = $this->input->post('password'); 
            }

            $this->User_model->update_user($id, $data_update);

            if ($id == $this->session->userdata('id_user')) {
                $new_session_data = array(
                    'nama_user' => $data_update['nama_user'],
                    'username'  => $data_update['username'], 
                    'level'     => $level_input,
                );
                $this->session->set_userdata($new_session_data);
            }

            $this->session->set_flashdata('success', 'Pengguna berhasil diperbarui.');
            redirect('admin/users');
        }
    }

    public function delete_user($id) {
        $user = $this->User_model->get_user_by_id($id);
        
        if ($user) {
            // Hapus foto profil dari server jika ada
            if ($user->foto_profil != 'default.png') {
                $file_path = './assets/images/profile/' . $user->foto_profil;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            
            $this->User_model->delete_user($id);
            $this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Pengguna tidak ditemukan.');
        }
        redirect('admin/users');
    }

    // ===============================================
// 3. CRUD TAHUN AJARAN
// ===============================================

public function tahun_ajaran() {
    $data['title'] = 'Manajemen Tahun Ajaran';
    // Mengambil semua data TA dari model
    $data['ta'] = $this->Tahun_ajaran_model->get_all_ta(); 

    $this->load->view('templates/header', $data);
    $this->load->view('admin/tahun_ajaran_crud_view', $data);
    $this->load->view('templates/footer', $data); 
}

public function add_ta() {
    $data['title'] = 'Tambah Tahun Ajaran Baru';
    
    // Aturan Validasi
    $this->form_validation->set_rules('tahun_ajaran', 'Tahun Ajaran', 'required|is_unique[tahun_ajaran.tahun_ajaran]');
    $this->form_validation->set_rules('jumlah_pembayaran', 'Jumlah Pembayaran', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $data['ta_data'] = NULL; // Untuk view form
        // Anda perlu membuat view 'admin/tahun_ajaran_form_view.php'
        $this->load->view('admin/tahun_ajaran_form_view', $data);
        $this->load->view('templates/footer', $data);
    } else {
        $data_ta = array(
            'tahun_ajaran'        => $this->input->post('tahun_ajaran'),
            // Jumlah Pembayaran per bulan/periode
            'jumlah_pembayaran'   => $this->input->post('jumlah_pembayaran'), 
        );

        $this->Tahun_ajaran_model->add_ta($data_ta);
        $this->session->set_flashdata('success', 'Tahun Ajaran berhasil ditambahkan.');
        redirect('admin/tahun_ajaran');
    }
}

public function edit_ta($id) {
    $data['title'] = 'Edit Tahun Ajaran';
    $data['ta_data'] = $this->Tahun_ajaran_model->get_ta_by_id($id);

    if (!$data['ta_data']) {
        $this->session->set_flashdata('error', 'Data Tahun Ajaran tidak ditemukan.');
        redirect('admin/tahun_ajaran');
    }

    // Aturan Validasi
    $original_ta = $data['ta_data']->tahun_ajaran;
    if ($this->input->post('tahun_ajaran') != $original_ta) {
        $this->form_validation->set_rules('tahun_ajaran', 'Tahun Ajaran', 'required|is_unique[tahun_ajaran.tahun_ajaran]');
    } else {
        $this->form_validation->set_rules('tahun_ajaran', 'Tahun Ajaran', 'required');
    }
    $this->form_validation->set_rules('jumlah_pembayaran', 'Jumlah Pembayaran', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        // View yang sama digunakan untuk edit dan tambah
        $this->load->view('admin/tahun_ajaran_form_view', $data); 
        $this->load->view('templates/footer', $data);
    } else {
        $data_update = array(
            'tahun_ajaran'      => $this->input->post('tahun_ajaran'),
            'jumlah_pembayaran' => $this->input->post('jumlah_pembayaran'),
        );
        
        $this->Tahun_ajaran_model->update_ta($id, $data_update);
        $this->session->set_flashdata('success', 'Tahun Ajaran berhasil diperbarui.');
        redirect('admin/tahun_ajaran');
    }
}

public function delete_ta($id) {
    // 1. Cek apakah ada siswa yang masih terikat dengan TA ini
    $siswa_count = $this->Siswa_model->count_siswa_by_ta($id); 

    if ($siswa_count > 0) {
        $this->session->set_flashdata('error', 'Tahun Ajaran tidak dapat dihapus karena masih digunakan oleh **' . $siswa_count . ' siswa**.');
    } else {
        $ta = $this->Tahun_ajaran_model->get_ta_by_id($id);
        
        if ($ta) {
            $this->Tahun_ajaran_model->delete_ta($id);
            $this->session->set_flashdata('success', 'Tahun Ajaran berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Tahun Ajaran tidak ditemukan.');
        }
    }
    redirect('admin/tahun_ajaran');
}

    // ===============================================
// 4. CRUD KELAS
// ===============================================

public function kelas() {
    $data['title'] = 'Manajemen Kelas';
    // Mengambil semua data Kelas dari model
    $data['kelas'] = $this->Kelas_model->get_all_kelas(); 

    $this->load->view('templates/header', $data);
    // Anda perlu membuat view 'admin/kelas_crud_view.php'
    $this->load->view('admin/kelas_crud_view', $data);
    $this->load->view('templates/footer', $data); 
}

public function add_kelas() {
    $data['title'] = 'Tambah Kelas Baru';
    
    // Aturan Validasi: Memastikan kombinasi nama_kelas dan jurusan unik
    $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required|callback_kelas_check');
    $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $data['kelas_data'] = NULL; // Untuk view form
        // Anda perlu membuat view 'admin/kelas_form_view.php'
        $this->load->view('admin/kelas_form_view', $data);
        $this->load->view('templates/footer', $data);
    } else {
        $data_kelas = array(
            'nama_kelas' => $this->input->post('nama_kelas'),
            'jurusan'    => $this->input->post('jurusan'),
        );

        $this->Kelas_model->add_kelas($data_kelas);
        $this->session->set_flashdata('success', 'Kelas berhasil ditambahkan.');
        redirect('admin/kelas');
    }
}

public function edit_kelas($id) {
    $data['title'] = 'Edit Kelas';
    $data['kelas_data'] = $this->Kelas_model->get_kelas_by_id($id);

    if (!$data['kelas_data']) {
        $this->session->set_flashdata('error', 'Data Kelas tidak ditemukan.');
        redirect('admin/kelas');
    }

    // Aturan Validasi
    $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required|callback_kelas_check['.$id.']');
    $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $this->load->view('admin/kelas_form_view', $data); 
        $this->load->view('templates/footer', $data);
    } else {
        $data_update = array(
            'nama_kelas' => $this->input->post('nama_kelas'),
            'jurusan'    => $this->input->post('jurusan'),
        );
        
        $this->Kelas_model->update_kelas($id, $data_update);
        $this->session->set_flashdata('success', 'Kelas berhasil diperbarui.');
        redirect('admin/kelas');
    }
}

public function delete_kelas($id) {
    // 1. Cek apakah ada siswa yang masih terikat dengan kelas ini
    $siswa_count = $this->Siswa_model->count_siswa_by_kelas($id); 

    if ($siswa_count > 0) {
        $this->session->set_flashdata('error', 'Kelas tidak dapat dihapus karena masih digunakan oleh **' . $siswa_count . ' siswa**.');
    } else {
        $kelas = $this->Kelas_model->get_kelas_by_id($id);
        
        if ($kelas) {
            $this->Kelas_model->delete_kelas($id);
            $this->session->set_flashdata('success', 'Kelas berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Kelas tidak ditemukan.');
        }
    }
    redirect('admin/kelas');
}

// ===============================================
// CALLBACK VALIDASI KELAS
// ===============================================

/**
 * Custom callback validation untuk memastikan kombinasi Nama Kelas dan Jurusan unik
 *
 * @param string $nama_kelas
 * @param int $id_kelas (untuk mode edit, opsional)
 * @return bool
 */
public function kelas_check($nama_kelas, $id_kelas = NULL) {
    $jurusan = $this->input->post('jurusan');
    
    // Cek di model
    $kelas_exist = $this->Kelas_model->get_kelas_by_name_and_jurusan($nama_kelas, $jurusan, $id_kelas);

    if ($kelas_exist) {
        $this->form_validation->set_message('kelas_check', 'Kombinasi Nama Kelas dan Jurusan ({field} & Jurusan) sudah ada.');
        return FALSE;
    }
    return TRUE;
}

    // ===============================================
// 5. CRUD SISWA
// ===============================================

public function siswa() {
    $data['title'] = 'Manajemen Siswa';
    // Mengambil semua data Siswa (dengan JOIN Kelas dan TA)
    $data['siswa'] = $this->Siswa_model->get_all_siswa(); 

    $this->load->view('templates/header', $data);
    // Anda perlu membuat view 'admin/siswa_crud_view.php'
    $this->load->view('admin/siswa_crud_view', $data);
    $this->load->view('templates/footer', $data); 
}

public function add_siswa() {
    $data['title'] = 'Tambah Siswa Baru';
    // Ambil data Kelas dan TA untuk dropdown form
    $data['kelas_list'] = $this->Kelas_model->get_all_kelas();
    $data['ta_list'] = $this->Tahun_ajaran_model->get_all_ta();
    
    // Aturan Validasi
    $this->form_validation->set_rules('nisn', 'NISN', 'required|numeric|is_unique[siswa.nisn]');
    $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
    $this->form_validation->set_rules('username', 'Username Siswa', 'required|is_unique[siswa.username]');
    $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
    $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
    $this->form_validation->set_rules('id_ta', 'Tahun Ajaran', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $data['siswa_data'] = NULL; // Untuk view form
        // Anda perlu membuat view 'admin/siswa_form_view.php'
        $this->load->view('admin/siswa_form_view', $data);
        $this->load->view('templates/footer', $data);
    } else {
        $data_siswa = array(
            'nisn'          => $this->input->post('nisn'),
            'nama_lengkap'  => $this->input->post('nama_lengkap'),
            'username'      => $this->input->post('username'),
            // TANPA HASHING
            'password'      => $this->input->post('password'), 
            'id_kelas'      => $this->input->post('id_kelas'),
            'id_ta'         => $this->input->post('id_ta'),
            'foto_profil'   => 'default.png'
        );

        $this->Siswa_model->add_siswa($data_siswa);
        $this->session->set_flashdata('success', 'Data Siswa berhasil ditambahkan.');
        redirect('admin/siswa');
    }
}

public function edit_siswa($id) {
    $data['title'] = 'Edit Siswa';
    $data['siswa_data'] = $this->Siswa_model->get_siswa_by_id($id);
    // Ambil data Kelas dan TA untuk dropdown form
    $data['kelas_list'] = $this->Kelas_model->get_all_kelas();
    $data['ta_list'] = $this->Tahun_ajaran_model->get_all_ta();

    if (!$data['siswa_data']) {
        $this->session->set_flashdata('error', 'Data Siswa tidak ditemukan.');
        redirect('admin/siswa');
    }

    // Aturan Validasi
    $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
    $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
    $this->form_validation->set_rules('id_ta', 'Tahun Ajaran', 'required');

    // Cek Unique (NISN dan Username)
    $original_nisn = $data['siswa_data']->nisn;
    if ($this->input->post('nisn') != $original_nisn) {
        $this->form_validation->set_rules('nisn', 'NISN', 'required|numeric|is_unique[siswa.nisn]');
    } else {
        $this->form_validation->set_rules('nisn', 'NISN', 'required|numeric');
    }

    $original_username = $data['siswa_data']->username;
    if ($this->input->post('username') != $original_username) {
        $this->form_validation->set_rules('username', 'Username Siswa', 'required|is_unique[siswa.username]');
    } else {
        $this->form_validation->set_rules('username', 'Username Siswa', 'required');
    }

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $this->load->view('admin/siswa_form_view', $data); 
        $this->load->view('templates/footer', $data);
    } else {
        $data_update = array(
            'nisn'          => $this->input->post('nisn'),
            'nama_lengkap'  => $this->input->post('nama_lengkap'),
            'username'      => $this->input->post('username'),
            'id_kelas'      => $this->input->post('id_kelas'),
            'id_ta'         => $this->input->post('id_ta'),
        );
        
        // Cek jika password diisi (artinya ingin diganti)
        if (!empty($this->input->post('password'))) {
            $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
            if ($this->form_validation->run() === FALSE) {
                // Jika validasi password gagal (misalnya kurang dari 6 karakter), kembalikan ke form
                $this->load->view('templates/header', $data);
                $this->load->view('admin/siswa_form_view', $data);
                $this->load->view('templates/footer', $data);
                return;
            }
            // TANPA HASHING
            $data_update['password'] = $this->input->post('password'); 
        }

        $this->Siswa_model->update_siswa($id, $data_update);
        $this->session->set_flashdata('success', 'Data Siswa berhasil diperbarui.');
        redirect('admin/siswa');
    }
}

public function delete_siswa($id) {
    $siswa = $this->Siswa_model->get_siswa_by_id($id);
    
    if ($siswa) {
        // Hapus foto profil dari server
        if ($siswa->foto_profil != 'default.png') {
            $file_path = './assets/images/profile/' . $siswa->foto_profil;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // CATATAN: Jika nanti ada Pembayaran_model, panggil method:
        // $this->Pembayaran_model->delete_by_siswa($siswa->nisn); 
        // Baris ini akan ditambahkan saat Anda siap mengimplementasikan pembayaran.

        $this->Siswa_model->delete_siswa($id);
        $this->session->set_flashdata('success', 'Data Siswa berhasil dihapus.');
    } else {
        $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
    }
    redirect('admin/siswa');
}

// ===============================================
    // 3. MANAJEMEN PROFIL SEKOLAH (BARU)
    // ===============================================

    /**
     * Menampilkan form untuk mengedit profil sekolah.
     */
    public function profil_sekolah() {
        $data['title'] = 'Pengaturan Profil Sekolah';
        // Mengambil hanya satu baris data profil sekolah
        $data['profil'] = $this->Profil_sekolah_model->get_profil(); 

        $this->load->view('templates/header', $data);
        $this->load->view('admin/profil_sekolah_form_view', $data); 
        $this->load->view('templates/footer');
    }

    /**
     * Memproses data form untuk update profil sekolah.
     */
    public function update_profil_sekolah() {
        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
        $this->form_validation->set_rules('kota_sekolah', 'kota_sekolah', 'required');
        $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->profil_sekolah();
            return;
        }

        $id = $this->input->post('id_profil'); // ID Profil harus ada di form hidden input
        $data_update = [
            'nama_sekolah' => $this->input->post('nama_sekolah'),
            'kota_sekolah'   => $this->input->post('kota_sekolah'),
            'alamat_sekolah' => $this->input->post('alamat_sekolah')
        ];
        
        // Logika Upload Logo
        if ($_FILES['logo_sekolah']['name']) {
            $upload_config['upload_path']   = './assets/images/logo/';
            $upload_config['allowed_types'] = 'gif|jpg|png|jpeg';
            $upload_config['max_size']      = 2048; // 2MB
            $upload_config['file_name']     = 'logo-sekolah'; // Nama file tetap, akan overwrite

            $this->upload->initialize($upload_config);

            if ($this->upload->do_upload('logo_sekolah')) {
                $upload_data = $this->upload->data();
                $new_filename = $upload_data['file_name'];
                
                // Hapus logo lama
                $old_profil = $this->Profil_sekolah_model->get_profil();
                if ($old_profil && $old_profil->logo_sekolah && $old_profil->logo_sekolah != 'default_logo.png') {
                    $file_path = $upload_config['upload_path'] . $old_profil->logo_sekolah;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
                
                $data_update['logo_sekolah'] = $new_filename;
                $this->session->set_flashdata('success', 'Logo sekolah berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', 'Gagal upload logo: ' . $this->upload->display_errors('', ''));
                redirect('admin/profil_sekolah');
                return;
            }
        }

        if ($this->Profil_sekolah_model->update_profil($id, $data_update)) {
            $this->session->set_flashdata('success', 'Profil Sekolah berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui Profil Sekolah.');
        }
        redirect('admin/profil_sekolah');
    }


    // ===============================================
    // 6. UPDATE PROFIL ADMIN (Password & Foto)
    // ===============================================

    public function profile() {
        $id = $this->session->userdata('id_user');
        $data['title'] = 'Update Profil ' . strtoupper($this->session->userdata('level'));
        $data['user'] = $this->User_model->get_user_by_id($id);
    
        $this->form_validation->set_rules('password', 'Password Baru', 'min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'matches[password]');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/profile_update_view', $data); 
            $this->load->view('templates/footer', $data);
        } else {
            $data_update = [];
            
            // Update Password (TANPA HASHING)
            if (!empty($this->input->post('password'))) {
                $data_update['password'] = $this->input->post('password');
            }
            
            // Update Foto Profil
            $config['upload_path']   = './assets/images/profile/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = '2048'; // 2MB
            $config['file_name']     = 'profile_' . $id . '_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_profil')) {
                if ($data['user']->foto_profil != 'default.png' && file_exists('./assets/images/profile/' . $data['user']->foto_profil)) {
                    unlink('./assets/images/profile/' . $data['user']->foto_profil);
                }
                $upload_data = $this->upload->data();
                $data_update['foto_profil'] = $upload_data['file_name'];
                $this->session->set_userdata('foto_profil', $upload_data['file_name']); 
            }

            if (!empty($data_update)) {
                $this->User_model->update_user($id, $data_update);
                $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('warning', 'Tidak ada data yang diubah.');
            }
            
            redirect('admin/profile');
        }
    }

    public function laporan() {
        $data['title'] = 'Laporan Pembayaran SPP';
        
        // Ambil data Tahun Ajaran untuk filter dropdown
        // ASUMSI: Admin_model memiliki method untuk mengambil semua tahun ajaran
        $data['tahun_ajaran'] = $this->User_model->get_all_tahun_ajaran(); 

        // Pemuatan View disesuaikan dengan format yang Anda berikan (header, content, footer)
        $this->load->view('templates/header', $data);
        $this->load->view('admin/laporan/laporan_view', $data); // View form filter
        $this->load->view('templates/footer', $data);
    }

    /**
     * Memproses filter dan menampilkan Laporan Transaksi
     * Biasanya dipanggil via form action ke admin/admin/tampilkan_laporan
     */
    public function tampilkan_laporan() {
        $data['title'] = 'Hasil Laporan Transaksi SPP';
        
        // Ambil input filter dari POST
        $filter_jenis = $this->input->post('filter_jenis'); 
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $bulan = $this->input->post('bulan'); 
        $tahun_spp = $this->input->post('tahun_spp'); 
        $tahun_ajaran = $this->input->post('tahun_ajaran'); 
        
        $riwayat = [];
        $keterangan = "";

        // --- Logika Pemrosesan Filter ---
        if ($filter_jenis == 'tanggal' && $tgl_awal && $tgl_akhir) {
            $riwayat = $this->Spp_model->get_laporan_by_tanggal($tgl_awal, $tgl_akhir);
            $keterangan = "Periode Tanggal: " . date('d F Y', strtotime($tgl_awal)) . " s/d " . date('d F Y', strtotime($tgl_akhir));
        
        } else if ($filter_jenis == 'bulan' && $bulan && $tahun_spp) {
    
        // Pemanggilan Model sudah benar (menggunakan angka $bulan 1-12)
        $riwayat = $this->Spp_model->get_laporan_by_bulan($bulan, $tahun_spp);
    
        // KOREKSI: Menggunakan helper Model untuk mendapatkan nama bulan Indonesia
        $nama_bulan_indonesia = $this->Spp_model->get_indonesian_month($bulan);

        $keterangan = "Bulan: " . $nama_bulan_indonesia . " Tahun: " . $tahun_spp;

        } else if ($filter_jenis == 'ta' && $tahun_ajaran) {
            $riwayat = $this->Spp_model->get_laporan_by_tahun_ajaran($tahun_ajaran);
            $keterangan = "Tahun Ajaran: " . $tahun_ajaran;
        
        } else {
            $this->session->set_flashdata('warning', 'Pilih jenis filter dan isi kolom yang diperlukan.');
            redirect('admin/laporan');
        }

        $data['riwayat'] = $riwayat;
        $data['keterangan'] = $keterangan;
        
        // Pemuatan View disesuaikan dengan format Anda
        $this->load->view('templates/header', $data);
        $this->load->view('admin/laporan/hasil_laporan_view', $data); // View menampilkan hasil
        $this->load->view('templates/footer', $data);
    }

    public function cetak_laporan() {
    // Ambil parameter filter dari GET
    $filter_jenis = $this->input->get('filter_jenis');
    $tgl_awal = $this->input->get('tgl_awal');
    $tgl_akhir = $this->input->get('tgl_akhir');
    $bulan = $this->input->get('bulan');
    $tahun_spp = $this->input->get('tahun_spp');
    $tahun_ajaran = $this->input->get('tahun_ajaran');
    
    $riwayat = [];
    $keterangan = "";

    // Logika query sama seperti tampilkan_laporan()
    if ($filter_jenis == 'tanggal' && $tgl_awal && $tgl_akhir) {
        $riwayat = $this->Spp_model->get_laporan_by_tanggal($tgl_awal, $tgl_akhir);
        $keterangan = "Periode Tanggal: " . date('d F Y', strtotime($tgl_awal)) . " s/d " . date('d F Y', strtotime($tgl_akhir));
    
    } else if ($filter_jenis == 'bulan' && $bulan && $tahun_spp) {
    $riwayat = $this->Spp_model->get_laporan_by_bulan($bulan, $tahun_spp);
    
    // KOREKSI DI cetak_laporan(): Menggunakan helper Model untuk mendapatkan nama bulan Indonesia
    $nama_bulan_indonesia = $this->Spp_model->get_indonesian_month($bulan);

    $keterangan = "Bulan: " . $nama_bulan_indonesia . " Tahun: " . $tahun_spp;

    } else if ($filter_jenis == 'ta' && $tahun_ajaran) {
        // Method ini sudah kita pastikan ada di Spp_model
        $riwayat = $this->Spp_model->get_laporan_by_tahun_ajaran($tahun_ajaran);
        $keterangan = "Tahun Ajaran: " . $tahun_ajaran;
    
    } else {
        // Jika tidak ada filter yang valid, kembali ke halaman laporan
        $this->session->set_flashdata('warning', 'Filter laporan tidak valid atau kosong.');
        redirect('admin/laporan');
    }

    $data['profil_sekolah'] = $this->Profil_sekolah_model->get_profil(); 
    
    // Data petugas yang login (tetap diambil dari sesi)
    $data['nama_petugas_login'] = $this->session->userdata('nama_user'); 

    $data['riwayat'] = $riwayat;
    $data['keterangan'] = $keterangan;
    $data['title'] = 'Cetak Laporan Pembayaran';

    // Load view cetak khusus (tanpa header/footer/sidebar)
    $this->load->view('admin/laporan/cetak_laporan_view', $data);
}

public function naik_kelas() {
    $this->load->model('Siswa_model');
    $this->load->model('Kelas_model'); // Asumsi Anda punya model ini

    $data['title'] = 'Form Naik Kelas/Tinggal Kelas';
    // Ambil semua daftar kelas untuk dropdown tujuan
    $data['kelas_list'] = $this->Kelas_model->get_all(); 
    // Ambil semua siswa (tanpa filter kelas) untuk ditampilkan
    $data['siswa_list'] = $this->Siswa_model->get_siswa_by_kelas(); 

    $this->load->view('templates/header', $data);
    $this->load->view('admin/form_naik_kelas', $data);
    $this->load->view('templates/footer');
}

/**
 * Memproses perubahan Kelas (Naik atau Tinggal)
 */
public function proses_naik_kelas() {
    $this->load->model('Siswa_model');

    // 1. Ambil input dari form
    $siswa_dipilih = $this->input->post('id_siswa_dipilih'); // Array ID Siswa yang dicentang
    $id_kelas_tujuan = $this->input->post('id_kelas_tujuan'); // ID Kelas Baru

    // Validasi input
    if (empty($siswa_dipilih) || empty($id_kelas_tujuan)) {
        $this->session->set_flashdata('error', 'Pilih minimal satu siswa dan kelas tujuan.');
        redirect('admin/naik_kelas');
    }

    $data_batch = [];
    foreach ($siswa_dipilih as $id_siswa) {
        $data_batch[] = [
            'id_siswa' => $id_siswa,
            'id_kelas' => $id_kelas_tujuan
        ];
    }

    // 2. Lakukan update massal
    $rows_affected = $this->Siswa_model->update_kelas_batch($data_batch);

    if ($rows_affected > 0) {
        $this->session->set_flashdata('success', $rows_affected . ' data siswa berhasil diperbarui kelasnya.');
    } else {
        $this->session->set_flashdata('error', 'Gagal memperbarui kelas. Tidak ada perubahan data.');
    }

    redirect('admin/naik_kelas');
}

}