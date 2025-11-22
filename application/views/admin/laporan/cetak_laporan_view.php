<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="<?php echo base_url('assets/vendors/bootstrap/dist/css/bootstrap.min.css'); ?>">
    
    <style>
        /* Gaya khusus untuk pencetakan */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container-fluid {
            width: 95%;
            margin: auto;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        h3.nama-sekolah {
            text-align: center;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.2em;
        }
        .keterangan {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.1em;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .table-laporan th, .table-laporan td {
            border: 1px solid #000 !important;
            padding: 5px;
            font-size: 11px;
        }
        .table-laporan {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .tanda-tangan {
            margin-top: 30px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    
    <h2>LAPORAN PEMBAYARAN SPP</h2>
    
    <h3 class="nama-sekolah">
        <?php 
        // Menggunakan properti nama_sekolah dari objek yang dikirim oleh Profil_sekolah_model->get_profil()
        echo $profil_sekolah->nama_sekolah ?? 'NAMA SEKOLAH BELUM DISETEL'; 
        ?>
    </h3> 
    
    <div class="keterangan">
        <?= $keterangan ?? 'Seluruh Riwayat Transaksi'; ?>
    </div>

    <p class="no-print">
        <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> Cetak Dokumen</button>
        <button onclick="window.close()" class="btn btn-default btn-sm">Tutup</button>
    </p>

    <table class="table table-bordered table-laporan">
        <thead>
            <tr>
                <th width="5%" class="text-center">No.</th>
                <th width="10%">Tgl Bayar</th>
                <th width="15%">NISN/Nama Siswa</th>
                <th width="10%">Kelas/Jurusan</th>
                <th width="15%">Bulan/Tahun SPP</th>
                <th width="15%" class="text-right">Jumlah Bayar (Rp)</th>
                <th width="18%">Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_pemasukan = 0;
            if (isset($riwayat) && !empty($riwayat)):
                $no = 1;
                foreach ($riwayat as $row):
                    if (!is_object($row) || !property_exists($row, 'jumlah_bayar')) continue;
                    
                    $total_pemasukan += $row->jumlah_bayar;
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= date('d M Y', strtotime($row->tgl_bayar ?? '')); ?></td>
                <td>
                    <?= $row->nisn ?? 'N/A'; ?> / 
                    <?= $row->nama_lengkap ?? 'N/A'; ?>
                </td>
                <td><?= $row->nama_kelas ?? 'N/A'; ?> (<?= $row->jurusan ?? 'N/A'; ?>)</td>
                <td><?= $row->bulan_dibayar ?? 'N/A'; ?> <?= $row->tahun_spp ?? 'N/A'; ?></td>
                <td class="text-right"><?= number_format($row->jumlah_bayar ?? 0, 0, ',', '.'); ?></td>
                <td><?= $row->nama_petugas ?? 'N/A'; ?></td>
            </tr>
            <?php 
                endforeach;
            else:
            ?>
            <tr>
                <td colspan="8" class="text-center">Tidak ada data transaksi ditemukan berdasarkan filter ini.</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PEMASUKAN KOTOR</td>
                <td class="text-right">Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="row tanda-tangan">
        <div class="col-xs-6">
            </div>
        <div class="col-xs-6 text-right" style="float: right; width: 40%;">
            <p>Dibuat di <?= $profil_sekolah->kota_sekolah ?? '[Kota Default]'; ?>, <?= date('d F Y'); ?></p>
            <p>Petugas Laporan,</p>
            <br><br><br>
            
            <p>( <strong><?= $nama_petugas_login ?? 'Petugas Tidak Diketahui'; ?></strong> )</p>
        </div>
    </div>
</div>

<script>
    // Langsung panggil fungsi cetak saat dokumen dimuat
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>