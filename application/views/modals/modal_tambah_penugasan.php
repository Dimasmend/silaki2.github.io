<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Penugasan Teknisi</h3>

  <form id="form-tambah-penugasan" method="POST">
     <!-- Pelanggan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-book"></i>
      </span>
      
      <select name="id_pelanggan" id="id_pelanggan" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php foreach($dataPelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->id ?>"><?= $pelanggan->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    
    <!-- Tim Teknisi -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="fa fa-users"></i>
      </span>
      
      <select name="id_tim" id="id_tim" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Tim --</option>
        <?php foreach($dataTim_Teknisi as $tim_teknisi): ?>
          <option value="<?= $tim_teknisi->id ?>"><?= $tim_teknisi->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>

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
      $('#id_tim').on('change', function() {
      var id_tim = $(this).val();
      $('#id_teknisi').html('<option value="">-- Pilih Teknisi --</option>');
      if(id_tim) {
        $('#id_teknisi').prop('disabled', false);
        $.ajax({
        url: '<?= base_url("Tim_Teknisi/get_teknisi_by_tim") ?>',
        type: 'POST',
        data: {id_tim: id_tim},
        dataType: 'json',
        success: function(data) {
          if(data.length > 0) {
            $('#id_teknisi').empty().append('<option value="">-- Pilih Teknisi --</option>');
          $.each(data, function(i, teknisi) {
            $('#id_teknisi').append('<option value="'+teknisi.teknisi_id+'">'+teknisi.nama_teknisi+'</option>');
          });
          }
          $('#id_teknisi').trigger('change.select2');
        }
        });
      } else {
        $('#id_teknisi').prop('disabled', true);
      }
      });
    });
    </script>

     <!-- Tanggal Penugasan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal Penugasan" name="tanggal_penugasan" aria-describedby="sizing-addon2">
    </div>

    
    <!-- Deskripsi Penugasan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <input type="text" class="form-control" placeholder="Deskripsi Penugasan" name="deskripsi_penugasan" aria-describedby="sizing-addon2">
    </div>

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
