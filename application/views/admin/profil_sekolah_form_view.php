<div class="row">
    <div class="col-md-8 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-cogs"></i> Pengaturan Profil Sekolah</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <p class="text-muted font-13 m-b-30">
                    Perbarui informasi dasar sekolah dan logo yang akan digunakan dalam sistem, termasuk pada cetak nota/struk.
                </p>

                <?php echo validation_errors('<div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>', '</div>'); ?>

                <form class="form-horizontal form-label-left" method="POST" action="<?php echo site_url('admin/update_profil_sekolah'); ?>" enctype="multipart/form-data">

                    <input type="hidden" name="id_profil" value="<?php echo isset($profil->id_profil) ? html_escape($profil->id_profil) : 1; ?>">

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nama_sekolah">
                            Nama Sekolah <span class="required">*</span>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" id="nama_sekolah" name="nama_sekolah" required="required" class="form-control col-md-7 col-xs-12" 
                                value="<?php echo set_value('nama_sekolah', isset($profil->nama_sekolah) ? html_escape($profil->nama_sekolah) : ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="alamat_sekolah">
                            Alamat Sekolah <span class="required">*</span>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea id="alamat_sekolah" name="alamat_sekolah" required="required" class="form-control col-md-7 col-xs-12"><?php echo set_value('alamat_sekolah', isset($profil->alamat_sekolah) ? html_escape($profil->alamat_sekolah) : ''); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="kota_sekolah">Kota <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea id="kota_sekolah" name="kota_sekolah" required="required" class="form-control col-md-7 col-xs-12"><?php echo set_value('kota_sekolah', isset($profil->kota_sekolah) ? html_escape($profil->kota_sekolah) : ''); ?></textarea>
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="logo_sekolah">
                            Logo Sekolah
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="file" id="logo_sekolah" name="logo_sekolah" class="form-control-file">
                            <p class="help-block">Maksimal 2MB (jpg, jpeg, png). Logo ini akan muncul di nota pembayaran.</p>
                            
                            <?php 
                            $logo_filename = isset($profil->logo_sekolah) ? $profil->logo_sekolah : 'default_logo.png';
                            $logo_path = base_url('assets/images/logo/' . $logo_filename);
                            ?>
                            
                            <p>Logo Saat Ini:</p>
                            <img src="<?php echo $logo_path; ?>" alt="Logo Sekolah" style="max-width: 150px; height: auto; border: 1px solid #ddd; padding: 5px;">
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Perubahan</button>
                            <a href="<?php echo site_url('admin/dashboard'); ?>" class="btn btn-primary">Batal</a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>