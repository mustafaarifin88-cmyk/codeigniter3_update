<script>
// Pastikan skrip berjalan setelah dokumen selesai dimuat (jQuery ready)
$(document).ready(function() {
    
    // 1. Tangani klik pada tombol 'Cek Pembaruan' di sidebar
    // ID tombol: #check-update-btn ada di views/templates/sidebar.php
    $('#check-update-btn').on('click', function(e) {
        e.preventDefault();
        
        // Tampilkan loading di modal sebelum AJAX dimulai
        $('#updateModal .modal-body').html('<div class="text-center"><p class="lead">Memeriksa pembaruan...</p><i class="fa fa-spinner fa-spin fa-3x fa-fw"></i></div>');
        $('#updateModal').modal('show');

        // Tampilkan progress bar Gentelella
        NProgress.start(); 

        $.ajax({
            url: '<?php echo site_url('updater/check_update'); ?>',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                NProgress.done();

                let message = '';
                if (data.status === 'available') {
                    // Jika pembaruan tersedia
                    let featureList = data.features.map(f => `<li>${f}</li>`).join('');
                    
                    message = `
                        <p class="lead text-warning"><i class="fa fa-exclamation-triangle"></i> Versi Terbaru **${data.latest}** Tersedia!</p>
                        <p>Versi Anda saat ini: **${data.current}**</p>
                        <hr>
                        <h4>Fitur Terbaru:</h4>
                        <ul class="list-unstyled">
                            ${featureList}
                        </ul>
                        <hr>
                        <p>Tekan **"Perbarui Sekarang"** untuk mengunduh file update. Anda perlu menimpa file secara manual.</p>
                        <button id="update-now-btn" class="btn btn-success"><i class="fa fa-download"></i> Perbarui Sekarang</button>
                        <button class="btn btn-default" data-dismiss="modal">Abaikan</button>
                    `;
                } else {
                    // Jika sudah versi terbaru
                    message = `
                        <p class="lead text-success"><i class="fa fa-check-circle"></i> Aplikasi Anda Sudah Versi Terbaru (${data.current})</p>
                        <p>Tidak ada pembaruan yang tersedia dari server saat ini.</p>
                        <hr>
                        <button class="btn btn-default" data-dismiss="modal">Tutup</button>
                    `;
                }
                
                // Isi konten dan tampilkan Modal
                $('#updateModal .modal-body').html(message);
                
                // 2. Tangani klik untuk tombol 'Perbarui Sekarang'
                if (data.status === 'available') {
                    $('#update-now-btn').on('click', function() {
                        
                        // Logika semi-otomatis: Arahkan user untuk mengunduh file ZIP
                        alert('Proses pembaruan dimulai. File ZIP akan diunduh. Harap ikuti instruksi manual untuk menimpa folder "application/" dan "system/".');
                        
                        // Buka link download ZIP di tab baru
                        window.open(data.file_url, '_blank'); 
                        
                        // Tutup modal setelah mengarahkan user
                        $('#updateModal').modal('hide'); 
                    });
                }
            },
            error: function(xhr, status, error) {
                NProgress.done();
                // Tampilkan pesan error jika koneksi ke ci3_depo gagal
                $('#updateModal .modal-body').html('<p class="text-danger"><i class="fa fa-warning"></i> Gagal menghubungi server pembaruan. Pastikan ci3_depo berjalan. (' + status + ')</p>');
                // Modal sudah dibuka di awal, jadi tidak perlu buka lagi.
            }
        });
    });
});
</script>