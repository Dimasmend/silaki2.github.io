<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
  <div class="box-header">
    <div class="col-md-6" style="padding: 0;">
        <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-teknisi">
          <i class="glyphicon glyphicon-plus-sign"></i> Tambah Data
        </button>
    </div>
    <div class="col-md-3" style="display: none;">
        <a href="<?php echo base_url('Teknisi/export'); ?>" class="form-control btn btn-default">
          <i class="glyphicon glyphicon-floppy-save"></i> Export Data Excel
        </a>
    </div>
    <div class="col-md-3" style="display: none;">
        <button class="form-control btn btn-default" data-toggle="modal" data-target="#import-teknisi">
          <i class="glyphicon glyphicon-floppy-open"></i> Import Data Excel
        </button>
    </div>
  </div>

  <div class="box-body">
    <table id="list-data" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Username</th>
          <th>Password</th>
          <!--<th>Bidang</th>
          <th>Tugas Utama</th>-->
          <th>Jenis Kelamin</th>
          <th>Agama</th>
          <th>No HP</th>
          <th>Alamat</th>
          <th style="text-align: center;">Aksi</th>
        </tr>
      </thead>
      <tbody id="data-teknisi">
        <!-- Data akan di-load via AJAX -->
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Teknisi -->
<?php echo $modal_tambah_teknisi; ?>

<!-- Modal Konfirmasi Hapus -->
<div id="tempat-modal"></div>
<?php show_my_confirm('konfirmasiHapus', 'hapus-dataTeknisi', 'Hapus Data Ini?', 'Ya, Hapus Data Ini'); ?>

<!-- Modal Import Teknisi -->
<?php
  $data['judul'] = 'Teknisi';
  $data['url'] = 'Teknisi/import';
  echo show_my_modal('modals/modal_import', 'import-teknisi', $data);
?>

<script>
  // Fungsi untuk menampilkan data teknisi
  function tampilTeknisi() {
    $.get('<?php echo base_url('Teknisi/tampil'); ?>', function(data) {
      $('#data-teknisi').html(data);
    });
  }

  // Panggil saat halaman pertama kali dimuat
  $(document).ready(function() {
    tampilTeknisi();
  });
</script>
