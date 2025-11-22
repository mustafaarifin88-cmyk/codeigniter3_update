<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Spp_model extends CI_Model {

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('Siswa_model'); // Pastikan Siswa_model dimuat jika digunakan
    }

    // ========================================================
    // INSERT TRANSAKSI PEMBAYARAN
    // ========================================================

    /**
     * Menyimpan satu baris data transaksi pembayaran SPP.
     */
    public function insert_pembayaran($data) {
        return $this->db->insert($this->table, $data);
    }

    // ========================================================
    // RIWAYAT DAN PENCARIAN (DIGUNAKAN SISWA & PETUGAS)
    // ========================================================

    /**
     * Mengambil riwayat pembayaran untuk satu siswa tertentu 
     * dalam satu periode Tahun Ajaran (TA).
     * * Data ini digunakan untuk menentukan status tagihan per bulan.
     * @param int $id_siswa ID Siswa
     * @param string $tahun_ajaran Contoh: '2024/2025'
     * @return array [bulan => ['total_dibayar', 'tgl_terakhir_bayar']]
     */
    public function get_riwayat_pembayaran_per_siswa($id_siswa, $tahun_ajaran) {
        // Ambil tahun awal dan tahun akhir dari string '2024/2025'
        $parts = explode('/', $tahun_ajaran);
        $tahun_awal = (string)($parts[0] ?? null);
        $tahun_akhir = (string)($parts[1] ?? null);

        if (!$tahun_awal || !$tahun_akhir) {
            return [];
        }

        // Tentukan bulan-bulan yang termasuk tahun awal TA (Juli-Desember)
        $bulan_awal_ta = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $this->db->select('bulan_dibayar, SUM(jumlah_bayar) as total_dibayar, MAX(tgl_bayar) as tgl_terakhir_bayar');
        $this->db->from($this->table);
        $this->db->where('id_siswa', $id_siswa);

        // Menggunakan GROUP BY untuk menjumlahkan pembayaran jika ada cicilan
        $this->db->group_by('bulan_dibayar');
        
        // Filter tahun spp: harus sesuai dengan tahun awal ATAU tahun akhir dari TA
        // (Logic ini memastikan pembayaran Juli 2024 tidak dianggap sama dengan Juli 2025)
        $this->db->group_start();
            // Bulan Juli-Desember harus terbayar di tahun awal (misal: 2024)
            $this->db->group_start();
                $this->db->where_in('bulan_dibayar', $bulan_awal_ta);
                $this->db->where('tahun_spp', $tahun_awal);
            $this->db->group_end();
            
            // ATAU
            $this->db->or_group_start();
                // Bulan Januari-Juni harus terbayar di tahun akhir (misal: 2025)
                $this->db->where_not_in('bulan_dibayar', $bulan_awal_ta);
                $this->db->where('tahun_spp', $tahun_akhir);
            $this->db->group_end();
        $this->db->group_end();

        $result = $this->db->get()->result_array();
        
        // Mengubah array result agar kunci (key) adalah nama bulan
        $riwayat = [];
        foreach ($result as $row) {
            $riwayat[$row['bulan_dibayar']] = [
                'total_dibayar' => (int)$row['total_dibayar'],
                'tgl_terakhir_bayar' => $row['tgl_terakhir_bayar']
            ];
        }

        return $riwayat;
    }

    /**
     * Mengambil detail transaksi pembayaran untuk ditampilkan di nota.
     */
    public function get_pembayaran_by_id($id_transaksi) {
        $this->db->where($this->primaryKey, $id_transaksi);
        return $this->db->get($this->table)->row();
    }

    // ========================================================
    // FUNGSI KHUSUS UNTUK DASHBOARD/VIEW SISWA
    // ========================================================

    /**
     * Mendapatkan status SPP (bulan tertunggak dan bulan terakhir lunas) 
     * untuk dashboard siswa.
     *
     * @param int $id_siswa
     * @param string $tahun_ajaran Contoh: '2023/2024'
     * @return array ['count_tertunggak' => int, 'last_paid_month' => string]
     */
    public function get_status_spp_ta_sekarang($id_siswa, $tahun_ajaran) {
        if (empty($tahun_ajaran)) {
            return ['count_tertunggak' => 0, 'last_paid_month' => 'N/A'];
        }
        
        $bulan_ta = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
        
        list($tahun_awal, $tahun_akhir) = explode('/', $tahun_ajaran);
        
        // --- START PERBAIKAN PENGAMBILAN TARIF SPP ---
        $ta_row = $this->db->get_where('tahun_ajaran', ['tahun_ajaran' => $tahun_ajaran])->row();
        $tarif_spp = ($ta_row && isset($ta_row->jumlah_pembayaran)) ? (int)$ta_row->jumlah_pembayaran : 0;
        
        if ($tarif_spp <= 0) {
            // Jika tarif 0, semua dianggap tertunggak atau belum diset
            return ['count_tertunggak' => count($bulan_ta), 'last_paid_month' => 'Tarif SPP Belum Diset'];
        }
        // --- END PERBAIKAN PENGAMBILAN TARIF SPP ---


        // Ambil riwayat pembayaran per bulan dengan logic filter tahun yang ketat
        $riwayat_pembayaran_per_bulan = $this->get_riwayat_pembayaran_per_siswa($id_siswa, $tahun_ajaran);

        $tertunggak = 0;
        $last_paid_month = 'Belum Ada';
        
        foreach ($bulan_ta as $bulan) {
            // Cek apakah bulan sudah ada riwayatnya
            if (isset($riwayat_pembayaran_per_bulan[$bulan])) {
                $total_dibayar = $riwayat_pembayaran_per_bulan[$bulan]['total_dibayar'];
                
                // Cek status lunas
                if ($total_dibayar >= $tarif_spp) {
                    $last_paid_month = $bulan; // Catat bulan lunas
                } else {
                    $tertunggak++; // Cicil atau Kurang Bayar
                }
            } else {
                // Belum ada pembayaran
                $tertunggak++;
            }
        }

        return [
            'count_tertunggak' => $tertunggak,
            'last_paid_month'  => $last_paid_month
        ];
    }

    /**
     * Mengambil LIST DETAIL transaksi pembayaran (yang digunakan di tabel riwayat)
     * @param int $id_siswa
     * @param string $tahun_ajaran Contoh: '2024/2025'
     * @return array List objek transaksi detail
     */
    public function get_detail_transaksi_siswa($id_siswa, $tahun_ajaran) {
        if (empty($tahun_ajaran)) {
            return [];
        }

        // 1. MEMECAH TAHUN AJARAN
        $parts = explode('/', $tahun_ajaran);
        $tahun_awal = $parts[0] ?? null;
        $tahun_akhir = $parts[1] ?? null;

        if (!$tahun_awal || !$tahun_akhir) {
            return [];
        }

        $this->db->select('p.*, u.nama_user as nama_petugas');
        $this->db->from('pembayaran p');
        
        // Asumsi tabel Petugas/User adalah 'users' dan Primary Key-nya id_user
        // Ganti 'users' jika nama tabel petugas Anda berbeda
        $this->db->join('users u', 'u.id_user = p.id_petugas', 'left'); 
        $this->db->where('p.id_siswa', $id_siswa);
        
        // 2. FILTER BERDASARKAN TAHUN AJARAN
        $this->db->group_start();
            $this->db->where('p.tahun_spp', $tahun_awal); 
            $this->db->or_where('p.tahun_spp', $tahun_akhir); 
        $this->db->group_end();
        
        $this->db->order_by('p.tgl_bayar', 'DESC');
        $this->db->order_by('p.bulan_dibayar', 'ASC');
        
        return $this->db->get()->result();
    }

    // ========================================================
    // FUNGSI KHUSUS UNTUK LAPORAN ADMIN
    // ========================================================
    
    // get_total_spp_dibayar_by_siswa() dihapus karena sudah tercakup di get_status_spp_ta_sekarang
    
    public function get_laporan_by_tahun_ajaran($tahun_ajaran) {
        // Pecah Tahun Ajaran menjadi tahun awal dan tahun akhir (misal: 2024, 2025)
        $parts = explode('/', $tahun_ajaran);
        $tahun_awal = $parts[0] ?? null;
        $tahun_akhir = $parts[1] ?? null;

        if (!$tahun_awal || !$tahun_akhir) {
            return [];
        }

        $this->db->select('p.*, s.nisn, s.nama_lengkap, k.nama_kelas, k.jurusan, u.nama_user as nama_petugas');
        $this->db->from('pembayaran p');
        $this->db->join('siswa s', 's.id_siswa = p.id_siswa');
        $this->db->join('kelas k', 'k.id_kelas = s.id_kelas', 'left');
        $this->db->join('users u', 'u.id_user = p.id_petugas', 'left');
        
        // FILTER: Transaksi harus cocok dengan Tahun Awal ATAU Tahun Akhir dari TA
        $this->db->group_start();
            $this->db->where('p.tahun_spp', $tahun_awal);  
            $this->db->or_where('p.tahun_spp', $tahun_akhir);  
        $this->db->group_end();
        
        $this->db->order_by('p.tgl_bayar', 'DESC');
        
        return $this->db->get()->result();
    }

    public function get_laporan_by_tanggal($tgl_awal, $tgl_akhir) {
        $this->db->select('p.*, s.nisn, s.nama_lengkap, k.nama_kelas, k.jurusan, u.nama_user as nama_petugas');
        $this->db->from('pembayaran p');
        $this->db->join('siswa s', 's.id_siswa = p.id_siswa');
        $this->db->join('kelas k', 'k.id_kelas = s.id_kelas', 'left');
        $this->db->join('users u', 'u.id_user = p.id_petugas', 'left');
        
        // Filter rentang tanggal tgl_bayar
        $this->db->where('DATE(p.tgl_bayar) >=', $tgl_awal);
        $this->db->where('DATE(p.tgl_bayar) <=', $tgl_akhir);
        
        $this->db->order_by('p.tgl_bayar', 'ASC');
        return $this->db->get()->result();
    }

    public function get_laporan_by_bulan($bulan, $tahun_spp) {
        
        $nama_bulan = $this->get_indonesian_month((int)$bulan); 

        $this->db->select('p.*, s.nisn, s.nama_lengkap, k.nama_kelas, k.jurusan, u.nama_user as nama_petugas');
        $this->db->from('pembayaran p');
        $this->db->join('siswa s', 's.id_siswa = p.id_siswa');
        $this->db->join('kelas k', 'k.id_kelas = s.id_kelas', 'left');
        $this->db->join('users u', 'u.id_user = p.id_petugas', 'left'); 
        
        // FILTER UTAMA: Mencari nama bulan Indonesia
        $this->db->where('p.bulan_dibayar', $nama_bulan);
        $this->db->where('p.tahun_spp', $tahun_spp); 
        
        $this->db->order_by('p.tgl_bayar', 'ASC');
        return $this->db->get()->result();
    }

    public function get_histori_by_petugas($id_petugas) {
        
        $this->db->select('p.*, s.nisn, s.nama_lengkap, k.nama_kelas, k.jurusan, u.nama_user as nama_petugas');
        $this->db->from('pembayaran p');
        $this->db->join('siswa s', 's.id_siswa = p.id_siswa');
        $this->db->join('kelas k', 'k.id_kelas = s.id_kelas', 'left');
        $this->db->join('users u', 'u.id_user = p.id_petugas', 'left'); 
        
        $this->db->where('p.id_petugas', $id_petugas); 
        
        $this->db->order_by('p.tgl_bayar', 'DESC');
        return $this->db->get()->result();
    }
    
    // Fungsi bantuan
    public function get_indonesian_month($month_number) {
        $months = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        );
        return $months[(int)$month_number] ?? '';
    }

    // get_riwayat_pembayaran_siswa() dihapus karena sudah diganti get_detail_transaksi_siswa()
}