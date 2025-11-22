<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h2><i class="fa fa-history"></i> Histori Pembayaran Saya</h2>
            <p>Daftar transaksi pembayaran SPP yang telah Anda proses.</p>
            <hr>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="5%">No.</th>
                                    <th>Tgl Bayar</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas/Jurusan</th>
                                    <th>Bulan/Tahun SPP</th>
                                    <th class="text-right">Jumlah Bayar (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if (isset($riwayat) && !empty($riwayat)):
                                    foreach ($riwayat as $row): 
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= date('d M Y', strtotime($row->tgl_bayar ?? '')); ?></td>
                                    <td><?= $row->nisn ?? 'N/A'; ?></td>
                                    <td><?= $row->nama_lengkap ?? 'N/A'; ?></td>
                                    <td><?= $row->nama_kelas ?? 'N/A'; ?> (<?= $row->jurusan ?? 'N/A'; ?>)</td>
                                    <td><?= $row->bulan_dibayar ?? 'N/A'; ?> <?= $row->tahun_spp ?? 'N/A'; ?></td>
                                    <td class="text-right"><?= number_format($row->jumlah_bayar ?? 0, 0, ',', '.'); ?></td>
                                </tr>
                                <?php 
                                    endforeach;
                                else:
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center">Anda belum memproses transaksi pembayaran SPP.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>