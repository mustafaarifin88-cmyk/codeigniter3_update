</div>
    </div>
    <footer>
        <div class="pull-right">
            CI3 Multi Login Project - Template by <a href="https://colorlib.com">Colorlib</a>
        </div>
        <div class="clearfix"></div>
    </footer>
    </div>
</div>

<script src="<?php echo base_url('assets/vendors/jquery/dist/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendors/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendors/fastclick/lib/fastclick.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendors/nprogress/nprogress.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendors/iCheck/icheck.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendors/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/build/js/custom.min.js'); ?>"></script>

<?php if (isset($title) && in_array($title, ['Manajemen Pengguna', 'Manajemen Siswa', 'Manajemen Kelas', 'Manajemen Tahun Ajaran'])): ?>

    <script>
        $(document).ready(function() {
            // 1. Inisialisasi DataTables untuk SEMUA halaman CRUD
            if ($.fn.DataTable) {
                $('#datatable-responsive').DataTable();
            }

            // 2. Event listener untuk Modal Konfirmasi Hapus
            $('#confirmDeleteModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var nama = button.data('nama');
                var modal = $(this);
                var deleteUrl = '';

                // Hapus konten dinamis dari modal sebelumnya
                modal.find('#deleteUserName, #deleteSiswaName, #deleteSiswaNisn, #deleteKelasName, #deleteTAName').text('');
                modal.find('.text-danger').show(); // Tampilkan peringatan default

                // Logika berdasarkan Judul Halaman ($title)
                var pageTitle = '<?php echo $title; ?>';

                if (pageTitle === 'Manajemen Pengguna') {
                    modal.find('.modal-title').text('Konfirmasi Penghapusan Pengguna');
                    modal.find('.modal-body').html('Apakah Anda yakin ingin menghapus pengguna **<span id="deleteUserName"></span>**? Tindakan ini tidak dapat dibatalkan.');
                    modal.find('#deleteUserName').text(nama);
                    deleteUrl = '<?php echo site_url('admin/delete_user/'); ?>' + id;

                } else if (pageTitle === 'Manajemen Siswa') {
                    var nisn = button.data('nisn');
                    modal.find('.modal-title').text('Konfirmasi Penghapusan Siswa');
                    var warningHtml = 'Apakah Anda yakin ingin menghapus data siswa **<span id="deleteSiswaName"></span> (NISN: <span id="deleteSiswaNisn"></span>)**? <br><br><span class="text-danger">PERINGATAN: Penghapusan data siswa akan menghapus semua riwayat pembayaran SPP yang terkait. Tindakan ini tidak dapat dibatalkan.</span>';
                    modal.find('.modal-body').html(warningHtml);
                    modal.find('#deleteSiswaName').text(nama);
                    modal.find('#deleteSiswaNisn').text(nisn);
                    deleteUrl = '<?php echo site_url('admin/delete_siswa/'); ?>' + id;
                
                } else if (pageTitle === 'Manajemen Kelas') {
                    modal.find('.modal-title').text('Konfirmasi Penghapusan Kelas');
                    var warningHtml = 'Apakah Anda yakin ingin menghapus kelas **<span id="deleteKelasName"></span>**? <br><br><span class="text-danger">PERINGATAN: Penghapusan kelas akan mempengaruhi siswa yang terdaftar. Kelas hanya bisa dihapus jika tidak ada siswa yang terikat.</span>';
                    modal.find('.modal-body').html(warningHtml);
                    modal.find('#deleteKelasName').text(nama);
                    deleteUrl = '<?php echo site_url('admin/delete_kelas/'); ?>' + id;

                } else if (pageTitle === 'Manajemen Tahun Ajaran') {
                    modal.find('.modal-title').text('Konfirmasi Penghapusan Tahun Ajaran');
                    var warningHtml = 'Apakah Anda yakin ingin menghapus Tahun Ajaran **<span id="deleteTAName"></span>**? <br><br><span class="text-danger">PERINGATAN: Penghapusan data ini akan memutuskan tautan tarif SPP pada Siswa yang terikat. Tahun Ajaran hanya bisa dihapus jika tidak ada siswa yang terikat.</span>';
                    modal.find('.modal-body').html(warningHtml);
                    modal.find('#deleteTAName').text(nama);
                    deleteUrl = '<?php echo site_url('admin/delete_ta/'); ?>' + id;
                }

                // Tetapkan URL hapus ke tombol konfirmasi
                modal.find('#btnDeleteConfirm').attr('href', deleteUrl);
            });
        });
    </script>

<?php endif; ?>

<?php if (isset($title) && $title === 'Form Pembayaran SPP'): ?>
    <script>
        $(document).ready(function() {
            
            // FUNGSI UNTUK MENGHITUNG TOTAL TAGIHAN
            function calculateTotal() {
                var totalTagihan = 0;
                
                // Ambil uang diterima dengan aman, pastikan formatnya angka
                var uangTerimaVal = $('#uang_terima').val() || ''; 
                var uangTerima = parseInt(uangTerimaVal.replace(/\./g, '')) || 0;
                
                // Iterasi setiap checkbox bulan yang dicentang
                $('input[name="bulan_bayar[]"]:checked').each(function() {
                    var bulan = $(this).val();
                    var inputId = '#jumlah-' + bulan;
                    
                    // Ambil nilai bayar untuk bulan tersebut dengan aman
                    var jumlahBayarVal = $(inputId).val() || '';
                    var jumlahBayar = parseInt(jumlahBayarVal.replace(/\./g, '')) || 0;
                    totalTagihan += jumlahBayar;
                });

                // Hitung kembalian
                var uangKembali = uangTerima - totalTagihan;

                // Tampilkan total tagihan
                $('#total_tagihan_display').text('Rp ' + totalTagihan.toLocaleString('id-ID'));
                $('#total_tagihan_raw').val(totalTagihan);

                // Tampilkan kembalian
                var kembalianText = 'Rp ' + Math.abs(uangKembali).toLocaleString('id-ID');
                
                if (totalTagihan === 0) {
                     $('#uang_kembalian_display').text('Rp 0');
                     $('#uang_kembalian_display').removeClass('text-danger').addClass('text-success');
                     $('#uang_kembalian_raw').val(0);
                     $('#btn-proses-bayar').prop('disabled', true);
                     return;
                }

                if (uangKembali >= 0) {
                    $('#uang_kembalian_display').text(kembalianText);
                    $('#uang_kembalian_display').removeClass('text-danger').addClass('text-success');
                    $('#uang_kembalian_raw').val(uangKembali);
                    $('#btn-proses-bayar').prop('disabled', false); 
                } else {
                    $('#uang_kembalian_display').text('Kurang ' + kembalianText);
                    $('#uang_kembalian_display').removeClass('text-success').addClass('text-danger');
                    $('#uang_kembalian_raw').val(uangKembali);
                    $('#btn-proses-bayar').prop('disabled', true); 
                }
            }

            // FUNGSI UNTUK MENGATUR INPUT CICILAN
            function toggleCicilanInput(checkbox) {
                var bulan = $(checkbox).val();
                var inputCicilan = $('#jumlah-' + bulan);
                
                // PERBAIKAN: Gunakan parseInt() yang ketat dan fallback.
                var tarifSppVal = $('#tarif_spp_raw').val() || '';
                var tarifSpp = parseInt(tarifSppVal.replace(/\./g, '')) || 0; 
                
                var riwayatBayar = parseInt(inputCicilan.data('riwayat')) || 0;
                var sisaTagihan = tarifSpp - riwayatBayar;

                if (tarifSpp === 0) {
                    // Peringatan ini muncul jika hidden input tidak terisi angka yang benar
                    alert('Tarif SPP siswa belum ditemukan (Rp 0). Mohon pastikan data Tahun Ajaran dan relasi Siswa sudah benar.');
                    $(checkbox).prop('checked', false);
                    $(checkbox).iCheck('uncheck'); // Pastikan iCheck juga batal centang
                    return;
                }

                if ($(checkbox).is(':checked')) {
                    // Jika dicentang
                    inputCicilan.val(sisaTagihan.toLocaleString('id-ID'));
                    inputCicilan.prop('readonly', false);
                    inputCicilan.attr('required', 'required');
                    inputCicilan.removeAttr('readonly'); 
                    
                } else {
                    // Jika tidak dicentang, kosongkan dan nonaktifkan
                    inputCicilan.val(0);
                    inputCicilan.prop('readonly', true);
                    inputCicilan.removeAttr('required');
                    inputCicilan.off('input'); 
                }
                
                calculateTotal(); 
            }

            // PERBAIKAN UTAMA: Mengganti event 'change' standar dengan event iCheck
            // Event listener: Perubahan pada Checkbox Bulan
            $('input[name="bulan_bayar[]"]').on('ifChecked ifUnchecked', function() {
                toggleCicilanInput(this);
            });

            // Event listener: Input Uang Diterima
            $('#uang_terima').on('input', function() {
                var value = $(this).val().replace(/\./g, '');
                var formattedValue = parseInt(value).toLocaleString('id-ID');
                $(this).val(formattedValue === 'NaN' ? '' : formattedValue);
                calculateTotal();
            });

            // Event listener: Input Jumlah Cicilan (delegation)
            $('#tagihan-table').on('input', 'input[name^="jumlah"]', function() {
                var value = $(this).val().replace(/\./g, '');
                var formattedValue = parseInt(value).toLocaleString('id-ID');
                
                // Khusus untuk input cicilan, harus validasi agar tidak melebihi sisa tagihan
                var bulan = $(this).attr('id').replace('jumlah-', '');
                var checkbox = $('input[name="bulan_bayar[]"][value="' + bulan + '"]');
                var tarifSpp = parseInt($('#tarif_spp_raw').val()) || 0;
                var riwayatBayar = parseInt($(this).data('riwayat')) || 0;
                var sisaTagihan = tarifSpp - riwayatBayar;

                var nilaiInput = parseInt(value) || 0;

                if (nilaiInput > sisaTagihan) {
                     alert('Pembayaran tidak boleh melebihi sisa tagihan (Rp ' + sisaTagihan.toLocaleString('id-ID') + ').');
                     formattedValue = sisaTagihan.toLocaleString('id-ID'); // Set ke maksimum
                }
                
                $(this).val(formattedValue === 'NaN' ? '' : formattedValue);
                calculateTotal();
            });

            // Inisialisasi hitungan saat halaman dimuat
            calculateTotal(); 
        });
    </script>
<?php endif; ?>

<?php 
// 💡 TAMBAHAN SCRIPT UNTUK HALAMAN LAPORAN
if (isset($title) && $title === 'Laporan Pembayaran SPP'): ?>
    <script>
    $(document).ready(function() {
        // Fungsi untuk menyembunyikan semua grup filter
        function hideAllFilters() {
            $('.filter-group').hide();
            // Reset nilai input di semua grup agar tidak terkirim data yang tidak diperlukan
            $('#filterTa select').val('');
            $('#filterBulan select').val('');
            $('#filterTanggal input').val('');
        }

        // Event listener saat dropdown jenis filter diubah
        $('#filterJenis').change(function() {
            const selectedValue = $(this).val();
            hideAllFilters();

            if (selectedValue === 'ta') {
                $('#filterTa').show();
            } else if (selectedValue === 'bulan') {
                $('#filterBulan').show();
            } else if (selectedValue === 'tanggal') {
                $('#filterTanggal').show();
            }
        });

        // Panggil sekali saat load, untuk memastikan semua tersembunyi kecuali yang dipilih
        hideAllFilters();
    });
    </script>
<?php endif; ?>

<?php $this->load->view('templates/updater_modal'); ?> 
<?php $this->load->view('templates/update_script'); ?>

</body>
</html>