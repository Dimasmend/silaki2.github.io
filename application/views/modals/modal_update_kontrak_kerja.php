<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Update Data Kontrak Kerja</h3>

  <form id="form-update-kontrak_kerja" method="POST">
    <input type="hidden" name="id" value="<?= $dataKontrak_Kerja->id; ?>">

    <!-- Pilih Pelanggan -->
    <div class="form-group">
      <label for="pelanggan">Pelanggan</label>
      <select class="form-control select2" name="pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php foreach ($pelanggan as $pelanggan): ?>
          <option value="<?= $pelanggan->nama ?>" <?= $dataKontrak_Kerja->pelanggan == $pelanggan->nama ? 'selected' : '' ?>>
            <?= $pelanggan->nama ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Tanggal Kontrak -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
      <input type="date" class="form-control" name="tanggal_kontrak" value="<?= $dataKontrak_Kerja->tanggal_kontrak ?>" required>
    </div>

    <!-- Ditandatangani -->
    <div class="form-group">
      <label>Ditandatangani</label><br>
      <label class="radio-inline">
        <input type="radio" name="ditandatangani" value="1" <?= $dataKontrak_Kerja->ditandatangani == 1 ? 'checked' : '' ?>> Sudah
      </label>
      <label class="radio-inline">
        <input type="radio" name="ditandatangani" value="0" <?= $dataKontrak_Kerja->ditandatangani == 0 ? 'checked' : '' ?>> Belum
      </label>
    </div>

    <!-- Tombol Submit -->
    <div class="form-group">
      <div class="col-md-12">
        <button type="submit" class="form-control btn btn-primary">
          <i class="glyphicon glyphicon-ok"></i> Update Data
        </button>
      </div>
    </div>
  </form>
</div>
