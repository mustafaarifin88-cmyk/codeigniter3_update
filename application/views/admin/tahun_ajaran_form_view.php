<?php
// Tentukan apakah mode ini Edit atau Tambah
$is_edit = isset($ta_data);

// Tentukan Judul dan URL Aksi Form
$form_title = $is_edit ? 'Edit Tahun Ajaran: ' . $ta_data->tahun_ajaran : 'Tambah Tahun Ajaran Baru';
$form_action = $is_edit ? 'admin/edit_ta/' . $ta_data->id_ta : 'admin/add_ta';

// Ambil nilai lama (jika edit) atau nilai input sebelumnya (jika validasi gagal)
$tahun_ajaran = $is_edit ? $ta_data->tahun_ajaran : set_value('tahun_ajaran');
$jumlah_pembayaran = $is_edit ? $ta_data->jumlah_pembayaran : set_value('jumlah_pembayaran');
?>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-calendar"></i> <?php echo $form_title; ?></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-8 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Formulir Data Tahun Ajaran</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <?php 
                // Form action mengarah ke method add_ta atau edit_ta di Admin.php
                echo form_open(site_url($form_action), 'class="form-horizontal form-label-left" data-parsley-validate'); 
                ?>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tahun_ajaran">Tahun Ajaran <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="tahun_ajaran" name="tahun_ajaran" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $tahun_ajaran; ?>" placeholder="Contoh: 2023/2024">
                            <span class="help-block">Format tahun ajaran harus unik. Contoh: **2023/2024**.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="jumlah_pembayaran">Tarif SPP (Per Bulan) <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="input-group">
                                <span class="input-group-addon">Rp.</span>
                                <input type="number" id="jumlah_pembayaran" name="jumlah_pembayaran" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $jumlah_pembayaran; ?>" placeholder="Contoh: 250000">
                            </div>
                            <span class="help-block">Masukkan jumlah nominal SPP per bulan (tanpa titik atau koma).</span>
                        </div>
                    </div>
                    
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="<?php echo site_url('admin/tahun_ajaran'); ?>" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Data</button>
                        </div>
                    </div>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>