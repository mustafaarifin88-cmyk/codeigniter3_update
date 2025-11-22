<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-calendar"></i> Manajemen Tahun Ajaran <small>Kelola periode akademik dan tarif SPP/BPP</small></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Daftar Tahun Ajaran</h2>
                
                <div class="nav navbar-right panel_toolbox">
                    <a href="<?php echo site_url('admin/add_ta'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Tahun Ajaran Baru</a>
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
                            <th>Tahun Ajaran</th>
                            <th>Tarif SPP (Per Bulan)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (!empty($ta)): 
                            foreach ($ta as $t):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>**<?php echo $t->tahun_ajaran; ?>**</td>
                            <td>Rp. <?php echo number_format($t->jumlah_pembayaran, 0, ',', '.'); ?></td>
                            <td class="text-center action-buttons">
                                <a href="<?php echo site_url('admin/edit_ta/' . $t->id_ta); ?>" class="btn btn-info btn-xs" title="Edit Data"><i class="fa fa-pencil"></i> Edit</a>
                                
                                <button type="button" class="btn btn-danger btn-xs btn-delete" 
                                    data-id="<?php echo $t->id_ta; ?>" 
                                    data-nama="<?php echo $t->tahun_ajaran; ?>" 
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
                            <td colspan="4" class="text-center">Tidak ada data tahun ajaran tersedia.</td>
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
                <h4 class="modal-title" id="myModalLabel">Konfirmasi Penghapusan Tahun Ajaran</h4>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus Tahun Ajaran **<span id="deleteTAName"></span>**?
                <br><br>
                <span class="text-danger">PERINGATAN: Penghapusan data ini akan memutuskan tautan tarif SPP pada Siswa yang terikat. Pastikan tidak ada Siswa yang menggunakan Tahun Ajaran ini sebelum menghapus.</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <a class="btn btn-danger" id="btnDeleteConfirm">Hapus Permanen</a>
            </div>
        </div>
    </div>
</div>
