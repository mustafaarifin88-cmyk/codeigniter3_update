<?php
// Tentukan apakah mode ini Edit atau Tambah
$is_edit = isset($user);

// Tentukan Judul dan URL Aksi Form
$form_title = $is_edit ? 'Edit Pengguna: ' . $user->nama_user : 'Tambah Pengguna Baru';
$form_action = $is_edit ? 'admin/edit_user/' . $user->id_user : 'admin/add_user';

// Ambil nilai lama (jika edit) atau nilai input sebelumnya (jika validasi gagal)
$nama_user = $is_edit ? $user->nama_user : set_value('nama_user');
$username = $is_edit ? $user->username : set_value('username');

// FIX: Ambil nilai level. Jika edit, gunakan nilai dari DB ($user->level) atau nilai post/default.
$level_val = $is_edit ? $user->level : set_value('level');
?>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-pencil"></i> <?php echo $form_title; ?></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-8 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Formulir Data Pengguna</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <?php 
                // Pastikan form_open mengarahkan ke URL aksi yang benar
                echo form_open(site_url($form_action), 'class="form-horizontal form-label-left" data-parsley-validate'); 
                ?>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nama_user">Nama Lengkap <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="nama_user" name="nama_user" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $nama_user; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="username">Username <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="username" name="username" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $username; ?>">
                            <?php if ($is_edit): ?>
                                <span class="help-block">Kosongkan jika tidak ingin mengubah username.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="password">
                            Password <?php echo !$is_edit ? '<span class="required">*</span>' : ''; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="password" id="password" name="password" 
                                class="form-control col-md-7 col-xs-12" 
                                <?php echo !$is_edit ? 'required="required"' : ''; ?>
                                >
                            <?php if ($is_edit): ?>
                                <span class="help-block">Isi hanya jika ingin mengganti password. Min 6 karakter.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="level">Level <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <select id="level" name="level" required="required" class="form-control">
                                <option value="">-- Pilih Level --</option>
                                <option value="admin" <?php echo ($level_val == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                                <option value="petugas" <?php echo ($level_val == 'petugas') ? 'selected' : ''; ?>>Petugas</option>
                            </select>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Data</button>
                        </div>
                    </div>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>