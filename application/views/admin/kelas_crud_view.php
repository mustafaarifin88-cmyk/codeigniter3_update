<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-university"></i> Manajemen Kelas <small>Kelola data seluruh kelas dan jurusan</small></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Daftar Kelas</h2>
                
                <div class="nav navbar-right panel_toolbox">
                    <a href="<?php echo site_url('admin/add_kelas'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Kelas Baru</a>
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
                            <th>Nama Kelas</th>
                            <th>Jurusan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (!empty($kelas)): 
                            foreach ($kelas as $k):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>**<?php echo $k->nama_kelas; ?>**</td>
                            <td><?php echo $k->jurusan; ?></td>
                            <td class="text-center action-buttons">
                                <a href="<?php echo site_url('admin/edit_kelas/' . $k->id_kelas); ?>" class="btn btn-info btn-xs" title="Edit Data"><i class="fa fa-pencil"></i> Edit</a>
                                
                                <button type="button" class="btn btn-danger btn-xs btn-delete" 
                                    data-id="<?php echo $k->id_kelas; ?>" 
                                    data-nama="<?php echo $k->nama_kelas . ' - ' . $k->jurusan; ?>" 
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
                            <td colspan="4" class="text-center">Tidak ada data kelas tersedia.</td>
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
                <h4 class="modal-title" id="myModalLabel">Konfirmasi Penghapusan Kelas</h4>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus kelas **<span id="deleteKelasName"></span>**?
                <br><br>
                <span class="text-danger">PERINGATAN: Penghapusan kelas akan mempengaruhi semua siswa yang terdaftar di kelas ini. Pastikan tidak ada siswa yang terikat sebelum menghapus.</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <a class="btn btn-danger" id="btnDeleteConfirm">Hapus Permanen</a>
            </div>
        </div>
    </div>
</div>