<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Update Data Pelanggan</h3>




  <form id="form-update-pelanggan" method="POST">
    <input type="hidden" name="id" value="<?php echo $dataPelanggan->id; ?>">

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <input type="text" class="form-control" placeholder="Nama" name="nama" id="nama" value="<?php echo $dataPelanggan->nama; ?>" aria-describedby="sizing-addon2">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-phone-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="No Kontak" name="no_kontak" id="no_kontak" value="<?php echo $dataPelanggan->no_kontak; ?>" aria-describedby="sizing-addon2">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-home"></i>
      </span>
      <input type="text" class="form-control" placeholder="Alamat" name="alamat" id="alamat" value="<?php echo $dataPelanggan->alamat; ?>" aria-describedby="sizing-addon2">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal" name="tanggal" id="tanggal" value="<?php echo $dataPelanggan->tanggal; ?>" aria-describedby="sizing-addon2">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-list"></i>
      </span>
      <textarea class="form-control" placeholder="Deskripsi Pekerjaan" name="deskripsi" id="deskripsi" rows="3"><?php echo $dataPelanggan->deskripsi; ?></textarea>
    </div>

    <!-- Tim Teknisi
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <select name="tim_teknisi" id="tim_teknisi" class="form-control select2" aria-describedby="sizing-addon2" required>
        <option value="">-- Pilih Tim --</option>
        <?php foreach($dataTim_Teknisi as $tim_teknisi): ?>
          <option value="<?= $tim_teknisi->nama ?>" <?= ($dataPelanggan->tim_teknisi == $tim_teknisi->nama) ? 'selected' : '' ?>><?= $tim_teknisi->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>
 -->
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
  $(".select2").select2();

  $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_flat-blue',
    radioClass: 'iradio_flat-blue'
  });
});
</script>
