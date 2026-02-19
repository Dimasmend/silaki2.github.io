<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
  <div class="box-header">
    <div class="col-md-6" style="padding: 0;">
        <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-penugasan"><i class="glyphicon glyphicon-plus-sign"></i> Tambah Data</button>
    </div>
    <div class="col-md-3" style="display: none;">
        <a href="<?php echo base_url('TimPelanggan/export'); ?>" class="form-control btn btn-default"><i class="glyphicon glyphicon glyphicon-floppy-save"></i> Export Data Excel</a>
    </div>
    <div class="col-md-3" style="display: none;">
        <button class="form-control btn btn-default" data-toggle="modal" data-target="#import-penugasan"><i class="glyphicon glyphicon glyphicon-floppy-open"></i> Import Data Excel</button>
    </div>
  </div>
  <!-- /.box-header -->
  <div class="box-body">
    <div style="overflow-x:auto;">
        <table id="list-data" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Pelanggan</th>
          <th>Deskripsi Pekerjaan</th>
          <th>Tim</th>
          <th>Teknisi</th>
          <th>Tanggal Penugasan</th>
          <th>Deskripsi Penugasan</th>
          <th>Status Pekerjaan</th>
          <th style="text-align: center;">Aksi</th>
        </tr>
      </thead>
      <tbody id="data-tim-pelanggan">

      </tbody>
    </table>
  </div>
</div>

<?php echo $modal_tambah_penugasan; ?>

<div id="tempat-modal"></div>

<?php show_my_confirm('konfirmasiHapus', 'hapus-dataPenugasan', 'Hapus Data Ini?', 'Ya, Hapus Data Ini'); ?>
<?php
/*
  $data['judul'] = 'Tim Pelanggan';
  $data['url'] = 'TimPelanggan/import';
  echo show_my_modal('modals/modal_import', 'import-tim-pelanggan', $data);
  */
?>