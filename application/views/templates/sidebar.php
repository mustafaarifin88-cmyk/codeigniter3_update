<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        

        <div class="clearfix"></div>

        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="<?= base_url('assets/images/profile/' . ($this->session->userdata('foto_profil') ?? 'default.png')); ?>" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Welcome,</span>
                <h2><?= $this->session->userdata('nama_user') ?? $this->session->userdata('username'); ?></h2>
            </div>
        </div>
        <br />

        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                
                <ul class="nav side-menu">
                    <li>
                        <a href="<?= base_url($this->session->userdata('level') . '/dashboard'); ?>">
                            <i class="fa fa-dashboard"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url($this->session->userdata('level') . '/profile'); ?>">
                            <i class="fa fa-user"></i> Profil Saya
                        </a>
                    </li>
                    
                    <?php $level = $this->session->userdata('level'); ?>
                    <?php if ($level == 'admin'): ?>
                    <li <?= ($this->uri->segment(1) == 'data' ? 'class="active"' : ''); ?>>
                        <a><i class="fa fa-database"></i> Data Master <span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" <?= ($this->uri->segment(1) == 'data' ? 'style="display: block;"' : ''); ?>>
                            <li><a href="<?= base_url('admin/users'); ?>">Data Users</a></li>
                            <li><a href="<?= base_url('admin/tahun_ajaran'); ?>">Data Tahun Ajaran</a></li>
                            <li><a href="<?= base_url('admin/kelas'); ?>">Data Kelas</a></li>
                            <li><a href="<?= base_url('admin/siswa'); ?>">Data Siswa</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/naik_kelas'); ?>">
                            <i class="fa fa-exchange"></i> Naik/Tinggal Kelas </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/laporan'); ?>">
                            <i class="fa fa-bar-chart-o"></i> Laporan Keuangan
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/profil_sekolah'); ?>">
                            <i class="fa fa-cogs"></i> Pengaturan Sekolah
                        </a>
                    </li>
                    <li>
                        <a href="#" id="check-update-btn">
                            <i class="fa fa-refresh"></i> Cek Pembaruan 
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($level == 'petugas'): ?>
                    <li>
                        <a href="<?= base_url('petugas/pembayaran'); ?>">
                            <i class="fa fa-calculator"></i> Form Pembayaran SPP
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('petugas/histori_pembayaran'); ?>">
                            <i class="fa fa-history"></i> Histori Transaksi
                        </a>
                    </li>
                    <li>
                        <a href="#" id="check-update-btn">
                            <i class="fa fa-refresh"></i> Cek Pembaruan 
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($level == 'siswa'): ?>

                    <li class="nav-item <?= ($this->uri->segment(2) == 'riwayat_pembayaran') ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?= base_url('siswa/riwayat_pembayaran'); ?>">
                    <i class="fa fa-fw fa-file-text-o"></i>
                    <span>Riwayat Pembayaran</span>
                    </a>
                    </li>
                    <?php endif; ?>

                    <li>
                        <a href="<?= base_url('auth/logout'); ?>">
                            <i class="fa fa-sign-out"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
            </div>
        </div>
</div>