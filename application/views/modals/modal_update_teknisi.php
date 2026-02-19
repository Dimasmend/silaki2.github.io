<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Update Data Teknisi</h3>




  <form id="form-update-teknisi" method="POST">
    <input type="hidden" name="id" value="<?php echo $dataTeknisi->id; ?>">
    <input type="hidden" name="id_tim" value="<?php echo $dataTeknisi->id_tim; ?>">

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-pencil"></i>
      </span>
      <input type="text" class="form-control" placeholder="Nama" name="nama" id="nama" value="<?php echo $dataTeknisi->nama; ?>">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <input type="text" class="form-control" placeholder="Username" name="username" id="username" value="<?php echo $dataTeknisi->username; ?>">
    </div>

    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-lock"></i>
      </span>
      <input type="text" class="form-control" placeholder="Password" name="password" id="password" value="<?php echo $dataTeknisi->password; ?>">
    </div>
    <!-- Bidang 
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-tasks"></i>
      </span>
      <input type="text" class="form-control" placeholder="Bidang" name="bidang" id="bidang" value="<?php echo $dataTeknisi->bidang; ?>">
    </div>
  -->
    <!-- Tugas 
      <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-list-alt"></i>
      </span>
      <input type="text" class="form-control" placeholder="Tugas Utama" name="tugas" id="tugas" value="<?php echo $dataTeknisi->tugas; ?>">
    </div>
    -->
    <!-- Jenis Kelamin -->
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-user"></i>
      </span>
      <select name="jenis_kelamin" class="form-control" required>
        <option value="" disabled>Jenis Kelamin</option>
        <option value="Laki-laki" <?php if ($dataTeknisi->jenis_kelamin == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
        <option value="Perempuan" <?php if ($dataTeknisi->jenis_kelamin == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
      </select>
    </div>

    <!-- Agama -->
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-book"></i>
      </span>
      <select name="agama" class="form-control" required>
        <option value="" disabled>Agama</option>
        <option value="Islam" <?php if ($dataTeknisi->agama == 'Islam') echo 'selected'; ?>>Islam</option>
        <option value="Kristen" <?php if ($dataTeknisi->agama == 'Kristen') echo 'selected'; ?>>Kristen</option>
        <option value="Katolik" <?php if ($dataTeknisi->agama == 'Katolik') echo 'selected'; ?>>Katolik</option>
        <option value="Hindu" <?php if ($dataTeknisi->agama == 'Hindu') echo 'selected'; ?>>Hindu</option>
        <option value="Buddha" <?php if ($dataTeknisi->agama == 'Buddha') echo 'selected'; ?>>Buddha</option>
        <option value="Konghucu" <?php if ($dataTeknisi->agama == 'Konghucu') echo 'selected'; ?>>Konghucu</option>
      </select>
    </div>
    <!-- No HP -->
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-phone"></i>
      </span>
      <input type="text" class="form-control" placeholder="No HP" name="no_hp" id="no_hp" value="<?php echo $dataTeknisi->no_hp; ?>">
    </div>
    <!-- Alamat -->
    <div class="input-group form-group">
      <span class="input-group-addon">
        <i class="glyphicon glyphicon-home"></i>
      </span>
      <textarea name="alamat" class="form-control" placeholder="Alamat" required><?php echo $dataTeknisi->alamat; ?></textarea>
    </div>  
    

    <div class="form-group">
      <div class="col-md-12">
        <button type="submit" class="form-control btn btn-primary">
          <i class="glyphicon glyphicon-ok"></i> Update Data
        </button>
      </div>
    </div>
  </form>
</div>
