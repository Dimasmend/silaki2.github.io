<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Update Data Aktivitas</h3>




  <form id="form-update-aktivitas" method="POST">
    <input type="hidden" name="id" value="<?php echo $dataAktivitas->id; ?>">

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-pencil"></i>
      </span>
      <input type="text" class="form-control" placeholder="Teknisi" name="teknisi" id="teknisi" value="<?php echo $dataAktivitas->teknisi; ?>">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <input type="text" class="form-control" placeholder="Bidang" name="bidang" id="bidang" value="<?php echo $dataAktivitas->bidang; ?>">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-lock"></i>
      </span>
      <input type="text" class="form-control" placeholder="Tugas" name="tugas" id="tugas" value="<?php echo $dataAktivitas->tugas; ?>">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-tasks"></i>
      </span>
      <input type="text" class="form-control" placeholder="Pelanggan" name="pelanggan" id="pelanggan" value="<?php echo $dataAktivitas->pelanggan; ?>">
    </div>

      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="No_Kontak" name="no_kontak" id="no_kontak" value="<?php echo $dataAktivitas->no_kontak; ?>">
    </div>

      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Alamat" name="alamat" id="alamat" value="<?php echo $dataAktivitas->alamat; ?>">
      </div>

      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="date" class="form-control" placeholder="Tanggal" name="tanggal" id="tanggal" value="<?php echo $dataAktivitas->tanggal; ?>">
      </div>

      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Tim_Teknisi" name="tim_teknisi" id="tim_teknisi" value="<?php echo $dataAktivitas->tim_teknisi; ?>">
      </div>

      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Deskripsi" name="deskripsi" id="deskripsi" value="<?php echo $dataAktivitas->deskripsi; ?>">
      </div>

    <!--
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-ok-circle"></i>
      </span>
      <select name="status" class="form-control">
        <option value="Aktif" <?php echo $dataTeknisi->status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
        <option value="Tidak Aktif" <?php echo $dataTeknisi->status == 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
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
