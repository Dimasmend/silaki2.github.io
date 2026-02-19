<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Aktivitas</h3>

  <form id="form-tambah-aktivitas" method="POST">
    <!-- Teknisi -->
    <div class="form-group">
      <label for="teknisi">Teknisi</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
        <select name="teknisi" id="teknisi" class="form-control select2" required>
          <option value="">-- Pilih Teknisi --</option>
          <?php foreach($teknisi as $t): ?>
            <option value="<?= $t->nama ?>" data-bidang="<?= $t->bidang ?>" data-tugas="<?= $t->tugas ?>" <?= ($current_user->nama == $t->nama) ? 'selected' : '' ?>><?= $t->nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Bidang -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-tasks"></i>
      </span>
      <input type="text" class="form-control" placeholder="Bidang" name="bidang" id="bidang" aria-describedby="sizing-addon2" readonly required>
    </div>

    <!-- Tugas -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Tugas" name="tugas" id="tugas" aria-describedby="sizing-addon2" readonly required>
    </div>

    <!-- Nama Pelanggan -->
    <div class="form-group">
      <label for="pelanggan">Nama Pelanggan</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
        <select name="pelanggan" id="pelanggan" class="form-control select2" required>
          <option value="">-- Pilih Pelanggan --</option>
          <?php foreach($pelanggan as $p): ?>
            <option value="<?= $p->nama ?>" data-kontak="<?= $p->no_kontak ?>" data-alamat="<?= $p->alamat ?>" data-tanggal="<?= $p->tanggal ?>"><?= $p->nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Kontak Pelanggan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-phone-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Kontak Pelanggan" name="no_kontak" id="no_kontak" aria-describedby="sizing-addon2" readonly required>
    </div>

    <!-- Alamat Pengerjaan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-home"></i>
      </span>
      <input type="text" class="form-control" placeholder="Alamat Pengerjaan" name="alamat" id="alamat" aria-describedby="sizing-addon2" readonly required>
    </div>

    <!-- Tanggal Pengerjaan -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal Pengerjaan" name="tanggal" id="tanggal" aria-describedby="sizing-addon2" readonly required>
    </div>

    <!-- Tim Teknisi -->
    <div class="form-group">
      <label for="tim_teknisi">Tim Teknisi</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
        <select name="tim_teknisi" id="tim_teknisi" class="form-control select2" required>
          <option value="">-- Pilih Tim --</option>
          <?php foreach($tim_teknisi as $tim): ?>
            <option value="<?= $tim->nama ?>"><?= $tim->nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Deskripsi -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <textarea class="form-control" placeholder="Deskripsi" name="deskripsi" rows="3" aria-describedby="sizing-addon2" required></textarea>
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
  $(".select2").select2();

  $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_flat-blue',
    radioClass: 'iradio_flat-blue'
  });

  // Auto-fill data teknisi
  $('#teknisi').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var bidang = selectedOption.data('bidang');
    var tugas = selectedOption.data('tugas');
    
    $('#bidang').val(bidang);
    $('#tugas').val(tugas);
  });

  // Auto-fill data pelanggan
  $('#pelanggan').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var kontak = selectedOption.data('kontak');
    var alamat = selectedOption.data('alamat');
    var tanggal = selectedOption.data('tanggal');
    
    $('#no_kontak').val(kontak);
    $('#alamat').val(alamat);
    $('#tanggal').val(tanggal);
  });

  // Auto-fill data teknisi berdasarkan user yang login (setelah select2 siap)
  setTimeout(function() {
    var currentUser = '<?= $current_user->nama ?>';
    if (currentUser) {
      $('#teknisi').val(currentUser).trigger('change');
    }
  }, 100);

  // Auto-fill tim teknisi (ambil yang pertama)
  setTimeout(function() {
    if ($('#tim_teknisi option').length > 1) {
      $('#tim_teknisi').val($('#tim_teknisi option:eq(1)').val()).trigger('change');
    }
  }, 200);

  // Auto-fill pelanggan (ambil yang pertama)
  setTimeout(function() {
    if ($('#pelanggan option').length > 1) {
      $('#pelanggan').val($('#pelanggan option:eq(1)').val()).trigger('change');
    }
  }, 300);
});
</script> 