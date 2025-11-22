<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3><i class="fa fa-user"></i> <?= $title; ?></h3>
            </div>
        </div>

        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Informasi Akun & Perbarui Kontak</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                <strong>Sukses!</strong> <?= $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                <strong>Gagal!</strong> <?= $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open_multipart('siswa/update_profil', 'class="form-horizontal form-label-left"'); ?>

                        <span class="section">Data Siswa (Hanya Lihat)</span>
                        
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Username</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <p class="form-control-static">
                                    <span class="badge bg-green"><?= $siswa->username ?? 'N/A'; ?></span>
                                </p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">NISN</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <p class="form-control-static"><?= $siswa->nisn ?? '-'; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Nama Lengkap</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <p class="form-control-static"><?= $siswa->nama_lengkap ?? '-'; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Kelas</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <p class="form-control-static"><?= ($siswa->nama_kelas ?? '-') . ' (' . ($siswa->jurusan ?? '-') . ')'; ?></p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Tahun Ajaran</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <p class="form-control-static"><?= $siswa->tahun_ajaran ?? '-'; ?></p>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <span class="section">Perbarui Data Kontak, Password, & Foto</span>
                        
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Foto Profil Saat Ini</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <?php 
                                    $foto = $siswa->foto_profil ?? 'default.png';
                                    $foto_path = base_url('assets/images/profile/' . $foto);
                                ?>
                                <img src="<?= $foto_path; ?>" alt="Foto Profil" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin-bottom: 10px;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="foto_profil">Ganti Foto Profil</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="file" id="foto_profil" name="foto_profil" class="form-control col-md-7 col-xs-12">
                                <small class="form-text text-muted">Max 2MB. Format: JPG, PNG, GIF.</small>
                            </div>
                        </div>
                        
                        
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="new_password">Password Baru</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="password" id="new_password" name="new_password" class="form-control col-md-7 col-xs-12" 
                                       placeholder="Kosongkan jika tidak diubah">
                                <small class="form-text text-muted">Isi hanya jika Anda ingin mengganti password.</small>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a href="<?= base_url('siswa/dashboard'); ?>" class="btn btn-primary"><i class="fa fa-undo"></i> Batal</a>
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Perubahan</button>
                            </div>
                        </div>

                        <?= form_close(); ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel tile fixed_height_320">
                    <div class="x_title">
                        <h2>Detail Login</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="dashboard-widget-content">
                            <ul class="list-unstyled timeline widget">
                                <li>
                                    <div class="block">
                                        <div class="block_content">
                                            <h2 class="title"><a><i class="fa fa-user"></i> Username</a></h2>
                                            <div class="byline">
                                                <span>Saat ini</span> : **<?= $siswa->username ?? 'N/A'; ?>**
                                            </div>
                                            <p class="excerpt">Username ini digunakan untuk masuk ke sistem.</p>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="block">
                                        <div class="block_content">
                                            <h2 class="title"><a><i class="fa fa-money"></i> SPP Bulanan</a></h2>
                                            <div class="byline">
                                                <span>Jumlah</span> : **Rp <?= number_format($siswa->jumlah_pembayaran ?? 0, 0, ',', '.'); ?>**
                                            </div>
                                            <p class="excerpt">Jumlah tagihan SPP bulanan Anda untuk Tahun Ajaran <?= $siswa->tahun_ajaran ?? '-'; ?>.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>