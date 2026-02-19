<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Ubah Data Aktivitas Teknisi</h3>

  <form id="form-update-kegiatan" method="POST" enctype="multipart/form-data">
     <?php
      //echo json_encode($dataTeknisi);
     ?>
     <input type="hidden" name="uid_kegiatan" value="<?php echo $dataKegiatan->id; ?>">
     <!-- Pelanggan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-book"></i>
      </span>
      
      <select name="uid_penugasan" id="uid_penugasan" class="form-control select2" aria-describedby="sizing-addon2" required>
      
      <option value="">-- Pilih Pelanggan --</option>
     
        <?php foreach($dataPelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->id ?>" <?= ($pelanggan->id == $dataKegiatan->id_penugasan) ? 'selected' : '' ?>>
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
      
      <select name="uid_teknisi" id="uid_teknisi" class="form-control select2" aria-describedby="sizing-addon2" required>
      <?php if($this->userdata->level == 'admin') { ?>  
      <option value="">-- Pilih Teknisi --</option>      
       <?php } ?>
      <?php foreach($dataTeknisi as $teknisi): ?>
          <option value="<?= $teknisi->teknisi_id ?>" <?= ($teknisi->teknisi_id == $dataKegiatan->id_teknisi) ? 'selected' : '' ?>><?= $teknisi->nama_teknisi ?></option>
      <?php endforeach; ?>
      </select>
    </div>
            
    <script type="text/javascript">
    $(document).ready(function() {
        $('#uid_penugasan').on('change', function() {
            var id_penugasan = $(this).val();
            $('#uid_teknisi').prop('disabled', true).html('<option value="">-- Pilih Teknisi --</option>');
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
                            $('#uid_teknisi').html(options).val(selectedTeknisi.id).prop('disabled', false);
                          } else {
                            $('#uid_teknisi').html('<option value="">Teknisi tidak tersedia</option>').prop('disabled', true);
                          }
                        <?php else: ?>
                          if (response.length > 0) {
                            var options = '<option value="">-- Pilih Teknisi --</option>';
                            $.each(response, function(i, teknisi) {
                              options += '<option value="' + teknisi.id + '">' + teknisi.nama + '</option>';
                            });
                            $('#uid_teknisi').html(options).prop('disabled', false);
                          } else {
                            $('#uid_teknisi').html('<option value="">Teknisi tidak tersedia</option>');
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
      <input type="date" class="form-control" placeholder="Tanggal Pengerjaan" name="utanggal_pengerjaan" aria-describedby="sizing-addon2" value="<?php echo $dataKegiatan->tanggal_pengerjaan; ?>" required>
    </div>

    
     <!--  Deskripsi Kegiatan / Aktivitas -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Deskripsi Kegiatan / Aktivitas" name="ukegiatan" aria-describedby="sizing-addon2" value="<?php echo $dataKegiatan->kegiatan; ?>" required>
    </div>
    
    <!--  Catatan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Catatan Tambahan" name="ucatatan" aria-describedby="sizing-addon2" value="<?php echo $dataKegiatan->catatan; ?>">
    </div>

    <!-- Upload Dokumen Foto -->
    <div class="input-group form-group">
        <span class="input-group-addon" id="sizing-addon2">
            <i class="glyphicon glyphicon-picture"></i>
        </span>
        <input type="file" class="form-control" name="udokumentasi" accept="image/*" aria-describedby="sizing-addon2">
    </div>
    <script type="text/javascript">
        // Validasi ukuran file maksimal 1MB
        $(document).on('change', 'input[name="udokumentasi"]', function() {
            var file2 = this.files[0];
            if (file2 && file2.size > 1048576) {
                alert('Ukuran file maksimal 1MB!');
                $(this).val('');
            }
           // alert('Ukuran file: ' + (file2 ? (file2.size / 1024).toFixed(2) + ' KB' : '0 KB'));
        });
    </script>

    <!-- Status -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-info-sign"></i>
      </span>
      <select id="ustatus" name="ustatus" class="form-control" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Status --</option>
        <option value="belum diproses" <?php echo ($dataKegiatan->status == 'belum diproses') ? 'selected' : ''; ?>>Belum Diproses</option>
        <option value="sedang diproses" <?php echo ($dataKegiatan->status == 'sedang diproses') ? 'selected' : ''; ?>>Sedang Diproses</option>
       <option value="ditangguhkan" <?php echo ($dataKegiatan->status == 'ditangguhkan') ? 'selected' : ''; ?>>Ditangguhkan</option>
       <option value="selesai" <?php echo ($dataKegiatan->status == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
      </select>
    </div>

       
    <!-- Tombol -->
    <div class="form-group">
      <div class="col-md-12">
        <button type="submit" class="form-control btn btn-primary">
          <i class="glyphicon glyphicon-ok"></i> Ubah Data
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
