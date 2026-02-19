<div class="col-md-offset-1 col-md-10 col-md-offset-1 well">
  <div class="form-msg"></div>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
  <h3 style="display:block; text-align:center;">Tambah Data Teknisi</h3>

  <form id="form-tambah-teknisi" method="POST">
    <!-- Nama -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
      <input type="text" class="form-control" placeholder="Nama" name="nama" required>
    </div>

    <!-- Username -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
      <input type="text" class="form-control" placeholder="Username" name="username" required>
    </div>

    <!-- Password -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
      <input type="password" class="form-control" placeholder="Password" name="password" required>
    </div>

    <!-- Bidang 
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-tasks"></i></span>
      <input type="text" class="form-control" placeholder="Bidang" name="bidang" required>
    </div>
    -->
    <!-- Tugas
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-list-alt"></i></span>
      <input type="text" class="form-control" placeholder="Tugas Utama" name="tugas" required>
    </div>
     -->
    <!-- Jenis Kelamin -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
      <select name="jenis_kelamin" class="form-control" required>
        <option value="" disabled selected>Jenis Kelamin</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
    </div>
    <!-- Agama -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-book"></i></span>
      <select name="agama" class="form-control" required>
        <option value="" disabled selected>Agama</option>
        <option value="Islam">Islam</option>
        <option value="Kristen">Kristen</option>
        <option value="Katolik">Katolik</option>
        <option value="Hindu">Hindu</option>
        <option value="Buddha">Buddha</option>
        <option value="Konghucu">Konghucu</option>
      </select>
    </div>
    <!-- No HP -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
      <input type="text" class="form-control" placeholder="No HP" name="        no_hp" required>
    </div>
    <!-- Alamat -->
    <div class="input-group form-group">
      <span class="input-group-addon"><i class="glyphicon glyphicon-home"></i></span>
      <textarea name="alamat" class="form-control" placeholder="Alamat" required></textarea>
    </div>  

    <!-- Tombol Submit -->
    <div class="form-group">
      <button type="submit" class="form-control btn btn-primary">
        <i class="glyphicon glyphicon-ok"></i> Tambah Data
      </button>
    </div>
  </form>
</div>

<!-- Inisialisasi Select2 dan iCheck jika digunakan -->
<script type="text/javascript">
  $(function () {
    $(".select2").select2();
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_flat-blue',
      radioClass: 'iradio_flat-blue'
    });
  });
</script>
