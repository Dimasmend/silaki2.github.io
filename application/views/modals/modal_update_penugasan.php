<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Ubah Data Penugasan Teknisi</h3>

  <form id="form-update-penugasan" method="POST">
    <input type="hidden" name="id_penugasan" value="<?php echo $dataPenugasan->id; ?>">
     <!-- Pelanggan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-book"></i>
      </span>
      
      <select name="id_pelanggan" id="id_pelanggan" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php foreach($dataPelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->id ?>" <?= ($pelanggan->id == $dataPenugasan->id_pelanggan) ? 'selected' : '' ?>>
            <?= $pelanggan->nama ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    
    <!-- Tim Teknisi -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-users"></i>
      </span>
      
      <select name="id_tim" id="id_tim_update" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Tim --</option>
        <?php foreach($dataTim_Teknisi as $tim_teknisi): ?>
          <option value="<?= $tim_teknisi->id ?>" <?= ($tim_teknisi->id == $dataPenugasan->id_tim) ? 'selected' : '' ?>><?= $tim_teknisi->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
      <i class="fa fa-user"></i>
      </span>
      
      <select name="id_teknisi" id="id_teknisi_update" class="form-control select2" aria-describedby="sizing-addon2" required disabled>
      <option value="">-- Pilih Teknisi --</option>
      <?php foreach($dataTeknisi as $teknisi): ?>
          <option value="<?= $teknisi->id ?>" <?= ($teknisi->id == $dataPenugasan->id_teknisi) ? 'selected' : '' ?>><?= $teknisi->nama ?></option>
      <?php endforeach; ?>
      </select>
    </div>

    <script type="text/javascript">
    $(document).ready(function() {

        // Load teknisi saat pertama kali modal dibuka
        var id_tim_awal = '<?= $dataPenugasan->id_tim ?>';
        if (id_tim_awal) {
            $('#id_teknisi_update').prop('disabled', false);
            $.ajax({
                url: '<?= base_url("Tim_Teknisi/get_teknisi_by_tim") ?>',
                type: 'POST',
                data: {id_tim: id_tim_awal},
                dataType: 'json',
                success: function(data) {
                    $('#id_teknisi_update').empty().append('<option value="">-- Pilih Teknisi --</option>');
                    $.each(data, function(i, teknisi) {
                        var selected = (teknisi.teknisi_id == '<?= $dataPenugasan->id_teknisi ?>') ? 'selected' : '';
                        $('#id_teknisi_update').append('<option value="'+teknisi.teknisi_id+'" '+selected+'>'+teknisi.nama_teknisi+'</option>');
                    });
                    $('#id_teknisi_update').trigger('change.select2');
                }
            });
        } else {
            $('#id_teknisi_update').prop('disabled', true);
        }


        
      $('#id_tim_update').on('change', function() {
      var id_tim = $(this).val();
      $('#id_teknisi_update').html('<option value="">-- Pilih Teknisi --</option>');
      if(id_tim) {
        $('#id_teknisi_update').prop('disabled', false);
        $.ajax({
        url: '<?= base_url("tim_teknisi/get_teknisi_by_tim") ?>',
        type: 'POST',
        data: {id_tim: id_tim},
        dataType: 'json',
        success: function(data) {
          if(data.length > 0) {
            $('#id_teknisi_update').empty().append('<option value="">-- Pilih Teknisi --</option>');
          $.each(data, function(i, teknisi) {
            $('#id_teknisi_update').append('<option value="'+teknisi.teknisi_id+'">'+teknisi.nama_teknisi+'</option>');
          });
          }
          $('#id_teknisi_update').trigger('change.select2');
        }
        });
      } else {
        $('#id_teknisi_update').prop('disabled', true);
      }
      });
    });
    </script>

     <!-- Tanggal Penugasan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal Penugasan" name="tanggal_penugasan" value="<?= $dataPenugasan->tanggal_penugasan ?>" aria-describedby="sizing-addon2">
    </div>

    
    <!-- Deskripsi Penugasan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Deskripsi Penugasan" name="deskripsi_penugasan" value="<?= $dataPenugasan->deskripsi_penugasan ?>" aria-describedby="sizing-addon2">
    </div>

    <!-- Status -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-info-sign"></i>
      </span>
      <select id="status" name="status" class="form-control" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Status --</option>
        <option value="belum diproses" <?= ($dataPenugasan->status == 'belum diproses') ? 'selected' : '' ?>>Belum Diproses</option>
        <option value="sedang diproses" <?= ($dataPenugasan->status == 'sedang diproses') ? 'selected' : '' ?>>Sedang Diproses</option>
        <option value="ditangguhkan" <?= ($dataPenugasan->status == 'ditangguhkan') ? 'selected' : '' ?>>Ditangguhkan</option>
        <option value="selesai" <?= ($dataPenugasan->status == 'selesai') ? 'selected' : '' ?>>Selesai</option>
      </select>
    </div>

       
    <!-- Tombol -->
    <div class="form-group">
      <div class="col-md-12">
        <button type="submit" class="form-control btn btn-primary">
          <i class="glyphicon glyphicon-ok"></i> Update Data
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
