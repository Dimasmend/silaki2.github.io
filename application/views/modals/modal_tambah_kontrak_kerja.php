<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Kontrak Kerja</h3>

  <form id="form-tambah-kontrak_kerja" method="POST">

    <!-- Pilih Pelanggan  dari database pelanggan -->
    <div class="form-group">
      <label for="pelanggan">Pelanggan</label>
      <select class="form-control select2" name="pelanggan" required>
        <option value="">-- Pilih Pelanggan--</option>
        <?php foreach ($pelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->nama ?>"><?= $pelanggan->nama ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Tanggal Kontrak-->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-calendar"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal_Kontrak" name="tanggal_kontrak" aria-describedby="sizing-addon2">
    </div>


    <!-- Ditandatangani -->
    <div class="form-group">
    <label>Ditandatangani</label><br>
    <label class="radio-inline">
        <input type="radio" name="ditandatangani" value="1" required> Sudah
    </label>
    <label class="radio-inline">
        <input type="radio" name="ditandatangani" value="0"> Belum
    </label>
</div>


    <!-- Tombol Submit -->
    <div class="form-group">
      <button type="submit" class="btn btn-primary btn-block">
        <i class="glyphicon glyphicon-ok"></i> Tambah Data
      </button>
    </div>
  </form>
</div>

<script type="text/javascript">
$(function () {
  $(".select2").select2({
    width: '100%'
  });
});
</script>
