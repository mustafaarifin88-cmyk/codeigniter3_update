<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="fa fa-file-text"></i> <?= $title; ?></h1>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8 col-md-10">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Filter Laporan Pembayaran
                </div>
                <div class="panel-body">
                    <form action="<?= base_url('admin/tampilkan_laporan'); ?>" method="POST" id="formLaporan">
                        
                        <div class="form-group">
                            <label>Pilih Jenis Filter Laporan:</label>
                            <select class="form-control" name="filter_jenis" id="filterJenis" required>
                                <option value="">-- Pilih Jenis Filter --</option>
                                <option value="ta">Per Tahun Ajaran</option>
                                <option value="bulan">Per Bulan dan Tahun SPP</option>
                                <option value="tanggal">Per Rentang Tanggal Bayar</option>
                            </select>
                        </div>
                        
                        <hr>
                        
                        <div id="filterTa" class="filter-group">
                            <h4>Filter Tahun Ajaran</h4>
                            <div class="form-group">
                                <label for="tahun_ajaran">Tahun Ajaran</label>
                                <select class="form-control" name="tahun_ajaran" id="tahun_ajaran">
                                    <option value="">-- Pilih Tahun Ajaran --</option>
                                    <?php 
                                    if (isset($tahun_ajaran) && is_array($tahun_ajaran)):
                                        foreach ($tahun_ajaran as $ta): ?>
                                            <option value="<?= $ta->tahun_ajaran; ?>">
                                                <?= $ta->tahun_ajaran; ?>
                                            </option>
                                    <?php 
                                        endforeach;
                                    endif;
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div id="filterBulan" class="filter-group" style="display:none;">
                            <h4>Filter Per Bulan dan Tahun SPP</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="bulan">Bulan</label>
                                        <select class="form-control" name="bulan" id="bulan">
                                            <option value="">-- Pilih Bulan --</option>
                                            <?php
                                            $bulan_array = [
                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                            ];
                                            foreach ($bulan_array as $key => $value): ?>
                                                <option value="<?= $key; ?>"><?= $value; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tahun_spp">Tahun SPP</label>
                                        <select class="form-control" name="tahun_spp" id="tahun_spp">
                                            <option value="">-- Pilih Tahun --</option>
                                            <?php 
                                            // Menampilkan tahun dari tahun sekarang sampai 5 tahun ke belakang
                                            $tahun_sekarang = date('Y');
                                            for ($i = $tahun_sekarang; $i >= $tahun_sekarang - 5; $i--): ?>
                                                <option value="<?= $i; ?>"><?= $i; ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="filterTanggal" class="filter-group" style="display:none;">
                            <h4>Filter Rentang Tanggal Bayar</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tgl_awal">Tanggal Awal</label>
                                        <input type="date" class="form-control" name="tgl_awal" id="tgl_awal">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tgl_akhir">Tanggal Akhir</label>
                                        <input type="date" class="form-control" name="tgl_akhir" id="tgl_akhir">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tampilkan Laporan</button>
                        <a href="<?= base_url('admin/laporan'); ?>" class="btn btn-default">Reset</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

