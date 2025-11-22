<?php
// Tentukan apakah mode ini Edit atau Tambah
$is_edit = isset($siswa_data);

// Tentukan Judul dan URL Aksi Form
$form_title = $is_edit ? 'Edit Siswa: ' . $siswa_data->nama_lengkap : 'Tambah Siswa Baru';
$form_action = $is_edit ? 'admin/edit_siswa/' . $siswa_data->id_siswa : 'admin/add_siswa';

// Ambil nilai lama (jika edit) atau nilai input sebelumnya (jika validasi gagal)
$nisn = $is_edit ? $siswa_data->nisn : set_value('nisn');
$nama_lengkap = $is_edit ? $siswa_data->nama_lengkap : set_value('nama_lengkap');
$username = $is_edit ? $siswa_data->username : set_value('username');
$id_kelas = $is_edit ? $siswa_data->id_kelas : set_value('id_kelas');
$id_ta = $is_edit ? $siswa_data->id_ta : set_value('id_ta');

// Jika validasi gagal saat edit, gunakan nilai dari set_value()
if (validation_errors()) {
    $id_kelas = set_value('id_kelas');
    $id_ta = set_value('id_ta');
}
?>

<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-pencil"></i> <?php echo $form_title; ?></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-10 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Detail Data Siswa</h2>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <?php 
                echo form_open(site_url($form_action), 'class="form-horizontal form-label-left" data-parsley-validate'); 
                ?>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nisn">NISN <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="nisn" name="nisn" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $nisn; ?>" <?php echo $is_edit ? '' : ''; // Biarkan NISN bisa diedit jika diperlukan, atau tambahkan 'readonly' jika tidak boleh diubah? ?>>
                            <?php if ($is_edit): ?>
                                <span class="help-block">NISN adalah identitas unik siswa.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                     
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="nama_lengkap" name="nama_lengkap" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $nama_lengkap; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="username">Username Siswa <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="username" name="username" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $username; ?>">
                            <?php if ($is_edit): ?>
                                <span class="help-block">Kosongkan jika tidak mengubah username.</span>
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
                    
                    <div class="ln_solid"></div>
                    
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="id_kelas">Kelas <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <select id="id_kelas" name="id_kelas" required="required" class="form-control">
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($kelas_list as $kelas): ?>
                                    <option value="<?php echo $kelas->id_kelas; ?>" 
                                        <?php echo ($id_kelas == $kelas->id_kelas) ? 'selected' : ''; ?>>
                                        <?php echo $kelas->nama_kelas . ' - ' . $kelas->jurusan; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="id_ta">Tahun Ajaran <span class="required">*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <select id="id_ta" name="id_ta" required="required" class="form-control">
                                <option value="">-- Pilih Tahun Ajaran --</option>
                                <?php foreach ($ta_list as $ta): ?>
                                    <option value="<?php echo $ta->id_ta; ?>" 
                                        <?php echo ($id_ta == $ta->id_ta) ? 'selected' : ''; ?>>
                                        <?php echo $ta->tahun_ajaran; ?> (SPP: Rp. <?php echo number_format($ta->jumlah_pembayaran, 0, ',', '.'); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block">Tahun Ajaran menentukan tarif SPP siswa ini.</span>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <a href="<?php echo site_url('admin/siswa'); ?>" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Data</button>
                        </div>
                    </div>

                <?php echo form_close(); ?>

            </div>
        </div>
    </div>
</div>