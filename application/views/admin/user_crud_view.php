<div class="page-title">
    <div class="title_left">
        <h3><i class="fa fa-users"></i> Manajemen Pengguna <small>Kelola data Administrator dan Petugas</small></h3>
    </div>
</div>

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Daftar Pengguna Aktif</h2>
                
                <div class="nav navbar-right panel_toolbox">
                    <a href="<?php echo site_url('admin/add_user'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Pengguna Baru</a>
                </div>
                <div class="clearfix"></div>
            </div>
            
            <div class="x_content">
                
                <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (!empty($users)): 
                            foreach ($users as $user):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="text-center">
                                <img src="<?php echo base_url('assets/images/profile/' . $user->foto_profil); ?>" 
                                    alt="Foto Profil" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            </td>
                            <td><?php echo $user->nama_user; ?></td>
                            <td><?php echo $user->username; ?></td>
                            <td>
                                <?php 
                                // Tampilkan label berdasarkan data level
                                // Level 'petugas' disimpan sebagai 'petugas' di DB (sesuai koreksi terakhir)
                                
                                $level = strtolower($user->level);
                                if ($level == 'admin'): 
                                ?>
                                    <span class="label label-danger">Administrator</span>
                                <?php elseif ($level == 'petugas'):
                                ?>
                                    <span class="label label-primary">Petugas</span>
                                <?php else: // Fallback, jika ada data level yang aneh
                                ?>
                                    <span class="label label-warning">Tidak Dikenal</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center action-buttons">
                                <a href="<?php echo site_url('admin/edit_user/' . $user->id_user); ?>" class="btn btn-info btn-xs" title="Edit Data"><i class="fa fa-pencil"></i> Edit</a>
                                
                                <button type="button" class="btn btn-danger btn-xs btn-delete" 
                                    data-id="<?php echo $user->id_user; ?>" 
                                    data-nama="<?php echo $user->nama_user; ?>" 
                                    data-toggle="modal" data-target="#confirmDeleteModal" 
                                    title="Hapus Data"
                                    <?php echo ($user->id_user == $this->session->userdata('id_user')) ? 'disabled' : ''; // Tidak bisa menghapus diri sendiri ?>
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
                            <td colspan="6" class="text-center">Tidak ada data pengguna tersedia.</td>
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
                Apakah Anda yakin ingin menghapus pengguna **<span id="deleteUserName"></span>**? Data ini tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <a class="btn btn-danger" id="btnDeleteConfirm">Hapus Permanen</a>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTables
        $('#datatable-responsive').DataTable();

        // Event listener untuk tombol hapus (di modal)
        $('#confirmDeleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var userId = button.data('id');
            var userName = button.data('nama');
            var modal = $(this);

            modal.find('#deleteUserName').text(userName);
            
            // Set URL hapus pada tombol konfirmasi di modal
            // Pastikan URL 'admin/delete_user/' benar
            var deleteUrl = '<?php echo site_url('admin/delete_user/'); ?>' + userId;
            modal.find('#btnDeleteConfirm').attr('href', deleteUrl);
        });
    });
</script>