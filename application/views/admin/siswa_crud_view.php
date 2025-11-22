<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-graduation-cap"></i> Manajemen Siswa <small>Kelola data seluruh peserta didik</small></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Daftar Siswa Aktif</h2>
                
                <div class="nav navbar-right panel_toolbox">
                    <a href="<?php echo site_url('admin/add_siswa'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Siswa Baru</a>
                </div>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Tahun Ajaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (!empty($siswa)): 
                            foreach ($siswa as $s):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $s->nisn; ?></td>
                            <td><?php echo $s->nama_lengkap; ?></td>
                            <td><?php echo $s->nama_kelas; ?></td>
                            <td><?php echo $s->jurusan; ?></td>
                            <td><?php echo $s->tahun_ajaran; ?></td>
                            <td class="text-center action-buttons">
                                <a href="<?php echo site_url('admin/edit_siswa/' . $s->id_siswa); ?>" class="btn btn-info btn-xs" title="Edit Data"><i class="fa fa-pencil"></i> Edit</a>
                                
                                <button type="button" class="btn btn-danger btn-xs btn-delete" 
                                    data-id="<?php echo $s->id_siswa; ?>" 
                                    data-nama="<?php echo $s->nama_lengkap; ?>" 
                                    data-nisn="<?php echo $s->nisn; ?>" 
                                    data-toggle="modal" data-target="#confirmDeleteModal" 
                                    title="Hapus Data"
                                    >
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        <?php 
                            endforeach;
                        else: 
                        ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data siswa tersedia.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Konfirmasi Penghapusan</h4>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data siswa **<span id="deleteSiswaName"></span> (NISN: <span id="deleteSiswaNisn"></span>)**? 
                <br><br>
                <span class="text-danger">PERINGATAN: Penghapusan data siswa akan **menghapus semua riwayat pembayaran SPP** yang terkait. Tindakan ini tidak dapat dibatalkan.</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <a class="btn btn-danger" id="btnDeleteConfirm">Hapus Permanen</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Skrip untuk menangani pengisian data di modal Edit
    $('#SiswaModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var action = button.data('action');
        var modal = $(this);
        var form = modal.find('#SiswaForm');

        modal.find('.modal-title').text(action === 'add' ? 'Tambah Siswa Baru' : 'Edit Data Siswa');
        
        if (action === 'edit') {
            // Isi data untuk mode Edit
            var id = button.data('id');
            var nisn = button.data('nisn');
            var nama = button.data('nama');
            var id_kelas = button.data('kelas');
            var id_ta = button.data('ta');

            form.attr('action', form.data('edit-url') + '/' + id); // Atur URL Edit
            modal.find('#id_siswa').val(id);
            modal.find('#nisn').val(nisn);
            modal.find('#nama_siswa').val(nama);
            modal.find('#id_kelas').val(id_kelas);
            modal.find('#id_ta').val(id_ta);
        } else {
            // Reset form untuk mode Add
            form.attr('action', form.data('add-url')); // Atur URL Add
            form[0].reset();
            modal.find('#id_siswa').val('');
        }
    });

    // Skrip untuk menangani pembersihan form saat modal ditutup (opsional)
    $('#SiswaModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('#SiswaForm').attr('action', $(this).find('#SiswaForm').data('add-url'));
    });
</script>

