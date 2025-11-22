<div class="container-fluid">
    <h3><?= $title; ?></h3>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?= form_open('admin/proses_naik_kelas'); ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pilih Siswa & Tentukan Kelas Tujuan</h6>
        </div>
        <div class="card-body">
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Kelas Tujuan Baru:</label>
                <div class="col-sm-6">
                    <select name="id_kelas_tujuan" class="form-control" required>
                        <option value="">-- Pilih Kelas Tujuan --</option>
                        <?php foreach ($kelas_list as $kelas): ?>
                            <option value="<?= $kelas->id_kelas; ?>">
                                <?= $kelas->nama_kelas; ?> (<?= $kelas->jurusan; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <button type="submit" class="btn btn-primary btn-block" onclick="return confirm('Anda yakin ingin memproses kenaikan/perpindahan kelas siswa yang dipilih?');">
                        <i class="fas fa-arrow-alt-circle-right"></i> Proses Pindah Kelas
                    </button>
                </div>
            </div>

            <hr>
            
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas Saat Ini</th>
                            <th>Tahun Ajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($siswa_list as $siswa): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="id_siswa_dipilih[]" value="<?= $siswa->id_siswa; ?>">
                            </td>
                            <td><?= $siswa->nisn; ?></td>
                            <td><?= $siswa->nama_lengkap; ?></td>
                            <td><?= $siswa->nama_kelas; ?> (<?= $siswa->jurusan; ?>)</td>
                            <td><?= $siswa->tahun_ajaran; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
    <?= form_close(); ?>
</div>

<script>
    // Script untuk fungsi Check All
    document.getElementById('checkAll').onclick = function() {
        var checkboxes = document.getElementsByName('id_siswa_dipilih[]');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    };
</script>