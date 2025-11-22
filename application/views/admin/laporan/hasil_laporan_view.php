<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="fa fa-list-alt"></i> <?= $title; ?></h1>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Laporan Transaksi Pembayaran SPP</h4>
                    <p class="text-muted">Keterangan Filter: <strong><?= $keterangan ?? 'Semua Data'; ?></strong></p>
                </div>
                <div class="panel-body">

                    <div class="mb-3">
                        <?php
                        // Membangun query string dari filter POST yang sebelumnya digunakan
                        $filter_query = http_build_query([
                            'filter_jenis' => $this->input->post('filter_jenis'),
                            'tgl_awal'     => $this->input->post('tgl_awal'),
                            'tgl_akhir'    => $this->input->post('tgl_akhir'),
                            'bulan'        => $this->input->post('bulan'),
                            'tahun_spp'    => $this->input->post('tahun_spp'),
                            'tahun_ajaran' => $this->input->post('tahun_ajaran')
                        ]);
                        ?>
                        <a href="<?= base_url('admin/cetak_laporan?' . $filter_query); ?>" 
                           target="_blank" class="btn btn-success">
                           <i class="fa fa-print"></i> Cetak Laporan (Print)
                        </a>
                        <a href="<?= base_url('admin/laporan'); ?>" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Kembali ke Filter
                        </a>
                    </div>
                    
                    <hr>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="dataTableLaporan">
                            <thead>
                                <tr>
                                    <th width="5%">No.</th>
                                    <th width="10%">Tgl Bayar</th>h>
                                    <th width="15%">NISN/Nama Siswa</th>
                                    <th width="10%">Kelas/Jurusan</th>
                                    <th width="10%">Bulan/Tahun SPP</th>
                                    <th width="10%">Jumlah Bayar</th>
                                    <th width="15%">Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_pemasukan = 0;
                                if (isset($riwayat) && !empty($riwayat)):
                                    $no = 1;
                                    foreach ($riwayat as $row):
                                        // Pastikan properti yang diperlukan ada sebelum diakses
                                        if (!is_object($row) || !property_exists($row, 'jumlah_bayar')) continue;
                                        
                                        $total_pemasukan += $row->jumlah_bayar;
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= date('d M Y', strtotime($row->tgl_bayar ?? '')); ?></td>
                                    <td>
                                        <?= $row->nisn ?? 'N/A'; ?> / 
                                        <strong><?= $row->nama_lengkap ?? 'N/A'; ?></strong>
                                    </td>
                                    <td><?= $row->nama_kelas ?? 'N/A'; ?> (<?= $row->jurusan ?? 'N/A'; ?>)</td>
                                    <td><?= $row->bulan_dibayar ?? 'N/A'; ?> <?= $row->tahun_spp ?? 'N/A'; ?></td>
                                    <td><span class="pull-right">Rp <?= number_format($row->jumlah_bayar ?? 0, 0, ',', '.'); ?></span></td>
                                    <td><?= $row->nama_petugas ?? 'N/A'; ?></td>
                                </tr>
                                <?php 
                                    endforeach;
                                else:
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data transaksi ditemukan berdasarkan filter yang dipilih.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-right">TOTAL PEMASUKAN</th>
                                    <th><span class="pull-right">Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></span></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<?php 
// ASUMSI: Script DataTable/jQuery dimuat di footer.php
/*
<script>
$(document).ready(function() {
    $('#dataTableLaporan').DataTable({
        responsive: true,
        paging: false, // Biasanya laporan tidak menggunakan pagination
        searching: true,
        info: false,
        order: [[0, 'asc']]
    });
});
</script>
*/
?>