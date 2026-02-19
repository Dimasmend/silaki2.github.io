<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Pelanggan</h3>

  <form id="form-tambah-pelanggan" method="POST">
    <!-- Nama -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <input type="text" class="form-control" placeholder="Nama" name="nama" aria-describedby="sizing-addon2">
    </div>

    <!-- Nomor Kontak -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-phone-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Nomor Kontak" name="no_kontak" aria-describedby="sizing-addon2">
    </div>

    <!-- Alamat -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-home"></i>
      </span>
      <input type="text" class="form-control" placeholder="Alamat" name="alamat" aria-describedby="sizing-addon2">
    </div>

    <!-- Tanggal -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal" name="tanggal" aria-describedby="sizing-addon2">
    </div>

    <!-- Deskripsi -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <textarea class="form-control" placeholder="Deskripsi Pekerjaan" name="deskripsi" aria-describedby="sizing-addon2" rows="3"></textarea>
    </div>

    <!-- Tim Teknisi 
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      
      <select name="tim_teknisi" id="tim_teknisi" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Tim --</option>
        <?php foreach($dataTim_Teknisi as $tim_teknisi): ?>
          <option value="<?= $tim_teknisi->id ?>"><?= $tim_teknisi->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>
-->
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

  $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_flat-blue',
    radioClass: 'iradio_flat-blue'
  });
});
</script>

<style>
/* Styling khusus untuk Select2 dalam input-group */
.input-group .select2-container {
  width: 100% !important;
}

.input-group .select2-container .select2-selection--single {
  height: 34px !important;
  border-left: none !important;
  border-radius: 0 4px 4px 0 !important;
  padding: 6px 12px !important;
  font-size: 14px !important;
  line-height: 1.42857143 !important;
}

.input-group .select2-container .select2-selection--single .select2-selection__rendered {
  padding-left: 0 !important;
  padding-right: 20px !important;
  line-height: 20px !important;
}

.input-group .select2-container .select2-selection--single .select2-selection__arrow {
  height: 32px !important;
  right: 5px !important;
}

/* Memastikan dropdown tidak terpotong */
.select2-dropdown {
  z-index: 9999 !important;
}
</style>
