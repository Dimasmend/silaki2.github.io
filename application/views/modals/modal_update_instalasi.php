<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Update Data Instalasi</h3>

  <form id="form-update-instalasi" method="POST">
    <input type="hidden" name="id" value="<?= $dataInstalasi->id; ?>">

    <!-- Pilih Jadwal Instalasi -->
    <div class="form-group">
      <label for="jadwal_instalasi">Jadwal Instalasi</label>
      <select class="form-control select2" name="jadwal_instalasi" required>
        <option value="">-- Pilih Jadwal Instalasi --</option>
        <?php foreach ($jadwal_instalasi as $jadwal_instalasi): ?>
        <option value="<?= $jadwal_instalasi->tanggal_instalasi ?>" <?= $dataInstalasi->jadwal_instalasi == $jadwal_instalasi->tanggal_instalasi ? 'selected' : '' ?>>
            <?= $jadwal_instalasi->tanggal_instalasi ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Persiapan Area -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
      <input type="text" class="form-control" name="persiapan_area" value="<?= $dataInstalasi->persiapan_area ?>" required>
    </div>

    <!-- Pondasi-->
    <div class="form-group">
      <label>Pondasi</label><br>
      <label class="radio-inline">
        <input type="radio" name="pondasi" value="1" <?= $dataInstalasi->pondasi == 1 ? 'checked' : '' ?>> Sudah
      </label>
      <label class="radio-inline">
        <input type="radio" name="pondasi" value="0" <?= $dataInstalasi->pondasi == 0 ? 'checked' : '' ?>> Belum
      </label>
    </div>

    <!-- Perakitan -->
    <div class="form-group">
      <label>Perakitan</label><br>
      <label class="radio-inline">
        <input type="radio" name="perakitan" value="1" <?= $dataInstalasi->perakitan == 1 ? 'checked' : '' ?>> Sudah
      </label>
      <label class="radio-inline">
        <input type="radio" name="perakitan" value="0" <?= $dataInstalasi->perakitan == 0 ? 'checked' : '' ?>> Belum
      </label>
    </div>

   <!-- Pemasangan Tali -->
    <div class="form-group">
      <label>Pemasangan Tali</label><br>
      <label class="radio-inline">
        <input type="radio" name="pemasangan_tali" value="1" <?= $dataInstalasi->pemasangan_tali == 1 ? 'checked' : '' ?>> Sudah
      </label>
      <label class="radio-inline">
        <input type="radio" name="pemasangan_tali" value="0" <?= $dataInstalasi->pemasangan_tali == 0 ? 'checked' : '' ?>> Belum
      </label>
    </div>


   <!-- Pengecekan Ketahanan -->
    <div class="form-group">
      <label>Pengecekan Ketahanan</label><br>
      <label class="radio-inline">
        <input type="radio" name="pengecekan_ketahanan" value="1" <?= $dataInstalasi->pengecekan_ketahanan == 1 ? 'checked' : '' ?>> Sudah
      </label>
      <label class="radio-inline">
        <input type="radio" name="pengecekan_ketahanan" value="0" <?= $dataInstalasi->pengecekan_ketahanan == 0 ? 'checked' : '' ?>> Belum
      </label>
    </div>  


    <!-- Finishing -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-time"></i>
      </span>
      <input type="text" class="form-control" placeholder="Finishing" name="finishing" id="finishing" value="<?php echo $dataInstalasi->finishing; ?>">
    </div>

    <!-- Kendala -->
    <div class="input-group form-group">
      <span class="input-group-addon" id="sizing-addon2">
        <i class="glyphicon glyphicon-warning-sign"></i>
      </span>
      <input type="text" class="form-control" placeholder="Kendala" name="kendala" id="kendala" value="<?php echo $dataInstalasi->kendala; ?>">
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
