<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat model dan library
        $this->load->model(array('User_model', 'Siswa_model', 'Spp_model', 'Profil_sekolah_model', 'Kelas_model', 'Tahun_ajaran_model'));
        $this->load->helper(array('url', 'form', 'file', 'date'));
        $this->load->library(array('session', 'form_validation', 'upload'));

        // Cek Akses Kontrol: Pastikan hanya petugas yang bisa masuk
        // PERBAIKAN KRITIS: Mengganti 'role' kembali ke 'level'
        if ($this->session->userdata('level') != 'petugas' || !$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses sebagai petugas.');
            redirect('auth');
        }
    }

    // ===============================================
    // 1. DASHBOARD Petugas
    // ===============================================

    public function dashboard() {
        $data['title'] = 'Dashboard Petugas';
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('templates/header', $data);
        $this->load->view('petugas/dashboard_view', $data); 
        $this->load->view('templates/footer');
    }

    // -----------------------------------------------
    // 2. UPDATE PROFIL Petugas
    // -----------------------------------------------

    public function profile() {
        $id = $this->session->userdata('id_user');
        $data['title'] = 'Update Profil Petugas';
        $data['user'] = $this->User_model->get_user_by_id($id);

        $this->form_validation->set_rules('password', 'Password Baru', 'min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'matches[password]');
        
        $this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $this->form_validation->set_message('matches', '{field} tidak cocok dengan Password Baru.');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('admin/profile_update_view', $data);
            $this->load->view('templates/footer');
        } else {
            $data_update = [];
            
            // --- Update Password ---
            if (!empty($this->input->post('password'))) {
                $data_update['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
                $this->session->set_flashdata('success', 'Password berhasil diubah.');
            }
            
            // --- Update Foto Profil ---
            if ($_FILES['foto_profil']['name']) {
                $upload_config['upload_path']   = './assets/images/profile/';
                $upload_config['allowed_types'] = 'gif|jpg|png|jpeg';
                $upload_config['max_size']      = 2048; // 2MB
                $upload_config['file_name']     = 'petugas-' . time();

                $this->upload->initialize($upload_config);

                if ($this->upload->do_upload('foto_profil')) {
                    $upload_data = $this->upload->data();
                    $new_filename = $upload_data['file_name'];
                    
                    if ($data['user']->foto_profil != 'default.png') {
                        $file_path = $upload_config['upload_path'] . $data['user']->foto_profil;
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                    
                    $data_update['foto_profil'] = $new_filename;
                    $this->session->set_flashdata('success', 'Foto profil berhasil diperbarui.');
                    $this->session->set_userdata('foto_profil', $new_filename);
                } else {
                    $this->session->set_flashdata('error', 'Gagal upload foto: ' . $this->upload->display_errors('', ''));
                    redirect('petugas/profile');
                    return;
                }
            }

            if (!empty($data_update)) {
                $this->User_model->update_user($id, $data_update);
            } elseif (empty($this->input->post('password')) && !$_FILES['foto_profil']['name']) {
                 $this->session->set_flashdata('error', 'Tidak ada data yang diubah.');
            }
            
            redirect('petugas/profile');
        }
    }

    // -----------------------------------------------
    // 3. PEMBAYARAN SPP (Form & Pencarian) 💳
    // -----------------------------------------------

    public function pembayaran() {
        $data['title'] = 'Form Pembayaran SPP';
        
        $siswa = $this->session->flashdata('siswa_data');
        
        if ($siswa) {
            $data['siswa'] = $siswa;
            $data['riwayat_pembayaran'] = $this->Spp_model->get_riwayat_pembayaran_per_siswa($siswa->id_siswa, $siswa->tahun_ajaran);
            $this->session->set_flashdata('siswa_data', $siswa);
        } else {
            $data['siswa'] = null;
            $data['riwayat_pembayaran'] = null;
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('petugas/pembayaran_form_view', $data);
        $this->load->view('templates/footer');
    }

    public function cari_siswa() {
        $this->form_validation->set_rules('nisn', 'NISN', 'required|numeric|exact_length[10]', 
            array(
                'required' => '%s harus diisi.',
                'numeric' => '%s harus berupa angka.',
                'exact_length' => '%s harus 10 digit.'
            ));
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $nisn = $this->input->post('nisn');
            $siswa = $this->Siswa_model->get_siswa_detail_by_nisn($nisn); 

            if ($siswa) {
                $this->session->set_flashdata('siswa_data', $siswa);
            } else {
                $this->session->set_flashdata('error', 'NISN **' . $nisn . '** tidak ditemukan dalam database atau data SPP belum terhubung.');
            }
        }
        redirect('petugas/pembayaran');
    }

    // -----------------------------------------------
    // 4. PROSES PEMBAYARAN SPP
    // -----------------------------------------------

    public function proses_pembayaran() {
        // 1. Ambil dan Bersihkan Data POST (menghapus format mata uang/titik)
        $total_tagihan_raw = str_replace('.', '', $this->input->post('total_tagihan_raw'));
        $uang_terima = str_replace('.', '', $this->input->post('uang_terima'));
        $uang_kembalian_raw = str_replace('.', '', $this->input->post('uang_kembalian_raw'));

        // Data yang diperlukan
        $id_siswa = $this->input->post('id_siswa');
        $tarif_spp = $this->input->post('tarif_spp');
        $bulan_bayar_array = $this->input->post('bulan_bayar'); 
        $jumlah_cicilan_array = $this->input->post('jumlah'); 

        // 2. Setting Validasi Form (Hanya untuk data non-formatted)
        $this->form_validation->set_rules('id_siswa', 'ID Siswa', 'required|integer');
        $this->form_validation->set_rules('tarif_spp', 'Tarif SPP', 'required|integer');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('petugas/pembayaran');
            return;
        }

        // 3. Pengecekan Manual (untuk Total Tagihan & Uang Terima)
        
        if ((int)$total_tagihan_raw <= 0) {
            $this->session->set_flashdata('error', 'Pilih minimal satu bulan atau masukkan jumlah pembayaran. Total pembayaran harus lebih dari Rp 0.');
            redirect('petugas/pembayaran');
            return;
        }

        if ((int)$uang_terima < (int)$total_tagihan_raw) {
            $this->session->set_flashdata('error', 'Uang yang diterima kurang dari total tagihan. Mohon cek kembali input Anda.');
            redirect('petugas/pembayaran');
            return;
        }
        
        if ((int)$tarif_spp <= 0) {
            $this->session->set_flashdata('error', 'Tarif SPP Siswa tidak valid. Mohon cek data tahun ajaran.');
            redirect('petugas/pembayaran');
            return;
        }

        // 4. Proses Transaksi
        
        $detail_transaksi = [];
        $total_bayar_masuk = 0;
        
        $siswa_detail = $this->Siswa_model->get_siswa_detail_by_id($id_siswa); 
        $bulan_awal_ta = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        if ($bulan_bayar_array && is_array($bulan_bayar_array)) {
            
            foreach ($bulan_bayar_array as $bulan_nama) {
                $jumlah = isset($jumlah_cicilan_array[$bulan_nama]) ? (int)str_replace('.', '', $jumlah_cicilan_array[$bulan_nama]) : 0;
                
                if ($jumlah > 0) {
                    
                    if (in_array($bulan_nama, $bulan_awal_ta)) {
                        $tahun_spp = $siswa_detail->tahun_awal;
                    } else {
                        $tahun_spp = $siswa_detail->tahun_akhir;
                    }

                    $data_transaksi = [
                        'id_petugas'    => $this->session->userdata('id_user'),
                        'id_siswa'      => $id_siswa,
                        'tgl_bayar'     => date('Y-m-d H:i:s'),
                        'bulan_dibayar' => $bulan_nama,
                        'tahun_spp'     => $tahun_spp,
                        'jumlah_bayar'  => $jumlah,
                        'tarif_spp'     => $tarif_spp,
                    ];

                    $this->Spp_model->insert_pembayaran($data_transaksi);
                    
                    $detail_transaksi[] = [
                        'bulan_dibayar' => $bulan_nama,
                        'tahun_spp'     => $tahun_spp,
                        'jumlah_bayar'  => $jumlah
                    ];
                    $total_bayar_masuk += $jumlah;
                }
            }
        }
        
        // 5. Finalisasi & Redirect Nota
        if ($total_bayar_masuk > 0 && (int)$total_tagihan_raw == $total_bayar_masuk) {
            $this->session->set_flashdata('success', 'Pembayaran SPP berhasil dicatat.');
            
            $this->session->set_flashdata('nota_data', [
                'id_siswa'          => $id_siswa,
                'detail_transaksi'  => $detail_transaksi,
                'uang_terima'       => $uang_terima,
                'uang_kembalian'    => $uang_kembalian_raw,
                'total_bayar'       => $total_bayar_masuk,
                'tgl_transaksi'     => date('Y-m-d H:i:s')
            ]);
            redirect('petugas/nota_pembayaran');
        } else {
            $this->session->set_flashdata('error', 'Terjadi ketidaksesuaian jumlah pembayaran atau total nol. Transaksi dibatalkan.');
            redirect('petugas/pembayaran');
        }
    }

    // -----------------------------------------------
    // 5. CETAK NOTA PEMBAYARAN 🖨️
    // -----------------------------------------------

    public function nota_pembayaran() {
        $nota_data = $this->session->flashdata('nota_data');
        
        if (!$nota_data) {
            $this->session->set_flashdata('error', 'Data transaksi nota tidak ditemukan.');
            redirect('petugas/pembayaran');
            return;
        }

        $data['title']             = 'Nota Pembayaran';
        $data['siswa']             = $this->Siswa_model->get_siswa_detail_by_id($nota_data['id_siswa']);
        $data['detail_transaksi']  = $nota_data['detail_transaksi'];
        $data['uang_terima']       = $nota_data['uang_terima'];
        $data['uang_kembalian']    = $nota_data['uang_kembalian'];
        $data['total_bayar']       = $nota_data['total_bayar'];
        $data['tgl_transaksi']     = $nota_data['tgl_transaksi'];
        $data['petugas_nama']      = $this->session->userdata('nama_user');
        $data['profil']            = $this->Profil_sekolah_model->get_profil();
        
        $this->load->view('petugas/nota_pembayaran_view', $data); 
    }

    public function histori_pembayaran() {
        
        $id_petugas = $this->session->userdata('id_user');
        
        // 1. Ambil data riwayat transaksi berdasarkan ID Petugas
        $data['riwayat'] = $this->Spp_model->get_histori_by_petugas($id_petugas);
        
        $data['title'] = 'Histori Pembayaran Saya';

        // 2. Load View
        $this->load->view('templates/header', $data);
        $this->load->view('petugas/histori_pembayaran_view', $data); 
        $this->load->view('templates/footer', $data);
    }
}