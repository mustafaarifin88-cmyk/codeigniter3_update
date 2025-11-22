<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-tachometer"></i> Dashboard Petugas</h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Selamat Datang</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                
                <p class="lead">Halo, **<?php echo $this->session->userdata('nama_user'); ?>**!</p>
                <p>Anda login sebagai pengguna dengan level **Petugas**. Sistem Multi Login CodeIgniter 3 telah berhasil memverifikasi dan mengarahkan Anda ke panel yang sesuai.</p>
                
                <div class="row tile_count">
                    
                    <div class="col-md-4 col-sm-6 col-xs-12 tile_stats_count">
                        <span class="count_top"><i class="fa fa-user"></i> Status Anda</span>
                        <div class="count blue">Petugas</div>
                        <span class="count_bottom">Level Akses</span>
                    </div>


                    <div class="col-md-4 col-sm-6 col-xs-12 tile_stats_count">
                        <span class="count_top"><i class="fa fa-refresh"></i> Update Sistem</span>
                        <div class="count green">Aktif</div>
                        <span class="count_bottom"><a href="#" id="check-update-link-guru">Cek Versi Terbaru</a></span>
                    </div>
                </div>
                <br>
                
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Menu Akses Cepat</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <p>Sebagai Petugas, Anda dapat:</p>
                        <ul class="list-unstyled">
                            <li><i class="fa fa-arrow-right"></i> Mengakses Data Siswa.</li>
                            <li><i class="fa fa-arrow-right"></i> Mengelola Pembayaran Siswa.</li>
                            <li><i class="fa fa-arrow-right"></i> Memperbarui Profil dan Password Anda melalui menu **Profil Saya** di sidebar.</li>
                        </ul>
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>

<script>
    // Memastikan link di box juga memicu fungsi cek pembaruan yang ada di sidebar
    document.getElementById('check-update-link-guru').addEventListener('click', function(e) {
        e.preventDefault();
        // Memanggil ID tombol di sidebar.php
        document.getElementById('check-update-btn').click(); 
    });
</script>