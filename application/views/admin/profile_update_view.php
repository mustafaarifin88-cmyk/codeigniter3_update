<?php
// Tentukan level dan judul halaman berdasarkan sesi
$level = $this->session->userdata('level');
$form_action = $level . '/profile'; 

$nama_user = $this->session->userdata('nama_user');
?>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-user-circle"></i> Update Profil <?php echo ucwords($level); ?></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-10 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Kelola Password dan Foto Profil</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <?php echo form_open_multipart(site_url($form_action), 'class="form-horizontal form-label-left" data-parsley-validate'); ?>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Foto Profil Saat Ini</label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <img src="<?php echo base_url('assets/images/profile/' . $user->foto_profil); ?>" 
                                 alt="<?php echo $nama_user; ?>" 
                                 class="profile-img-preview">
                            <br>
                            <input type="file" name="foto_profil" id="foto_profil" class="form-control">
                            <span class="help-block">Maksimal 2MB, format: JPG, PNG, GIF.</span>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="password">Password Baru</label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="password" id="password" name="password" class="form-control col-md-7 col-xs-12" minlength="6">
                            <span class="help-block">Isi hanya jika Anda ingin mengganti password. Min 6 karakter.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="passconf">Konfirmasi Password</label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="password" id="passconf" name="passconf" data-parsley-equalto="#password" class="form-control col-md-7 col-xs-12">
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="<?php echo site_url($level . '/dashboard'); ?>" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Perubahan</button>
                        </div>
                    </div>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>