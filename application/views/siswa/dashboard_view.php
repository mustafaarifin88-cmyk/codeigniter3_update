<div class="container-fluid">
    <h2>Selamat Datang, <?= $siswa->nama_lengkap ?? 'Siswa'; ?>! 👋</h2>
    <p>Anda login sebagai Siswa.</p>
    <hr>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Dasar</h6>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td>NISN</td>
                    <td>:</td>
                    <td><?= $siswa->nisn ?? '-'; ?></td>
                </tr>
                <tr>
                    <td>Kelas / Jurusan</td>
                    <td>:</td>
                    <td><?= $siswa->nama_kelas ?? '-'; ?> / <?= $siswa->jurusan ?? '-'; ?></td>
                </tr>
                <tr>
                    <td>Tahun Ajaran</td>
                    <td>:</td>
                    <td><?= $siswa->tahun_ajaran ?? '-'; ?></td>
                </tr>
                <tr>
                    <td>SPP per Bulan</td>
                    <td>:</td>
                    <td>Rp <?= number_format($siswa->jumlah_pembayaran ?? 0, 0, ',', '.'); ?></td>
                </tr>
            </table>
        </div>
    </div>
    
    <div class="alert alert-info mt-4">
        Gunakan menu **Riwayat Pembayaran** untuk melihat semua transaksi yang telah Anda lakukan.
    </div>

</div>