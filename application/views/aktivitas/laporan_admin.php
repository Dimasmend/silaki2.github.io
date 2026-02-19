

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header no-print">
                                <h3 class="box-title">Form Laporan Aktivitas</h3>
                                <div class="box-tools pull-right">
                                  
                                    <a href="<?= base_url('aktivitas/laporan_semua_teknisi') ?>" class="btn btn-primary btn-sm" target="_blank">
                                        <i class="fa fa-list"></i> Lihat Semua Aktivitas
                                    </a>
                                </div>
                            </div>
                            <div class="box-body">
                                
                                </div>

                                <!-- Preview Data -->
                                <div class="preview-section" id="previewSection" style="display: none;">
                                    <h4><i class="fa fa-eye"></i> Preview Data Laporan</h4>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="30%">Nama Teknisi:</th>
                                                    <td id="preview_teknisi"></td>
                                                </tr>
                                                <tr>
                                                    <th>Bidang:</th>
                                                    <td id="preview_bidang"></td>
                                                </tr>
                                                <tr>
                                                    <th>Tugas:</th>
                                                    <td id="preview_tugas"></td>
                                                </tr>
                                                <tr>
                                                    <th>Tim Teknisi:</th>
                                                    <td id="preview_tim"></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="30%">Pelanggan:</th>
                                                    <td id="preview_pelanggan"></td>
                                                </tr>
                                                <tr>
                                                    <th>No Kontak:</th>
                                                    <td id="preview_kontak"></td>
                                                </tr>
                                                <tr>
                                                    <th>Alamat:</th>
                                                    <td id="preview_alamat"></td>
                                                </tr>
                                                <tr>
                                                    <th>Tanggal:</th>
                                                    <td id="preview_tanggal"></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="15%">Deskripsi:</th>
                                                    <td id="preview_deskripsi"></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Daftar Teknisi -->
                                <div class="row">
                                    <div class="col-xs-12">
                                        <h4><i class="fa fa-users"></i> Daftar Teknisi dan Jumlah Aktivitas</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <?php if (!empty($dataTeknisi)): ?>
                                        <?php foreach ($dataTeknisi as $teknisi): ?>
                                            <div class="col-md-4 col-sm-6">
                                                <div class="teknisi-card">
                                                    <div class="text-center">
                                                        <i class="fa fa-user fa-3x text-primary"></i>
                                                        <h4><?= $teknisi->nama ?></h4>
                                                        <div class="activity-count">
                                                            <?= isset($aktivitas_per_teknisi[$teknisi->nama]) ? $aktivitas_per_teknisi[$teknisi->nama] : 0 ?>
                                                        </div>
                                                        <small class="text-muted">Aktivitas</small>
                                                    </div>
                                                    
                                                    <div class="text-center" style="margin-top: 15px;">
                                                        <a href="<?= base_url('aktivitas/laporan_teknisi/' . urlencode($teknisi->nama)) ?>" 
                                                           class="btn btn-info btn-sm btn-action" target="_blank">
                                                            <i class="fa fa-eye"></i> Lihat Detail
                                                        </a>
                                                        <button type="button" class="btn btn-success btn-sm btn-action" 
                                                                onclick="printTeknisi('<?= $teknisi->nama ?>')">
                                                            <i class="fa fa-print"></i> Print
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="col-xs-12">
                                            <div class="alert alert-info text-center">
                                                <i class="fa fa-info-circle"></i> Tidak ada data teknisi
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- jQuery 3 -->
    <script src="<?= base_url('assets/login/plugins/jquery/jquery.min.js') ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.min.js') ?>"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/login/dist/js/adminlte.min.js') ?>"></script>
    <!-- Select2 -->
    <script src="<?= base_url('assets/login/plugins/select2/select2.full.min.js') ?>"></script>

    <script>
        $(function () {
            // Initialize Select2 Elements
            $('.select2').select2();
            
            // Set default date to today
            $('#tanggal').val(new Date().toISOString().split('T')[0]);
            
            // Handle teknisi selection
            $('#teknisi').change(function() {
                var selectedOption = $(this).find('option:selected');
                var bidang = selectedOption.data('bidang');
                var tugas = selectedOption.data('tugas');
                
                $('#bidang').val(bidang);
                $('#tugas').val(tugas);
                updatePreview();
            });
            
            // Handle pelanggan selection
            $('#pelanggan').change(function() {
                var selectedOption = $(this).find('option:selected');
                var kontak = selectedOption.data('kontak');
                var alamat = selectedOption.data('alamat');
                
                $('#no_kontak').val(kontak);
                $('#alamat').val(alamat);
                updatePreview();
            });
            
            // Handle other field changes
            $('#tim_teknisi, #tanggal, #deskripsi').change(function() {
                updatePreview();
            });
            
            $('#deskripsi').keyup(function() {
                updatePreview();
            });
        });
        
        function updatePreview() {
            var teknisi = $('#teknisi').val();
            var bidang = $('#bidang').val();
            var tugas = $('#tugas').val();
            var tim = $('#tim_teknisi').val();
            var pelanggan = $('#pelanggan').val();
            var kontak = $('#no_kontak').val();
            var alamat = $('#alamat').val();
            var tanggal = $('#tanggal').val();
            var deskripsi = $('#deskripsi').val();
            
            if (teknisi && pelanggan) {
                $('#preview_teknisi').text(teknisi);
                $('#preview_bidang').text(bidang);
                $('#preview_tugas').text(tugas);
                $('#preview_tim').text(tim);
                $('#preview_pelanggan').text(pelanggan);
                $('#preview_kontak').text(kontak);
                $('#preview_alamat').text(alamat);
                $('#preview_tanggal').text(formatDate(tanggal));
                $('#preview_deskripsi').text(deskripsi);
                
                $('#previewSection').show();
            } else {
                $('#previewSection').hide();
            }
        }
        
        function formatDate(dateString) {
            if (!dateString) return '';
            var date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }
        
        function generateLaporan() {
            var formData = $('#formLaporan').serialize();
            
            if (!$('#teknisi').val() || !$('#pelanggan').val() || !$('#tim_teknisi').val()) {
                alert('Mohon lengkapi semua field yang diperlukan!');
                return;
            }
            
            // Simpan data ke database
            $.ajax({
                url: '<?= base_url('aktivitas/save_laporan') ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        // Generate laporan
                        var teknisi = $('#teknisi').val();
                        var url = '<?= base_url('aktivitas/generate_laporan/') ?>' + encodeURIComponent(teknisi);
                        window.open(url, '_blank');
                        
                        // Reset form
                        $('#formLaporan')[0].reset();
                        $('#previewSection').hide();
                        $('.select2').val('').trigger('change');
                        
                        alert('Laporan berhasil dibuat!');
                    } else {
                        alert('Gagal menyimpan data: ' + response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan sistem!');
                }
            });
        }
        
        function printLaporan() {
            window.print();
        }
        
        function printTeknisi(teknisiNama) {
            var url = '<?= base_url('aktivitas/laporan_teknisi/') ?>' + encodeURIComponent(teknisiNama);
            var newWindow = window.open(url, '_blank');
            newWindow.onload = function() {
                newWindow.print();
            };
        }
    </script>
</body>
</html> 