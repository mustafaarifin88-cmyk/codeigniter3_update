<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3><i class="fa fa-history"></i> <?= $title; ?></h3>
            </div>
        </div>

        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Status SPP Tahun Ajaran: **<?= $siswa->tahun_ajaran ?? 'N/A'; ?>**</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        
                        <div class="row tile_count">
                            <div class="col-md-4 col-sm-4 col-xs-6 tile_stats_count">
                                <span class="count_top"><i class="fa fa-money"></i> Tarif SPP Bulanan</span>
                                <div class="count blue">Rp <?= number_format($siswa->jumlah_pembayaran ?? 0, 0, ',', '.'); ?></div>
                                <span class="count_bottom">Per bulan</span>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-6 tile_stats_count">
                                <span class="count_top"><i class="fa fa-calendar-times-o"></i> Bulan Tertunggak</span>
                                <div class="count red"><?= $status_spp['count_tertunggak'] ?? 0; ?></div>
                                <span class="count_bottom">Bulan</span>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-6 tile_stats_count">
                                <span class="count_top"><i class="fa fa-check-square-o"></i> Terakhir Lunas</span>
                                <div class="count green"><?= $status_spp['last_paid_month'] ?? 'N/A'; ?></div>
                                <span class="count_bottom">Bulan Lunas Terakhir</span>
                            </div>
                        </div>

                        <hr>
                        
                        <h4>Status Bulanan (Total Lunas: Rp <?= number_format($siswa->jumlah_pembayaran ?? 0, 0, ',', '.'); ?>)</h4>
                        <div class="row">
                            <?php 
                            // Daftar bulan dalam satu TA (Juli - Juni)
                            $bulan_ta = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 
                                         'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
                            
                            $riwayat_per_bulan = $riwayat_pembayaran_per_bulan ?? [];
                            $tarif = $siswa->jumlah_pembayaran ?? 0;
                            ?>
                            
                            <?php foreach ($bulan_ta as $bulan): ?>
                                <?php
                                $status_text = 'BELUM BAYAR';
                                $status_class = 'danger'; // Merah
                                $total_bayar = 0;
                                $tgl_terakhir = '-';
                                
                                if (isset($riwayat_per_bulan[$bulan])) {
                                    $total_bayar = $riwayat_per_bulan[$bulan]['total_dibayar'];
                                    $tgl_terakhir = date('d M Y', strtotime($riwayat_per_bulan[$bulan]['tgl_terakhir_bayar']));
                                    
                                    if ($total_bayar >= $tarif) {
                                        $status_text = 'LUNAS';
                                        $status_class = 'success'; // Hijau
                                    } elseif ($total_bayar > 0) {
                                        $status_text = 'CICIL (' . number_format($total_bayar, 0, ',', '.') . ')';
                                        $status_class = 'warning'; // Kuning
                                    }
                                }
                                ?>
                                <div class="col-md-2 col-sm-3 col-xs-6" style="margin-bottom: 10px;">
                                    <div class="alert alert-<?= $status_class; ?> text-center" role="alert" style="padding: 10px;">
                                        <strong><?= $bulan; ?></strong>
                                        <br>
                                        <small><?= $status_text; ?></small>
                                        <br>
                                        <small class="text-muted" title="Tanggal terakhir bayar"><?= $tgl_terakhir; ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Detail Riwayat Transaksi</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="table-responsive">
                            <table id="datatable-responsive" class="table table-striped jambo_table bulk_action dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>ID Bayar</th>
                                        <th>Bulan SPP</th>
                                        <th>Tahun SPP</th>
                                        <th>Jumlah Bayar</th>
                                        <th>Tgl. Bayar</th>
                                        <th>Petugas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; if (empty($riwayat_transaksi)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada transaksi pembayaran yang tercatat untuk TA ini.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($riwayat_transaksi as $r): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $r->id_pembayaran; ?></td>
                                            <td><?= $r->bulan_dibayar; ?></td>
                                            <td><?= $r->tahun_spp; ?></td>
                                            <td>Rp <?= number_format($r->jumlah_bayar, 0, ',', '.'); ?></td>
                                            <td><?= date('d M Y', strtotime($r->tgl_bayar)); ?></td>
                                            <td><?= $r->nama_petugas; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>

<?php 
/* PENTING: Pastikan Anda memuat script DataTables di templates/footer. 
    Contoh:
    <script>
        $(document).ready(function() {
            $('#datatable-responsive').DataTable();
        });
    </script>
*/
?>