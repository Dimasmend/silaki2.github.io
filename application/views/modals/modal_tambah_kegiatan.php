<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Aktivitas Teknisi</h3>

  <form id="form-tambah-kegiatan" method="POST" enctype="multipart/form-data">
     <!-- Pelanggan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-book"></i>
      </span>
      
      <select name="id_penugasan" id="id_penugasan" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php foreach($dataPelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->id ?>">
            <?= $pelanggan->namaPelanggan ?> | 
            <?= $pelanggan->namaTim ?> |
            <?= $pelanggan->deskripsi_penugasan ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    
    <!-- Tim Teknisi -->
       <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
      <i class="fa fa-user"></i>
      </span>
      
      <select name="id_teknisi" id="id_teknisi" class="form-control select2" aria-describedby="sizing-addon2" required disabled>
      <option value="">-- Pilih Teknisi --</option>      
      </select>
    </div>
            
    <script type="text/javascript">
    $(document).ready(function() {
        $('#id_penugasan').on('change', function() {
            var id_penugasan = $(this).val();
            $('#id_teknisi').prop('disabled', true).html('<option value="">-- Pilih Teknisi --</option>');
            if (id_penugasan) {
                $.ajax({
                    url: '<?= base_url("aktivitas/get_teknisi_by_penugasan") ?>',
                    type: 'POST',
                    data: {id_penugasan: id_penugasan},
                    dataType: 'json',
                    success: function(response) {
                        <?php if ($this->userdata->id_teknisi > 0): ?>
                          var teknisiId = <?= $this->userdata->id_teknisi ?>;
                          var selectedTeknisi = response.find(function(teknisi) {
                            return teknisi.id == teknisiId;
                          });
                          if (selectedTeknisi) {
                            var options = '<option value="' + selectedTeknisi.id + '">' + selectedTeknisi.nama + '</option>';
                            $('#id_teknisi').html(options).val(selectedTeknisi.id).prop('disabled', false);
                          } else {
                            $('#id_teknisi').html('<option value="">Teknisi tidak tersedia</option>').prop('disabled', true);
                          }
                        <?php else: ?>
                          if (response.length > 0) {
                            var options = '<option value="">-- Pilih Teknisi --</option>';
                            $.each(response, function(i, teknisi) {
                              options += '<option value="' + teknisi.id + '">' + teknisi.nama + '</option>';
                            });
                            $('#id_teknisi').html(options).prop('disabled', false);
                          } else {
                            $('#id_teknisi').html('<option value="">Teknisi tidak tersedia</option>');
                          }
                        <?php endif; ?>
                    }
                });
            }
        });
    });
    </script>

     <!-- Tanggal Pengerjaan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal Pengerjaan" name="tanggal_pengerjaan" aria-describedby="sizing-addon2" required>
    </div>

    
     <!--  Deskripsi Kegiatan / Aktivitas -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Deskripsi Kegiatan / Aktivitas" name="kegiatan" aria-describedby="sizing-addon2" required>
    </div>
    
    <!--  Catatan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Catatan Tambahan" name="catatan" aria-describedby="sizing-addon2">
    </div>

    <!-- Upload Dokumen Foto -->
    <div class="input-group form-group">
        <span class="input-group-addon" id="sizing-addon2">
            <i class="glyphicon glyphicon-picture"></i>
        </span>
        <input type="file" class="form-control" name="dokumentasi" accept="image/*" aria-describedby="sizing-addon2">
    </div>
    <script type="text/javascript">
        // Validasi ukuran file maksimal 1MB
        $(document).on('change', 'input[name="dokumentasi"]', function() {
            var file = this.files[0];
            if (file && file.size > 1048576) {
                alert('Ukuran file maksimal 1MB!');
                $(this).val('');
            }
        });
    </script>

    <!-- Status -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-info-sign"></i>
      </span>
      <select id="status" name="status" class="form-control" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Status --</option>
        <option value="belum diproses">Belum Diproses</option>
        <option value="sedang diproses">Sedang Diproses</option>
        <option value="ditangguhkan">Ditangguhkan</option>
        <option value="selesai">Selesai</option>
      </select>
    </div>

       
    <!-- Tombol -->
    <div class="form-group">
      <div class="col-md-12">
        <button type="submit" class="form-control btn btn-primary">
          <i class="glyphicon glyphicon-ok"></i> Tambah Data
        </button>
      </div>
    </div>
  </form>
</div>

<script type="text/javascript">
$(function () {
  $(".select2").select2({
    width: '100%'  // Pastikan Select2 menggunakan lebar penuh
  });


});
</script>
