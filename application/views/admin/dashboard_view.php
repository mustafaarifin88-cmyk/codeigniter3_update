<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-tachometer"></i> Dashboard Administrator</h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Ringkasan Aplikasi</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                
                <div class="row tile_count">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12 tile_stats_count">
                        <span class="count_top"><i class="fa fa-user"></i> Total Pengguna Terdaftar</span>
                        <div class="count green"><?php echo number_format($total_users); ?></div>
                        <span class="count_bottom">Pengguna Aktif (Admin & Guru)</span>
                    </div>

                    <?php 
                    // Logika sederhana untuk menghitung total guru
                    // (Anda mungkin perlu menambah method di User_model untuk query yang lebih akurat)
                    $total_admin = 0;
                    $total_guru = 0;
                    if (isset($users) && is_array($users)) {
                        foreach ($users as $user) {
                            if ($user->level == 'admin') {
                                $total_admin++;
                            } else {
                                $total_guru++;
                            }
                        }
                    } else {
                        // Jika $users tidak dimuat di controller dashboard, gunakan data dari $total_users
                        // Ini hanya contoh, sebaiknya hitung di model/controller
                        $total_guru = $total_users - 1; // Asumsi minimal 1 admin
                        if ($total_guru < 0) $total_guru = 0;
                    }
                    ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 tile_stats_count">
                        <span class="count_top"><i class="fa fa-graduation-cap"></i> Total Guru</span>
                        <div class="count"><?php echo number_format($total_guru); ?></div>
                        <span class="count_bottom">Siap mengajar</span>
                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12 tile_stats_count">
                        <span class="count_top"><i class="fa fa-code-fork"></i> Versi Aplikasi</span>
                        <div class="count blue">1.0</div> 
                        <span class="count_bottom"><a href="#" id="check-update-link">Cek Pembaruan</a></span>
                    </div>
                </div>
                <br>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Aktivitas dan Informasi</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <p>Selamat datang kembali, **<?php echo $this->session->userdata('nama_user'); ?>**. Anda login sebagai **Administrator**.</p>
                                <p>Silakan gunakan menu navigasi di sisi kiri untuk mengelola pengguna (CRUD) dan memperbarui informasi profil Anda.</p>
                                
                                <div class="alert alert-info" role="alert">
                                    <i class="fa fa-info-circle"></i> **Catatan Penting:** Semua pengelolaan data pengguna harus dilakukan melalui menu **Manajemen User**.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>

<script>
    // Memastikan link di box juga memicu fungsi cek pembaruan yang ada di sidebar
    document.getElementById('check-update-link').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('check-update-btn').click(); 
    });
</script>