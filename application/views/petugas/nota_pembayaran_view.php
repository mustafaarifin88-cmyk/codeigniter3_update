<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - <?php echo html_escape($siswa->nama_siswa); ?></title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        .nota-container {
            max-width: 300px; /* Lebar khas struk */
            margin: 0 auto;
            border: 1px dashed #000;
            padding: 10px;
        }
        .header, .footer, .details {
            text-align: center;
            margin-bottom: 10px;
        }
        .details p {
            margin: 2px 0;
            text-align: left;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table th, table td {
            padding: 4px 0;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .total-row td {
            border-top: 1px solid #000;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .hr-dashed {
            border: none;
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        
        /* Print styling */
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .nota-container {
                border: none;
                width: 300px; 
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="nota-container">
        
        <div class="header">
            <?php 
            $logo_filename = isset($profil->logo_sekolah) ? $profil->logo_sekolah : 'default_logo.png';
            $logo_path = base_url('assets/images/logo/' . $logo_filename);
            ?>
            <img src="<?php echo $logo_path; ?>" alt="Logo" style="max-width: 50px; height: auto; margin-bottom: 5px;">
            
            <h4><?php echo isset($profil->nama_sekolah) ? strtoupper(html_escape($profil->nama_sekolah)) : 'NAMA SEKOLAH'; ?></h4>
            <p style="font-size: 10px; margin-top: -5px;"><?php echo isset($profil->alamat_sekolah) ? html_escape($profil->alamat_sekolah) : 'Alamat Sekolah'; ?></p>
        </div>
        
        <hr class="hr-dashed">

        <div class="details">
            <p><strong>Tgl:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
            <p><strong>Petugas:</strong> <?php echo html_escape($petugas_nama); ?></p>
            <p><strong>NISN:</strong> <?php echo html_escape($siswa->nisn); ?></p>
            <p><strong>Nama:</strong> <?php echo html_escape($siswa->nama_lengkap); ?></p>
            <p><strong>Kelas:</strong> <?php echo html_escape($siswa->nama_kelas); ?> <?php echo html_escape($siswa->jurusan); ?></p>

        </div>
        
        <hr class="hr-dashed">

        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">Keterangan</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php $bulan_dibayar_list = []; ?>
                <?php if (isset($detail_transaksi) && is_array($detail_transaksi)): ?>
                    <?php foreach ($detail_transaksi as $detail): ?>
                        <tr>
                            <td>SPP Bulan <?php echo html_escape($detail['bulan_dibayar']) . ' ' . html_escape($detail['tahun_spp']); ?></td>
                            <td class="text-right">Rp <?php echo number_format($detail['jumlah_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php $bulan_dibayar_list[] = html_escape($detail['bulan_dibayar']); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td>TOTAL BAYAR</td>
                    <td class="text-right">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td>UANG DITERIMA</td>
                    <td class="text-right">Rp <?php echo number_format($uang_terima, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td>KEMBALIAN</td>
                    <td class="text-right">Rp <?php echo number_format($uang_kembalian, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Terima kasih atas pembayaran SPP Anda.</p>
            <p style="font-size: 10px;">Mohon simpan nota ini sebagai bukti pembayaran yang sah.</p>
        </div>

        <hr class="hr-dashed">

        <div class="text-center print-btn">
            <button onclick="window.print()" class="btn btn-primary btn-sm" style="padding: 5px 10px;"><i class="fa fa-print"></i> Cetak Struk</button>
            <a href="<?php echo site_url('petugas/pembayaran'); ?>" class="btn btn-default btn-sm" style="padding: 5px 10px;"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
        
    </div>

</body>
</html>