<div class="row">
    <div class="col-md-5 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-search"></i> Pencarian Siswa</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form method="POST" action="<?php echo site_url('petugas/cari_siswa'); ?>" class="form-horizontal form-label-left">
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="nisn">
                            NISN <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="nisn" name="nisn" required="required" class="form-control col-md-7 col-xs-12" placeholder="Masukkan 10 digit NISN">
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </div>
                </form>
                
                <div class="ln_solid"></div>

                <?php if (isset($siswa) && $siswa): ?>
                    <h4 class="text-success"><i class="fa fa-info-circle"></i> Data Siswa</h4>
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th>Nama Siswa</th>
                            <td><?php echo html_escape($siswa->nama_lengkap); ?></td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td><?php echo html_escape($siswa->nisn); ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><?php echo html_escape($siswa->nama_kelas); ?> <?php echo html_escape($siswa->jurusan); ?></td>
                        </tr>
                       
                        <tr>
                            <th>Tahun Ajaran</th>
                            <td><?php echo html_escape($siswa->tahun_ajaran); ?></td>
                        </tr>
                        <tr>
                            <th>Tarif SPP/Bulan</th>
                            <td>
                                <strong>Rp <?php echo number_format($siswa->jumlah_pembayaran, 0, ',', '.'); ?></strong>
                                <input type="hidden" id="tarif_spp_raw" value="<?php echo html_escape((int)$siswa->jumlah_pembayaran); ?>">
                            </td>
                        </tr>
                    </table>
                <?php elseif ($this->session->flashdata('error')): ?>
                    <div class="alert alert-warning">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Silakan masukkan NISN untuk memulai transaksi.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-credit-card"></i> Proses Pembayaran</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <?php if (isset($siswa) && $siswa): ?>

                    <form method="POST" action="<?php echo site_url('petugas/proses_pembayaran'); ?>">
                        <input type="hidden" name="id_siswa" value="<?php echo html_escape($siswa->id_siswa); ?>">
                        <input type="hidden" name="tarif_spp" value="<?php echo html_escape((int)$siswa->jumlah_pembayaran); ?>">

                        <h4 class="text-primary"><i class="fa fa-calendar"></i> Status Tagihan SPP (Tahun Ajaran <?php echo html_escape($siswa->tahun_ajaran); ?>)</h4>
                        <table class="table table-striped table-bordered" id="tagihan-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Bulan/Tahun</th>
                                    <th>Status Tagihan</th>
                                    <th>Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $months = [
                                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
                                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'
                                ];
                                // KUNCI: Pastikan $tarif diambil sebagai integer
                                $tarif = (int)$siswa->jumlah_pembayaran; 
                                ?>
                                
                                <?php foreach ($months as $bulan): ?>
                                    <?php
                                        // Tentukan tahun SPP untuk bulan ini
                                        $tahun_spp = (in_array($bulan, ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'])) ? $siswa->tahun_awal : $siswa->tahun_akhir;

                                        $riwayat = isset($riwayat_pembayaran[$bulan]) ? $riwayat_pembayaran[$bulan] : null;
                                        $sudah_bayar = $riwayat ? $riwayat['total_dibayar'] : 0;
                                        $sisa_tagihan = $tarif - $sudah_bayar;

                                        $is_lunas = ($sisa_tagihan <= 0);
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if (!$is_lunas): ?>
                                                <input type="checkbox" name="bulan_bayar[]" value="<?php echo $bulan; ?>" class="flat">
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $bulan . ' ' . $tahun_spp; ?></td>
                                        <td>
                                            <?php if ($is_lunas): ?>
                                                <span class="label label-success">LUNAS</span>
                                                <br><small class="text-muted">(Tgl: <?php echo date('d M Y', strtotime($riwayat['tgl_terakhir_bayar'])); ?>)</small>
                                            <?php elseif ($sudah_bayar > 0): ?>
                                                <span class="label label-warning">CICIL</span>
                                                <br><small>Bayar: Rp <?php echo number_format($sudah_bayar, 0, ',', '.'); ?></small>
                                                <br><small>Sisa: Rp <?php echo number_format($sisa_tagihan, 0, ',', '.'); ?></small>
                                            <?php else: ?>
                                                <span class="label label-danger">BELUM BAYAR</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!$is_lunas): ?>
                                                <input type="text" 
                                                        name="jumlah[<?php echo $bulan; ?>]" 
                                                        id="jumlah-<?php echo $bulan; ?>"
                                                        class="form-control input-sm input-cicilan"
                                                        data-riwayat="<?php echo $sudah_bayar; ?>"
                                                        value="0"
                                                        readonly
                                                        placeholder="0">
                                            <?php else: ?>
                                                <small class="text-success">Sudah Lunas</small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="ln_solid"></div>

                        <div class="well">
                            <div class="form-group row">
                                <label class="col-md-5 col-sm-5 col-xs-12 control-label">Total Pembayaran</label>
                                <div class="col-md-7 col-sm-7 col-xs-12">
                                    <h3 id="total_tagihan_display" class="text-primary pull-right">Rp 0</h3>
                                    <input type="hidden" name="total_tagihan_raw" id="total_tagihan_raw" value="0">
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-md-5 col-sm-5 col-xs-12 control-label" for="uang_terima">Uang Diterima <span class="required">*</span></label>
                                <div class="col-md-7 col-sm-7 col-xs-12">
                                    <input type="text" id="uang_terima" name="uang_terima" required="required" class="form-control" placeholder="0">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-5 col-sm-5 col-xs-12 control-label">Uang Kembalian</label>
                                <div class="col-md-7 col-sm-7 col-xs-12">
                                    <h3 id="uang_kembalian_display" class="text-success pull-right">Rp 0</h3>
                                    <input type="hidden" name="uang_kembalian_raw" id="uang_kembalian_raw" value="0">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" id="btn-proses-bayar" class="btn btn-lg btn-success pull-right" disabled><i class="fa fa-check"></i> Proses & Cetak Nota</button>
                        </div>
                    </form>
                    
                <?php else: ?>
                    <p class="text-center text-muted">Silakan cari data siswa terlebih dahulu di panel sebelah kiri.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Skrip fungsionalitas perhitungan dan centang/uncentang
    // (calculateTotal(), toggleCicilanInput(), dan event listeners)
    // sudah dipindahkan dan terpusat di application/views/templates/footer.php.
</script>