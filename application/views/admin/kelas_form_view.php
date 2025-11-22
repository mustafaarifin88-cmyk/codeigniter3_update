<?php
// Tentukan apakah mode ini Edit atau Tambah
$is_edit = isset($kelas_data);

// Tentukan Judul dan URL Aksi Form
$form_title = $is_edit ? 'Edit Kelas: ' . $kelas_data->nama_kelas . ' - ' . $kelas_data->jurusan : 'Tambah Kelas Baru';
$form_action = $is_edit ? 'admin/edit_kelas/' . $kelas_data->id_kelas : 'admin/add_kelas';

// Ambil nilai lama (jika edit) atau nilai input sebelumnya (jika validasi gagal)
$nama_kelas = $is_edit ? $kelas_data->nama_kelas : set_value('nama_kelas');
$jurusan = $is_edit ? $kelas_data->jurusan : set_value('jurusan');
?>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-university"></i> <?php echo $form_title; ?></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-8 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Formulir Data Kelas</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <?php 
                // Form action mengarah ke method add_kelas atau edit_kelas di Admin.php
                echo form_open(site_url($form_action), 'class="form-horizontal form-label-left" data-parsley-validate'); 
                ?>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nama_kelas">Nama Kelas <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="nama_kelas" name="nama_kelas" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $nama_kelas; ?>" placeholder="Contoh: X, XI, XII">
                            <span class="help-block">Contoh input: **X** atau **XII**.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="jurusan">Jurusan <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="jurusan" name="jurusan" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $jurusan; ?>" placeholder="Contoh: RPL, TKJ, IPA, IPS">
                            <span class="help-block">Contoh input: **RPL** atau **IPA**.</span>
                        </div>
                    </div>
                    
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="<?php echo site_url('admin/kelas'); ?>" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Data</button>
                        </div>
                    </div>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>